<?php
declare(strict_types=1);
$u = current_user();
$role = $u['role'] ?? '';
$cur = $GLOBALS['currentMenu'] ?? '';
$isAdmin = $role === 'admin';

function menu_active(string $key, string $cur): string
{
    return $cur === $key ? 'active' : '';
}
?>
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= h(url('/index.php')) ?>" class="brand-link text-decoration-none d-flex align-items-center border-bottom-0 py-4" style="padding-left: 1.25rem;">
        <img src="<?= h(asset('img/Logo.png')) ?>" alt="BBU Logo" style="width: 40px; height: auto; object-fit: contain; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3));">
        <span class="brand-text text-white ms-3" style="font-size: 1.1rem; font-weight: 300; letter-spacing: 0.5px; line-height: 1.2; white-space: normal;">Build Bright<br>University</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar px-0">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-1 pb-3 mb-0 d-flex align-items-center px-2">
            <div class="image">
                <div class="rounded-circle d-flex align-items-center justify-content-center border-0 shadow-sm" style="width: 40px; height: 40px; background-color: #64748b; margin: 0 auto;">
                    <i class="fas fa-user text-white fs-6"></i>
                </div>
            </div>
            <div class="info ms-2 p-0">
                <a href="#" class="d-block text-white fw-bold mb-1 lh-1" style="font-size: 0.95rem;"><?= h($u['username'] ?? 'User') ?></a>
                <span class="badge bg-primary text-white rounded-pill px-3 py-1 fw-bold shadow-sm" style="font-size: 0.7rem;">
                    <?= h(ucwords((string) $role)) ?>
                </span>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-0">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="<?= h(url('/index.php')) ?>" class="nav-link <?= menu_active('dashboard', $cur) ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header text-uppercase small opacity-50 px-3 mt-1 mb-0">Data Management</li>
                
                <li class="nav-item">
                    <a href="<?= h(url('/students.php')) ?>" class="nav-link <?= menu_active('students', $cur) ?>">
                        <i class="nav-icon fas fa-user-graduate"></i>
                        <p>Students</p>
                    </a>
                </li>

                <?php if ($isAdmin): ?>
                    <li class="nav-item">
                        <a href="<?= h(url('/teachers.php')) ?>" class="nav-link <?= menu_active('teachers', $cur) ?>">
                            <i class="nav-icon fas fa-chalkboard-teacher"></i>
                            <p>Teachers</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= h(url('/classes.php')) ?>" class="nav-link <?= menu_active('classes', $cur) ?>">
                            <i class="nav-icon fas fa-school"></i>
                            <p>Classes</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= h(url('/subjects.php')) ?>" class="nav-link <?= menu_active('subjects', $cur) ?>">
                            <i class="nav-icon fas fa-book"></i>
                            <p>Subjects</p>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-header text-uppercase small opacity-50 px-3 mt-1 mb-0">Operations</li>
                
                <li class="nav-item">
                    <a href="<?= h(url('/attendance.php')) ?>" class="nav-link <?= menu_active('attendance', $cur) ?>">
                        <i class="nav-icon fas fa-clipboard-check"></i>
                        <p>Attendance</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="<?= h(url('/assignments.php')) ?>" class="nav-link <?= menu_active('assignments', $cur) ?>">
                        <i class="nav-icon fas fa-tasks"></i>
                        <p>Assignments</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="<?= h(url('/reports.php')) ?>" class="nav-link <?= menu_active('reports', $cur) ?>">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>Reports</p>
                    </a>
                </li>

                <li class="nav-item border-top border-secondary border-opacity-25 mt-2 pt-2">
                    <a href="<?= h(url('/profile.php')) ?>" class="nav-link <?= menu_active('profile', $cur) ?>">
                        <i class="nav-icon fas fa-user-gear"></i>
                        <p>My Profile</p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

