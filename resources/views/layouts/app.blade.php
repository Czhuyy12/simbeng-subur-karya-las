<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - SUBUR KARYA LAS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #a71920;
            --primary-hover: #871218;
            --primary-soft: rgba(167, 25, 32, 0.10);
            --sidebar-bg: #18181b;
            --sidebar-surface: #27272a;
            --bg-canvas: #f4f5f7;
            --text-main: #18181b;
            --text-muted: #71717a;
            --border-subtle: #e4e4e7;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-canvas);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
            margin: 0;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1c1b1f 0%, #141316 100%);
            color: #ffffff;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
        }

        .brand {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .brand-name {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0.6px;
            color: #ffffff;
            line-height: 1.25;
        }

        .brand-line {
            width: 44px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), #dc2626);
            border-radius: 999px;
            margin-top: 10px;
        }

        .brand-desc {
            font-size: 12px;
            line-height: 1.5;
            color: #a1a1aa;
            margin-top: 12px;
        }

        .sidebar-label {
            color: #71717a;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            padding: 20px 20px 8px;
        }

        .sidebar nav {
            padding: 6px 12px 24px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #d4d4d8;
            text-decoration: none;
            padding: 11px 14px;
            margin-bottom: 4px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.18s ease;
        }

        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.07);
            color: #ffffff;
            transform: translateX(2px);
        }

        .sidebar a.active {
            background: linear-gradient(90deg, var(--primary) 0%, #8e151b 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(167, 25, 32, 0.32);
        }

        .menu-icon {
            width: 20px;
            height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        /* ================= TOPBAR & MAIN AREA ================= */
        .main-area {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            min-height: 74px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            padding: 14px 28px;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .topbar h5 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.01em;
        }

        .topbar small {
            font-size: 12px;
            color: var(--text-muted);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--primary-soft);
            border: 1px solid rgba(167, 25, 32, 0.2);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
        }

        .user-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-main);
            line-height: 1.25;
        }

        .user-role {
            font-size: 11.5px;
            color: var(--text-muted);
        }

        .btn-logout {
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            padding: 6px 12px;
            transition: all 0.15s ease;
        }

        /* ================= CONTENT & GLOBAL UI POLISH ================= */
        .content {
            padding: 28px;
            flex: 1;
        }

        .card {
            border: 1px solid var(--border-subtle) !important;
            border-radius: 14px !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04) !important;
            background-color: #ffffff;
        }

        .table {
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            background-color: #f8fafc !important;
            color: #475569 !important;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 12px 14px;
            border-top: 1px solid var(--border-subtle);
            border-bottom: 1px solid var(--border-subtle);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 12px 14px;
            font-size: 13.5px;
            color: #27272a;
            border-bottom: 1px solid #f1f5f9;
        }

        .table tbody tr:hover {
            background-color: #fafafa;
        }

        /* Cegah tombol aksi menumpuk ke bawah & rapikan jarak */
        .table td:last-child,
        .aksi-group {
            white-space: nowrap;
        }

        .table td:last-child .btn,
        .table td:last-child button,
        .table td:last-child a.btn {
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 10px;
        }

        .badge {
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 11.5px;
        }

        .alert {
            border: 1px solid transparent;
            border-radius: 12px;
            font-size: 13.5px;
            padding: 12px 16px;
        }

        .alert-success {
            background-color: #ecfdf5;
            border-color: #a7f3d0;
            color: #065f46;
        }

        .alert-danger {
            background-color: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        /* ================= RESPONSIVE MOBILE ================= */
        @media (max-width: 767.98px) {
            .sidebar {
                min-height: auto;
            }

            .brand {
                padding: 16px 18px;
            }

            .brand-desc {
                display: none;
            }

            .sidebar-label {
                display: none;
            }

            .sidebar nav {
                display: flex;
                flex-wrap: wrap;
                gap: 6px;
                padding: 10px 14px 14px;
            }

            .sidebar a {
                padding: 8px 12px;
                margin-bottom: 0;
                font-size: 12.5px;
            }

            .topbar {
                padding: 14px 16px;
                flex-wrap: wrap;
            }

            .content {
                padding: 16px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar p-0">

            <div class="brand">
                <div class="brand-name">SUBUR KARYA LAS</div>
                <div class="brand-line"></div>
                <div class="brand-desc">
                    Sistem Informasi Manajemen Proyek dan RAB Bengkel Las
                </div>
            </div>

            <div class="sidebar-label">Menu Utama</div>

            <nav>
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="menu-icon">▦</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('projects.index') }}"
                   class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">
                    <span class="menu-icon">▣</span>
                    <span>Data Proyek</span>
                </a>

                <a href="{{ route('rab-categories.index') }}"
                   class="{{ request()->routeIs('rab-categories.*') ? 'active' : '' }}">
                    <span class="menu-icon">▤</span>
                    <span>Kategori RAB</span>
                </a>

                <a href="{{ route('rab-items.index') }}"
                   class="{{ request()->routeIs('rab-items.*') ? 'active' : '' }}">
                    <span class="menu-icon">▧</span>
                    <span>Rincian RAB</span>
                </a>

                <a href="{{ route('schedule-items.index') }}"
                   class="{{ request()->routeIs('schedule-items.*') ? 'active' : '' }}">
                    <span class="menu-icon">◷</span>
                    <span>Jadwal Pekerjaan</span>
                </a>

                @if(auth()->check() && auth()->user()->role === 'admin')
                    <div class="sidebar-label">Pengaturan</div>

                    <a href="{{ route('users.index') }}"
                       class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <span class="menu-icon">♙</span>
                        <span>Akun Pengguna</span>
                    </a>
                @endif
            </nav>

        </aside>

        <main class="col-md-9 col-lg-10 p-0 main-area">

            <header class="topbar">

                <div>
                    <h5 class="mb-0">@yield('page-title', 'Dashboard')</h5>
                    <small>Sistem Informasi SUBUR KARYA LAS</small>
                </div>

                <div class="user-info">

                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div class="d-none d-sm-block">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">
                            {{ ucfirst(Auth::user()->role) }}
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="ms-1 mb-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm btn-logout">
                            Logout
                        </button>
                    </form>

                </div>

            </header>

            <section class="content">

                @if(session('success'))
                    <div class="alert alert-success mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')

            </section>

        </main>

    </div>
</div>

@stack('scripts')
</body>
</html>