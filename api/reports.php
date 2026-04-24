<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
require_login();

header('Content-Type: application/json; charset=utf-8');

$dateFrom = (string) ($_GET['date_from'] ?? '');
$dateTo = (string) ($_GET['date_to'] ?? '');
$classId = (int) ($_GET['class_id'] ?? 0);
$page = max(1, (int) ($_GET['page'] ?? 1));
$limit = min(100, max(10, (int) ($_GET['limit'] ?? 25)));
$offset = ($page - 1) * $limit;

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
    json_response(['ok' => false, 'message' => 'Invalid date range'], 422);
}

$user = current_user();
if ($user['role'] === 'teacher') {
    $teacherClass = teacher_class_id();
    if (!$teacherClass) {
        json_response(['ok' => true, 'data' => [], 'total' => 0, 'page' => $page, 'limit' => $limit]);
    }
    $classId = $teacherClass;
} else {
    $teacherClass = null;
}

$pdo = db();

$where = 'a.attendance_date BETWEEN ? AND ?';
$params = [$dateFrom, $dateTo];
if ($classId > 0) {
    $where .= ' AND a.class_id = ?';
    $params[] = $classId;
}

try {
    $sqlCount = "SELECT COUNT(*) FROM attendance a WHERE $where";
    $st = $pdo->prepare($sqlCount);
    $st->execute($params);
    $total = (int) $st->fetchColumn();

    $sql = "SELECT a.attendance_date, a.status, s.student_id, s.name AS student_name,
                   c.name AS class_name, sub.name AS subject_name
            FROM attendance a
            JOIN students s ON s.id = a.student_id
            JOIN classes c ON c.id = a.class_id
            JOIN subjects sub ON sub.id = a.subject_id
            WHERE $where
            ORDER BY a.attendance_date DESC, c.name, sub.name, s.name
            LIMIT $limit OFFSET $offset";
    $st = $pdo->prepare($sql);
    $st->execute($params);
    $rows = $st->fetchAll();

    json_response(['ok' => true, 'data' => $rows, 'total' => $total, 'page' => $page, 'limit' => $limit]);
} catch (Throwable $e) {
    json_response(['ok' => false, 'message' => 'Server error'], 500);
}
