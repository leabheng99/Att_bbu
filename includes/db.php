<?php
declare(strict_types=1);

function db_config(): array
{
    static $cfg;
    if ($cfg === null) {
        $cfg = require ROOT_PATH . '/config/database.php';
    }
    return $cfg;
}

function db(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $c = db_config();
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $c['host'],
        (int) $c['port'],
        $c['dbname'],
        $c['charset'] ?? 'utf8mb4'
    );
    $pdo = new PDO($dsn, (string) $c['username'], (string) $c['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}
