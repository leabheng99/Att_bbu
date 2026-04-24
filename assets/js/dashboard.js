(function () {
    'use strict';

    var chartToday;
    var chartWeek;

    function load() {
        return window.apiFetch(window.base('api/dashboard.php'), { method: 'GET' }).then(function (res) {
            if (!res || !res.ok) {
                window.showToast((res && res.message) || 'Failed to load dashboard', 'danger');
                return;
            }
            document.getElementById('stat-students').textContent = res.stats.students;
            document.getElementById('stat-classes').textContent = res.stats.classes;
            document.getElementById('stat-present').textContent = res.stats.today_present;
            document.getElementById('stat-absent').textContent = res.stats.today_absent;

            var t = res.today_breakdown || { present: 0, absent: 0, late: 0 };
            if (chartToday) chartToday.destroy();
            chartToday = new Chart(document.getElementById('chartToday'), {
                type: 'doughnut',
                data: {
                    labels: ['Present', 'Absent', 'Late'],
                    datasets: [{
                        data: [t.present, t.absent, t.late],
                        backgroundColor: ['#198754', '#dc3545', '#ffc107'],
                    }],
                },
                options: { plugins: { legend: { position: 'bottom' } }, maintainAspectRatio: false },
            });

            var w = res.week_series || { labels: [], present: [], absent: [] };
            if (chartWeek) chartWeek.destroy();
            chartWeek = new Chart(document.getElementById('chartWeek'), {
                type: 'bar',
                data: {
                    labels: w.labels,
                    datasets: [
                        { label: 'Present', data: w.present, backgroundColor: '#198754' },
                        { label: 'Absent', data: w.absent, backgroundColor: '#dc3545' },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { x: { stacked: false }, y: { beginAtZero: true } },
                    plugins: { legend: { position: 'bottom' } },
                },
            });
        });
    }

    document.addEventListener('DOMContentLoaded', load);
})();
