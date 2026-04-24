(function () {
    'use strict';

    var modal;

    function loadClasses() {
        return window.apiFetch(window.base('api/classes.php'), { method: 'GET' }).then(function (res) {
            var sel = document.getElementById('t_class_id');
            sel.innerHTML = '<option value="">— Select —</option>';
            (res.data || []).forEach(function (c) {
                sel.innerHTML += '<option value="' + c.id + '">' + c.name + '</option>';
            });
        });
    }

    function loadList() {
        window.apiFetch(window.base('api/teachers.php'), { method: 'GET' }).then(function (res) {
            var tb = document.getElementById('teacher-tbody');
            if (!res.ok) {
                tb.innerHTML = '<tr><td colspan="4" class="text-danger text-center">' + (res.message || 'Error') + '</td></tr>';
                return;
            }
            if (!res.data.length) {
                tb.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">No teachers</td></tr>';
                return;
            }
            tb.innerHTML = '';
            res.data.forEach(function (t) {
                var tr = document.createElement('tr');
                tr.innerHTML =
                    '<td class="ps-4">' + escapeHtml(t.name) + '</td>' +
                    '<td>' + escapeHtml(t.username) + '</td>' +
                    '<td>' + escapeHtml(t.class_name) + '</td>' +
                    '<td class="text-center pe-4">' +
                    '<div class="d-flex justify-content-center gap-3">' +
                    '<button type="button" class="btn-action btn-edit" data-id="' + t.id + '" title="Edit Teacher Account"><i class="fas fa-edit"></i></button>' +
                    '<button type="button" class="btn-action btn-action-danger btn-del" data-id="' + t.id + '" title="Delete Teacher Account"><i class="fas fa-trash-alt"></i></button>' +
                    '</div>' +
                    '</td>';
                tb.appendChild(tr);
            });
            tb.querySelectorAll('.btn-edit').forEach(function (b) {
                b.addEventListener('click', function () {
                    openEditById(parseInt(b.getAttribute('data-id'), 10), res.data);
                });
            });
            tb.querySelectorAll('.btn-del').forEach(function (b) {
                b.addEventListener('click', function () {
                    removeTeacher(parseInt(b.getAttribute('data-id'), 10));
                });
            });
        });
    }

    function escapeHtml(t) {
        var d = document.createElement('div');
        d.textContent = t;
        return d.innerHTML;
    }

    function openAdd() {
        document.getElementById('teacherModalTitle').textContent = 'Add Teacher';
        document.getElementById('teacher-id').value = '';
        document.getElementById('t_name').value = '';
        document.getElementById('t_username').value = '';
        document.getElementById('t_password').value = '';
        document.getElementById('t_password').required = true;
        document.getElementById('t_password-hint').textContent = 'At least 6 characters.';
        loadClasses().then(function () {
            modal.show();
        });
    }

    function openEditById(id, list) {
        var t = (list || []).find(function (x) {
            return x.id === id;
        });
        if (!t) return;
        document.getElementById('teacherModalTitle').textContent = 'Edit Teacher';
        document.getElementById('teacher-id').value = t.id;
        document.getElementById('t_name').value = t.name;
        document.getElementById('t_username').value = t.username;
        document.getElementById('t_password').value = '';
        document.getElementById('t_password').required = false;
        document.getElementById('t_password-hint').textContent = 'Leave blank to keep current password.';
        loadClasses().then(function () {
            document.getElementById('t_class_id').value = String(t.class_id);
            modal.show();
        });
    }

    function removeTeacher(id) {
        window.confirmDelete('Delete this teacher and their login?', function() {
            window.apiFetch(window.base('api/teachers.php'), {
                method: 'POST',
                body: { action: 'delete', id: id, csrf_token: window.CSRF_TOKEN },
            }).then(function (res) {
                if (res.ok) {
                    window.showToast(res.message || 'Deleted', 'success');
                    loadList();
                } else window.showToast(res.message || 'Error', 'danger');
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        modal = new bootstrap.Modal(document.getElementById('teacherModal'));
        loadList();
        document.getElementById('teacher-add-btn').addEventListener('click', openAdd);
        document.getElementById('teacher-form').addEventListener('submit', function (ev) {
            ev.preventDefault();
            var id = document.getElementById('teacher-id').value;
            var payload = {
                action: id ? 'update' : 'create',
                csrf_token: window.CSRF_TOKEN,
                name: document.getElementById('t_name').value.trim(),
                username: document.getElementById('t_username').value.trim(),
                class_id: parseInt(document.getElementById('t_class_id').value, 10),
                password: document.getElementById('t_password').value,
            };
            if (id) payload.id = parseInt(id, 10);
            if (!payload.name || !payload.username || !payload.class_id) {
                window.showToast('Please fill required fields', 'warning');
                return;
            }
            if (!id && payload.password.length < 6) {
                window.showToast('Password must be at least 6 characters', 'warning');
                return;
            }
            window.apiFetch(window.base('api/teachers.php'), { method: 'POST', body: payload }).then(function (res) {
                if (res.ok) {
                    window.showToast(res.message || 'Saved', 'success');
                    modal.hide();
                    loadList();
                } else window.showToast(res.message || 'Error', 'danger');
            });
        });
    });
})();
