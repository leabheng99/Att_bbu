<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require_login();
if (current_user()['role'] !== 'admin') {
    redirect('/index.php');
}

$pageTitle = 'Teachers';
$currentMenu = 'teachers';
require __DIR__ . '/includes/header.php';
?>

<div class="card card-outline card-primary shadow-sm border-0">
    <div class="card-header bg-white py-3 border-bottom">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 w-100">
            <h3 class="card-title mb-0"><i class="fas fa-chalkboard-teacher me-1 text-primary"></i>Teacher Accounts</h3>
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-primary d-flex align-items-center gap-2 rounded-pill px-4 shadow-sm" id="teacher-add-btn">
                    <i class="fas fa-plus"></i> Add Teacher
                </button>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Teacher Name</th>
                        <th>Username</th>
                        <th>Assigned Class</th>
                        <th class="text-center pe-4" style="width: 15% !important;">Actions</th>
                    </tr>
                </thead>
                <tbody id="teacher-tbody">
                    <tr><td colspan="4" class="text-center text-muted py-5"><i class="fas fa-spinner fa-spin me-2"></i>Loading teachers…</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="teacherModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="teacher-form" novalidate>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="teacherModalTitle"><i class="fas fa-user-plus me-2"></i>Add Teacher</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <input type="hidden" name="id" id="teacher-id">
                        <div class="col-12">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="t_name" required maxlength="120" placeholder="Enter Full Name">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-at"></i></span>
                                <input type="text" class="form-control" id="t_username" required maxlength="64" autocomplete="off" placeholder="Enter Username">
                            </div>
                        </div>
                        <div class="col-12" id="t_password-wrap">
                            <label class="form-label">Password <span class="text-danger" id="t_password-required">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="t_password" minlength="6" autocomplete="new-password" placeholder="Enter Password">
                            </div>
                            <div class="form-text small" id="t_password-hint"><i class="fas fa-info-circle me-1"></i>At least 6 characters. Leave blank to keep current password when editing.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Assigned Class <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-school"></i></span>
                                <select class="form-select" id="t_class_id" required></select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i> Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Save Teacher</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$extraScripts = '<script src="' . h(asset('js/teachers.js?v=2.0')) . '"></script>';
require __DIR__ . '/includes/footer.php';

