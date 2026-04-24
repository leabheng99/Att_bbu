<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require_login();

$pageTitle = 'Attendance';
$currentMenu = 'attendance';
require __DIR__ . '/includes/header.php';
?>

<div class="card card-outline card-primary shadow-sm border-0 mb-4 overflow-visible">
    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
        <h3 class="card-title mb-0 small text-uppercase text-muted fw-bold"><i class="fas fa-filter me-2 text-primary"></i>Selection Filters</h3>
        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-normal">Configure Session</span>
    </div>
    <div class="card-body p-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Class</label>
                <div class="input-group rounded-3 overflow-hidden border">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-school text-primary"></i></span>
                    <select class="form-select border-0 shadow-none py-2" id="att-class"></select>
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Subject</label>
                <div class="input-group rounded-3 overflow-hidden border">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-book text-primary text-opacity-75"></i></span>
                    <select class="form-select border-0 shadow-none py-2" id="att-subject" disabled></select>
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Date</label>
                <div class="input-group rounded-3 overflow-hidden border">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-calendar-alt text-primary opacity-75"></i></span>
                    <input type="date" class="form-control border-0 shadow-none py-2" id="att-date" required>
                </div>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-primary w-100 rounded-pill py-2 shadow-sm" id="att-load">
                    <i class="fas fa-search me-1"></i> Load Students
                </button>
            </div>
        </div>
        <div id="att-duplicate-alert" class="alert bg-warning-subtle text-warning-emphasis border-0 mt-3 d-none mb-0 rounded-4" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i> Attendance already exists for this date. Use <strong>Update</strong> to modify.
        </div>
    </div>
</div>

<div class="card card-outline card-success shadow-sm border-0 d-none" id="att-panel">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0"><i class="fas fa-check-double me-2 text-success"></i>Mark Attendance</h3>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-success rounded-pill px-4 shadow-sm border-0 d-none" id="att-save-top"><i class="fas fa-save me-2"></i>Save Attendance</button>
            <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm border-0 d-none" id="att-update-top"><i class="fas fa-sync-alt me-2"></i>Update Attendance</button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 sticky-top-table">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" style="width: 100px;">Photo</th>
                        <th style="width: 150px;">Student ID</th>
                        <th>Student Name</th>
                        <th class="text-center pe-4" style="width: 380px;">Attendance Status</th>
                    </tr>
                </thead>
                <tbody id="att-tbody"></tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-top py-3 text-end">
        <button type="button" class="btn btn-success rounded-pill px-4 py-2 shadow-sm border-0 d-none" id="att-save-bottom"><i class="fas fa-save me-2 text-sm"></i>Save Attendance</button>
        <button type="button" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm border-0 d-none" id="att-update-bottom"><i class="fas fa-sync-alt me-2 text-sm"></i>Update Attendance</button>
    </div>
</div>

<?php
$extraScripts = '<script src="' . h(asset('js/attendance.js')) . '"></script>';
require __DIR__ . '/includes/footer.php';

