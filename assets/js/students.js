(function () {
    'use strict';

    var page = 1;
    var limit = 10;
    var search = '';
    var modal;
    var classesLoaded = false;

    function loadClasses(cb) {
        window.apiFetch(window.base('api/classes.php'), { method: 'GET' }).then(function (res) {
            if (!res.ok) return;
            var sel = document.getElementById('f_class_id');
            if (!sel) return;
            sel.innerHTML = '<option value="">— Select —</option>';
            (res.data || []).forEach(function (c) {
                sel.innerHTML += '<option value="' + c.id + '">' + c.name + '</option>';
            });
            classesLoaded = true;
            if (cb) cb();
        });
    }

    function renderPagination(total) {
        var pages = Math.max(1, Math.ceil(total / limit));
        var ul = document.getElementById('student-pagination');
        if (!ul) return;
        ul.innerHTML = '';
        for (var i = 1; i <= pages && i <= 20; i++) {
            var li = document.createElement('li');
            li.className = 'page-item' + (i === page ? ' active' : '');
            var a = document.createElement('a');
            a.className = 'page-link';
            a.href = '#';
            a.textContent = String(i);
            a.addEventListener('click', function (ev) {
                ev.preventDefault();
                page = parseInt(this.textContent, 10);
                loadList();
            });
            li.appendChild(a);
            ul.appendChild(li);
        }
        document.getElementById('student-page-info').textContent =
            total ? 'Page ' + page + ' of ' + pages + ' (' + total + ' records)' : 'No records';
    }

    function loadList() {
        var q = '?action=list&page=' + page + '&limit=' + limit + '&search=' + encodeURIComponent(search);
        window.apiFetch(window.base('api/students.php' + q), { method: 'GET' }).then(function (res) {
            var tb = document.getElementById('student-tbody');
            if (!res.ok) {
                var ec = window.IS_ADMIN ? 6 : 5;
                tb.innerHTML = '<tr><td colspan="' + ec + '" class="text-danger text-center">' + (res.message || 'Error') + '</td></tr>';
                return;
            }
            var cols = window.IS_ADMIN ? 6 : 5;
            if (!res.data.length) {
                tb.innerHTML = '<tr><td colspan="' + cols + '" class="text-center text-muted py-4">No students found</td></tr>';
                renderPagination(0);
                return;
            }
            tb.innerHTML = '';
            res.data.forEach(function (s) {
                var tr = document.createElement('tr');
                var img = s.photo_url
                    ? '<img src="' + s.photo_url + '" class="table-photo" alt="">'
                    : '<span class="text-muted small">—</span>';
                var actions = '';
                if (window.IS_ADMIN) {
                    actions =
                        '<td class="text-center pe-4">' +
                        '<div class="d-flex justify-content-center gap-3">' +
                        '<button type="button" class="btn-action btn-edit" data-id="' + s.id + '" title="Edit Student Profile"><i class="fas fa-edit"></i></button>' +
                        '<button type="button" class="btn-action btn-action-danger btn-del" data-id="' + s.id + '" title="Delete Student Record"><i class="fas fa-trash-alt"></i></button>' +
                        '</div>' +
                        '</td>';
                }
                tr.innerHTML =
                    '<td>' + img + '</td>' +
                    '<td>' + escapeHtml(s.student_id) + '</td>' +
                    '<td>' + escapeHtml(s.name) + '</td>' +
                    '<td>' + escapeHtml(s.gender) + '</td>' +
                    '<td>' + escapeHtml(s.class_name || '') + '</td>' +
                    actions;
                tb.appendChild(tr);
            });
            tb.querySelectorAll('.btn-edit').forEach(function (b) {
                b.addEventListener('click', function () { openEdit(parseInt(b.getAttribute('data-id'), 10)); });
            });
            tb.querySelectorAll('.btn-del').forEach(function (b) {
                b.addEventListener('click', function () { removeStudent(parseInt(b.getAttribute('data-id'), 10)); });
            });
            renderPagination(res.total || 0);
        });
    }

    function escapeHtml(t) {
        var d = document.createElement('div');
        d.textContent = t;
        return d.innerHTML;
    }

    function openAdd() {
        document.getElementById('studentModalTitle').textContent = 'Add Student';
        document.getElementById('student-form').reset();
        document.getElementById('student-id').value = '';
        var boot = function () {
            modal.show();
        };
        if (!classesLoaded) loadClasses(boot);
        else boot();
    }

    function openEdit(id) {
        window.apiFetch(window.base('api/students.php?action=one&id=' + id), { method: 'GET' }).then(function (res) {
            if (!res.ok) {
                window.showToast(res.message || 'Error', 'danger');
                return;
            }
            var s = res.data;
            document.getElementById('studentModalTitle').textContent = 'Edit Student';
            document.getElementById('student-id').value = s.id;
            document.getElementById('f_student_id').value = s.student_id;
            document.getElementById('f_name').value = s.name;
            document.getElementById('f_gender').value = s.gender;
            var after = function () {
                document.getElementById('f_class_id').value = String(s.class_id);
                modal.show();
            };
            if (!classesLoaded) loadClasses(after);
            else after();
        });
    }

    function removeStudent(id) {
        window.confirmDelete('Delete this student?', function() {
            window.apiFetch(window.base('api/students.php'), {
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
        var el = document.getElementById('studentModal');
        if (el) modal = new bootstrap.Modal(el);

        loadList();
        if (window.IS_ADMIN) {
            loadClasses();
            document.getElementById('student-add-btn').addEventListener('click', openAdd);
            document.getElementById('student-form').addEventListener('submit', function (ev) {
                ev.preventDefault();
                var form = ev.target;
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }
                var fd = new FormData(form);
                var sid = document.getElementById('student-id').value;
                fd.append('action', sid ? 'update' : 'create');
                fd.append('csrf_token', window.CSRF_TOKEN);
                if (sid) fd.append('id', sid);
                window.apiFetch(window.base('api/students.php'), { method: 'POST', body: fd }).then(function (res) {
                    if (res.ok) {
                        window.showToast(res.message || 'Saved', 'success');
                        modal.hide();
                        loadList();
                    } else window.showToast(res.message || 'Error', 'danger');
                });
            });
        }

        var searchInput = document.getElementById('student-search');
        if (searchInput) {
            searchInput.addEventListener('input', window.debounce(function () {
                search = this.value.trim();
                page = 1;
                loadList();
            }, 500));
        }
    });
})();
