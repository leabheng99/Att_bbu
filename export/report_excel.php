<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
require_login();

$dateFrom = (string) ($_GET['date_from'] ?? '');
$dateTo = (string) ($_GET['date_to'] ?? '');
$classId = (int) ($_GET['class_id'] ?? 0);

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
    http_response_code(422);
    exit('Invalid dates');
}

$user = current_user();
if ($user['role'] === 'teacher') {
    $teacherClass = teacher_class_id();
    if (!$teacherClass) {
        http_response_code(403);
        exit('No class assigned');
    }
    $classId = $teacherClass;
}

$pdo = db();
$where = 'a.attendance_date BETWEEN ? AND ?';
$params = [$dateFrom, $dateTo];
if ($classId > 0) {
    $where .= ' AND a.class_id = ?';
    $params[] = $classId;
}

$sql = "SELECT a.attendance_date, a.status, s.student_id, s.name AS student_name,
               c.name AS class_name, sub.name AS subject_name
        FROM attendance a
        JOIN students s ON s.id = a.student_id
        JOIN classes c ON c.id = a.class_id
        JOIN subjects sub ON sub.id = a.subject_id
        WHERE $where
        ORDER BY a.attendance_date DESC, c.name, sub.name, s.name";
$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

$filename = 'attendance_report_' . $dateFrom . '_to_' . $dateTo . '.xls';
header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

echo "\xEF\xBB\xBF";
echo '<table border="1">';
echo '<tr><th>Date</th><th>Class</th><th>Subject</th><th>Student ID</th><th>Student Name</th><th>Status</th></tr>';
foreach ($rows as $r) {
    echo '<tr>';
    echo '<td>' . h((string) $r['attendance_date']) . '</td>';
    echo '<td>' . h((string) $r['class_name']) . '</td>';
    echo '<td>' . h((string) $r['subject_name']) . '</td>';
    echo '<td>' . h((string) $r['student_id']) . '</td>';
    echo '<td>' . h((string) $r['student_name']) . '</td>';
    echo '<td>' . h((string) $r['status']) . '</td>';
    echo '</tr>';
}
echo '</table>';
