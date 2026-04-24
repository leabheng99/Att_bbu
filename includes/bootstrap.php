<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ROOT_PATH', dirname(__DIR__));

if (is_file(ROOT_PATH . '/vendor/autoload.php')) {
    require_once ROOT_PATH . '/vendor/autoload.php';
}

$configDb = require ROOT_PATH . '/config/database.php';
$configApp = require ROOT_PATH . '/config/app.php';

define('BASE_URL', rtrim((string) ($configApp['base_url'] ?? ''), '/'));
define('APP_NAME', (string) ($configApp['app_name'] ?? 'Attendance'));

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
