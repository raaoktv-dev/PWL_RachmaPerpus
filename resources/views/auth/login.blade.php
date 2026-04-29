<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PerpusRachma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --glass-bg: rgba(255,255,255,0.12);
            --glass-border: rgba(255,255,255,0.22);
            --primary-gradient: linear-gradient(135deg, #ff416c, #ff4b2b);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(-45deg, #0f2027, #203a43, #2c5364, #1a1a2e);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        @keyframes gradientBG {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating orbs decoration */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.25;
            pointer-events: none;
            animation: float 8s ease-in-out infinite;
        }
        .orb-1 { width: 400px; height: 400px; background: #ff416c; top: -100px; left: -100px; animation-delay: 0s; }
        .orb-2 { width: 300px; height: 300px; background: #4776e6; bottom: -80px; right: -80px; animation-delay: 3s; }
        .orb-3 { width: 200px; height: 200px; background: #8e54e9; top: 50%; left: 50%; animation-delay: 6s; }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50%       { transform: translateY(-30px); }
        }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
            padding: 1.5rem;
            position: relative;
            z-index: 10;
        }

        .login-card {
            background: var(--glass-bg);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
            padding: 2.5rem 2rem;
            animation: slideUp 0.6s ease forwards;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .brand-logo {
            width: 64px; height: 64px;
            background: var(--primary-gradient);
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; margin: 0 auto 1.2rem;
            box-shadow: 0 8px 25px rgba(255, 65, 108, 0.4);
            animation: pulse 3s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { box-shadow: 0 8px 25px rgba(255,65,108,0.4); }
            50%       { box-shadow: 0 8px 40px rgba(255,65,108,0.7); }
        }

        .login-title {
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 0.3rem;
        }
        .login-subtitle {
            text-align: center;
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        .form-label {
            font-weight: 500;
            letter-spacing: 0.4px;
            color: rgba(255,255,255,0.9);
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
        }

        .input-icon-wrapper {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 14px; top: 50%; transform: translateY(-50%);
            color: rgba(255,255,255,0.5);
            font-size: 1rem;
            pointer-events: none;
        }
        .form-control {
            background: rgba(255,255,255,0.08);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: #fff;
            padding: 0.75rem 1rem 0.75rem 2.8rem;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            background: rgba(255,255,255,0.15);
            border-color: rgba(255,75,100,0.7);
            color: #fff;
            box-shadow: 0 0 0 4px rgba(255,65,108,0.15);
        }
        .form-control::placeholder { color: rgba(255,255,255,0.35); }

        /* Toggle password */
        .toggle-password {
            position: absolute;
            right: 14px; top: 50%; transform: translateY(-50%);
            background: none; border: none;
            color: rgba(255,255,255,0.5);
            cursor: pointer; padding: 0;
            transition: color 0.2s;
        }
        .toggle-password:hover { color: #fff; }

        .invalid-feedback {
            color: #ff8a8a;
            font-size: 0.82rem;
            margin-top: 0.35rem;
            display: block;
        }
        .alert-danger {
            background: rgba(220,53,69,0.2);
            border: 1px solid rgba(220,53,69,0.4);
            color: #ff8a8a;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }

        .btn-login {
            background: var(--primary-gradient);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            padding: 0.85rem;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(255,65,108,0.35);
            letter-spacing: 0.5px;
        }
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255,65,108,0.5);
            color: #fff;
        }
        .btn-login:active { transform: translateY(-1px); }

        .form-check-input:checked {
            background-color: #ff416c;
            border-color: #ff416c;
        }
        .form-check-label { color: rgba(255,255,255,0.7); font-size: 0.88rem; }

        .divider {
            display: flex; align-items: center; gap: 1rem;
            color: rgba(255,255,255,0.3); font-size: 0.8rem;
            margin: 1.5rem 0 1rem;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255,255,255,0.15);
        }

        .demo-accounts {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 1rem;
            font-size: 0.82rem;
            color: rgba(255,255,255,0.65);
        }
        .demo-accounts .badge-role {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-petugas { background: rgba(255,65,108,0.25); color: #ff8a8a; }
        .badge-anggota { background: rgba(71,118,230,0.25); color: #90b4ff; }

        .demo-row {
            display: flex; align-items: center; gap: 0.5rem;
            padding: 0.35rem 0;
            cursor: pointer;
            transition: color 0.2s;
        }
        .demo-row:hover { color: rgba(255,255,255,0.9); }
    </style>
</head>
<body>
    <!-- Floating Orbs -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="login-wrapper">
        <div class="login-card">
            <!-- Brand -->
            <div class="brand-logo">
                <i class="bi bi-book-half"></i>
            </div>
            <h1 class="login-title">PerpusRachma</h1>
            <p class="login-subtitle">Masuk ke sistem perpustakaan digital</p>

            <!-- Error Alert -->
            @if($errors->has('email'))
                <div class="alert-danger mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->first('email') }}
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('login.submit') }}" id="login-form">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-envelope input-icon"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autofocus
                            autocomplete="email"
                        >
                    </div>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-lock input-icon"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword()" id="toggle-btn">
                            <i class="bi bi-eye" id="toggle-icon"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                </div>

                <button type="submit" class="btn-login" id="login-btn">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sekarang
                </button>
            </form>

            <!-- Demo Accounts -->
            <div class="divider">Akun Demo</div>
            <div class="demo-accounts">
                <div class="demo-row" onclick="fillDemo('petugas@perpus.com','petugas123')">
                    <span class="badge-role badge-petugas">Petugas</span>
                    <span>petugas@perpus.com</span>
                    <span class="ms-auto" style="color:rgba(255,255,255,.4)">/ petugas123</span>
                </div>
                <div class="demo-row mt-1" onclick="fillDemo('anggota@perpus.com','anggota123')">
                    <span class="badge-role badge-anggota">Anggota</span>
                    <span>anggota@perpus.com</span>
                    <span class="ms-auto" style="color:rgba(255,255,255,.4)">/ anggota123</span>
                </div>
                <p class="mb-0 mt-2" style="font-size:0.75rem;color:rgba(255,255,255,.3)">
                    <i class="bi bi-info-circle me-1"></i>Klik baris di atas untuk mengisi otomatis
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const pwd  = document.getElementById('password');
            const icon = document.getElementById('toggle-icon');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                pwd.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }

        function fillDemo(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }

        // Loading state on submit
        document.getElementById('login-form').addEventListener('submit', function () {
            const btn = document.getElementById('login-btn');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Masuk...';
            btn.disabled = true;
        });
    </script>
</body>
</html>
