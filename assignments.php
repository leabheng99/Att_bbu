<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require_login();

$pageTitle = 'Assignments';
$currentMenu = 'assignments';
require __DIR__ . '/includes/header.php';
?>

<div class="card card-outline card-primary shadow-sm border-0">
    <div class="card-header bg-white py-3 border-bottom">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 w-100">
            <h3 class="card-title mb-0"><i class="fas fa-tasks me-2 text-primary"></i>Assignment Management</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-primary d-flex align-items-center gap-2 rounded-pill px-4 shadow-sm" id="assign-add-btn">
                    <i class="fas fa-plus"></i> Add Assignment
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="assignments-table" style="width:100%">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>Due Date</th>
                        <th>File</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Assignment Modal -->
<div class="modal fade" id="assignModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="assign-form" enctype="multipart/form-data" novalidate>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="assignModalTitle"><i class="fas fa-plus-circle me-2"></i>Add Assignment</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="assign-id" name="id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Assignment Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="assign-title" name="title" required maxlength="255">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Due Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="assign-due-date" name="due_date" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Class <span class="text-danger">*</span></label>
                            <select class="form-select" id="assign-class" name="class_id" required>
                                <option value="">Select Class</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Subject <span class="text-danger">*</span></label>
                            <select class="form-select" id="assign-subject" name="subject_id" required disabled>
                                <option value="">Select Subject</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="assign-description" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Attached File (Optional)</label>
                        <input type="file" class="form-control" id="assign-file" name="file">
                        <div id="current-file-info" class="mt-1 small text-muted"></div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i> Cancel</button>
                    <button type="submit" class="btn btn-primary" id="assign-save-btn">
                        <span class="spinner-border spinner-border-sm d-none me-1" role="status" aria-hidden="true"></span>
                        <i class="fas fa-save me-1"></i> Save Assignment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$extraScripts = '
<script src="' . h(asset('js/assignments.js')) . '"></script>';
require __DIR__ . '/includes/footer.php';
?>
