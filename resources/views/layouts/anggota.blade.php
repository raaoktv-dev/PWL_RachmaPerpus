<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Koleksi Buku') — PerpusRachma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --glass-bg: rgba(255,255,255,0.1);
            --glass-border: rgba(255,255,255,0.18);
            --accent-gradient: linear-gradient(135deg,#4776e6,#8e54e9);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(-45deg, #0f2027, #203a43, #2c5364, #1a1a2e);
            background-size: 400% 400%;
            animation: gradientBG 18s ease infinite;
            color: #fff;
            min-height: 100vh;
            display: flex; flex-direction: column;
        }
        @keyframes gradientBG {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Navbar */
        .navbar {
            background: rgba(0,0,0,0.25);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--glass-border);
            padding: 0.9rem 0;
        }
        .navbar-brand {
            font-weight: 700; font-size: 1.3rem; color: #fff !important;
            display: flex; align-items: center; gap: 0.6rem;
        }
        .brand-icon {
            width: 36px; height: 36px;
            background: var(--accent-gradient);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
        }
        .nav-user-badge {
            background: rgba(255,255,255,0.1);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            padding: 0.4rem 1rem;
            display: flex; align-items: center; gap: 0.5rem;
            font-size: 0.88rem;
            color: rgba(255,255,255,0.85);
        }
        .user-dot {
            width: 28px; height: 28px;
            background: var(--accent-gradient);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.8rem;
        }
        .btn-logout-nav {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            color: rgba(255,255,255,0.75);
            border-radius: 30px;
            padding: 0.4rem 1rem;
            font-family: 'Outfit', sans-serif;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.25s;
            display: flex; align-items: center; gap: 0.4rem;
        }
        .btn-logout-nav:hover {
            background: rgba(220,53,69,0.2);
            border-color: rgba(220,53,69,0.4);
            color: #ff8a8a;
        }

        .page-content { flex: 1; padding: 2rem 0; }

        /* Book Card */
        .book-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 18px;
            overflow: hidden;
            transition: all 0.35s ease;
            height: 100%;
        }
        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
            border-color: rgba(255,255,255,0.3);
        }
        .book-cover {
            width: 100%; height: 220px;
            object-fit: cover;
            display: block;
        }
        .book-cover-placeholder {
            width: 100%; height: 220px;
            background: rgba(255,255,255,0.06);
            display: flex; align-items: center; justify-content: center;
            font-size: 3rem; color: rgba(255,255,255,0.2);
        }
        .book-body { padding: 1.2rem; }
        .book-title { font-size: 1rem; font-weight: 700; margin-bottom: 0.5rem; line-height: 1.35; }
        .book-meta { font-size: 0.8rem; color: rgba(255,255,255,0.55); display: flex; align-items: center; gap: 0.4rem; margin-bottom: 0.3rem; }
        .book-year {
            display: inline-block;
            background: rgba(71,118,230,0.25);
            color: #90b4ff;
            border-radius: 20px;
            padding: 2px 10px;
            font-size: 0.75rem; font-weight: 600;
        }

        /* Alert */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 2rem;
        }

        .empty-state {
            text-align: center; padding: 4rem 2rem;
            color: rgba(255,255,255,0.4);
        }
        .empty-state i { font-size: 4rem; margin-bottom: 1rem; display: block; }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 3px; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('anggota.dashboard') }}">
                <div class="brand-icon"><i class="bi bi-book-half"></i></div>
                PerpusRachma
            </a>
            <div class="ms-auto d-flex align-items-center gap-2">
                <div class="nav-user-badge d-none d-sm-flex">
                    <div class="user-dot">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <span>{{ auth()->user()->name }}</span>
                    <span style="color:rgba(255,255,255,.35)">· Anggota</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout-nav">
                        <i class="bi bi-box-arrow-left"></i>
                        <span class="d-none d-sm-inline">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="page-content">
        <div class="container">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
