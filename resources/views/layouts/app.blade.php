<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* ── Base ── */
        *, *::before, *::after { transition: background-color .25s ease, border-color .25s ease, color .15s ease; }

        body {
            background: #f0f2f7;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        /* ══════════════════════════════
           LIGHT MODE
        ══════════════════════════════ */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            z-index: 200;
            background: linear-gradient(180deg, #1a2744 0%, #1e3a5f 100%);
            box-shadow: 4px 0 20px rgba(0,0,0,.12);
            display: flex;
            flex-direction: column;
        }
        .sidebar .brand {
            padding: 1.4rem 1.5rem;
            font-size: 1.05rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: .5px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            background: rgba(255,255,255,.04);
        }
        .sidebar .brand span { color: #60a5fa; }
        .sidebar .nav-section {
            padding: .6rem 1.2rem .2rem;
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255,255,255,.3);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.65);
            padding: .55rem 1.5rem;
            font-size: .875rem;
            border-radius: 0;
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .sidebar .nav-link i { font-size: 1rem; flex-shrink: 0; }
        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.07);
        }
        .sidebar .nav-link.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(96,165,250,.25), rgba(96,165,250,.05));
            border-left: 3px solid #60a5fa;
            padding-left: calc(1.5rem - 3px);
            font-weight: 600;
        }

        .main-content { margin-left: 250px; min-height: 100vh; }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5e9f0;
            padding: .7rem 1.75rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 8px rgba(0,0,0,.05);
        }

        .stat-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 28px rgba(0,0,0,.1) !important;
        }
        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.35rem;
        }

        /* Toggle button */
        #themeToggle {
            width: 36px; height: 36px;
            border-radius: 50%;
            border: 1.5px solid #dde2ec;
            background: #f8f9fc;
            color: #555;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 1px 4px rgba(0,0,0,.08);
        }
        #themeToggle:hover { background: #eef1f8; }

        /* ══════════════════════════════
           DARK MODE  ✨
        ══════════════════════════════ */
        [data-bs-theme="dark"] body {
            background: #0d1117;
            color: #c9d1d9;
        }

        [data-bs-theme="dark"] .sidebar {
            background: linear-gradient(180deg, #0d1117 0%, #161b22 100%);
            box-shadow: 4px 0 24px rgba(0,0,0,.5);
        }
        [data-bs-theme="dark"] .sidebar .brand { background: rgba(255,255,255,.02); }
        [data-bs-theme="dark"] .sidebar .nav-link.active {
            background: linear-gradient(90deg, rgba(88,166,255,.2), rgba(88,166,255,.04));
            border-left-color: #58a6ff;
        }

        [data-bs-theme="dark"] .topbar {
            background: #161b22;
            border-bottom-color: #21262d;
            box-shadow: 0 1px 12px rgba(0,0,0,.4);
        }

        [data-bs-theme="dark"] body { background: #0d1117; }

        [data-bs-theme="dark"] .card {
            background: #161b22 !important;
            border: 1px solid #21262d !important;
            box-shadow: 0 4px 20px rgba(0,0,0,.3) !important;
        }
        [data-bs-theme="dark"] .card-header {
            background: #161b22 !important;
            border-bottom: 1px solid #21262d !important;
        }
        [data-bs-theme="dark"] .table {
            color: #c9d1d9;
        }
        [data-bs-theme="dark"] .table-light th {
            background: #1c2128 !important;
            color: #8b949e;
            border-color: #21262d !important;
        }
        [data-bs-theme="dark"] .table-hover tbody tr:hover {
            background: rgba(88,166,255,.05) !important;
        }
        [data-bs-theme="dark"] .table td, [data-bs-theme="dark"] .table th {
            border-color: #21262d;
        }
        [data-bs-theme="dark"] .modal-content {
            background: #161b22;
            border: 1px solid #30363d;
            box-shadow: 0 20px 60px rgba(0,0,0,.6);
        }
        [data-bs-theme="dark"] .modal-header { border-bottom-color: #21262d; }
        [data-bs-theme="dark"] .modal-footer { border-top-color: #21262d; }
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select {
            background: #0d1117;
            border-color: #30363d;
            color: #c9d1d9;
        }
        [data-bs-theme="dark"] .form-control:focus,
        [data-bs-theme="dark"] .form-select:focus {
            background: #0d1117;
            border-color: #58a6ff;
            box-shadow: 0 0 0 3px rgba(88,166,255,.15);
            color: #c9d1d9;
        }
        [data-bs-theme="dark"] .form-control::placeholder { color: #484f58; }
        [data-bs-theme="dark"] .btn-light {
            background: #21262d;
            border-color: #30363d;
            color: #c9d1d9;
        }
        [data-bs-theme="dark"] .btn-light:hover {
            background: #2d333b;
            border-color: #444c56;
        }
        [data-bs-theme="dark"] .alert-warning {
            background: rgba(210,153,34,.12);
            border-color: rgba(210,153,34,.3);
            color: #e3b341;
        }
        [data-bs-theme="dark"] .text-muted { color: #8b949e !important; }
        [data-bs-theme="dark"] .stat-card {
            box-shadow: 0 4px 20px rgba(0,0,0,.35) !important;
        }
        [data-bs-theme="dark"] .stat-card:hover {
            box-shadow: 0 10px 36px rgba(0,0,0,.5) !important;
        }
        [data-bs-theme="dark"] #themeToggle {
            background: #21262d;
            border-color: #30363d;
            color: #e3b341;
            box-shadow: 0 0 10px rgba(227,179,65,.15);
        }
        [data-bs-theme="dark"] #themeToggle:hover {
            background: #2d333b;
            box-shadow: 0 0 16px rgba(227,179,65,.25);
        }
        [data-bs-theme="dark"] .topbar h6 { color: #8b949e !important; }
        [data-bs-theme="dark"] .badge.bg-success-subtle {
            background: rgba(63,185,80,.15) !important;
            color: #3fb950 !important;
        }
        [data-bs-theme="dark"] .badge.bg-warning-subtle {
            background: rgba(210,153,34,.15) !important;
            color: #d29922 !important;
        }
        [data-bs-theme="dark"] .badge.bg-secondary-subtle {
            background: rgba(139,148,158,.15) !important;
            color: #8b949e !important;
        }
        [data-bs-theme="dark"] .btn-outline-primary {
            border-color: #388bfd;
            color: #388bfd;
        }
        [data-bs-theme="dark"] .btn-outline-primary:hover {
            background: rgba(56,139,253,.15);
            color: #58a6ff;
        }
        [data-bs-theme="dark"] .btn-outline-danger {
            border-color: #f85149;
            color: #f85149;
        }
        [data-bs-theme="dark"] .btn-outline-danger:hover {
            background: rgba(248,81,73,.15);
            color: #ff7b72;
        }
        [data-bs-theme="dark"] .progress {
            background: #21262d;
        }

        /* ══════════════════════════════
           EMPLOYEE MODAL DARK MODE FIXES
        ══════════════════════════════ */
        .emp-profile-panel {
            background: #f8f9fc;
            border-right: 1px solid #e5e9f0;
        }
        [data-bs-theme="dark"] .emp-profile-panel {
            background: #0d1117 !important;
            border-right: 1px solid #21262d !important;
        }

        .emp-code-field {
            background: #f8f9fc !important;
        }
        [data-bs-theme="dark"] .emp-code-field {
            background: #0d1117 !important;
            border-color: #30363d !important;
        }

        .emp-social-prefix {
            background: #fff !important;
        }
        [data-bs-theme="dark"] .emp-social-prefix {
            background: #21262d !important;
            border-color: #30363d !important;
        }

        .emp-social-btn {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .emp-social-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        [data-bs-theme="dark"] .emp-social-btn.disabled i {
            color: #6c757d !important;
        }

        /* ══════════════════════════════
           IMPORT MODAL DARK MODE FIXES
        ══════════════════════════════ */
        .import-dropzone {
            border: 2px dashed #dee2e6;
            cursor: pointer;
            transition: border-color .2s;
        }
        [data-bs-theme="dark"] .import-dropzone {
            border-color: #30363d !important;
        }
        [data-bs-theme="dark"] .import-dropzone:hover {
            border-color: #58a6ff !important;
        }

        .import-preview-table {
            max-height: 150px;
            overflow-y: auto;
            border: 1px solid #dee2e6;
        }
        [data-bs-theme="dark"] .import-preview-table {
            border-color: #21262d !important;
        }

        /* ══════════════════════════════
           GLOBAL ALERT POSITIONING
        ══════════════════════════════ */
        .alert.position-fixed {
            top: 20px !important;
            right: 20px !important;
            bottom: auto !important;
            left: auto !important;
            z-index: 9999 !important;
            min-width: 300px;
            max-width: 400px;
        }
    </style>
</head>
<body>

<x-admin.sidebar />

<div class="main-content">
    <div class="topbar d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-semibold text-muted">@yield('title', 'Dashboard')</h6>
        <div class="d-flex align-items-center gap-3">

            <button id="themeToggle" title="Toggle dark / light mode">
                <i class="bi bi-moon-fill" id="themeIcon"></i>
            </button>

            <i class="bi bi-bell text-muted" style="font-size:1.1rem;cursor:pointer;"></i>

            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                     style="width:34px;height:34px;font-size:.85rem;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <span class="small fw-semibold">{{ Auth::user()->name ?? 'Admin' }}</span>
            </div>
        </div>
    </div>

    <div class="p-4">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const html = document.documentElement;
    const btn  = document.getElementById('themeToggle');
    const icon = document.getElementById('themeIcon');

    applyTheme(localStorage.getItem('theme') || 'light');

    btn.addEventListener('click', () => {
        applyTheme(html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
    });

    function applyTheme(theme) {
        html.setAttribute('data-bs-theme', theme);
        localStorage.setItem('theme', theme);
        icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
    }

    // Global alert handler to prevent duplicates
    window.showAlert = function(type, message) {
        // Remove ALL existing alerts (both fixed and non-fixed)
        document.querySelectorAll('.alert').forEach(alert => {
            if (alert.classList.contains('position-fixed') || alert.style.position === 'fixed') {
                alert.remove();
            }
        });
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px; max-width: 400px; position: fixed;';
        alertDiv.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="bi bi-${type === 'success' ? 'check-circle-fill' : type === 'danger' ? 'exclamation-triangle-fill' : type === 'warning' ? 'exclamation-circle-fill' : 'info-circle-fill'} me-2"></i>
                <div class="flex-grow-1">${message}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        document.body.appendChild(alertDiv);
        
        // Auto dismiss after 5 seconds
        setTimeout(() => { 
            if (alertDiv.parentNode) {
                alertDiv.classList.remove('show');
                setTimeout(() => alertDiv.remove(), 150);
            }
        }, 5000);
    };

    // Intercept any alert creation and force top position
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            mutation.addedNodes.forEach(function(node) {
                if (node.nodeType === 1 && node.classList && node.classList.contains('alert')) {
                    // Force position to top if it's a fixed alert
                    if (node.classList.contains('position-fixed') || window.getComputedStyle(node).position === 'fixed') {
                        node.style.top = '20px';
                        node.style.right = '20px';
                        node.style.bottom = 'auto';
                        node.style.left = 'auto';
                        
                        // Remove other fixed alerts
                        document.querySelectorAll('.alert.position-fixed').forEach(alert => {
                            if (alert !== node) alert.remove();
                        });
                    }
                }
            });
        });
    });
    
    observer.observe(document.body, { childList: true, subtree: true });
</script>
@stack('scripts')
</body>
</html>
