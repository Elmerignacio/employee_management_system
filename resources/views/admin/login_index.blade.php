<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        *, *::before, *::after { transition: background-color .25s ease, border-color .25s ease, color .15s ease; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a2744 0%, #1e3a5f 60%, #0d1b2e 100%);
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 18px;
            box-shadow: 0 24px 64px rgba(0,0,0,.35);
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, #1a2744, #1e3a5f);
            padding: 2rem 2rem 1.5rem;
            text-align: center;
        }

        .login-header .brand-icon {
            width: 60px; height: 60px;
            border-radius: 16px;
            background: rgba(96,165,250,.15);
            border: 1.5px solid rgba(96,165,250,.3);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: #60a5fa;
            margin-bottom: .75rem;
        }

        .login-body {
            padding: 2rem;
            background: #fff;
        }

        .form-control {
            border-radius: 10px;
            padding: .65rem 1rem;
            font-size: .9rem;
        }
        .form-control:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(96,165,250,.15);
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            background: #f8f9fc;
            border-color: #dee2e6;
            color: #6c757d;
        }
        .input-group .form-control { border-radius: 0 10px 10px 0; }
        .input-group .toggle-pw { border-radius: 0 10px 10px 0; cursor: pointer; }

        .btn-login {
            background: linear-gradient(135deg, #1a2744, #1e3a5f);
            border: none;
            border-radius: 10px;
            padding: .7rem;
            font-weight: 600;
            letter-spacing: .3px;
            color: #fff;
            transition: opacity .2s, transform .15s;
        }
        .btn-login:hover { opacity: .9; transform: translateY(-1px); color: #fff; }
        .btn-login:active { transform: translateY(0); }

        /* Dark mode */
        [data-bs-theme="dark"] body { background: linear-gradient(135deg, #0d1117 0%, #161b22 100%); }
        [data-bs-theme="dark"] .login-body {
            background: #161b22;
            color: #c9d1d9;
        }
        [data-bs-theme="dark"] .form-control {
            background: #0d1117;
            border-color: #30363d;
            color: #c9d1d9;
        }
        [data-bs-theme="dark"] .form-control:focus {
            background: #0d1117;
            border-color: #58a6ff;
            box-shadow: 0 0 0 3px rgba(88,166,255,.15);
            color: #c9d1d9;
        }
        [data-bs-theme="dark"] .form-control::placeholder { color: #484f58; }
        [data-bs-theme="dark"] .input-group-text {
            background: #21262d;
            border-color: #30363d;
            color: #8b949e;
        }
        [data-bs-theme="dark"] .form-label { color: #c9d1d9; }
        [data-bs-theme="dark"] .text-muted { color: #8b949e !important; }

        #themeToggle {
            position: fixed;
            top: 1rem; right: 1rem;
            width: 36px; height: 36px;
            border-radius: 50%;
            border: 1.5px solid rgba(255,255,255,.2);
            background: rgba(255,255,255,.1);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            cursor: pointer;
            backdrop-filter: blur(6px);
        }
        #themeToggle:hover { background: rgba(255,255,255,.2); }
    </style>
</head>
<body>

<button id="themeToggle" title="Toggle theme">
    <i class="bi bi-moon-fill" id="themeIcon"></i>
</button>

<div class="login-card card">
    <div class="login-header">
        <div class="brand-icon"><i class="bi bi-shield-lock-fill"></i></div>
        <h5 class="text-white fw-bold mb-1">Admin Portal</h5>
        <p class="text-white-50 small mb-0">Employee Management System</p>
    </div>

    <div class="login-body">
        @if(session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2 py-2 mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span class="small">{{ session('error') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}" id="loginForm">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold small">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="admin@example.com"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold small">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Enter your password"
                        required
                    >
                    <button type="button" class="btn btn-outline-secondary toggle-pw" id="togglePw" tabindex="-1">
                        <i class="bi bi-eye-fill" id="pwIcon"></i>
                    </button>
                </div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Remember me</label>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100" id="loginBtn">
                <span id="loginText"><i class="bi bi-box-arrow-in-right me-2"></i>Sign In</span>
                <span id="loginSpinner" class="d-none">
                    <span class="spinner-border spinner-border-sm me-2" role="status"></span>Signing in...
                </span>
            </button>
        </form>

        <p class="text-center text-muted small mt-3 mb-0">
            &copy; {{ date('Y') }} Employee Management System
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Theme toggle
    const html = document.documentElement;
    const btn  = document.getElementById('themeToggle');
    const icon = document.getElementById('themeIcon');
    applyTheme(localStorage.getItem('theme') || 'light');
    btn.addEventListener('click', () => applyTheme(html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark'));
    function applyTheme(t) {
        html.setAttribute('data-bs-theme', t);
        localStorage.setItem('theme', t);
        icon.className = t === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
    }

    // Password toggle
    document.getElementById('togglePw').addEventListener('click', function () {
        const pw = document.getElementById('password');
        const ic = document.getElementById('pwIcon');
        if (pw.type === 'password') {
            pw.type = 'text';
            ic.className = 'bi bi-eye-slash-fill';
        } else {
            pw.type = 'password';
            ic.className = 'bi bi-eye-fill';
        }
    });

    // Loading state on submit
    document.getElementById('loginForm').addEventListener('submit', function () {
        document.getElementById('loginText').classList.add('d-none');
        document.getElementById('loginSpinner').classList.remove('d-none');
        document.getElementById('loginBtn').disabled = true;
    });
</script>
</body>
</html>
