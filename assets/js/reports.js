(function () {
    'use strict';

    var page = 1;
    var limit = 25;

    function pad(n) {
        return String(n).padStart(2, '0');
    }

    function monthStart() {
        var d = new Date();
        return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-01';
    }

    function todayStr() {
        var d = new Date();
        return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    }

    function escapeHtml(t) {
        var d = document.createElement('div');
        d.textContent = t;
        return d.innerHTML;
    }

    function exportParams() {
        var from = document.getElementById('rep-from').value;
        var to = document.getElementById('rep-to').value;
        var classId = document.getElementById('rep-class').value;
        return 'date_from=' + encodeURIComponent(from) + '&date_to=' + encodeURIComponent(to) + '&class_id=' + encodeURIComponent(classId);
    }

    function updateExportLinks() {
        var q = exportParams();
        document.getElementById('rep-excel').href = window.base('export/report_excel.php?' + q);
        document.getElementById('rep-pdf').href = window.base('export/report_pdf.php?' + q);
        document.getElementById('rep-excel').classList.remove('d-none');
        document.getElementById('rep-pdf').classList.remove('d-none');
        document.getElementById('rep-print').classList.remove('d-none');
    }

    function renderPagination(total) {
        var pages = Math.max(1, Math.ceil(total / limit));
        var ul = document.getElementById('rep-pagination');
        ul.innerHTML = '';
        for (var i = 1; i <= pages && i <= 30; i++) {
            var li = document.createElement('li');
            li.className = 'page-item' + (i === page ? ' active' : '');
            var a = document.createElement('a');
            a.className = 'page-link';
            a.href = '#';
            a.textContent = String(i);
            (function (pi) {
                a.addEventListener('click', function (ev) {
                    ev.preventDefault();
                    page = pi;
                    loadReport();
                });
            })(i);
            li.appendChild(a);
            ul.appendChild(li);
        }
        document.getElementById('rep-page-info').textContent =
            total ? 'Page ' + page + ' of ' + pages + ' (' + total + ' rows)' : 'No rows';
    }

    function loadReport() {
        var from = document.getElementById('rep-from').value;
        var to = document.getElementById('rep-to').value;
        var classId = document.getElementById('rep-class').value;
        if (!from || !to) {
            window.showToast('Select date range', 'warning');
            return;
        }
        var q =
            '?date_from=' +
            encodeURIComponent(from) +
            '&date_to=' +
            encodeURIComponent(to) +
            '&class_id=' +
            encodeURIComponent(classId) +
            '&page=' +
            page +
            '&limit=' +
            limit;
        window.apiFetch(window.base('api/reports.php' + q), { method: 'GET' }).then(function (res) {
            if (!res.ok) {
                window.showToast(res.message || 'Error', 'danger');
                return;
            }
            updateExportLinks();
            document.getElementById('rep-panel').classList.remove('d-none');
            var tb = document.getElementById('rep-tbody');
            if (!res.data.length) {
                tb.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">No records</td></tr>';
                renderPagination(0);
                return;
            }
            tb.innerHTML = '';
            res.data.forEach(function (r) {
                var tr = document.createElement('tr');
                tr.innerHTML =
                    '<td>' +
                    escapeHtml(r.attendance_date) +
                    '</td><td>' +
                    escapeHtml(r.class_name) +
                    '</td><td>' +
                    escapeHtml(r.subject_name) +
                    '</td><td>' +
                    escapeHtml(r.student_id) +
                    '</td><td>' +
                    escapeHtml(r.student_name) +
                    '</td><td><span class="badge text-bg-' +
                    (r.status === 'present' ? 'success' : r.status === 'late' ? 'warning' : 'danger') +
                    '">' +
                    escapeHtml(r.status) +
                    '</span></td>';
                tb.appendChild(tr);
            });
            renderPagination(res.total || 0);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('rep-from').value = monthStart();
        document.getElementById('rep-to').value = todayStr();

        if (!window.REPORT_TEACHER) {
            window.apiFetch(window.base('api/classes.php'), { method: 'GET' }).then(function (res) {
                var sel = document.getElementById('rep-class');
                (res.data || []).forEach(function (c) {
                    sel.innerHTML += '<option value="' + c.id + '">' + c.name + '</option>';
                });
            });
        }

        document.getElementById('rep-load').addEventListener('click', function () {
            page = 1;
            loadReport();
        });

        document.getElementById('rep-print').addEventListener('click', function () {
            var w = window.open('', '_blank');
            if (!w) return;
            var tbl = document.getElementById('rep-table').outerHTML;
            w.document.write(
                '<html><head><title>Attendance Report</title>' +
                    '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">' +
                    '</head><body class="p-4">' +
                    tbl +
                    '<script>window.onload=function(){window.print();}<\/script></body></html>'
            );
            w.document.close();
        });
    });
})();
