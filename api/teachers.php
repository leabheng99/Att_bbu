<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
require_admin_json();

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

try {
    if ($method === 'GET') {
        $sql = 'SELECT t.id, t.name, t.class_id, c.name AS class_name, u.username
                FROM teachers t
                JOIN classes c ON c.id = t.class_id
                JOIN users u ON u.id = t.user_id
                ORDER BY t.name';
        json_response(['ok' => true, 'data' => $pdo->query($sql)->fetchAll()]);
    }

    $action = $input['action'] ?? '';
    if ($action === 'create') {
        $username = trim((string) ($input['username'] ?? ''));
        $password = (string) ($input['password'] ?? '');
        $name = trim((string) ($input['name'] ?? ''));
        $classId = (int) ($input['class_id'] ?? 0);
        if ($username === '' || strlen($password) < 6 || $name === '' || $classId < 1) {
            json_response(['ok' => false, 'message' => 'Username, password (6+ chars), name and class are required'], 422);
        }
        $chk = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $chk->execute([$username]);
        if ($chk->fetch()) {
            json_response(['ok' => false, 'message' => 'Username already taken'], 422);
        }
        $chk2 = $pdo->prepare('SELECT id FROM classes WHERE id = ?');
        $chk2->execute([$classId]);
        if (!$chk2->fetch()) {
            json_response(['ok' => false, 'message' => 'Invalid class'], 422);
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare('INSERT INTO users (username, password, role) VALUES (?,?,?)')
            ->execute([$username, $hash, 'teacher']);
        $uid = (int) $pdo->lastInsertId();
        $pdo->prepare('INSERT INTO teachers (user_id, name, class_id) VALUES (?,?,?)')
            ->execute([$uid, $name, $classId]);
        $tid = (int) $pdo->lastInsertId();
        json_response(['ok' => true, 'message' => 'Teacher created', 'id' => $tid]);
    }

    if ($action === 'update') {
        $id = (int) ($input['id'] ?? 0);
        $name = trim((string) ($input['name'] ?? ''));
        $classId = (int) ($input['class_id'] ?? 0);
        $username = trim((string) ($input['username'] ?? ''));
        $password = (string) ($input['password'] ?? '');
        if ($id < 1 || $name === '' || $classId < 1 || $username === '') {
            json_response(['ok' => false, 'message' => 'Invalid data'], 422);
        }
        $st = $pdo->prepare('SELECT user_id FROM teachers WHERE id = ?');
        $st->execute([$id]);
        $row = $st->fetch();
        if (!$row) {
            json_response(['ok' => false, 'message' => 'Not found'], 404);
        }
        $userId = (int) $row['user_id'];
        $chk = $pdo->prepare('SELECT id FROM users WHERE username = ? AND id <> ?');
        $chk->execute([$username, $userId]);
        if ($chk->fetch()) {
            json_response(['ok' => false, 'message' => 'Username already taken'], 422);
        }
        if ($password !== '') {
            if (strlen($password) < 6) {
                json_response(['ok' => false, 'message' => 'Password must be at least 6 characters'], 422);
            }
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE users SET username = ?, password = ? WHERE id = ?')->execute([$username, $hash, $userId]);
        } else {
            $pdo->prepare('UPDATE users SET username = ? WHERE id = ?')->execute([$username, $userId]);
        }
        $pdo->prepare('UPDATE teachers SET name = ?, class_id = ? WHERE id = ?')->execute([$name, $classId, $id]);
        json_response(['ok' => true, 'message' => 'Teacher updated']);
    }

    if ($action === 'delete') {
        $id = (int) ($input['id'] ?? 0);
        if ($id < 1) {
            json_response(['ok' => false, 'message' => 'Invalid id'], 422);
        }
        $st = $pdo->prepare('SELECT user_id FROM teachers WHERE id = ?');
        $st->execute([$id]);
        $row = $st->fetch();
        if (!$row) {
            json_response(['ok' => false, 'message' => 'Not found'], 404);
        }
        $userId = (int) $row['user_id'];
        $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$userId]);
        json_response(['ok' => true, 'message' => 'Teacher deleted']);
    }

    json_response(['ok' => false, 'message' => 'Unknown action'], 400);
} catch (PDOException $e) {
    if ((int) $e->errorInfo[1] === 1451) {
        json_response(['ok' => false, 'message' => 'Cannot complete operation due to linked records'], 422);
    }
    json_response(['ok' => false, 'message' => 'Database error'], 500);
}
