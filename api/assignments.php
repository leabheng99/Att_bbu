<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
require_login();

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$pdo = db();
$user = current_user();
$teacherClass = $user['role'] === 'teacher' ? teacher_class_id() : null;

$input = [];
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

try {
    if ($method === 'GET') {
        $action = $_GET['action'] ?? 'list';
        
        if ($action === 'list') {
            $where = '1=1';
            $params = [];
            if ($teacherClass) {
                $where .= ' AND a.class_id = ?';
                $params[] = $teacherClass;
            }
            
            $sql = "SELECT a.*, c.name as class_name, s.name as subject_name 
                    FROM assignments a
                    JOIN classes c ON a.class_id = c.id
                    JOIN subjects s ON a.subject_id = s.id
                    WHERE $where 
                    ORDER BY a.due_date DESC";
            
            $st = $pdo->prepare($sql);
            $st->execute($params);
            $rows = $st->fetchAll();
            
            foreach ($rows as &$r) {
                $r['file_url'] = !empty($r['file']) ? BASE_URL . '/uploads/assignments/' . $r['file'] : null;
            }
            unset($r);
            
            json_response(['ok' => true, 'data' => $rows]);
        }
        
        if ($action === 'options') {
            $classes = [];
            if ($user['role'] === 'admin') {
                $st = $pdo->query('SELECT id, name FROM classes ORDER BY name');
                $classes = $st->fetchAll();
            } else {
                $st = $pdo->prepare('SELECT id, name FROM classes WHERE id = ?');
                $st->execute([$teacherClass]);
                $classes = $st->fetchAll();
            }
            
            json_response(['ok' => true, 'classes' => $classes]);
        }
        
        if ($action === 'subjects') {
            $classId = (int)($_GET['class_id'] ?? 0);
            if ($classId < 1) json_response(['ok' => false, 'message' => 'class_id required'], 422);
            
            if ($teacherClass && $classId !== $teacherClass) {
                json_response(['ok' => false, 'message' => 'Forbidden'], 403);
            }
            
            $st = $pdo->prepare('SELECT s.id, s.name FROM subjects s 
                                JOIN class_subjects cs ON s.id = cs.subject_id 
                                WHERE cs.class_id = ? ORDER BY s.name');
            $st->execute([$classId]);
            json_response(['ok' => true, 'data' => $st->fetchAll()]);
        }
    }

    if ($method === 'POST') {
        $action = $input['action'] ?? 'create';
        $id = (int)($input['id'] ?? 0);
        $title = trim((string)($input['title'] ?? ''));
        $description = trim((string)($input['description'] ?? ''));
        $classId = (int)($input['class_id'] ?? 0);
        $subjectId = (int)($input['subject_id'] ?? 0);
        $dueDate = (string)($input['due_date'] ?? '');

        if ($title === '' || $classId < 1 || $subjectId < 1 || $dueDate === '') {
            json_response(['ok' => false, 'message' => 'Please fill all required fields'], 422);
        }

        if ($teacherClass && $classId !== $teacherClass) {
            json_response(['ok' => false, 'message' => 'You can only create assignments for your class'], 403);
        }

        $fileName = null;
        if (!empty($_FILES['file']) && is_uploaded_file($_FILES['file']['tmp_name'])) {
            $f = $_FILES['file'];
            if ($f['error'] !== UPLOAD_ERR_OK) json_response(['ok' => false, 'message' => 'File upload failed'], 422);
            
            $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
            $fileName = 'assign_' . bin2hex(random_bytes(8)) . '.' . $ext;
            $dest = ROOT_PATH . '/uploads/assignments/' . $fileName;
            
            if (!move_uploaded_file($f['tmp_name'], $dest)) {
                json_response(['ok' => false, 'message' => 'Could not save file'], 500);
            }
        }

        if ($action === 'create') {
            $st = $pdo->prepare('INSERT INTO assignments (title, description, class_id, subject_id, due_date, file) VALUES (?,?,?,?,?,?)');
            $st->execute([$title, $description, $classId, $subjectId, $dueDate, $fileName]);
            json_response(['ok' => true, 'message' => 'Assignment created']);
        }

        if ($action === 'update') {
            if ($id < 1) json_response(['ok' => false, 'message' => 'Invalid ID'], 422);
            
            $chk = $pdo->prepare('SELECT file FROM assignments WHERE id = ?');
            $chk->execute([$id]);
            $existing = $chk->fetch();
            if (!$existing) json_response(['ok' => false, 'message' => 'Not found'], 404);

            if ($fileName) {
                // Delete old file if exists
                if (!empty($existing['file'])) {
                    $oldPath = ROOT_PATH . '/uploads/assignments/' . $existing['file'];
                    if (is_file($oldPath)) @unlink($oldPath);
                }
                $sql = "UPDATE assignments SET title=?, description=?, class_id=?, subject_id=?, due_date=?, file=? WHERE id=?";
                $params = [$title, $description, $classId, $subjectId, $dueDate, $fileName, $id];
            } else {
                $sql = "UPDATE assignments SET title=?, description=?, class_id=?, subject_id=?, due_date=? WHERE id=?";
                $params = [$title, $description, $classId, $subjectId, $dueDate, $id];
            }
            
            $st = $pdo->prepare($sql);
            $st->execute($params);
            json_response(['ok' => true, 'message' => 'Assignment updated']);
        }

        if ($action === 'delete') {
            if ($id < 1) json_response(['ok' => false, 'message' => 'Invalid ID'], 422);
            
            $chk = $pdo->prepare('SELECT file FROM assignments WHERE id = ?');
            $chk->execute([$id]);
            $existing = $chk->fetch();
            if (!$existing) json_response(['ok' => false, 'message' => 'Not found'], 404);

            if (!empty($existing['file'])) {
                $oldPath = ROOT_PATH . '/uploads/assignments/' . $existing['file'];
                if (is_file($oldPath)) @unlink($oldPath);
            }

            $pdo->prepare('DELETE FROM assignments WHERE id = ?')->execute([$id]);
            json_response(['ok' => true, 'message' => 'Assignment deleted']);
        }
    }

    json_response(['ok' => false, 'message' => 'Unknown action'], 400);

} catch (Throwable $e) {
    json_response(['ok' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
}
