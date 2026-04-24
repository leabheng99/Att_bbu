<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
require_login();

header('Content-Type: application/json; charset=utf-8');

$pdo = db();
$user = current_user();
$classFilter = null;
if ($user['role'] === 'teacher') {
    $classFilter = teacher_class_id();
}

try {
    if ($classFilter) {
        $st = $pdo->query('SELECT COUNT(*) c FROM students WHERE class_id = ' . (int) $classFilter);
        $students = (int) $st->fetchColumn();
        $classes = 1;
    } else {
        $students = (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
        $classes = (int) $pdo->query('SELECT COUNT(*) FROM classes')->fetchColumn();
    }

    $today = (new DateTimeImmutable('today'))->format('Y-m-d');

    $sqlToday = 'SELECT status, COUNT(*) n FROM attendance WHERE attendance_date = ?';
    $params = [$today];
    if ($classFilter) {
        $sqlToday .= ' AND class_id = ?';
        $params[] = $classFilter;
    }
    $sqlToday .= ' GROUP BY status';
    $st = $pdo->prepare($sqlToday);
    $st->execute($params);
    $break = ['present' => 0, 'absent' => 0, 'late' => 0];
    foreach ($st->fetchAll() as $r) {
        $break[(string) $r['status']] = (int) $r['n'];
    }

    $todayPresent = $break['present'] + $break['late'];
    $todayAbsent = $break['absent'];

    $labels = [];
    $presentS = [];
    $absentS = [];
    for ($i = 6; $i >= 0; $i--) {
        $d = (new DateTimeImmutable('today'))->modify("-{$i} days")->format('Y-m-d');
        $labels[] = (new DateTimeImmutable($d))->format('M j');
        $q = 'SELECT status, COUNT(*) n FROM attendance WHERE attendance_date = ?';
        $par = [$d];
        if ($classFilter) {
            $q .= ' AND class_id = ?';
            $par[] = $classFilter;
        }
        $q .= ' GROUP BY status';
        $st2 = $pdo->prepare($q);
        $st2->execute($par);
        $p = 0;
        $a = 0;
        foreach ($st2->fetchAll() as $row) {
            if ($row['status'] === 'absent') {
                $a = (int) $row['n'];
            } else {
                $p += (int) $row['n'];
            }
        }
        $presentS[] = $p;
        $absentS[] = $a;
    }

    echo json_encode([
        'ok' => true,
        'stats' => [
            'students' => $students,
            'classes' => $classes,
            'today_present' => $todayPresent,
            'today_absent' => $todayAbsent,
        ],
        'today_breakdown' => $break,
        'week_series' => [
            'labels' => $labels,
            'present' => $presentS,
            'absent' => $absentS,
        ],
    ], JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Server error'], JSON_THROW_ON_ERROR);
}
