<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require_login();
if (current_user()['role'] !== 'admin') {
    redirect('/index.php');
}

$pageTitle = 'Subjects';
$currentMenu = 'subjects';
require __DIR__ . '/includes/header.php';
?>

<div class="card card-outline card-primary shadow-sm border-0">
    <div class="card-header bg-white py-3 border-bottom">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 w-100">
            <h3 class="card-title mb-0"><i class="fas fa-bookmark me-2 text-primary"></i>Subject Management</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-primary d-flex align-items-center gap-2 rounded-pill px-4 shadow-sm" id="subject-add-btn">
                    <i class="fas fa-plus"></i> Add Subject
                </button>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Subject Name</th>
                        <th class="text-center pe-4" style="width: 25% !important;">Actions</th>
                    </tr>
                </thead>
                <tbody id="subject-tbody">
                    <tr><td colspan="2" class="text-center text-muted py-5"><i class="fas fa-spinner fa-spin me-2"></i>Loading subjects…</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="subjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="subject-form" novalidate>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="subjectModalTitle"><i class="fas fa-book-medical me-2"></i>Add Subject</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="subject-id">
                    <div class="mb-3">
                        <label class="form-label">Subject Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-bookmark"></i></span>
                            <input type="text" class="form-control" id="subject-name" required maxlength="120" placeholder="Enter Subject Name">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i> Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Save Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$extraScripts = '<script src="' . h(asset('js/subjects.js?v=2.0')) . '"></script>';
require __DIR__ . '/includes/footer.php';

