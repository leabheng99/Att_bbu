<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require_login();

$pageTitle = 'Dashboard';
$currentMenu = 'dashboard';
require __DIR__ . '/includes/header.php';
?>

<!-- Small boxes (Stat box) -->
<div class="row">
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-primary shadow-sm">
            <div class="inner">
                <h3 id="stat-students">—</h3>
                <p>Total Students</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <a href="<?= h(url('/students.php')) ?>" class="small-box-footer text-decoration-none">
                More info <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-warning shadow-sm">
            <div class="inner">
                <h3 id="stat-classes">—</h3>
                <p>Total Classes</p>
            </div>
            <div class="icon">
                <i class="fas fa-school"></i>
            </div>
            <a href="<?= h(url('/classes.php')) ?>" class="small-box-footer text-decoration-none">
                More info <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-success shadow-sm">
            <div class="inner">
                <h3 id="stat-present">—</h3>
                <p>Today Present</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-check"></i>
            </div>
            <a href="<?= h(url('/attendance.php')) ?>" class="small-box-footer text-decoration-none">
                More info <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-danger shadow-sm">
            <div class="inner">
                <h3 id="stat-absent">—</h3>
                <p>Today Absent</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-times"></i>
            </div>
            <a href="<?= h(url('/attendance.php')) ?>" class="small-box-footer text-decoration-none">
                More info <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>
    <!-- ./col -->
</div>
<!-- /.row -->

<div class="row mt-5 pt-2">
    <div class="col-12 d-flex flex-column align-items-center justify-content-center text-center pb-5">
        <img src="<?= h(asset('img/Logo.png')) ?>" alt="Build Bright University Logo" class="img-fluid mb-3" style="max-width: 160px; opacity: 0.9; filter: drop-shadow(0 8px 12px rgba(0,0,0,0.1)); transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
        <h4 class="fw-bold text-secondary opacity-75 mb-1" style="letter-spacing: 0.5px;">Build Bright University</h4>
        <p class="text-muted opacity-50 small mb-0">Student Attendance Management System</p>
    </div>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>

