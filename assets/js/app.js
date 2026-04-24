(function () {
    'use strict';

    function base(path) {
        path = path.replace(/^\//, '');
        return (window.APP_BASE || '') + '/' + path;
    }

    function showLoader(show) {
        var el = document.getElementById('global-loader');
        if (!el) return;
        el.classList.toggle('d-none', !show);
    }

    function toastContainer() {
        var c = document.getElementById('toast-container');
        if (!c) {
            c = document.createElement('div');
            c.id = 'toast-container';
            c.className = 'toast-container position-fixed top-0 end-0 p-3';
            c.style.zIndex = '3000';
            document.body.appendChild(c);
        }
        return c;
    }

    window.showToast = function (message, type) {
        type = type || 'info';
        var bg = { success: 'text-bg-success', danger: 'text-bg-danger', warning: 'text-bg-warning', info: 'text-bg-primary' }[type] || 'text-bg-primary';
        var id = 't-' + Date.now();
        var html = '<div id="' + id + '" class="toast align-items-center ' + bg + ' border-0" role="alert" aria-live="assertive" aria-atomic="true">' +
            '<div class="d-flex"><div class="toast-body">' + message + '</div>' +
            '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>';
        toastContainer().insertAdjacentHTML('beforeend', html);
        var el = document.getElementById(id);
        var t = new bootstrap.Toast(el, { delay: 4000 });
        t.show();
        el.addEventListener('hidden.bs.toast', function () { el.remove(); });
    };

    window.apiFetch = function (url, options) {
        options = options || {};
        options.headers = options.headers || {};
        var m = (options.method || 'GET').toUpperCase();
        if (!(options.body instanceof FormData) && m !== 'GET' && m !== 'HEAD') {
            options.headers['Content-Type'] = options.headers['Content-Type'] || 'application/json';
            if (options.body && typeof options.body === 'object') {
                options.body = JSON.stringify(options.body);
            }
        }
        if (window.CSRF_TOKEN && m !== 'GET' && m !== 'HEAD') {
            if (options.body instanceof FormData && !options.body.has('csrf_token')) {
                options.body.append('csrf_token', window.CSRF_TOKEN);
            } else if (typeof options.body === 'string') {
                try {
                    var o = JSON.parse(options.body);
                    o.csrf_token = window.CSRF_TOKEN;
                    options.body = JSON.stringify(o);
                } catch (e) {
                    /* ignore */
                }
            }
        }
        showLoader(true);
        return fetch(url, options).then(function (r) {
            return r.text().then(function (t) {
                var j = null;
                try { j = t ? JSON.parse(t) : null; } catch (e) { j = { ok: false, message: t || 'Invalid response' }; }
                if (!r.ok && (!j || j.message === undefined)) {
                    j = j || {};
                    j.ok = false;
                    j.message = j.message || ('HTTP ' + r.status);
                }
                return j;
            });
        }).finally(function () { showLoader(false); });
    };

    window.confirmDelete = function (message, onConfirm) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: message || 'Delete this record?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash-alt me-2"></i>Yes, delete',
                cancelButtonText: 'Cancel',
                customClass: {
                    confirmButton: 'btn btn-danger rounded-pill px-4 shadow-sm mx-2',
                    cancelButton: 'btn btn-secondary rounded-pill px-4 shadow-sm mx-2'
                },
                buttonsStyling: false
            }).then(function(result) {
                if (result.isConfirmed) {
                    if (typeof onConfirm === 'function') onConfirm();
                }
            });
        } else {
            // Fallback if sweetalert isn't loaded
            if (window.confirm(message || 'Delete this record? This cannot be undone.')) {
                if (typeof onConfirm === 'function') onConfirm();
            }
        }
    };

    window.debounce = function (func, wait) {
        var timeout;
        return function () {
            var context = this, args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(function () {
                func.apply(context, args);
            }, wait);
        };
    };

    window.base = base;
})();
