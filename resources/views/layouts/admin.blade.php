<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Komunitas KBGG C'19</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        :root {
            --kbgg-gold: #d4af37;
            --kbgg-dark: #101114;
            --kbgg-dark-2: #1a1c21;
        }
        .main-header.navbar {
            background: var(--kbgg-dark);
            border-bottom: 1px solid #2a2d35;
        }
        .main-header .nav-link,
        .main-header .navbar-nav .nav-link {
            color: var(--kbgg-gold) !important;
        }
        .main-header .nav-link:hover {
            color: #f5d56a !important;
        }
        .main-sidebar {
            background: var(--kbgg-dark-2) !important;
        }
        .brand-link {
            background: linear-gradient(90deg, #0f0f11, #1a1a1f);
            color: #ffffff;
            border-bottom: 1px solid #2a2d35 !important;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.8rem 0.9rem;
        }
        .brand-link:hover {
            color: #ffffff;
            background: linear-gradient(90deg, #121318, #202228);
        }
        .brand-image-kbgg {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--kbgg-gold);
        }
        .brand-text {
            color: var(--kbgg-gold) !important;
            font-weight: 700 !important;
            font-size: 0.95rem;
            line-height: 1.2;
        }
        .nav-sidebar .nav-link.active {
            background-color: var(--kbgg-gold) !important;
            color: #111 !important;
            font-weight: 700;
        }
        .nav-sidebar .nav-link.active .nav-icon {
            color: #111 !important;
        }
        .nav-sidebar .nav-link:not(.active):hover {
            background-color: rgba(212, 175, 55, 0.15) !important;
            color: #f2d170 !important;
        }
        .content-wrapper {
            background: #f4f6f9;
        }
        .small-box .icon {
            top: 10px;
            right: 10px;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <img src="{{ asset('images/logo-kbgg-c19.png') }}" alt="Logo KBGG C19" style="width:28px;height:28px;border-radius:50%;object-fit:cover;border:1px solid #d4af37;margin-top:6px;">
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('dashboard.index') }}" class="nav-link">Dashboard</a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('anggota.index') }}" class="nav-link">Anggota</a>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto"></ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="/" class="brand-link">
            <img src="{{ asset('images/logo-kbgg-c19.png') }}" alt="Logo KBGG C19" class="brand-image-kbgg">
            <span class="brand-text">KBGG C'19<br><small style="color:#fff;font-weight:500;">Jakarta Barat</small></span>
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item">
                        <a href="{{ route('dashboard.index') }}" class="nav-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-pie"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('anggota.index') }}" class="nav-link {{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Anggota</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('dashboard.index') }}#kehadiran" class="nav-link">
                            <i class="nav-icon fas fa-user-check"></i>
                            <p>Kehadiran</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('dashboard.index') }}#kas" class="nav-link">
                            <i class="nav-icon fas fa-wallet"></i>
                            <p>Uang Kas</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>@yield('title', 'Dashboard')</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <div class="float-end d-none d-sm-inline">Versi 1.0</div>
        <strong>© 2024 Komunitas KBGG C'19.</strong> Semua hak dilindungi.
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
