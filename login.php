<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

if (current_user()) {
    redirect('/index.php');
}

$bannerPath = ROOT_PATH . '/assets/img/banner_logo.avif';
$bannerUrl = asset('img/banner_logo.avif');
$hasBanner = is_file($bannerPath);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($username === '' || $password === '') {
        $error = 'Please enter username and password.';
    } else {
        $st = db()->prepare('SELECT id, password FROM users WHERE username = ? LIMIT 1');
        $st->execute([$username]);
        $row = $st->fetch();
        if ($row && password_verify($password, (string) $row['password'])) {
            login_user((int) $row['id']);
            if (!empty($_POST['remember_me'])) {
                $lifetime = 86400 * 30;
                $params = session_get_cookie_params();
                setcookie(session_name(), session_id(), [
                    'expires' => time() + $lifetime,
                    'path' => $params['path'],
                    'domain' => $params['domain'] ?: '',
                    'secure' => (bool) $params['secure'],
                    'httponly' => (bool) $params['httponly'],
                    'samesite' => $params['samesite'] ?: 'Lax',
                ]);
            }
            redirect('/index.php');
        }
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | <?= h(APP_NAME) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/latin.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc3/dist/css/adminlte.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= h(asset('css/custom.css')) ?>">
</head>
<body class="login-page login-page-adminlte">
<div class="login-box">
    <div class="card shadow-sm card-outline card-primary">
        <?php if ($hasBanner): ?>
            <div class="card-header text-center border-bottom bg-white py-3 px-3">
                <img src="<?= h($bannerUrl) ?>" alt="<?= h(APP_NAME) ?>" class="login-banner img-fluid">
            </div>
        <?php else: ?>
            <div class="card-header text-center border-bottom bg-white py-4 px-3">
                <div class="login-banner-fallback text-primary">
                    <i class="fas fa-graduation-cap fa-3x mb-2 d-block"></i>
                    <span class="fw-semibold"><?= h(APP_NAME) ?></span>
                </div>
            </div>
        <?php endif; ?>

        <div class="card-body login-card-body px-4 py-4">
            <p class="login-box-msg login-intro-msg text-center mb-4">Sign in to start your session</p>
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger py-2 small" role="alert"><?= h($error) ?></div>
            <?php endif; ?>
            <form method="post" action="" novalidate>
                <div class="input-group mb-3">
                    <input type="text" class="form-control" name="username" id="username" placeholder="Username" required autocomplete="username" value="<?= h((string) ($_POST['username'] ?? '')) ?>">
                    <span class="input-group-text"><i class="fas fa-user text-secondary"></i></span>
                </div>
                <div class="input-group mb-3">
                    <input type="password" class="form-control" name="password" id="password" placeholder="Password" required autocomplete="current-password">
                    <span class="input-group-text"><i class="fas fa-lock text-secondary"></i></span>
                </div>
                <div class="row align-items-center mb-3">
                    <div class="col-7">
                        <div class="form-check login-remember-wrap">
                            <input class="form-check-input login-remember-input" type="checkbox" name="remember_me" id="remember_me" value="1" <?= !empty($_POST['remember_me']) ? 'checked' : '' ?>>
                            <label class="form-check-label login-remember-label" for="remember_me">Remember Me</label>
                        </div>
                    </div>
                    <div class="col-5 text-end">
                        <button type="submit" class="btn btn-primary px-4">Sign In</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-footer text-center text-dark border-top bg-white py-3">
            Copyright &copy; 2026 Student Attendance.BBU All rights reserved.
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>

