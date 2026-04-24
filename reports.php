<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require_login();

$pageTitle = 'Attendance Reports';
$currentMenu = 'reports';
$isTeacher = current_user()['role'] === 'teacher';
require __DIR__ . '/includes/header.php';
?>

<div class="card card-outline card-primary shadow-sm border-0 mb-4 overflow-visible">
    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
        <h3 class="card-title mb-0 small text-uppercase text-muted fw-bold"><i class="fas fa-chart-pie me-2 text-primary"></i>Report Configuration</h3>
        <div class="d-flex gap-2">
            <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill fw-normal">Export Ready</span>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">From Date</label>
                <div class="input-group rounded-3 overflow-hidden border">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-calendar-day text-primary opacity-75"></i></span>
                    <input type="date" class="form-control border-0 shadow-none py-2" id="rep-from" required>
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">To Date</label>
                <div class="input-group rounded-3 overflow-hidden border">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-calendar-check text-primary opacity-75"></i></span>
                    <input type="date" class="form-control border-0 shadow-none py-2" id="rep-to" required>
                </div>
            </div>
            <?php if (!$isTeacher): ?>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Class</label>
                <div class="input-group rounded-3 overflow-hidden border">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-school text-primary"></i></span>
                    <select class="form-select border-0 shadow-none py-2" id="rep-class">
                        <option value="0">All Classes</option>
                    </select>
                </div>
            </div>
            <?php else: ?>
            <input type="hidden" id="rep-class" value="<?= (int) (teacher_class_id() ?? 0) ?>">
            <?php endif; ?>
            <div class="col-md-3">
                <button type="button" class="btn btn-primary w-100 rounded-pill py-2 shadow-sm" id="rep-load">
                    <i class="fas fa-search me-1"></i> Generate Report
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card card-outline card-info shadow-sm border-0 d-none" id="rep-panel">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0"><i class="fas fa-clipboard-list me-2 text-info"></i>Attendance Records</h3>
        <div class="card-tools d-flex gap-2">
            <a class="btn btn-outline-success btn-sm rounded-pill px-3 d-none" id="rep-excel" href="#" target="_blank"><i class="fas fa-file-excel me-1"></i> Excel</a>
            <a class="btn btn-outline-danger btn-sm rounded-pill px-3 d-none" id="rep-pdf" href="#" target="_blank"><i class="fas fa-file-pdf me-1"></i> PDF</a>
            <button type="button" class="btn btn-outline-dark btn-sm rounded-pill px-3 d-none" id="rep-print"><i class="fas fa-print me-1"></i> Print</button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="rep-table">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th class="text-center pe-4">Status</th>
                    </tr>
                </thead>
                <tbody id="rep-tbody"></tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-top py-3 d-flex justify-content-between align-items-center">
        <span class="text-muted small" id="rep-page-info"></span>
        <nav><ul class="pagination pagination-sm mb-0 rounded-pill overflow-hidden" id="rep-pagination"></ul></nav>
    </div>
</div>

<?php
$extraScripts = '<script>window.REPORT_TEACHER = ' . ($isTeacher ? 'true' : 'false') . ';</script>'
    . '<script src="' . h(asset('js/reports.js')) . '"></script>';
require __DIR__ . '/includes/footer.php';

