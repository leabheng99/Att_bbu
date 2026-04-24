<?php
declare(strict_types=1);
if (!isset($pageTitle)) {
    $pageTitle = 'Page';
}
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> | <?= h(APP_NAME) ?></title>
    
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <!-- AdminLTE 3.2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= h(asset('css/custom.css')) ?>">
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-footer-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light sticky-top">
        <!-- Left navbar links -->
        <ul class="navbar-nav align-items-center">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars-staggered"></i></a>
            </li>
            <li class="nav-item ps-2">
                <div class="d-flex flex-column">
                    <span class="fw-bold text-dark lh-1" style="font-size: 1.1rem;"><?= h(APP_NAME) ?></span>
                    <small class="text-muted small">Attendance Management</small>
                </div>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item dropdown px-2">
                <a class="nav-link position-relative" data-bs-toggle="dropdown" href="#">
                    <i class="far fa-bell text-lg"></i>
                    <span class="position-absolute top-0 start-100 translate-middle-x badge rounded-pill bg-danger" style="margin-top: 5px;">3</span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end shadow-lg border-0 rounded-4 mt-2">
                    <span class="dropdown-header fw-bold">Recent Notifications</span>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item py-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-info-subtle text-info rounded-circle p-2 me-3">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="flex-grow-1">
                                <p class="mb-0 text-sm fw-semibold">4 new attendance logs</p>
                                <small class="text-muted">3 mins ago</small>
                            </div>
                        </div>
                    </a>
                </div>
            </li>
            
            <li class="nav-item dropdown">
                <a href="#" class="nav-link d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:32px; height:32px; font-size: 0.8rem;">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="d-none d-md-inline fw-semibold"><?= h($user['username'] ?? 'User') ?></span>
                    <i class="fas fa-chevron-down small opacity-50"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-2 py-2" style="min-width: 200px;">
                    <li class="px-3 py-2 text-center">
                        <p class="mb-0 fw-bold"><?= h($user['username'] ?? '') ?></p>
                        <span class="badge bg-primary-subtle text-primary px-2 py-1 rounded-pill small">
                            <?= h(strtoupper((string) ($user['role'] ?? ''))) ?>
                        </span>
                    </li>
                    <li class="px-2">
                        <a href="<?= h(url('/profile.php')) ?>" class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2 mb-1">
                            <i class="fas fa-user-circle opacity-50"></i> My Profile
                        </a>
                        <a href="<?= h(url('/logout.php')) ?>" class="dropdown-item rounded-3 text-danger d-flex align-items-center gap-2 py-2">
                            <i class="fas fa-sign-out-alt"></i> Sign out
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <?php require __DIR__ . '/sidebar.php'; ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header pt-2 pb-3">
            <div class="container-fluid">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <h1 class="mb-1"><?= h($pageTitle) ?></h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="<?= h(url('/index.php')) ?>" class="text-primary text-decoration-none">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?= h($pageTitle) ?></li>
                            </ol>
                        </nav>
                    </div>
                    <div id="page-header-actions">
                        <!-- Custom page actions injected here -->
                    </div>
                </div>
            </div>
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">

