<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Dashboard Petugas') — PustakaKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">

    <style>
        :root {
            --paper: #F5F7FA;
            --paper-well: #EAF0F6;
            --surface: #FFFFFF;
            --ink: #0F172A;
            --ink-muted: #526071;
            --line: #E2E8F0;
            --forest: #1D4ED8;
            --forest-hover: #1E40AF;
            --forest-soft: #EFF6FF;
            --bs-body-font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --bs-primary: #1D4ED8;
            --bs-primary-rgb: 29, 78, 216;
            --primary-blue: #1D4ED8;
            --primary-dark: #1E40AF;
            --primary-light: #EFF6FF;
            --primary-border: #BFDBFE;
            --bg-body: #F5F7FA;
            --card-border: #E2E8F0;
            --text-dark: #0F172A;
            --text-muted: #526071;
        }

        body {
            background-color: var(--paper);
            color: var(--ink);
            font-family: var(--bs-body-font-family);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .font-display {
            font-family: 'Fraunces', Georgia, serif;
            letter-spacing: -0.02em;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--surface);
            border-right: 1px solid var(--line);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 1.15rem 1.35rem;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .sidebar-brand .logo-icon {
            width: 38px;
            height: 38px;
            background: var(--forest);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.15rem;
        }

        .sidebar-brand h6 {
            margin: 0;
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--ink);
            line-height: 1.15;
        }

        .sidebar-brand small {
            color: var(--ink-muted);
            font-size: 0.72rem;
        }

        .sidebar-menu {
            padding: 0.9rem 0.75rem;
            flex-grow: 1;
            overflow-y: auto;
        }

        .menu-header {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #8C857A;
            font-weight: 700;
            padding: 0.8rem 0.75rem 0.35rem 0.75rem;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.6rem 0.85rem;
            color: var(--ink-muted);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.88rem;
            transition: background-color 0.15s ease, color 0.15s ease;
            margin-bottom: 2px;
        }

        .nav-link-custom i {
            font-size: 1.05rem;
            color: #8C857A;
            transition: color 0.15s ease;
        }

        .nav-link-custom:hover {
            color: var(--ink);
            background-color: var(--paper);
        }

        .nav-link-custom:hover i {
            color: var(--forest);
        }

        .nav-link-custom.active {
            color: var(--forest);
            background-color: var(--forest-soft);
            font-weight: 600;
        }

        .nav-link-custom.active i {
            color: var(--forest);
        }

        /* Main Content */
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .top-navbar {
            background: rgba(245, 247, 250, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--line);
            padding: 0.8rem 1.75rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .top-navbar h5 {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            color: var(--ink);
            font-size: 1.2rem;
        }

        .content-body {
            padding: 1.75rem;
            flex-grow: 1;
        }

        /* Cards */
        .card-custom {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 14px;
        }

        .card-header-custom {
            background-color: var(--surface);
            border-bottom: 1px solid var(--line);
            padding: 1rem 1.25rem;
            border-radius: 14px 14px 0 0 !important;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Buttons */
        .btn-primary-blue {
            background-color: var(--forest);
            border-color: var(--forest);
            color: #ffffff;
            font-weight: 600;
            border-radius: 9px;
            padding: 0.5rem 1rem;
        }

        .btn-primary-blue:hover {
            background-color: var(--forest-hover);
            border-color: var(--forest-hover);
            color: #ffffff;
        }

        .btn-light-blue {
            background-color: var(--forest-soft);
            color: var(--forest);
            border: 1px solid var(--primary-border);
            font-weight: 600;
            border-radius: 8px;
        }

        .btn-light-blue:hover {
            background-color: #DBEAFE;
            color: var(--forest-hover);
        }

        .btn-primary {
            background-color: var(--forest);
            border-color: var(--forest);
        }
        .btn-primary:hover {
            background-color: var(--forest-hover);
            border-color: var(--forest-hover);
        }

        /* Badges */
        .badge-soft-primary {
            background-color: var(--forest-soft);
            color: var(--forest);
            font-weight: 600;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
        }

        .badge-soft-success {
            background-color: #DCFCE7;
            color: #15803D;
            font-weight: 600;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
        }

        .badge-soft-warning {
            background-color: #FEF3C7;
            color: #9A3412;
            font-weight: 600;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
        }

        .badge-soft-danger {
            background-color: #FEE2E2;
            color: #991B1B;
            font-weight: 600;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
        }

        /* Tables */
        .table thead th {
            background-color: #F8FAFC;
            color: var(--ink-muted);
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
            border-bottom: 1px solid var(--line);
            padding: 0.75rem 1rem;
        }

        .table tbody td {
            padding: 0.85rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #F1F5F9;
            color: var(--ink);
            font-size: 0.88rem;
        }

        .form-control, .form-select { border-color: var(--line); }
        .form-control:focus, .form-select:focus {
            border-color: var(--forest);
            box-shadow: 0 0 0 3px rgba(27, 67, 50, 0.1);
        }

        .action-buttons {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            white-space: nowrap;
        }

        .action-buttons form {
            display: inline-flex;
            margin: 0;
        }

        .action-buttons .btn {
            min-width: 38px;
            min-height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px !important;
        }

        .footer-custom {
            padding: 1rem 1.75rem;
            background: var(--surface);
            border-top: 1px solid var(--line);
            font-size: 0.82rem;
            color: var(--ink-muted);
        }

        .tabular-nums { font-variant-numeric: tabular-nums; }

        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.25s ease;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <aside class="sidebar" id="sidebarMenu">
        <a href="{{ route('petugas.dashboard') }}" class="sidebar-brand">
            <div class="logo-icon">
                <i class="bi bi-book-half"></i>
            </div>
            <div>
                <h6>PustakaKu</h6>
                <small class="d-block">Panel Petugas</small>
            </div>
        </a>

        <div class="sidebar-menu">
            <div class="menu-header">Ringkasan</div>
            <a href="{{ route('petugas.dashboard') }}" class="nav-link-custom {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>

            <div class="menu-header">Sirkulasi &amp; Kunjungan</div>
            <a href="{{ route('petugas.kunjungan.index') }}" class="nav-link-custom {{ request()->routeIs('petugas.kunjungan.*') ? 'active' : '' }}">
                <i class="bi bi-person-check"></i>
                <span>Catat Kunjungan</span>
            </a>
            <a href="{{ route('petugas.peminjaman.index') }}" class="nav-link-custom {{ request()->routeIs('petugas.peminjaman.*') ? 'active' : '' }}">
                <i class="bi bi-journal-arrow-up"></i>
                <span>Peminjaman Buku</span>
            </a>
            <a href="{{ route('petugas.pengembalian.index') }}" class="nav-link-custom {{ request()->routeIs('petugas.pengembalian.*') ? 'active' : '' }}">
                <i class="bi bi-journal-check"></i>
                <span>Pengembalian &amp; Denda</span>
            </a>
            <a href="{{ route('petugas.sumbang-buku.index') }}" class="nav-link-custom {{ request()->routeIs('petugas.sumbang-buku.*') ? 'active' : '' }}">
                <i class="bi bi-gift"></i>
                <span>Sumbang Buku</span>
            </a>
            <a href="{{ route('petugas.request-buku.index') }}" class="nav-link-custom {{ request()->routeIs('petugas.request-buku.*') ? 'active' : '' }}">
                <i class="bi bi-bookmark-plus"></i>
                <span>Request Buku</span>
            </a>

            <div class="menu-header">Master Data</div>
            <a href="{{ route('petugas.buku.index') }}" class="nav-link-custom {{ request()->routeIs('petugas.buku.*') ? 'active' : '' }}">
                <i class="bi bi-book"></i>
                <span>Data Buku</span>
            </a>
            <a href="{{ route('petugas.kategori.index') }}" class="nav-link-custom {{ request()->routeIs('petugas.kategori.*') ? 'active' : '' }}">
                <i class="bi bi-tag"></i>
                <span>Data Kategori</span>
            </a>
            <a href="{{ route('petugas.rak.index') }}" class="nav-link-custom {{ request()->routeIs('petugas.rak.*') ? 'active' : '' }}">
                <i class="bi bi-bookshelf"></i>
                <span>Data Rak</span>
            </a>
            <a href="{{ route('petugas.siswa.index') }}" class="nav-link-custom {{ request()->routeIs('petugas.siswa.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Data Siswa</span>
            </a>
            <a href="{{ route('petugas.kelas.index') }}" class="nav-link-custom {{ request()->routeIs('petugas.kelas.*') ? 'active' : '' }}">
                <i class="bi bi-diagram-3"></i>
                <span>Data Kelas</span>
            </a>
        </div>

        <div class="p-3" style="border-top: 1px solid var(--line);">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; font-weight: 700; background: var(--forest-soft); color: var(--forest);">
                        {{ substr(Auth::user()->name ?? 'P', 0, 1) }}
                    </div>
                    <div style="line-height: 1.2;">
                        <span class="d-block text-truncate fw-semibold" style="max-width: 130px; font-size: 0.85rem;">{{ Auth::user()->name ?? 'Petugas' }}</span>
                        <small class="text-capitalize" style="font-size: 0.72rem; color: var(--ink-muted);">{{ Auth::user()->role ?? 'petugas' }}</small>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger border-0 p-1" title="Keluar">
                        <i class="bi bi-box-arrow-right fs-5"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="top-navbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-light d-lg-none" type="button" onclick="document.getElementById('sidebarMenu').classList.toggle('show')">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h5 class="mb-0">@yield('page_title', 'Dashboard')</h5>
            </div>

            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <a href="{{ route('petugas.kunjungan.index') }}"
                   class="btn btn-primary-blue btn-sm d-inline-flex align-items-center gap-1 text-nowrap"
                   title="Catat Kunjungan & Absensi Siswa">
                    <i class="bi bi-person-plus-fill"></i>
                    <span>Catat Kunjungan</span>
                </a>
                <div class="text-end d-none d-md-block">
                    <div class="small" style="color: var(--ink-muted);"><i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>
                </div>
            </div>
        </header>

        <main class="content-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 d-flex align-items-center" role="alert" style="background-color: #DCFCE7; color: #166534; border-radius: 12px;">
                    <i class="bi bi-check-circle-fill fs-5 me-2"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 d-flex align-items-center" role="alert" style="background-color: #FEE2E2; color: #991B1B; border-radius: 12px;">
                    <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="alert alert-warning alert-dismissible fade show border-0" role="alert" style="background-color: #FEF3C7; color: #9A3412; border-radius: 12px;">
                    <div class="d-flex align-items-center mb-1">
                        <i class="bi bi-info-circle-fill fs-5 me-2"></i>
                        <strong>Terdapat beberapa kesalahan pengisian formulir:</strong>
                    </div>
                    <ul class="mb-0 ps-4 small">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="footer-custom d-flex justify-content-between align-items-center">
            <span>&copy; {{ date('Y') }} PustakaKu — Perpustakaan Digital SMP</span>
            <span class="small">Panel Sirkulasi &amp; Katalog</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('select.searchable-select').forEach(function (el) {
                if (el.tomselect) return;
                new TomSelect(el, {
                    allowEmptyOption: true,
                    create: false,
                    maxOptions: 200,
                    placeholder: el.getAttribute('data-placeholder') || 'Ketik untuk mencari...',
                    render: {
                        no_results: function () {
                            return '<div class="no-results px-3 py-2 text-muted small">Data tidak ditemukan</div>';
                        }
                    }
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
