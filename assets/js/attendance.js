(function () {
    'use strict';

    var hasExisting = false;

    function escapeHtml(t) {
        var d = document.createElement('div');
        d.textContent = t;
        return d.innerHTML;
    }

    function todayStr() {
        var d = new Date();
        var m = String(d.getMonth() + 1).padStart(2, '0');
        var day = String(d.getDate()).padStart(2, '0');
        return d.getFullYear() + '-' + m + '-' + day;
    }

    function loadClasses() {
        return window.apiFetch(window.base('api/classes.php'), { method: 'GET' }).then(function (res) {
            var sel = document.getElementById('att-class');
            sel.innerHTML = '<option value="">— Select class —</option>';
            (res.data || []).forEach(function (c) {
                sel.innerHTML += '<option value="' + c.id + '">' + escapeHtml(c.name) + '</option>';
            });
        });
    }

    function loadSubjects(classId) {
        var sel = document.getElementById('att-subject');
        sel.disabled = !classId;
        sel.innerHTML = '<option value="">— Select subject —</option>';
        if (!classId) return Promise.resolve();
        return window.apiFetch(window.base('api/subjects.php?class_id=' + classId), { method: 'GET' }).then(function (res) {
            (res.data || []).forEach(function (s) {
                sel.innerHTML += '<option value="' + s.id + '">' + escapeHtml(s.name) + '</option>';
            });
        });
    }

    function collectRows() {
        var rows = [];
        document.querySelectorAll('[data-student-id]').forEach(function (row) {
            var sid = parseInt(row.getAttribute('data-student-id'), 10);
            var st = row.querySelector('input[name="st_' + sid + '"]:checked');
            if (st) rows.push({ student_id: sid, status: st.value });
        });
        return rows;
    }

    function submit(action) {
        var classId = parseInt(document.getElementById('att-class').value, 10);
        var subjectId = parseInt(document.getElementById('att-subject').value, 10);
        var date = document.getElementById('att-date').value;
        var rows = collectRows();
        if (!classId || !subjectId || !date) {
            window.showToast('Select class, subject and date', 'warning');
            return;
        }
        if (!rows.length) {
            window.showToast('No student rows', 'warning');
            return;
        }
        window
            .apiFetch(window.base('api/attendance.php'), {
                method: 'POST',
                body: {
                    action: action,
                    class_id: classId,
                    subject_id: subjectId,
                    date: date,
                    rows: rows,
                    csrf_token: window.CSRF_TOKEN,
                },
            })
            .then(function (res) {
                if (res.ok) {
                    window.showToast(res.message || 'Saved successfully', 'success');
                    hasExisting = action === 'save' || action === 'update';
                    document.getElementById('att-duplicate-alert').classList.toggle('d-none', !hasExisting);
                    
                    // Update visibility of top/bottom buttons
                    $('.btn[id*="att-save"]').addClass('d-none');
                    $('.btn[id*="att-update"]').removeClass('d-none');
                    return;
                }
                if (res.code === 'duplicate') {
                    document.getElementById('att-duplicate-alert').classList.remove('d-none');
                    $('.btn[id*="att-save"]').addClass('d-none');
                    $('.btn[id*="att-update"]').removeClass('d-none');
                    window.showToast(res.message || 'Use Update to save changes', 'warning');
                    return;
                }
                window.showToast(res.message || 'Error saving attendance', 'danger');
            });
    }

    function loadStudents() {
        var classId = parseInt(document.getElementById('att-class').value, 10);
        var subjectId = parseInt(document.getElementById('att-subject').value, 10);
        var date = document.getElementById('att-date').value;
        if (!classId || !subjectId || !date) {
            window.showToast('Select class, subject and date', 'warning');
            return;
        }
        var q =
            window.base('api/attendance.php?action=students&class_id=' + classId) +
            '&_=' +
            Date.now();
        window.apiFetch(q, { method: 'GET' }).then(function (res) {
            if (!res.ok) {
                window.showToast(res.message || 'Error loading students', 'danger');
                return;
            }
            var exUrl =
                window.base('api/attendance.php?action=existing&class_id=' + classId + '&subject_id=' + subjectId + '&date=' + encodeURIComponent(date));
            window.apiFetch(exUrl, { method: 'GET' }).then(function (ex) {
                var statuses = (ex && ex.statuses) || {};
                hasExisting = !!(ex && ex.exists);
                document.getElementById('att-duplicate-alert').classList.toggle('d-none', !hasExisting);
                
                // Toggle Save/Update buttons
                $('.btn[id*="att-save"]').toggleClass('d-none', hasExisting);
                $('.btn[id*="att-update"]').toggleClass('d-none', !hasExisting);

                var tb = document.getElementById('att-tbody');
                tb.innerHTML = '';
                (res.data || []).forEach(function (s) {
                    var tr = document.createElement('tr');
                    tr.setAttribute('data-student-id', s.id);
                    var img = s.photo_url
                        ? '<img src="' + s.photo_url + '" class="table-photo" alt="">'
                        : '<div class="table-photo d-flex align-items-center justify-content-center bg-light"><i class="fas fa-user text-muted"></i></div>';
                    var cur = statuses[s.id] || 'absent';
                    tr.innerHTML =
                        '<td>' + img + '</td>' +
                        '<td><span class="fw-bold">' + escapeHtml(s.student_id) + '</span></td>' +
                        '<td>' + escapeHtml(s.name) + '</td>' +
                        '<td class="text-center">' +
                        '<div class="att-radio-group justify-content-center">' +
                        '<label class="att-radio present' + (cur === 'present' ? ' active' : '') + '">' +
                        '<input type="radio" name="st_' + s.id + '" value="present"' + (cur === 'present' ? ' checked' : '') + '> ✔️' +
                        '</label>' +
                        '<label class="att-radio absent' + (cur === 'absent' ? ' active' : '') + '">' +
                        '<input type="radio" name="st_' + s.id + '" value="absent"' + (cur === 'absent' ? ' checked' : '') + '> ❌' +
                        '</label>' +
                        '<label class="att-radio permission' + (cur === 'permission' ? ' active' : '') + '">' +
                        '<input type="radio" name="st_' + s.id + '" value="permission"' + (cur === 'permission' ? ' checked' : '') + '> 📄' +
                        '</label>' +
                        '<label class="att-radio late' + (cur === 'late' ? ' active' : '') + '">' +
                        '<input type="radio" name="st_' + s.id + '" value="late"' + (cur === 'late' ? ' checked' : '') + '> ⏰' +
                        '</label>' +
                        '</div></td>';
                    tb.appendChild(tr);
                });
                document.getElementById('att-panel').classList.remove('d-none');
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('att-date').value = todayStr();
        loadClasses();
        document.getElementById('att-class').addEventListener('change', function () {
            loadSubjects(parseInt(document.getElementById('att-class').value, 10) || 0);
        });
        document.getElementById('att-load').addEventListener('click', loadStudents);
        
        // Handle radio marker clicks for UI feedback
        $(document).on('change', '.att-radio input', function() {
            var $parent = $(this).closest('.att-radio-group');
            $parent.find('.att-radio').removeClass('active');
            $(this).closest('.att-radio').addClass('active');
        });

        // Handle Save/Update clicks for both top and bottom buttons
        $(document).on('click', '[id*="att-save"]', function() { submit('save'); });
        $(document).on('click', '[id*="att-update"]', function() { submit('update'); });
    });
})();
