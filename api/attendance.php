<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
require_login();

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$pdo = db();
$user = current_user();
$teacherClass = $user['role'] === 'teacher' ? teacher_class_id() : null;

function assert_class_access(?int $teacherClass, int $classId): void
{
    if ($teacherClass !== null && $classId !== $teacherClass) {
        json_response(['ok' => false, 'message' => 'You can only access your assigned class'], 403);
    }
}

try {
    if ($method === 'GET') {
        $action = $_GET['action'] ?? '';
        if ($action === 'students') {
            $classId = (int) ($_GET['class_id'] ?? 0);
            if ($classId < 1) {
                json_response(['ok' => false, 'message' => 'class_id required'], 422);
            }
            assert_class_access($teacherClass, $classId);
            $st = $pdo->prepare(
                'SELECT id, student_id, name, gender, photo FROM students WHERE class_id = ? ORDER BY name'
            );
            $st->execute([$classId]);
            $rows = $st->fetchAll();
            foreach ($rows as &$r) {
                $r['photo_url'] = !empty($r['photo'])
                    ? BASE_URL . '/uploads/students/' . $r['photo']
                    : null;
            }
            unset($r);
            json_response(['ok' => true, 'data' => $rows]);
        }
        if ($action === 'existing') {
            $classId = (int) ($_GET['class_id'] ?? 0);
            $subjectId = (int) ($_GET['subject_id'] ?? 0);
            $date = (string) ($_GET['date'] ?? '');
            if ($classId < 1 || $subjectId < 1 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                json_response(['ok' => false, 'message' => 'Invalid parameters'], 422);
            }
            assert_class_access($teacherClass, $classId);
            $st = $pdo->prepare(
                'SELECT student_id, status FROM attendance WHERE class_id = ? AND subject_id = ? AND attendance_date = ?'
            );
            $st->execute([$classId, $subjectId, $date]);
            $map = [];
            foreach ($st->fetchAll() as $r) {
                $map[(int) $r['student_id']] = (string) $r['status'];
            }
            json_response(['ok' => true, 'exists' => $map !== [], 'statuses' => $map]);
        }
        json_response(['ok' => false, 'message' => 'Unknown action'], 400);
    }

    if ($method !== 'POST') {
        json_response(['ok' => false, 'message' => 'Method not allowed'], 405);
    }

    $raw = file_get_contents('php://input') ?: '';
    $input = json_decode($raw, true) ?: [];
    if (!csrf_verify($input['csrf_token'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid security token'], 419);
    }

    $action = $input['action'] ?? 'save';
    $classId = (int) ($input['class_id'] ?? 0);
    $subjectId = (int) ($input['subject_id'] ?? 0);
    $date = (string) ($input['date'] ?? '');
    $rows = $input['rows'] ?? [];

    if ($classId < 1 || $subjectId < 1 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !is_array($rows)) {
        json_response(['ok' => false, 'message' => 'Invalid attendance data'], 422);
    }
    assert_class_access($teacherClass, $classId);

    $chk = $pdo->prepare('SELECT 1 FROM class_subjects WHERE class_id = ? AND subject_id = ?');
    $chk->execute([$classId, $subjectId]);
    if (!$chk->fetch()) {
        json_response(['ok' => false, 'message' => 'Subject is not assigned to this class'], 422);
    }

    $stc = $pdo->prepare('SELECT COUNT(*) FROM attendance WHERE class_id = ? AND subject_id = ? AND attendance_date = ?');
    $stc->execute([$classId, $subjectId, $date]);
    $has = (int) $stc->fetchColumn() > 0;

    if ($action === 'save' && $has) {
        json_response([
            'ok' => false,
            'code' => 'duplicate',
            'message' => 'Attendance for this class, subject and date was already saved. Use Update to overwrite.',
        ], 409);
    }
    if ($action === 'update' && !$has) {
        json_response(['ok' => false, 'message' => 'No existing attendance to update for this selection'], 404);
    }

    $norm = [];
    foreach ($rows as $r) {
        if (!is_array($r)) {
            continue;
        }
        $sid = (int) ($r['student_id'] ?? 0);
        $status = (string) ($r['status'] ?? '');
        if ($sid < 1 || !in_array($status, ['present', 'absent', 'permission', 'late'], true)) {
            json_response(['ok' => false, 'message' => 'Invalid row data'], 422);
        }
        $norm[$sid] = $status;
    }
    if ($norm === []) {
        json_response(['ok' => false, 'message' => 'No students to save'], 422);
    }

    $verify = $pdo->prepare('SELECT COUNT(*) FROM students WHERE id = ? AND class_id = ?');
    foreach (array_keys($norm) as $sid) {
        $verify->execute([$sid, $classId]);
        if ((int) $verify->fetchColumn() < 1) {
            json_response(['ok' => false, 'message' => 'Student does not belong to selected class'], 422);
        }
    }

    $uid = (int) $user['id'];
    $pdo->beginTransaction();
    $pdo->prepare('DELETE FROM attendance WHERE class_id = ? AND subject_id = ? AND attendance_date = ?')
        ->execute([$classId, $subjectId, $date]);
    $ins = $pdo->prepare(
        'INSERT INTO attendance (student_id, class_id, subject_id, attendance_date, status, recorded_by)
         VALUES (?,?,?,?,?,?)'
    );
    foreach ($norm as $sid => $status) {
        $ins->execute([$sid, $classId, $subjectId, $date, $status, $uid]);
    }
    $pdo->commit();
    json_response(['ok' => true, 'message' => $action === 'update' ? 'Attendance updated' : 'Attendance saved']);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_response(['ok' => false, 'message' => 'Server error'], 500);
}
