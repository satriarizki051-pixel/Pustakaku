<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Portal Siswa') — PustakaKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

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
        }

        body {
            background-color: var(--paper);
            color: var(--ink);
            font-family: var(--bs-body-font-family);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        .font-display, .student-page h1, .student-page h2, .student-page h3 {
            font-family: 'Fraunces', Georgia, serif;
            color: var(--ink);
            letter-spacing: -0.02em;
        }

        .navbar-siswa {
            background-color: rgba(245, 247, 250, 0.94);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--line);
            padding: 0.75rem 0;
        }

        .navbar-brand-custom {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
        }

        .navbar-brand-custom .brand-icon {
            width: 38px;
            height: 38px;
            background: var(--forest);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.1rem;
        }

        .navbar-brand-custom h6 {
            margin: 0;
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 700;
            color: var(--ink);
            font-size: 1.08rem;
            line-height: 1.1;
        }

        .navbar-brand-custom small {
            color: var(--ink-muted);
            font-size: 0.72rem;
        }

        .card-custom {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 14px;
        }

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

        .btn-forest {
            background-color: var(--forest);
            border-color: var(--forest);
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
        }
        .btn-forest:hover {
            background-color: var(--forest-hover);
            border-color: var(--forest-hover);
            color: #fff;
        }

        .tabular-nums { font-variant-numeric: tabular-nums; }
        .form-control, .form-select { border-color: var(--line); }
        .form-control:focus, .form-select:focus {
            border-color: var(--forest);
            box-shadow: 0 0 0 3px rgba(27, 67, 50, 0.1);
        }

        .avatar-chip {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--forest-soft);
            color: var(--forest);
            font-weight: 700;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pagination .page-link {
            color: var(--forest);
            border-color: var(--line);
            background: var(--surface);
        }
        .pagination .page-item.active .page-link {
            background-color: var(--forest);
            border-color: var(--forest);
            color: #fff;
        }

        footer {
            margin-top: auto;
            background: var(--surface);
            border-top: 1px solid var(--line);
            padding: 1.25rem 0;
            color: var(--ink-muted);
            font-size: 0.82rem;
        }
    </style>
    @stack('styles')
</head>
<body>

    <nav class="navbar navbar-siswa sticky-top">
        <div class="container">
            <a href="{{ route('siswa.dashboard') }}" class="navbar-brand-custom">
                <div class="brand-icon">
                    <i class="bi bi-book-half"></i>
                </div>
                <div>
                    <h6>PustakaKu</h6>
                    <small class="d-block">Portal Siswa Perpustakaan</small>
                </div>
            </a>

            <div class="d-flex align-items-center gap-3">
                <div class="d-none d-md-flex align-items-center gap-2 pe-3" style="border-right: 1px solid var(--line);">
                    <div class="avatar-chip">
                        {{ substr(session('siswa_nama', 'S'), 0, 1) }}
                    </div>
                    <div>
                        <div class="fw-semibold small">{{ session('siswa_nama') }}</div>
                        <div style="font-size: 0.74rem; color: var(--ink-muted);">NIS: {{ session('siswa_nis') }} • {{ session('siswa_kelas') }}</div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 px-3 py-1 d-flex align-items-center gap-1">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-4 flex-grow-1 student-page">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 d-flex align-items-center mb-4" role="alert" style="background-color: #DCFCE7; color: #166534; border-radius: 12px;">
                <i class="bi bi-check-circle-fill fs-5 me-2"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 d-flex align-items-center mb-4" role="alert" style="background-color: #FEE2E2; color: #991B1B; border-radius: 12px;">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <footer>
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div>&copy; {{ date('Y') }} PustakaKu — Perpustakaan Digital SMP</div>
            <div class="small">Selamat membaca dan belajar meraih prestasi.</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
