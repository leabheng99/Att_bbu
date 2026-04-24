<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
require_admin_json();

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'GET' && $method !== 'POST') {
    json_response(['ok' => false, 'message' => 'Method not allowed'], 405);
}

$pdo = db();

if ($method === 'GET') {
    $classId = (int) ($_GET['class_id'] ?? 0);
    if ($classId < 1) {
        json_response(['ok' => false, 'message' => 'class_id required'], 422);
    }
    $st = $pdo->prepare(
        'SELECT s.id, s.name, IF(cs.id IS NULL, 0, 1) AS assigned
         FROM subjects s
         LEFT JOIN class_subjects cs ON cs.subject_id = s.id AND cs.class_id = ?
         ORDER BY s.name'
    );
    $st->execute([$classId]);
    json_response(['ok' => true, 'data' => $st->fetchAll()]);
}

$raw = file_get_contents('php://input') ?: '';
$input = json_decode($raw, true) ?: [];
if (!csrf_verify($input['csrf_token'] ?? null)) {
    json_response(['ok' => false, 'message' => 'Invalid security token'], 419);
}

$classId = (int) ($input['class_id'] ?? 0);
$subjectIds = $input['subject_ids'] ?? [];
if ($classId < 1 || !is_array($subjectIds)) {
    json_response(['ok' => false, 'message' => 'Invalid data'], 422);
}

$ids = array_values(array_unique(array_map('intval', $subjectIds)));
$ids = array_filter($ids, static fn ($v) => $v > 0);

try {
    $pdo->beginTransaction();
    $pdo->prepare('DELETE FROM class_subjects WHERE class_id = ?')->execute([$classId]);
    $ins = $pdo->prepare('INSERT INTO class_subjects (class_id, subject_id) VALUES (?,?)');
    foreach ($ids as $sid) {
        $ins->execute([$classId, $sid]);
    }
    $pdo->commit();
    json_response(['ok' => true, 'message' => 'Assignments saved']);
} catch (Throwable $e) {
    $pdo->rollBack();
    json_response(['ok' => false, 'message' => 'Could not save assignments'], 500);
}
