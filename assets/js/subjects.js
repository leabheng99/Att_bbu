(function () {
    'use strict';

    var modal;

    function escapeHtml(t) {
        var d = document.createElement('div');
        d.textContent = t;
        return d.innerHTML;
    }

    function escapeAttr(t) {
        return String(t).replace(/"/g, '&quot;');
    }

    function loadList() {
        window.apiFetch(window.base('api/subjects.php'), { method: 'GET' }).then(function (res) {
            var tb = document.getElementById('subject-tbody');
            if (!res.ok) {
                tb.innerHTML = '<tr><td colspan="2" class="text-danger text-center">' + (res.message || 'Error') + '</td></tr>';
                return;
            }
            if (!res.data.length) {
                tb.innerHTML = '<tr><td colspan="2" class="text-center text-muted py-4">No subjects</td></tr>';
                return;
            }
            tb.innerHTML = '';
            res.data.forEach(function (s) {
                var tr = document.createElement('tr');
                tr.innerHTML =
                    '<td class="ps-4 fw-600">' + escapeHtml(s.name) + '</td>' +
                    '<td class="text-center pe-4">' +
                    '<div class="d-flex justify-content-center gap-2">' +
                    '<button type="button" class="btn-action btn-edit" data-id="' + s.id + '" data-name="' + escapeAttr(s.name) + '" title="Edit Subject Details"><i class="fas fa-edit"></i></button>' +
                    '<button type="button" class="btn-action btn-action-danger btn-del" data-id="' + s.id + '" title="Delete Subject"><i class="fas fa-trash-alt"></i></button>' +
                    '</div>' +
                    '</td>';
                tb.appendChild(tr);
            });
            tb.querySelectorAll('.btn-edit').forEach(function (b) {
                b.addEventListener('click', function () {
                    document.getElementById('subjectModalTitle').textContent = 'Edit Subject';
                    document.getElementById('subject-id').value = b.getAttribute('data-id');
                    document.getElementById('subject-name').value = b.getAttribute('data-name');
                    modal.show();
                });
            });
            tb.querySelectorAll('.btn-del').forEach(function (b) {
                b.addEventListener('click', function () {
                    window.confirmDelete('Delete this subject?', function() {
                        window.apiFetch(window.base('api/subjects.php'), {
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
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        modal = new bootstrap.Modal(document.getElementById('subjectModal'));
        loadList();
        document.getElementById('subject-add-btn').addEventListener('click', function () {
            document.getElementById('subjectModalTitle').textContent = 'Add Subject';
            document.getElementById('subject-id').value = '';
            document.getElementById('subject-name').value = '';
            modal.show();
        });
        document.getElementById('subject-form').addEventListener('submit', function (ev) {
            ev.preventDefault();
            var id = document.getElementById('subject-id').value;
            var name = document.getElementById('subject-name').value.trim();
            if (!name) return;
            var body = { action: id ? 'update' : 'create', name: name, csrf_token: window.CSRF_TOKEN };
            if (id) body.id = parseInt(id, 10);
            window.apiFetch(window.base('api/subjects.php'), { method: 'POST', body: body }).then(function (res) {
                if (res.ok) {
                    window.showToast(res.message || 'Saved', 'success');
                    modal.hide();
                    loadList();
                } else window.showToast(res.message || 'Error', 'danger');
            });
        });
    });
})();
