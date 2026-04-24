(function () {
    'use strict';

    var table;
    var modal;
    var classesLoaded = false;

    function escapeHtml(t) {
        var d = document.createElement('div');
        d.textContent = t;
        return d.innerHTML;
    }

    function initTable() {
        table = $('#assignments-table').DataTable({
            ajax: {
                url: window.base('api/assignments.php?action=list'),
                dataSrc: 'data'
            },
            columns: [
                { data: 'title' },
                { data: 'class_name' },
                { data: 'subject_name' },
                { 
                    data: 'due_date',
                    render: function(data) {
                        return data; // Could format date here
                    }
                },
                { 
                    data: 'file',
                    render: function(data, type, row) {
                        if (data) {
                            return '<a href="' + row.file_url + '" target="_blank" class="btn btn-xs btn-outline-info"><i class="fas fa-file-download"></i> View File</a>';
                        }
                        return '<span class="text-muted small">No file</span>';
                    }
                },
                {
                    data: 'id',
                    className: 'text-center',
                    orderable: false,
                    render: function(data) {
                        return '<div class="d-flex justify-content-center gap-2">' +
                               '<button type="button" class="btn-action btn-edit" data-id="' + data + '" title="Edit"><i class="fas fa-edit"></i></button>' +
                               '<button type="button" class="btn-action btn-action-danger btn-del" data-id="' + data + '" title="Delete"><i class="fas fa-trash-alt"></i></button>' +
                               '</div>';
                    }
                }
            ],
            order: [[3, 'desc']], // Sort by due date desc
            language: {
                emptyTable: "No assignments found"
            }
        });

        // Event listeners for edit and delete buttons in the table
        $('#assignments-table tbody').on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            var rowData = table.row($(this).parents('tr')).data();
            openEdit(rowData);
        });

        $('#assignments-table tbody').on('click', '.btn-del', function() {
            var id = $(this).data('id');
            removeAssignment(id);
        });
    }

    function loadClasses(cb) {
        window.apiFetch(window.base('api/assignments.php?action=options'), { method: 'GET' }).then(function (res) {
            if (!res.ok) return;
            var sel = document.getElementById('assign-class');
            sel.innerHTML = '<option value="">Select Class</option>';
            (res.classes || []).forEach(function (c) {
                sel.innerHTML += '<option value="' + c.id + '">' + escapeHtml(c.name) + '</option>';
            });
            classesLoaded = true;
            if (cb) cb();
        });
    }

    function loadSubjects(classId, selectedSubjectId) {
        var sel = document.getElementById('assign-subject');
        sel.disabled = !classId;
        sel.innerHTML = '<option value="">Select Subject</option>';
        if (!classId) return;

        window.apiFetch(window.base('api/assignments.php?action=subjects&class_id=' + classId), { method: 'GET' }).then(function (res) {
            if (res.ok) {
                (res.data || []).forEach(function (s) {
                    var selected = (selectedSubjectId && s.id == selectedSubjectId) ? ' selected' : '';
                    sel.innerHTML += '<option value="' + s.id + '"' + selected + '>' + escapeHtml(s.name) + '</option>';
                });
            }
        });
    }

    function openAdd() {
        document.getElementById('assignModalTitle').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Add Assignment';
        document.getElementById('assign-form').reset();
        document.getElementById('assign-id').value = '';
        document.getElementById('current-file-info').textContent = '';
        document.getElementById('assign-subject').disabled = true;
        
        if (!classesLoaded) {
            loadClasses(function() { modal.show(); });
        } else {
            modal.show();
        }
    }

    function openEdit(data) {
        document.getElementById('assignModalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Assignment';
        document.getElementById('assign-id').value = data.id;
        document.getElementById('assign-title').value = data.title;
        document.getElementById('assign-description').value = data.description || '';
        document.getElementById('assign-due-date').value = data.due_date;
        document.getElementById('current-file-info').textContent = data.file ? 'Current file: ' + data.file : '';

        var afterClasses = function() {
            document.getElementById('assign-class').value = data.class_id;
            loadSubjects(data.class_id, data.subject_id);
            modal.show();
        };

        if (!classesLoaded) {
            loadClasses(afterClasses);
        } else {
            afterClasses();
        }
    }

    function removeAssignment(id) {
        window.confirmDelete('Delete this assignment?', function() {
            window.apiFetch(window.base('api/assignments.php'), {
                method: 'POST',
                body: { action: 'delete', id: id, csrf_token: window.CSRF_TOKEN },
            }).then(function (res) {
                if (res.ok) {
                    window.showToast(res.message || 'Deleted successfully', 'success');
                    table.ajax.reload();
                } else {
                    window.showToast(res.message || 'Error deleting assignment', 'danger');
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('assignModal');
        if (modalEl) modal = new bootstrap.Modal(modalEl);

        initTable();
        loadClasses();

        document.getElementById('assign-add-btn').addEventListener('click', openAdd);

        document.getElementById('assign-class').addEventListener('change', function() {
            loadSubjects(this.value);
        });

        document.getElementById('assign-form').addEventListener('submit', function (ev) {
            ev.preventDefault();
            var form = ev.target;
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            var $btn = $(form).find('#assign-save-btn');
            $btn.prop('disabled', true).find('.spinner-border').removeClass('d-none');

            var fd = new FormData(form);
            var aid = document.getElementById('assign-id').value;
            fd.append('action', aid ? 'update' : 'create');
            fd.append('csrf_token', window.CSRF_TOKEN);
            if (aid) fd.append('id', aid);

            window.apiFetch(window.base('api/assignments.php'), { 
                method: 'POST', 
                body: fd 
            }).then(function (res) {
                $btn.prop('disabled', false).find('.spinner-border').addClass('d-none');
                if (res.ok) {
                    window.showToast(res.message || 'Saved successfully', 'success');
                    modal.hide();
                    table.ajax.reload();
                } else {
                    window.showToast(res.message || 'Error saving assignment', 'danger');
                }
            }).catch(function() {
                $btn.prop('disabled', false).find('.spinner-border').addClass('d-none');
            });
        });
    });
})();
