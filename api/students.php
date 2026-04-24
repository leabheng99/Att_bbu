<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
require_login();

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$input = [];
if ($method !== 'GET' && $method !== 'POST') {
    json_response(['ok' => false, 'message' => 'Method not allowed'], 405);
}

if ($method === 'POST') {
    $ct = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($ct, 'multipart/form-data') !== false) {
        $input = $_POST;
    } else {
        $raw = file_get_contents('php://input') ?: '';
        $input = json_decode($raw, true) ?: [];
    }
    if (!csrf_verify($input['csrf_token'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid security token'], 419);
    }
}

$pdo = db();
$user = current_user();
$teacherClass = $user['role'] === 'teacher' ? teacher_class_id() : null;

function student_photo_url(?string $photo): ?string
{
    if (!$photo) {
        return null;
    }
    return BASE_URL . '/uploads/students/' . $photo;
}

try {
    if ($method === 'GET') {
        $action = $_GET['action'] ?? 'list';
        if ($action === 'list') {
            $page = max(1, (int) ($_GET['page'] ?? 1));
            $limit = min(50, max(5, (int) ($_GET['limit'] ?? 10)));
            $offset = ($page - 1) * $limit;
            $search = trim((string) ($_GET['search'] ?? ''));
            $where = '1=1';
            $params = [];
            if ($teacherClass) {
                $where .= ' AND s.class_id = ?';
                $params[] = $teacherClass;
            }
            if ($search !== '') {
                $where .= ' AND (s.student_id LIKE ? OR s.name LIKE ?)';
                $params[] = '%' . $search . '%';
                $params[] = '%' . $search . '%';
            }
            $sqlCount = "SELECT COUNT(*) FROM students s WHERE $where";
            $st = $pdo->prepare($sqlCount);
            $st->execute($params);
            $total = (int) $st->fetchColumn();

            $sql = "SELECT s.*, c.name AS class_name FROM students s JOIN classes c ON c.id = s.class_id WHERE $where ORDER BY s.id DESC LIMIT $limit OFFSET $offset";
            $st = $pdo->prepare($sql);
            $st->execute($params);
            $rows = $st->fetchAll();
            foreach ($rows as &$r) {
                $r['photo_url'] = student_photo_url($r['photo'] ?? null);
            }
            unset($r);
            json_response(['ok' => true, 'data' => $rows, 'total' => $total, 'page' => $page, 'limit' => $limit]);
        }
        if ($action === 'one') {
            $id = (int) ($_GET['id'] ?? 0);
            $st = $pdo->prepare('SELECT s.*, c.name AS class_name FROM students s JOIN classes c ON c.id = s.class_id WHERE s.id = ?');
            $st->execute([$id]);
            $row = $st->fetch();
            if (!$row) {
                json_response(['ok' => false, 'message' => 'Not found'], 404);
            }
            if ($teacherClass && (int) $row['class_id'] !== $teacherClass) {
                json_response(['ok' => false, 'message' => 'Forbidden'], 403);
            }
            $row['photo_url'] = student_photo_url($row['photo'] ?? null);
            json_response(['ok' => true, 'data' => $row]);
        }
        json_response(['ok' => false, 'message' => 'Unknown action'], 400);
    }

    $action = $input['action'] ?? '';
    if ($user['role'] !== 'admin') {
        json_response(['ok' => false, 'message' => 'Only administrators can modify students'], 403);
    }

    if ($action === 'delete') {
        $id = (int) ($input['id'] ?? 0);
        $st = $pdo->prepare('SELECT photo FROM students WHERE id = ?');
        $st->execute([$id]);
        $old = $st->fetch();
        if (!$old) {
            json_response(['ok' => false, 'message' => 'Not found'], 404);
        }
        $pdo->prepare('DELETE FROM students WHERE id = ?')->execute([$id]);
        if (!empty($old['photo'])) {
            $path = ROOT_PATH . '/uploads/students/' . $old['photo'];
            if (is_file($path)) {
                @unlink($path);
            }
        }
        json_response(['ok' => true, 'message' => 'Student deleted']);
    }

    $id = isset($input['id']) ? (int) $input['id'] : 0;
    $studentId = trim((string) ($input['student_id'] ?? ''));
    $name = trim((string) ($input['name'] ?? ''));
    $gender = (string) ($input['gender'] ?? 'other');
    $classId = (int) ($input['class_id'] ?? 0);

    if ($studentId === '' || $name === '' || !in_array($gender, ['male', 'female', 'other'], true) || $classId < 1) {
        json_response(['ok' => false, 'message' => 'Please fill all required fields correctly'], 422);
    }

    $stc = $pdo->prepare('SELECT id FROM classes WHERE id = ?');
    $stc->execute([$classId]);
    if (!$stc->fetch()) {
        json_response(['ok' => false, 'message' => 'Invalid class'], 422);
    }

    $photoName = null;
    if (!empty($_FILES['photo']) && is_uploaded_file($_FILES['photo']['tmp_name'])) {
        $f = $_FILES['photo'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            json_response(['ok' => false, 'message' => 'Photo upload failed'], 422);
        }
        if ($f['size'] > 2 * 1024 * 1024) {
            json_response(['ok' => false, 'message' => 'Photo must be 2MB or smaller'], 422);
        }
        $info = @getimagesize($f['tmp_name']);
        if (!$info || !in_array($info[2] ?? 0, [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
            json_response(['ok' => false, 'message' => 'Photo must be JPG or PNG'], 422);
        }
        $ext = $info[2] === IMAGETYPE_PNG ? 'png' : 'jpg';
        $photoName = 's_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $dest = ROOT_PATH . '/uploads/students/' . $photoName;
        if (!move_uploaded_file($f['tmp_name'], $dest)) {
            json_response(['ok' => false, 'message' => 'Could not save photo'], 500);
        }
    }

    if ($action === 'create') {
        $chk = $pdo->prepare('SELECT id FROM students WHERE student_id = ?');
        $chk->execute([$studentId]);
        if ($chk->fetch()) {
            json_response(['ok' => false, 'message' => 'Student ID already exists'], 422);
        }
        $pdo->prepare('INSERT INTO students (student_id, name, gender, class_id, photo) VALUES (?,?,?,?,?)')
            ->execute([$studentId, $name, $gender, $classId, $photoName]);
        json_response(['ok' => true, 'message' => 'Student created', 'id' => (int) $pdo->lastInsertId()]);
    }

    if ($action === 'update') {
        if ($id < 1) {
            json_response(['ok' => false, 'message' => 'Invalid id'], 422);
        }
        $chk = $pdo->prepare('SELECT id, photo FROM students WHERE id = ?');
        $chk->execute([$id]);
        $existing = $chk->fetch();
        if (!$existing) {
            json_response(['ok' => false, 'message' => 'Not found'], 404);
        }
        $chk2 = $pdo->prepare('SELECT id FROM students WHERE student_id = ? AND id <> ?');
        $chk2->execute([$studentId, $id]);
        if ($chk2->fetch()) {
            json_response(['ok' => false, 'message' => 'Student ID already in use'], 422);
        }
        if ($photoName) {
            if (!empty($existing['photo'])) {
                $oldp = ROOT_PATH . '/uploads/students/' . $existing['photo'];
                if (is_file($oldp)) {
                    @unlink($oldp);
                }
            }
            $pdo->prepare('UPDATE students SET student_id=?, name=?, gender=?, class_id=?, photo=? WHERE id=?')
                ->execute([$studentId, $name, $gender, $classId, $photoName, $id]);
        } else {
            $pdo->prepare('UPDATE students SET student_id=?, name=?, gender=?, class_id=? WHERE id=?')
                ->execute([$studentId, $name, $gender, $classId, $id]);
        }
        json_response(['ok' => true, 'message' => 'Student updated']);
    }

    json_response(['ok' => false, 'message' => 'Unknown action'], 400);
} catch (Throwable $e) {
    json_response(['ok' => false, 'message' => 'Server error'], 500);
}
