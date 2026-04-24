<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require_login();

$user = current_user();
$userId = (int)$user['id'];
$message = '';
$messageType = '';

// Fetch teacher name if applicable
$fullName = $user['username'];
if ($user['role'] === 'teacher') {
    $st = db()->prepare('SELECT name FROM teachers WHERE user_id = ? LIMIT 1');
    $st->execute([$userId]);
    $t = $st->fetch();
    if ($t) $fullName = $t['name'];
}

// Handle Password Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_password') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $message = 'Security token invalid.';
        $messageType = 'danger';
    } else {
        $currentPass = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        // Verify current password
        $st = db()->prepare('SELECT password FROM users WHERE id = ? LIMIT 1');
        $st->execute([$userId]);
        $row = $st->fetch();

        if (!$row || !password_verify($currentPass, (string)$row['password'])) {
            $message = 'Current password is incorrect.';
            $messageType = 'danger';
        } elseif (empty($newPass) || strlen($newPass) < 6) {
            $message = 'New password must be at least 6 characters.';
            $messageType = 'danger';
        } elseif ($newPass !== $confirmPass) {
            $message = 'New passwords do not match.';
            $messageType = 'danger';
        } else {
            // Update password
            $hashed = password_hash($newPass, PASSWORD_DEFAULT);
            $st = db()->prepare('UPDATE users SET password = ? WHERE id = ?');
            if ($st->execute([$hashed, $userId])) {
                $message = 'Password updated successfully.';
                $messageType = 'success';
            } else {
                $message = 'Error updating password.';
                $messageType = 'danger';
            }
        }
    }
}

$pageTitle = 'My Profile';
$currentMenu = 'profile';
require __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-lg-4">
        <!-- Profile Info Card -->
        <div class="card card-outline card-primary shadow-sm border-0 mb-4 h-100">
            <div class="card-body box-profile py-5">
                <div class="text-center mb-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm" style="width:110px; height:110px; font-size: 3.5rem;">
                        <i class="fas fa-user-circle"></i>
                    </div>
                </div>
                <h3 class="profile-username text-center fw-bold mb-1"><?= h($fullName) ?></h3>
                <p class="text-muted text-center mb-4 small text-uppercase letter-spacing-1">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-normal">
                        <i class="fas fa-shield-alt me-1"></i> <?= h($user['role']) ?>
                    </span>
                </p>

                <div class="mt-4">
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <span class="text-muted small fw-bold"><i class="fas fa-id-badge me-2 text-primary opacity-50"></i> USERNAME</span>
                        <span class="fw-semibold"><?= h($user['username']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <span class="text-muted small fw-bold"><i class="fas fa-user-tag me-2 text-primary opacity-50"></i> ROLE</span>
                        <span class="text-capitalize badge bg-light text-dark fw-bold"><?= h($user['role']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small fw-bold"><i class="fas fa-calendar-alt me-2 text-primary opacity-50"></i> STATUS</span>
                        <span class="text-success fw-semibold small"><i class="fas fa-circle me-1 small"></i> Active Account</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Main Card with Tabs -->
        <div class="card card-outline card-primary shadow-sm border-0 h-100">
            <div class="card-header p-2 bg-white border-bottom">
                <ul class="nav nav-pills nav-fill rounded-pill bg-light p-1">
                    <li class="nav-item">
                        <a class="nav-link py-2 rounded-pill d-flex align-items-center justify-content-center gap-2" href="#overview" data-bs-toggle="tab">
                            <i class="fas fa-info-circle"></i> Overview
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active py-2 rounded-pill d-flex align-items-center justify-content-center gap-2" href="#security" data-bs-toggle="tab">
                            <i class="fas fa-lock"></i> Change Password
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body p-4">
                <div class="tab-content pt-2">
                    <!-- Overview Tab -->
                    <div class="tab-pane fade" id="overview">
                        <h5 class="fw-bold mb-4 text-dark border-start border-4 border-primary ps-3">Account Overview</h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="text-muted small text-uppercase fw-bold d-block mb-1">Username</label>
                                <p class="form-control-plaintext bg-light px-3 rounded-3 fw-bold border border-light"><?= h($user['username']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small text-uppercase fw-bold d-block mb-1">User Role</label>
                                <p class="form-control-plaintext bg-light px-3 rounded-3 fw-bold border border-light"><?= h(ucwords((string)$user['role'])) ?></p>
                            </div>
                            <div class="col-12">
                                <label class="text-muted small text-uppercase fw-bold d-block mb-1">Display Name</label>
                                <p class="form-control-plaintext bg-light px-3 rounded-3 fw-bold border border-light"><?= h($fullName) ?></p>
                            </div>
                        </div>
                        <div class="alert bg-info bg-opacity-10 border-0 rounded-4 p-4 mt-4">
                            <div class="d-flex">
                                <i class="fas fa-bell text-info fs-4 me-3"></i>
                                <div>
                                    <h6 class="fw-bold text-info mb-1">System Account</h6>
                                    <p class="mb-0 text-dark opacity-75 small text-balance">This account is managed by the University Attendance System. Contact the administrator to change restricted information.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Security/Change Password Tab -->
                    <div class="tab-pane fade show active" id="security">
                        <h5 class="fw-bold mb-4 text-dark border-start border-4 border-primary ps-3">Update Security Credentials</h5>
                        
                        <?php if ($message): ?>
                            <div class="alert alert-<?= $messageType ?> alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
                                <?= h($message) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <form action="profile.php" method="POST" class="row g-3">
                            <input type="hidden" name="csrf_token" value="<?= h(generate_csrf()) ?>">
                            <input type="hidden" name="action" value="update_password">

                            <div class="col-12">
                                <div class="p-3 bg-light rounded-4 mb-2 border border-light transition-all focus-within-shadow">
                                    <label class="form-label text-muted small text-uppercase fw-bold"><i class="fas fa-key me-1"></i> Current Password</label>
                                    <input type="password" name="current_password" class="form-control border-0 bg-transparent ps-0 fs-5" placeholder="Confirm your identity" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded-4 mb-2 border border-light transition-all focus-within-shadow">
                                    <label class="form-label text-muted small text-uppercase fw-bold"><i class="fas fa-plus-circle me-1 text-success"></i> New Password</label>
                                    <input type="password" name="new_password" class="form-control border-0 bg-transparent ps-0 fs-5" placeholder="Minimum 6 chars" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded-4 mb-2 border border-light transition-all focus-within-shadow">
                                    <label class="form-label text-muted small text-uppercase fw-bold"><i class="fas fa-check-double me-1 text-info"></i> Confirm Password</label>
                                    <input type="password" name="confirm_password" class="form-control border-0 bg-transparent ps-0 fs-5" placeholder="Repeat new password" required>
                                </div>
                            </div>

                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 shadow-sm fw-bold">
                                    <i class="fas fa-shield-alt me-2"></i> Confirm Changes
                                </button>
                            </div>
                        </form>

                        <div class="mt-4 p-3 bg-warning bg-opacity-10 rounded-4 border-0">
                            <p class="mb-0 text-dark small"><i class="fas fa-lightbulb text-warning me-2"></i> <strong>Note:</strong> After changing your password, you will remain logged in, but you should use the new password for future sessions.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require __DIR__ . '/includes/footer.php';
