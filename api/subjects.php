<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
require_login();

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$input = [];
if ($method === 'POST') {
    $raw = file_get_contents('php://input') ?: '';
    $input = json_decode($raw, true) ?: [];
    if (!csrf_verify($input['csrf_token'] ?? null)) {
        json_response(['ok' => false, 'message' => 'Invalid security token'], 419);
    }
}

$pdo = db();
$user = current_user();

try {
    if ($method === 'GET') {
        $classId = (int) ($_GET['class_id'] ?? 0);
        if ($classId > 0) {
            $st = $pdo->prepare(
                'SELECT s.id, s.name FROM subjects s
                 INNER JOIN class_subjects cs ON cs.subject_id = s.id
                 WHERE cs.class_id = ? ORDER BY s.name'
            );
            $st->execute([$classId]);
            json_response(['ok' => true, 'data' => $st->fetchAll()]);
        }
        $rows = $pdo->query('SELECT id, name FROM subjects ORDER BY name')->fetchAll();
        json_response(['ok' => true, 'data' => $rows]);
    }

    if ($user['role'] !== 'admin') {
        json_response(['ok' => false, 'message' => 'Forbidden'], 403);
    }

    $action = $input['action'] ?? '';
    if ($action === 'create') {
        $name = trim((string) ($input['name'] ?? ''));
        if ($name === '') {
            json_response(['ok' => false, 'message' => 'Name is required'], 422);
        }
        $pdo->prepare('INSERT INTO subjects (name) VALUES (?)')->execute([$name]);
        json_response(['ok' => true, 'message' => 'Subject created', 'id' => (int) $pdo->lastInsertId()]);
    }
    if ($action === 'update') {
        $id = (int) ($input['id'] ?? 0);
        $name = trim((string) ($input['name'] ?? ''));
        if ($id < 1 || $name === '') {
            json_response(['ok' => false, 'message' => 'Invalid data'], 422);
        }
        $pdo->prepare('UPDATE subjects SET name = ? WHERE id = ?')->execute([$name, $id]);
        json_response(['ok' => true, 'message' => 'Subject updated']);
    }
    if ($action === 'delete') {
        $id = (int) ($input['id'] ?? 0);
        if ($id < 1) {
            json_response(['ok' => false, 'message' => 'Invalid id'], 422);
        }
        $pdo->prepare('DELETE FROM subjects WHERE id = ?')->execute([$id]);
        json_response(['ok' => true, 'message' => 'Subject deleted']);
    }
    json_response(['ok' => false, 'message' => 'Unknown action'], 400);
} catch (PDOException $e) {
    if ((int) $e->errorInfo[1] === 1451) {
        json_response(['ok' => false, 'message' => 'Cannot delete: subject is in use'], 422);
    }
    if ((int) $e->errorInfo[1] === 1062) {
        json_response(['ok' => false, 'message' => 'Subject name already exists'], 422);
    }
    json_response(['ok' => false, 'message' => 'Database error'], 500);
}
