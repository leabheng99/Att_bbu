(function () {
    'use strict';

    var modalClass;
    var modalAssign;
    var assignClassId = 0;

    function loadList() {
        window.apiFetch(window.base('api/classes.php'), { method: 'GET' }).then(function (res) {
            var tb = document.getElementById('class-tbody');
            if (!res.ok) {
                tb.innerHTML = '<tr><td colspan="2" class="text-danger text-center">' + (res.message || 'Error') + '</td></tr>';
                return;
            }
            if (!res.data.length) {
                tb.innerHTML = '<tr><td colspan="2" class="text-center text-muted py-4">No classes</td></tr>';
                return;
            }
            tb.innerHTML = '';
            res.data.forEach(function (c) {
                var tr = document.createElement('tr');
                tr.innerHTML =
                    '<td class="ps-4 fw-600">' + escapeHtml(c.name) + '</td>' +
                    '<td class="text-center pe-4">' +
                    '<div class="d-flex justify-content-center gap-3">' +
                    '<button type="button" class="btn-action btn-assign" data-id="' + c.id + '" data-name="' + escapeAttr(c.name) + '" title="Assign Subjects to Class" style="color: var(--info);"><i class="fas fa-link"></i></button>' +
                    '<button type="button" class="btn-action btn-edit" data-id="' + c.id + '" data-name="' + escapeAttr(c.name) + '" title="Edit Class Name"><i class="fas fa-edit"></i></button>' +
                    '<button type="button" class="btn-action btn-action-danger btn-del" data-id="' + c.id + '" title="Delete Class"><i class="fas fa-trash-alt"></i></button>' +
                    '</div>' +
                    '</td>';
                tb.appendChild(tr);
            });
            tb.querySelectorAll('.btn-edit').forEach(function (b) {
                b.addEventListener('click', function () {
                    document.getElementById('classModalTitle').textContent = 'Edit Class';
                    document.getElementById('class-id').value = b.getAttribute('data-id');
                    document.getElementById('class-name').value = b.getAttribute('data-name');
                    modalClass.show();
                });
            });
            tb.querySelectorAll('.btn-del').forEach(function (b) {
                b.addEventListener('click', function () {
                    window.confirmDelete('Delete this class?', function() {
                        window.apiFetch(window.base('api/classes.php'), {
                            method: 'POST',
                            body: { action: 'delete', id: parseInt(b.getAttribute('data-id'), 10), csrf_token: window.CSRF_TOKEN },
                        }).then(function (r2) {
                            if (r2.ok) {
                                window.showToast(r2.message || 'Deleted', 'success');
                                loadList();
                            } else window.showToast(r2.message || 'Error', 'danger');
                        });
                    });
                });
            });
            tb.querySelectorAll('.btn-assign').forEach(function (b) {
                b.addEventListener('click', function () {
                    assignClassId = parseInt(b.getAttribute('data-id'), 10);
                    document.getElementById('assign-class-label').textContent = 'Class: ' + b.getAttribute('data-name');
                    loadAssign();
                });
            });
        });
    }

    function escapeHtml(t) {
        var d = document.createElement('div');
        d.textContent = t;
        return d.innerHTML;
    }

    function escapeAttr(t) {
        return String(t).replace(/"/g, '&quot;').replace(/</g, '');
    }

    function loadAssign() {
        window.apiFetch(window.base('api/class_subjects.php?class_id=' + assignClassId), { method: 'GET' }).then(function (res) {
            if (!res.ok) {
                window.showToast(res.message || 'Error', 'danger');
                return;
            }
            var box = document.getElementById('assign-checkboxes');
            box.innerHTML = '';
            (res.data || []).forEach(function (s) {
                var col = document.createElement('div');
                col.className = 'col-md-6 col-lg-4';
                col.innerHTML =
                    '<div class="form-check">' +
                    '<input class="form-check-input assign-subj" type="checkbox" value="' +
                    s.id +
                    '" id="subj_' +
                    s.id +
                    '"' +
                    (parseInt(s.assigned, 10) ? ' checked' : '') +
                    '>' +
                    '<label class="form-check-label" for="subj_' +
                    s.id +
                    '">' +
                    escapeHtml(s.name) +
                    '</label></div>';
                box.appendChild(col);
            });
            modalAssign.show();
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        modalClass = new bootstrap.Modal(document.getElementById('classModal'));
        modalAssign = new bootstrap.Modal(document.getElementById('assignModal'));
        loadList();

        document.getElementById('class-add-btn').addEventListener('click', function () {
            document.getElementById('classModalTitle').textContent = 'Add Class';
            document.getElementById('class-id').value = '';
            document.getElementById('class-name').value = '';
            modalClass.show();
        });

        document.getElementById('class-form').addEventListener('submit', function (ev) {
            ev.preventDefault();
            var id = document.getElementById('class-id').value;
            var name = document.getElementById('class-name').value.trim();
            if (!name) return;
            var body = {
                action: id ? 'update' : 'create',
                name: name,
                csrf_token: window.CSRF_TOKEN,
            };
            if (id) body.id = parseInt(id, 10);
            window.apiFetch(window.base('api/classes.php'), { method: 'POST', body: body }).then(function (res) {
                if (res.ok) {
                    window.showToast(res.message || 'Saved', 'success');
                    modalClass.hide();
                    loadList();
                } else window.showToast(res.message || 'Error', 'danger');
            });
        });

        document.getElementById('assign-save-btn').addEventListener('click', function () {
            var ids = [];
            document.querySelectorAll('.assign-subj:checked').forEach(function (cb) {
                ids.push(parseInt(cb.value, 10));
            });
            window
                .apiFetch(window.base('api/class_subjects.php'), {
                    method: 'POST',
                    body: { class_id: assignClassId, subject_ids: ids, csrf_token: window.CSRF_TOKEN },
                })
                .then(function (res) {
                    if (res.ok) {
                        window.showToast(res.message || 'Saved', 'success');
                        modalAssign.hide();
                    } else window.showToast(res.message || 'Error', 'danger');
                });
        });
    });
})();
