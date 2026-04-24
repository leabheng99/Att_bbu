<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
require_login();

if (!class_exists(\Dompdf\Dompdf::class)) {
    http_response_code(500);
    exit('PDF library not installed. Run: php composer.phar install');
}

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

ob_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h1 { font-size: 16px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 4px 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1>Attendance Report</h1>
    <p>From <?= h($dateFrom) ?> to <?= h($dateTo) ?><?= $classId ? '' : ' — All classes' ?></p>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Class</th>
                <th>Subject</th>
                <th>Student ID</th>
                <th>Name</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= h((string) $r['attendance_date']) ?></td>
                <td><?= h((string) $r['class_name']) ?></td>
                <td><?= h((string) $r['subject_name']) ?></td>
                <td><?= h((string) $r['student_id']) ?></td>
                <td><?= h((string) $r['student_name']) ?></td>
                <td><?= h((string) $r['status']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
<?php
$html = (string) ob_get_clean();

$options = new \Dompdf\Options();
$options->setIsRemoteEnabled(false);
$options->setDefaultFont('DejaVu Sans');
$dompdf = new \Dompdf\Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream('attendance_report.pdf', ['Attachment' => true]);
