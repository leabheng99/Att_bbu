<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require_login();
if (current_user()['role'] !== 'admin') {
    redirect('/index.php');
}

$pageTitle = 'Classes';
$currentMenu = 'classes';
require __DIR__ . '/includes/header.php';
?>

<div class="card card-outline card-primary shadow-sm border-0">
    <div class="card-header bg-white py-3 border-bottom">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 w-100">
            <h3 class="card-title mb-0"><i class="fas fa-school me-1 text-primary"></i>Class Management</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-primary d-flex align-items-center gap-2 rounded-pill px-4 shadow-sm" id="class-add-btn">
                    <i class="fas fa-plus"></i> Add Class
                </button>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Class Name</th>
                        <th class="text-center pe-4" style="width: 25% !important;">Actions</th>
                    </tr>
                </thead>
                <tbody id="class-tbody">
                    <tr><td colspan="2" class="text-center text-muted py-5"><i class="fas fa-spinner fa-spin me-2"></i>Loading classes…</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="classModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="class-form" novalidate>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="classModalTitle"><i class="fas fa-plus-circle me-2"></i>Add Class</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="class-id">
                    <div class="mb-3">
                        <label class="form-label">Class Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-chalkboard"></i></span>
                            <input type="text" class="form-control" id="class-name" required maxlength="120" placeholder="Enter Class Name">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i> Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Save Class</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="assignModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-book me-2"></i>Assign Subjects to Class</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info border-0 shadow-sm mb-4">
                    <i class="fas fa-info-circle me-2"></i> <span id="assign-class-label" class="fw-bold"></span>
                </div>
                <div id="assign-checkboxes" class="row g-2"></div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i> Close</button>
                <button type="button" class="btn btn-primary" id="assign-save-btn"><i class="fas fa-check-circle me-1"></i> Save Assignments</button>
            </div>
        </div>
    </div>
</div>

<?php
$extraScripts = '<script src="' . h(asset('js/classes.js?v=2.0')) . '"></script>';
require __DIR__ . '/includes/footer.php';

