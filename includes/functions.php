<?php
declare(strict_types=1);

function h(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function json_response(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['_csrf'];
}

function csrf_verify(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['_csrf'])
        && hash_equals((string) $_SESSION['_csrf'], $token);
}

function redirect(string $path): void
{
    if ($path === '' || $path[0] !== '/') {
        $path = '/' . $path;
    }
    header('Location: ' . BASE_URL . $path);
    exit;
}

function asset(string $path): string
{
    $path = ltrim($path, '/');
    return BASE_URL . '/assets/' . $path;
}

function url(string $path): string
{
    $path = '/' . ltrim($path, '/');
    return BASE_URL . $path;
}

function teacher_class_id(): ?int
{
    $u = current_user();
    if (!$u || $u['role'] !== 'teacher') {
        return null;
    }
    $st = db()->prepare('SELECT class_id FROM teachers WHERE user_id = ? LIMIT 1');
    $st->execute([(int) $u['id']]);
    $row = $st->fetch();
    return $row ? (int) $row['class_id'] : null;
}
