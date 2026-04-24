<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require_login();

$pageTitle = 'Students';
$currentMenu = 'students';
$isAdmin = current_user()['role'] === 'admin';
require __DIR__ . '/includes/header.php';
?>

<div class="card card-outline card-primary shadow-sm border-0">
    <div class="card-header bg-white py-3 border-bottom">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 w-100">
            <h3 class="card-title mb-0"><i class="fas fa-user-graduate me-1 text-primary"></i>Student List</h3>
            <div class="d-flex align-items-center gap-3">
                <div class="input-group input-group-sm rounded-pill overflow-hidden bg-light border" style="width: 250px;">
                    <span class="input-group-text bg-transparent border-0 ps-3"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" id="student-search" class="form-control bg-transparent border-0 py-2 shadow-none" placeholder="Search by name or ID...">
                </div>
                <?php if ($isAdmin): ?>
                    <button type="button" class="btn btn-primary d-flex align-items-center gap-2 rounded-pill px-4 shadow-sm" id="student-add-btn">
                        <i class="fas fa-plus"></i> Add Student
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;">Photo</th>
                        <th style="width: 150px;">Student ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Class</th>
                        <?php if ($isAdmin): ?><th class="text-center" style="width:140px">Actions</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody id="student-tbody">
                    <tr><td colspan="<?= $isAdmin ? 6 : 5 ?>" class="text-center text-muted py-4"><i class="fas fa-spinner fa-spin me-2"></i>Loading students…</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center">
        <span class="text-muted small" id="student-page-info"></span>
        <nav><ul class="pagination pagination-sm mb-0" id="student-pagination"></ul></nav>
    </div>
</div>

<?php if ($isAdmin): ?>
<div class="modal fade" id="studentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="student-form" novalidate>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="studentModalTitle"><i class="fas fa-user-plus me-2"></i>Add Student</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <input type="hidden" name="id" id="student-id">
                        <div class="col-md-6">
                            <label class="form-label">Student ID <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                <input type="text" class="form-control" name="student_id" id="f_student_id" required maxlength="64" placeholder="Enter Student ID">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" name="name" id="f_name" required maxlength="150" placeholder="Enter Full Name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gender <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                                <select class="form-select" name="gender" id="f_gender" required>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Class <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-school"></i></span>
                                <select class="form-select" name="class_id" id="f_class_id" required></select>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Student Photo</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-image"></i></span>
                                <input type="file" class="form-control" name="photo" id="f_photo" accept="image/jpeg,image/png">
                            </div>
                            <div class="form-text small"><i class="fas fa-info-circle me-1"></i>JPG or PNG, max 2MB. Leave empty to keep current photo.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i> Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Save Student</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>window.IS_ADMIN = <?= $isAdmin ? 'true' : 'false' ?>;</script>
<?php
$extraScripts = '<script src="' . h(asset('js/students.js?v=2.0')) . '"></script>';
require __DIR__ . '/includes/footer.php';

