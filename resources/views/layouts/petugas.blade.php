<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — PerpusRachma Petugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 260px;
            --glass-bg: rgba(255,255,255,0.1);
            --glass-border: rgba(255,255,255,0.18);
            --primary: #ff416c;
            --primary-gradient: linear-gradient(135deg,#ff416c,#ff4b2b);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(-45deg, #0f2027, #203a43, #2c5364, #1a1a2e);
            background-size: 400% 400%;
            animation: gradientBG 18s ease infinite;
            color: #fff;
            min-height: 100vh;
        }
        @keyframes gradientBG {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: rgba(0,0,0,0.35);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid var(--glass-border);
            display: flex; flex-direction: column;
            z-index: 200;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 1.5rem 1.5rem 1rem;
            border-bottom: 1px solid var(--glass-border);
        }
        .sidebar-brand a {
            display: flex; align-items: center; gap: 0.75rem;
            text-decoration: none; color: #fff;
            font-weight: 700; font-size: 1.2rem;
        }
        .brand-icon {
            width: 42px; height: 42px;
            background: var(--primary-gradient);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            box-shadow: 0 4px 15px rgba(255,65,108,0.4);
            flex-shrink: 0;
        }
        .brand-sub { font-size: 0.7rem; color: rgba(255,255,255,0.5); font-weight: 400; display: block; margin-top: -2px; }

        /* User info in sidebar */
        .sidebar-user {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--glass-border);
            display: flex; align-items: center; gap: 0.75rem;
        }
        .user-avatar {
            width: 38px; height: 38px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 1rem;
            flex-shrink: 0;
        }
        .user-name  { font-weight: 600; font-size: 0.9rem; line-height: 1.2; }
        .user-role  { font-size: 0.75rem; color: rgba(255,255,255,0.5); }

        .sidebar-nav {
            flex: 1;
            padding: 1rem 0.75rem;
            overflow-y: auto;
        }
        .nav-section-label {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.35);
            padding: 0.75rem 0.75rem 0.35rem;
            font-weight: 600;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.7rem 0.75rem;
            border-radius: 12px;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            transition: all 0.25s ease;
            margin-bottom: 2px;
        }
        .sidebar-link i { font-size: 1.1rem; width: 20px; text-align: center; flex-shrink: 0; }
        .sidebar-link:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        .sidebar-link.active {
            background: var(--primary-gradient);
            color: #fff;
            box-shadow: 0 4px 15px rgba(255,65,108,0.35);
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--glass-border);
        }
        .btn-logout {
            display: flex; align-items: center; gap: 0.75rem;
            width: 100%;
            padding: 0.65rem 0.75rem;
            border-radius: 12px;
            color: rgba(255,255,255,0.7);
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            font-family: 'Outfit', sans-serif;
            font-size: 0.92rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.25s ease;
            text-decoration: none;
        }
        .btn-logout:hover {
            background: rgba(220,53,69,0.25);
            border-color: rgba(220,53,69,0.4);
            color: #ff8a8a;
        }

        /* ── Main Content ── */
        .main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        /* Top bar */
        .topbar {
            background: rgba(0,0,0,0.2);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--glass-border);
            padding: 1rem 2rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .topbar-title { font-size: 1.3rem; font-weight: 700; }
        .topbar-breadcrumb { font-size: 0.82rem; color: rgba(255,255,255,0.5); margin-top: 2px; }

        .page-content { padding: 2rem; flex: 1; }

        /* ── Cards & UI ── */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            padding: 2rem;
        }

        .stat-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--primary-gradient);
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.3); }
        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        .stat-value { font-size: 2.2rem; font-weight: 800; line-height: 1; }
        .stat-label { color: rgba(255,255,255,0.6); font-size: 0.88rem; margin-top: 0.25rem; }

        /* Form controls */
        .form-label { font-weight: 500; color: rgba(255,255,255,0.9); font-size: 0.9rem; margin-bottom: 0.4rem; }
        .input-icon-wrapper { position: relative; }
        .input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: rgba(255,255,255,0.4); pointer-events: none; }
        .form-control, .form-select {
            background: rgba(255,255,255,0.08);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: #fff;
            padding: 0.75rem 1rem;
            font-family: 'Outfit', sans-serif;
            transition: all 0.3s;
        }
        .form-control.with-icon { padding-left: 2.8rem; }
        .form-control:focus, .form-select:focus {
            background: rgba(255,255,255,0.14);
            border-color: rgba(255,65,108,0.6);
            color: #fff;
            box-shadow: 0 0 0 4px rgba(255,65,108,0.12);
        }
        .form-control::placeholder { color: rgba(255,255,255,0.3); }
        .form-select option { background: #1e3c72; color: #fff; }
        .invalid-feedback { color: #ff8a8a; font-size: 0.82rem; margin-top: 0.3rem; display: block; }

        /* Buttons */
        .btn {
            border-radius: 10px;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            letter-spacing: 0.3px;
            transition: all 0.3s ease;
            display: inline-flex; align-items: center; gap: 0.5rem;
        }
        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            box-shadow: 0 4px 15px rgba(255,65,108,0.3);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(255,65,108,0.45); }
        .btn-outline-light { border: 1px solid var(--glass-border); background: transparent; color: rgba(255,255,255,0.8); }
        .btn-outline-light:hover { background: rgba(255,255,255,0.1); color: #fff; transform: translateY(-2px); }
        .btn-outline-warning { border-color: rgba(255,193,7,0.5); color: #ffc107; background: transparent; }
        .btn-outline-warning:hover { background: rgba(255,193,7,0.15); color: #ffc107; }
        .btn-outline-danger { border-color: rgba(220,53,69,0.5); color: #ff8a8a; background: transparent; }
        .btn-outline-danger:hover { background: rgba(220,53,69,0.15); color: #ff8a8a; }

        /* Table */
        .table { color: #fff; margin-bottom: 0; }
        .table thead th {
            background: rgba(255,255,255,0.05);
            border-bottom: 1px solid var(--glass-border);
            font-size: 0.8rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 1px;
            color: rgba(255,255,255,0.6); padding: 1rem;
        }
        .table td { border-color: rgba(255,255,255,0.06); vertical-align: middle; padding: 0.9rem 1rem; }
        .table tbody tr { transition: background 0.2s; }
        .table tbody tr:hover { background: rgba(255,255,255,0.04); }

        /* Alerts */
        .alert-success {
            background: rgba(40,167,69,0.18);
            border: 1px solid rgba(40,167,69,0.3);
            color: #6fdb8f;
            border-radius: 12px;
        }
        .alert-danger-custom {
            background: rgba(220,53,69,0.18);
            border: 1px solid rgba(220,53,69,0.3);
            color: #ff8a8a;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
        }
        .cover-img-table {
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.25);
            object-fit: cover;
            transition: transform 0.3s;
        }
        .cover-img-table:hover { transform: scale(1.15); }

        /* File input */
        input[type="file"]::file-selector-button {
            background: rgba(255,255,255,0.15);
            border: none; color: #fff;
            padding: 0.4rem 1rem; border-radius: 8px;
            cursor: pointer; margin-right: 0.75rem;
            transition: background 0.25s;
        }
        input[type="file"]::file-selector-button:hover { background: rgba(255,255,255,0.25); }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 3px; }

        /* Mobile */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <a href="{{ route('petugas.dashboard') }}">
                <div class="brand-icon"><i class="bi bi-book-half"></i></div>
                <div>
                    PerpusRachma
                    <span class="brand-sub">Panel Petugas</span>
                </div>
            </a>
        </div>

        <div class="sidebar-user">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role"><i class="bi bi-shield-check me-1" style="color:#ff8a8a"></i>Petugas</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Utama</div>
            <a href="{{ route('petugas.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="nav-section-label mt-2">Manajemen</div>
            <a href="{{ route('petugas.bukus.index') }}"
               class="sidebar-link {{ request()->routeIs('petugas.bukus*') ? 'active' : '' }}">
                <i class="bi bi-book"></i> Manajemen Buku
            </a>
            <a href="{{ route('petugas.users.index') }}"
               class="sidebar-link {{ request()->routeIs('petugas.users*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Manajemen User
            </a>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-left"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div>
                <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
                <div class="topbar-breadcrumb">@yield('breadcrumb', 'Beranda / Dashboard')</div>
            </div>
            <div class="d-flex align-items-center gap-2">
                @yield('topbar-actions')
            </div>
        </div>

        <!-- Page Content -->
        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success d-flex align-items-center alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert-danger-custom d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
