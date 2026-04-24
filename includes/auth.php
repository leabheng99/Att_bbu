<?php
declare(strict_types=1);

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    static $cache;
    $id = (int) $_SESSION['user_id'];
    if ($cache !== null && (int) ($cache['id'] ?? 0) === $id) {
        return $cache;
    }
    $st = db()->prepare('SELECT id, username, role FROM users WHERE id = ? LIMIT 1');
    $st->execute([$id]);
    $cache = $st->fetch() ?: null;
    return $cache;
}

function require_login(): void
{
    if (!current_user()) {
        redirect('/login.php');
    }
}

function require_admin(): void
{
    require_login();
    if (current_user()['role'] !== 'admin') {
        http_response_code(403);
        exit('Forbidden');
    }
}

function require_admin_json(): void
{
    require_login();
    if (current_user()['role'] !== 'admin') {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(403);
        echo json_encode(['ok' => false, 'message' => 'Forbidden']);
        exit;
    }
}

function login_user(int $userId): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], (bool) $p['secure'], (bool) $p['httponly']);
    }
    session_destroy();
}
