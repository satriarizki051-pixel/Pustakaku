<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F5F7FA">
    <meta name="description" content="PustakaKu — Portal Perpustakaan SMP Digital untuk mencari koleksi buku, memantau peminjaman, dan mengelola layanan sirkulasi.">
    <title>PustakaKu — Perpustakaan Digital SMP</title>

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
            --amber: #B45309;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .font-display {
            font-family: 'Fraunces', Georgia, serif;
            letter-spacing: -0.025em;
        }

        /* Navbar */
        .site-nav {
            background: rgba(245, 247, 250, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--line);
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--forest);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 1.05rem;
        }

        .brand-name {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 700;
            font-size: 1.12rem;
            color: var(--ink);
            line-height: 1.1;
        }

        .brand-sub {
            font-size: 0.72rem;
            color: var(--ink-muted);
        }

        .nav-link-muted {
            color: var(--ink-muted);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
        }
        .nav-link-muted:hover { color: var(--ink); }

        /* Buttons */
        .btn-forest {
            background: var(--forest);
            color: #fff;
            border: 1px solid var(--forest);
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.7rem 1.25rem;
            transition: background-color 0.15s ease;
        }
        .btn-forest:hover {
            background: var(--forest-hover);
            border-color: var(--forest-hover);
            color: #fff;
        }

        .btn-paper-outline {
            background: var(--surface);
            color: var(--ink);
            border: 1px solid var(--line);
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.7rem 1.25rem;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .btn-paper-outline:hover {
            background: var(--paper-well);
            border-color: #CFC6B8;
            color: var(--ink);
        }

        /* Hero */
        .hero {
            padding: clamp(3rem, 6.5vw, 5.5rem) 0 clamp(3rem, 5vw, 4.5rem);
        }

        @keyframes rise-in {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes status-pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.35); }
            50% { box-shadow: 0 0 0 5px rgba(22, 163, 74, 0); }
        }

        .hero .eyebrow,
        .hero-title,
        .hero-copy,
        .hero .d-flex.flex-wrap,
        .hero .small.mt-3 {
            animation: rise-in 650ms both;
        }
        .hero-title { animation-delay: 100ms; }
        .hero-copy { animation-delay: 200ms; }
        .hero .d-flex.flex-wrap { animation-delay: 300ms; }
        .hero .small.mt-3 { animation-delay: 400ms; }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--forest);
        }

        .hero-title {
            font-size: clamp(2.35rem, 4.8vw, 3.85rem);
            line-height: 1.08;
            font-weight: 600;
            margin: 1rem 0 1.25rem;
            max-width: 15ch;
        }

        .hero-title em {
            font-style: italic;
            color: var(--forest);
            font-weight: 500;
        }

        .hero-copy {
            color: var(--ink-muted);
            font-size: 1.02rem;
            line-height: 1.7;
            max-width: 48ch;
        }

        /* Editorial Desk Card (Right Hero) */
        .desk-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 1.5rem;
            animation: rise-in 750ms 180ms both;
            transition: transform 220ms ease, box-shadow 220ms ease, border-color 220ms ease;
        }
        .desk-card:hover { transform: translateY(-4px); box-shadow: 0 18px 42px rgba(15, 23, 42, 0.1); border-color: #CBD5E1; }

        .desk-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--line);
            font-size: 0.8rem;
            color: var(--ink-muted);
        }

        .status-dot {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--forest);
            font-weight: 600;
        }

        .status-dot::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #16A34A;
            animation: status-pulse 2s ease-out infinite;
        }

        .sample-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.85rem 0;
            border-bottom: 1px solid #F1ECE3;
            transition: transform 180ms ease, background-color 180ms ease;
        }
        .sample-row:hover { transform: translateX(5px); background-color: #F8FAFC; }
        .sample-row:last-child { border-bottom: 0; padding-bottom: 0; }

        .rack-tag {
            font-size: 0.74rem;
            font-weight: 600;
            padding: 0.25rem 0.6rem;
            border-radius: 6px;
            background: var(--paper);
            border: 1px solid var(--line);
            color: var(--ink);
            white-space: nowrap;
        }

        .desk-footer {
            margin-top: 1.25rem;
            padding-top: 1rem;
            border-top: 1px solid var(--line);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        /* Interactive 3D Bookshelf (adapted from beui-bookshelf) */
        .bookshelf-stage {
            position: relative;
            width: 100%;
            overflow: hidden;
            user-select: none;
            -webkit-touch-callout: none;
            touch-action: pan-y;
        }
        .bookshelf-center {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            transform-origin: center center;
        }
        .bookshelf-list {
            position: absolute;
            top: 0;
            left: 0;
            margin: 0;
            padding: 0;
            width: 0;
            list-style: none;
            perspective: 1600px;
            perspective-origin: 0 50%;
        }
        .bs-book {
            position: absolute;
            top: 0;
            left: 0;
            transform-style: preserve-3d;
            transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .bs-visual {
            pointer-events: none;
            position: absolute;
            inset: 0;
            display: block;
            transform-style: preserve-3d;
        }
        .bs-pull {
            position: absolute;
            top: 0;
            left: 0;
            display: block;
            transform-style: preserve-3d;
            transform-origin: 50% 100% 0;
            transition: transform 0.42s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .bs-shadow {
            pointer-events: none;
            position: absolute;
            left: 0;
            height: 24px;
            z-index: -2;
            background: radial-gradient(closest-side, rgba(0, 0, 0, 0.38), rgba(0, 0, 0, 0));
            opacity: 0;
            transform: scaleX(0.6);
            transition: opacity 0.42s cubic-bezier(0.16, 1, 0.3, 1), transform 0.42s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .bs-book.is-open .bs-shadow {
            opacity: 1;
            transform: scaleX(1);
        }
        .bs-tilt {
            position: absolute;
            top: 0;
            left: 0;
            display: block;
            transform-style: preserve-3d;
            transition: transform 0.18s ease-out;
        }
        .bs-turn {
            position: absolute;
            top: 0;
            left: 0;
            display: block;
            transform-style: preserve-3d;
            transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .bs-spine {
            position: absolute;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow: hidden;
            border-radius: 2px;
            padding: 12px 0;
            backface-visibility: hidden;
        }
        .bs-spine-gloss {
            pointer-events: none;
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(0,0,0,0.28), rgba(255,255,255,0.14) 28%, rgba(255,255,255,0) 55%, rgba(0,0,0,0.22));
        }
        .bs-spine-rule {
            pointer-events: none;
            position: absolute;
            left: 0;
            right: 0;
            height: 1px;
            background: currentColor;
            opacity: 0.3;
        }
        .bs-spine-rule.top { top: 8px; }
        .bs-spine-rule.bottom { bottom: 8px; }
        .bs-spine-author {
            position: relative;
            max-height: 30%;
            min-height: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            opacity: 0.78;
            writing-mode: vertical-rl;
        }
        .bs-spine-title {
            position: relative;
            margin-top: 10px;
            min-height: 0;
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-family: 'Fraunces', Georgia, serif;
            font-size: 12.5px;
            line-height: 1;
            writing-mode: vertical-rl;
        }
        .bs-cover {
            position: absolute;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            border-radius: 2px 3px 3px 2px;
            padding: 16px;
            text-align: left;
            backface-visibility: hidden;
            transform-origin: 0 50%;
        }
        .bs-cover-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .bs-cover-title {
            position: relative;
            font-family: 'Fraunces', Georgia, serif;
            font-size: 16px;
            line-height: 1.22;
            font-weight: 600;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .bs-cover-author {
            position: relative;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            opacity: 0.8;
        }
        .bs-cover-hinge {
            pointer-events: none;
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(0,0,0,0.35), rgba(255,255,255,0.1) 3%, rgba(0,0,0,0.12) 5%, rgba(0,0,0,0) 9%);
        }
        .bs-shade {
            pointer-events: none;
            position: absolute;
            inset: 0;
            background: #000;
            transition: opacity 0.48s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .bs-hit {
            position: absolute;
            top: 0;
            left: 0;
            cursor: pointer;
            border: 0;
            background: transparent;
            padding: 0;
            outline: none;
        }
        .bs-hit:focus-visible + .bs-focus-ring {
            outline: 2px solid var(--forest);
            outline-offset: 2px;
        }
        .bs-sound-toggle {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--ink-muted);
        }
        .bs-switch {
            width: 38px;
            height: 22px;
            border-radius: 999px;
            border: 0;
            padding: 3px;
            display: inline-flex;
            align-items: center;
            justify-content: flex-start;
            background: #cbd5e1;
            transition: background-color 0.2s ease, justify-content 0.2s ease;
            cursor: pointer;
        }
        .bs-switch[aria-checked="true"] {
            background: var(--forest);
            justify-content: flex-end;
        }
        .bs-switch-thumb {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.25);
        }

        /* Editorial Index Section */
        .section-band {
            background: var(--surface);
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
            padding: 4rem 0;
        }

        .index-item {
            padding-top: 1.25rem;
            border-top: 2px solid var(--ink);
            height: 100%;
            transition: transform 220ms ease, border-color 220ms ease;
        }
        .index-item:hover { transform: translateY(-6px); border-color: var(--forest); }

        .index-num {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--forest);
            margin-bottom: 0.75rem;
        }

        .index-item h3 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .index-item p {
            color: var(--ink-muted);
            font-size: 0.9rem;
            line-height: 1.65;
            margin: 0;
        }

        .site-footer {
            padding: 1.75rem 0;
            color: var(--ink-muted);
            font-size: 0.82rem;
        }

        /* Leaderboard Blended (Ref 1 Modern Blue + Ref 2 Gold/Medal Accents) */
        .lb-section {
            padding: 3.5rem 0;
            background: var(--paper);
        }
        .lb-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
        }
        .lb-header {
            background: linear-gradient(135deg, #1D4ED8 0%, #2563EB 60%, #1E40AF 100%);
            color: #FFFFFF;
            padding: 1.35rem 1.5rem;
        }
        .lb-header-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #FEF08A;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
        }
        .lb-champion-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #FDE047, #F59E0B);
            color: #78350F;
            font-weight: 800;
            font-size: 1.15rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 3px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
            flex-shrink: 0;
        }
        .lb-body {
            padding: 0.75rem 1rem 1rem;
        }
        .lb-row-btn {
            width: 100%;
            background: #F8FAFC;
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 0.65rem 1rem 0.65rem 0.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            text-align: left;
            transition: transform 0.15s ease, border-color 0.15s ease, background-color 0.15s ease;
            cursor: pointer;
        }
        .lb-row-btn:hover {
            background: #EFF6FF;
            border-color: #93C5FD;
            transform: translateX(3px);
        }
        .lb-row-btn.is-top-1 {
            background: linear-gradient(90deg, #FEF9C3 0%, #FFFBEB 100%);
            border-color: #FCD34D;
        }
        .lb-row-btn.is-top-2 {
            background: linear-gradient(90deg, #F1F5F9 0%, #F8FAFC 100%);
            border-color: #CBD5E1;
        }
        .lb-row-btn.is-top-3 {
            background: linear-gradient(90deg, #FFEDD5 0%, #FFF7ED 100%);
            border-color: #FDBA74;
        }
        .lb-rank-pill {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            font-size: 0.8rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .lb-rank-1 { background: linear-gradient(135deg, #FACC15, #D97706); color: #FFFFFF; box-shadow: 0 2px 6px rgba(217, 119, 6, 0.35); }
        .lb-rank-2 { background: linear-gradient(135deg, #CBD5E1, #64748B); color: #FFFFFF; }
        .lb-rank-3 { background: linear-gradient(135deg, #FB923C, #C2410C); color: #FFFFFF; }
        .lb-rank-default { background: #DBEAFE; color: #1D4ED8; }
        .lb-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--forest-soft);
            color: var(--forest);
            font-weight: 700;
            font-size: 0.88rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .lb-chevron {
            color: var(--ink-muted);
            transition: transform 0.2s ease;
        }
        .lb-row-btn[aria-expanded="true"] .lb-chevron {
            transform: rotate(90deg);
            color: var(--forest);
        }
        .lb-detail-box {
            margin: 0.45rem 0.75rem 0.25rem;
            padding: 0.75rem 1rem;
            background: #F8FAFC;
            border: 1px dashed #CBD5E1;
            border-radius: 12px;
            font-size: 0.82rem;
        }
        .feed-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 1.4rem 1.5rem;
            height: 100%;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        }
        .feed-item {
            padding: 0.8rem 0;
            border-bottom: 1px solid var(--line);
        }
        .feed-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        @media (max-width: 767.98px) {
            .desk-footer { grid-template-columns: 1fr; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body>
    <nav class="site-nav sticky-top" aria-label="Navigasi utama">
        <div class="container py-3 d-flex align-items-center justify-content-between gap-3">
            <a href="#beranda" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="brand-mark"><i class="bi bi-book-half" aria-hidden="true"></i></span>
                <span>
                    <span class="brand-name d-block">PustakaKu</span>
                    <span class="brand-sub d-block">Perpustakaan Digital SMP</span>
                </span>
            </a>
            <div class="d-flex align-items-center gap-4">
                <a href="#layanan" class="nav-link-muted d-none d-sm-inline">Layanan</a>
                <a href="#penyumbang" class="nav-link-muted d-none d-md-inline">Penyumbang Buku</a>
                <a href="{{ route('kunjungan.guest') }}" class="nav-link-muted d-none d-sm-inline">Buku Tamu</a>
                <a href="{{ route('login') }}" class="btn btn-forest btn-sm px-3 py-2">
                    Masuk Portal <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero" id="beranda">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <span class="eyebrow">
                            <i class="bi bi-journal-bookmark" aria-hidden="true"></i>
                            Perpustakaan Sekolah Terpadu
                        </span>
                        <h1 class="hero-title font-display">
                            Temukan buku, <em>catat bacaan</em> tanpa antre.
                        </h1>
                        <p class="hero-copy mb-4">
                            Portal resmi perpustakaan SMP untuk mengecek ketersediaan stok buku, melihat lokasi rak, dan memantau batas waktu pengembalian dari satu tempat.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('login') }}" class="btn btn-forest">
                                <i class="bi bi-box-arrow-in-right me-2" aria-hidden="true"></i>Masuk Portal
                            </a>
                            <a href="{{ route('kunjungan.guest') }}" class="btn btn-paper-outline">
                                <i class="bi bi-person-lines-fill me-2" aria-hidden="true"></i>Isi Buku Tamu
                            </a>
                        </div>
                        <p class="small mt-3 mb-0" style="color: var(--ink-muted);">
                            Gunakan NIS &amp; PIN yang telah terdaftar di meja pustakawan.
                        </p>
                    </div>

                    <div class="col-lg-6">
                        <div class="desk-card">
                            <div class="desk-meta">
                                <span class="fw-semibold text-dark"><i class="bi bi-bookshelf text-primary me-1"></i> Rak Katalog Interaktif</span>
                                <span class="status-dot">Layanan Aktif</span>
                            </div>

                            <div class="mt-3">
                                <div id="bookshelfStage" class="bookshelf-stage">
                                    <div id="bookshelfCenter" class="bookshelf-center">
                                        <ul id="bookshelfList" class="bookshelf-list" aria-label="Rak Buku Perpustakaan"></ul>
                                    </div>
                                </div>
                            </div>

                            <div id="bookshelfCaption" class="text-center small mt-2" style="color: var(--ink-muted); min-height: 20px;">
                                Klik buku untuk menariknya keluar. Gunakan tombol panah untuk menelusuri rak.
                            </div>

                            <div class="desk-footer align-items-center">
                                <div>
                                    <div style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--ink-muted); font-weight: 600;">Koleksi Terpilih</div>
                                    <div id="bookshelfMeta" class="small fw-semibold mt-1 text-truncate">Siap Dipinjam di Rak</div>
                                </div>
                                <div class="d-flex justify-content-md-end">
                                    <div class="bs-sound-toggle">
                                        <button type="button" id="bookshelfSoundBtn" class="bs-switch" role="switch" aria-checked="true" aria-label="Aktifkan suara rak buku">
                                            <span class="bs-switch-thumb"></span>
                                        </button>
                                        <label for="bookshelfSoundBtn" style="cursor: pointer; margin: 0;">Suara Rak</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="lb-section" id="penyumbang">
            <div class="container">
                <div class="row mb-4 align-items-end">
                    <div class="col-lg-7">
                        <span class="eyebrow"><i class="bi bi-trophy-fill text-warning" aria-hidden="true"></i> Apresiasi Literasi</span>
                        <h2 class="font-display mt-2 mb-0" style="font-size: clamp(1.6rem, 3vw, 2.15rem); font-weight: 600;">
                            Leaderboard Penyumbang Buku
                        </h2>
                    </div>
                    <div class="col-lg-5">
                        <p class="mb-0 mt-2 mt-lg-0" style="color: var(--ink-muted); font-size: 0.92rem;">
                            Klik nama siswa di papan peringkat untuk melihat daftar buku yang telah disumbangkan ke perpustakaan.
                        </p>
                    </div>
                </div>

                @if(isset($topPenyumbang) && $topPenyumbang->count() > 0)
                    @php
                        $juara1 = $topPenyumbang->first();
                    @endphp
                    <div class="row g-4 align-items-stretch">
                        <!-- Kolom Kiri: Kartu Leaderboard Top 5 -->
                        <div class="col-lg-6">
                            <div class="lb-card h-100">
                                <div class="lb-header">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="lb-header-badge">
                                            <i class="bi bi-award-fill"></i> Top {{ $topPenyumbang->count() }} Penyumbang
                                        </span>
                                        <span class="small opacity-75">Total Buku</span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between gap-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="lb-champion-avatar">
                                                {{ strtoupper(substr($juara1->siswa->nama_siswa ?? 'S', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold fs-5 lh-sm">{{ $juara1->siswa->nama_siswa ?? '-' }}</div>
                                                <div class="small opacity-75">
                                                    Kelas {{ $juara1->siswa->kelas->nama_kelas ?? '-' }} · Peringkat #1
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="fs-3 fw-bold lh-1 tabular-nums">{{ $juara1->total_buku }}</div>
                                            <div class="small opacity-75">Buku</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="lb-body d-flex flex-column gap-2">
                                    @foreach($topPenyumbang as $idx => $entry)
                                        @php
                                            $rank = $idx + 1;
                                            $rowClass = match($rank) {
                                                1 => 'is-top-1',
                                                2 => 'is-top-2',
                                                3 => 'is-top-3',
                                                default => '',
                                            };
                                            $pillClass = match($rank) {
                                                1 => 'lb-rank-1',
                                                2 => 'lb-rank-2',
                                                3 => 'lb-rank-3',
                                                default => 'lb-rank-default',
                                            };
                                            $collapseId = 'donorDetail' . $rank;
                                        @endphp
                                        <div>
                                            <button type="button"
                                                    class="lb-row-btn {{ $rowClass }}"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#{{ $collapseId }}"
                                                    aria-expanded="false"
                                                    aria-controls="{{ $collapseId }}">
                                                <div class="d-flex align-items-center gap-2 min-w-0">
                                                    <span class="lb-rank-pill {{ $pillClass }}">{{ $rank }}</span>
                                                    <span class="lb-avatar">{{ strtoupper(substr($entry->siswa->nama_siswa ?? 'S', 0, 1)) }}</span>
                                                    <div class="min-w-0">
                                                        <div class="fw-semibold text-dark text-truncate" style="font-size: 0.92rem;">
                                                            {{ $entry->siswa->nama_siswa ?? '-' }}
                                                        </div>
                                                        <div class="text-muted" style="font-size: 0.75rem;">
                                                            Kelas {{ $entry->siswa->kelas->nama_kelas ?? '-' }} · {{ $entry->total_aksi }}x sumbang
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                                    <span class="badge rounded-pill px-2 py-1" style="background: rgba(29, 78, 216, 0.1); color: var(--forest); font-size: 0.78rem;">
                                                        {{ $entry->total_buku }} Buku
                                                    </span>
                                                    <i class="bi bi-chevron-right lb-chevron"></i>
                                                </div>
                                            </button>

                                            <div class="collapse" id="{{ $collapseId }}">
                                                <div class="lb-detail-box">
                                                    <div class="fw-semibold text-dark mb-1">Buku yang disumbangkan:</div>
                                                    <ul class="mb-0 ps-3 text-muted">
                                                        @foreach($entry->donasi_list as $d)
                                                            <li>
                                                                <strong class="text-dark">{{ $d->judul_buku }}</strong>
                                                                ({{ $d->jumlah }} eks) — {{ \Carbon\Carbon::parse($d->tanggal_sumbang)->format('d/m/Y') }}
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Daftar Sumbangan Terbaru -->
                        <div class="col-lg-6">
                            <div class="feed-card d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom" style="border-color: var(--line) !important;">
                                        <div>
                                            <h3 class="h6 fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Sumbangan Terbaru</h3>
                                            <div class="text-muted" style="font-size: 0.78rem;">Kontribusi buku yang baru saja dicatat pustakawan</div>
                                        </div>
                                        <span class="badge bg-light text-dark border">{{ $penyumbangBuku->count() }} Terbaru</span>
                                    </div>

                                    @foreach($penyumbangBuku as $donasi)
                                        <div class="feed-item d-flex justify-content-between align-items-start gap-3">
                                            <div class="d-flex align-items-start gap-2 min-w-0">
                                                <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 flex-shrink-0">
                                                    <i class="bi bi-book-half"></i>
                                                </div>
                                                <div class="min-w-0">
                                                    <div class="fw-semibold text-dark text-truncate" style="font-size: 0.92rem;">{{ $donasi->judul_buku }}</div>
                                                    <div style="font-size: 0.78rem; color: var(--ink-muted);">
                                                        Oleh <strong>{{ $donasi->siswa->nama_siswa ?? '-' }}</strong> ({{ $donasi->siswa->kelas->nama_kelas ?? '-' }})
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-end flex-shrink-0">
                                                <span class="badge rounded-pill" style="background: var(--forest-soft); color: var(--forest);">{{ $donasi->jumlah }} eks</span>
                                                <div class="text-muted mt-1" style="font-size: 0.72rem;">
                                                    {{ \Carbon\Carbon::parse($donasi->tanggal_sumbang)->format('d/m/Y') }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center gap-2 small" style="border-color: var(--line) !important; color: var(--ink-muted);">
                                    <span>Ingin menyumbang buku? Serahkan buku ke meja pustakawan untuk dicatat.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="p-4 bg-white border rounded-4 text-center" style="border-color: var(--line) !important; color: var(--ink-muted);">
                        <i class="bi bi-trophy fs-2 d-block mb-2 text-warning"></i>
                        <p class="mb-0 small">Belum ada catatan penyumbang buku saat ini. Jadilah murid pertama yang menempati Peringkat #1 di Leaderboard!</p>
                    </div>
                @endif
            </div>
        </section>

        <section class="section-band" id="layanan">
            <div class="container">
                <div class="row mb-4 mb-lg-5 align-items-end">
                    <div class="col-lg-6">
                        <span class="eyebrow">Alur Layanan</span>
                        <h2 class="font-display mt-2 mb-0" style="font-size: clamp(1.65rem, 3vw, 2.2rem); font-weight: 600;">
                            Dirancang untuk siswa dan pustakawan
                        </h2>
                    </div>
                    <div class="col-lg-6">
                        <p class="mb-0 mt-2 mt-lg-0" style="color: var(--ink-muted); font-size: 0.94rem;">
                            Semua pencatatan kunjungan, stok buku, dan sirkulasi peminjaman terhubung langsung dengan katalog siswa.
                        </p>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-4">
                        <article class="index-item">
                            <div class="index-num">01 / Katalog</div>
                            <h3>Cek stok &amp; lokasi rak</h3>
                            <p>Siswa dapat mencari buku berdasarkan judul, pengarang, ISBN, atau kategori sebelum mengambilnya langsung di rak perpustakaan.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="index-item">
                            <div class="index-num">02 / Peminjaman</div>
                            <h3>Pantau tanggal jatuh tempo</h3>
                            <p>Daftar buku yang sedang dipinjam beserta status keterlambatan tampil ringkas di halaman akun siswa.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="index-item">
                            <div class="index-num">03 / Sirkulasi</div>
                            <h3>Pencatatan petugas cepat</h3>
                            <p>Pustakawan mencatat kunjungan harian, transaksi peminjaman, pengembalian, serta rekap laporan ke Excel dari satu panel.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <span>&copy; {{ date('Y') }} PustakaKu — Perpustakaan Digital SMP</span>
            <span>Ruang baca dan belajar warga sekolah.</span>
        </div>
    </footer>

    @php
        $palette = ['#1d4ed8', '#2f3a4a', '#b5452f', '#e3d7b8', '#1f4e79', '#3f6b4f', '#d9a93f', '#5b6248', '#7a3b2e'];
        $thicknesses = [36, 32, 28, 44, 40, 34, 30, 38, 42];
        $bookshelfData = isset($bukuRak) && $bukuRak->count() > 0
            ? $bukuRak->values()->map(function ($b, $i) use ($palette, $thicknesses) {
                return [
                    'id' => 'buku-' . $b->id,
                    'title' => $b->judul_buku,
                    'author' => $b->pengarang ?: ($b->kategori->nama_kategori ?? 'Koleksi SMP'),
                    'color' => $palette[$i % count($palette)],
                    'thickness' => $thicknesses[$i % count($thicknesses)],
                    'rak' => $b->rak->kode_rak ?? '-',
                    'stok' => $b->stok_tersedia,
                    'coverImage' => $b->cover_buku ? asset('storage/' . $b->cover_buku) : null,
                ];
            })->all()
            : [
                ['id' => 'ipa', 'title' => 'IPA Terpadu SMP', 'author' => 'Kurikulum Merdeka', 'color' => '#1d4ed8', 'thickness' => 38, 'rak' => 'A-01', 'stok' => 5, 'coverImage' => null],
                ['id' => 'mtk', 'title' => 'Matematika & Logika', 'author' => 'Tim Sains SMP', 'color' => '#2f3a4a', 'thickness' => 34, 'rak' => 'A-02', 'stok' => 4, 'coverImage' => null],
                ['id' => 'laskar', 'title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'color' => '#b5452f', 'thickness' => 30, 'rak' => 'B-04', 'stok' => 3, 'coverImage' => null],
                ['id' => 'ensiklopedia', 'title' => 'Ensiklopedia Sains', 'author' => 'Referensi Umum', 'color' => '#e3d7b8', 'thickness' => 46, 'rak' => 'C-02', 'stok' => 2, 'coverImage' => null],
                ['id' => 'bindo', 'title' => 'Sastra Indonesia', 'author' => 'Balai Pustaka', 'color' => '#1f4e79', 'thickness' => 42, 'rak' => 'B-01', 'stok' => 6, 'coverImage' => null],
                ['id' => 'bing', 'title' => 'English Grammar', 'author' => 'Oxford SMP', 'color' => '#3f6b4f', 'thickness' => 36, 'rak' => 'D-01', 'stok' => 4, 'coverImage' => null],
            ];
    @endphp

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const BOOKS = @json($bookshelfData);
            if (!BOOKS.length) return;

            const HEIGHT = 235;
            const COVER = Math.round(HEIGHT * 0.68);
            const GAP = 3;
            const OPEN_GAP = 16;
            const PULL_DEPTH = 38;
            const HOVER_LIFT = 8;
            const HOVER_DEPTH = 10;
            const HOVER_TIP = 5;
            const MAX_TILT = 6;
            const DEFAULT_THICKNESS = 36;

            let soundEnabled = true;
            let openId = BOOKS[Math.min(2, BOOKS.length - 1)].id;
            let hoverId = null;

            const stage = document.getElementById('bookshelfStage');
            const center = document.getElementById('bookshelfCenter');
            const list = document.getElementById('bookshelfList');
            const caption = document.getElementById('bookshelfCaption');
            const meta = document.getElementById('bookshelfMeta');
            const soundBtn = document.getElementById('bookshelfSoundBtn');
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

            // --- Web Audio API Book Sounds (diporting dari lib/book-sounds.ts) ---
            let audioCtx = null;
            let masterGain = null;
            let whiteBuf = null;
            let frictionBuf = null;
            let lastTap = -Infinity;

            function ensureAudio() {
                if (!soundEnabled) return null;
                if (!audioCtx) {
                    const Ctor = window.AudioContext || window.webkitAudioContext;
                    if (!Ctor) return null;
                    audioCtx = new Ctor();
                    masterGain = audioCtx.createGain();
                    masterGain.gain.value = 0.2;
                    masterGain.connect(audioCtx.destination);
                }
                if (audioCtx.state === 'suspended') {
                    audioCtx.resume().catch(() => {});
                }
                if (!whiteBuf) {
                    const len = Math.ceil(audioCtx.sampleRate * 0.5);
                    whiteBuf = audioCtx.createBuffer(1, len, audioCtx.sampleRate);
                    const d = whiteBuf.getChannelData(0);
                    for (let i = 0; i < len; i++) d[i] = Math.random() * 2 - 1;
                }
                if (!frictionBuf) {
                    const len = Math.ceil(audioCtx.sampleRate * 0.6);
                    frictionBuf = audioCtx.createBuffer(1, len, audioCtx.sampleRate);
                    const d = frictionBuf.getChannelData(0);
                    const grain = Math.max(1, Math.round(audioCtx.sampleRate * 0.003));
                    let target = 0.6, amp = 0.6;
                    for (let i = 0; i < len; i++) {
                        if (i % grain === 0) target = Math.random() < 0.06 ? 1.5 : 0.3 + Math.random() * 0.7;
                        amp += (target - amp) * 0.02;
                        d[i] = (Math.random() * 2 - 1) * amp;
                    }
                }
                return audioCtx;
            }

            function playBurst(ctx, buf, at, { type, freq, to, q = 0.8, attack, decay, gain }) {
                const peak = at + attack;
                const end = peak + decay * 1.6;
                const src = ctx.createBufferSource();
                src.buffer = buf;
                const filter = ctx.createBiquadFilter();
                filter.type = type;
                filter.Q.value = q;
                filter.frequency.setValueAtTime(freq, at);
                if (to) filter.frequency.exponentialRampToValueAtTime(to, peak + decay);
                const env = ctx.createGain();
                env.gain.setValueAtTime(0, at);
                env.gain.linearRampToValueAtTime(gain, peak);
                env.gain.setTargetAtTime(0, peak, decay / 3);
                src.connect(filter).connect(env).connect(masterGain);
                const offset = Math.random() * Math.max(0, buf.duration - (end - at) - 0.01);
                src.start(at, offset);
                src.stop(end + 0.02);
            }

            function playBody(ctx, at, freq, decay, gain) {
                const osc = ctx.createOscillator();
                const env = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(freq, at);
                osc.frequency.exponentialRampToValueAtTime(freq * 0.88, at + decay);
                env.gain.setValueAtTime(0.0001, at);
                env.gain.exponentialRampToValueAtTime(gain, at + 0.003);
                env.gain.exponentialRampToValueAtTime(0.0001, at + decay);
                osc.connect(env).connect(masterGain);
                osc.start(at);
                osc.stop(at + decay + 0.02);
            }

            function soundPull() {
                const ctx = ensureAudio();
                if (!ctx) return;
                const now = ctx.currentTime;
                playBurst(ctx, whiteBuf, now, { type: 'highpass', freq: 3200, attack: 0.001, decay: 0.012, gain: 0.3 });
                playBurst(ctx, frictionBuf, now + 0.008, { type: 'bandpass', freq: 850, to: 2000, q: 0.7, attack: 0.05, decay: 0.17, gain: 0.75 });
                playBurst(ctx, whiteBuf, now + 0.2, { type: 'lowpass', freq: 1100, q: 0.5, attack: 0.002, decay: 0.06, gain: 0.45 });
                playBody(ctx, now + 0.2, 190, 0.07, 0.22);
            }

            function soundPush() {
                const ctx = ensureAudio();
                if (!ctx) return;
                const now = ctx.currentTime;
                playBurst(ctx, frictionBuf, now, { type: 'bandpass', freq: 1800, to: 750, q: 0.7, attack: 0.04, decay: 0.17, gain: 0.65 });
                playBurst(ctx, whiteBuf, now + 0.22, { type: 'highpass', freq: 2200, attack: 0.001, decay: 0.01, gain: 0.35 });
                playBurst(ctx, whiteBuf, now + 0.22, { type: 'lowpass', freq: 600, q: 0.6, attack: 0.002, decay: 0.08, gain: 0.75 });
                playBody(ctx, now + 0.22, 115, 0.09, 0.4);
            }

            function soundTap() {
                const ctx = ensureAudio();
                if (!ctx) return;
                const now = ctx.currentTime;
                if (now - lastTap < 0.045) return;
                lastTap = now;
                playBurst(ctx, frictionBuf, now, { type: 'bandpass', freq: 2600 + Math.random() * 900, to: 1800, attack: 0.004, decay: 0.04, gain: 0.3 });
            }

            function readableText(hexColor) {
                const m = hexColor.trim().match(/^#([0-9a-f]{3}|[0-9a-f]{6})$/i);
                if (!m) return '#ffffff';
                let hex = m[1];
                if (hex.length === 3) hex = hex.split('').map(c => c + c).join('');
                const r = parseInt(hex.slice(0, 2), 16) / 255;
                const g = parseInt(hex.slice(2, 4), 16) / 255;
                const b = parseInt(hex.slice(4, 6), 16) / 255;
                return (0.2126 * r + 0.7152 * g + 0.0722 * b) > 0.55 ? '#1c1917' : '#fafaf9';
            }

            function layoutShelf(openIdx) {
                const slots = [];
                let x = 0;
                BOOKS.forEach((b, i) => {
                    const isOpen = i === openIdx;
                    if (i > 0) x += (isOpen || i - 1 === openIdx) ? OPEN_GAP : GAP;
                    slots.push(x);
                    x += isOpen ? COVER : (b.thickness || DEFAULT_THICKNESS);
                });
                return { slots, width: x };
            }

            const closedLayout = layoutShelf(-1);
            const items = [];

            BOOKS.forEach((book, i) => {
                const thickness = book.thickness || DEFAULT_THICKNESS;
                const text = readableText(book.color);

                const li = document.createElement('li');
                li.className = 'bs-book';
                li.style.width = thickness + 'px';
                li.style.height = HEIGHT + 'px';

                const visual = document.createElement('span');
                visual.className = 'bs-visual';

                const pull = document.createElement('span');
                pull.className = 'bs-pull';
                pull.style.width = thickness + 'px';
                pull.style.height = HEIGHT + 'px';

                const shadow = document.createElement('span');
                shadow.className = 'bs-shadow';
                shadow.style.top = (HEIGHT - 10) + 'px';
                shadow.style.width = COVER + 'px';

                const tilt = document.createElement('span');
                tilt.className = 'bs-tilt';
                tilt.style.width = thickness + 'px';
                tilt.style.height = HEIGHT + 'px';
                tilt.style.transformOrigin = `${COVER / 2}px 50% 0`;

                const turn = document.createElement('span');
                turn.className = 'bs-turn';
                turn.style.width = thickness + 'px';
                turn.style.height = HEIGHT + 'px';
                turn.style.transformOrigin = `${thickness / 2}px 50% ${-COVER / 2}px`;

                // Spine
                const spine = document.createElement('span');
                spine.className = 'bs-spine';
                spine.style.width = thickness + 'px';
                spine.style.height = HEIGHT + 'px';
                spine.style.backgroundColor = book.color;
                spine.style.color = text;
                spine.innerHTML = `
                    <span class="bs-spine-gloss"></span>
                    <span class="bs-spine-rule top"></span>
                    <span class="bs-spine-rule bottom"></span>
                    <span class="bs-spine-author">${book.author || ''}</span>
                    <span class="bs-spine-title">${book.title}</span>
                `;
                const spineShade = document.createElement('span');
                spineShade.className = 'bs-shade';
                spine.appendChild(spineShade);

                // Cover
                const cover = document.createElement('span');
                cover.className = 'bs-cover';
                cover.style.width = COVER + 'px';
                cover.style.height = HEIGHT + 'px';
                cover.style.backgroundColor = book.color;
                cover.style.color = text;
                cover.style.transform = reduceMotion ? 'none' : `translateX(${thickness}px) rotateY(90deg)`;
                cover.innerHTML = book.coverImage
                    ? `<img src="${book.coverImage}" alt="${book.title}" class="bs-cover-img" draggable="false">`
                    : `<span class="bs-cover-title">${book.title}</span><span class="bs-cover-author">${book.author || ''}</span>`;
                const hinge = document.createElement('span');
                hinge.className = 'bs-cover-hinge';
                cover.appendChild(hinge);
                const coverShade = document.createElement('span');
                coverShade.className = 'bs-shade';
                cover.appendChild(coverShade);

                turn.appendChild(spine);
                turn.appendChild(cover);
                tilt.appendChild(turn);
                pull.appendChild(shadow);
                pull.appendChild(tilt);
                visual.appendChild(pull);
                li.appendChild(visual);

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'bs-hit';
                btn.style.height = HEIGHT + 'px';
                btn.setAttribute('aria-label', `${book.title} oleh ${book.author}`);
                btn.addEventListener('click', () => {
                    const nextId = openId === book.id ? null : book.id;
                    if (nextId === null) soundPush();
                    else soundPull();
                    openId = nextId;
                    render();
                });
                btn.addEventListener('pointerenter', (e) => {
                    if (e.pointerType !== 'mouse' || !canHover) return;
                    hoverId = book.id;
                    if (openId !== book.id) soundTap();
                    render();
                });
                btn.addEventListener('pointerleave', () => {
                    if (hoverId === book.id) hoverId = null;
                    tilt.style.transform = 'rotateX(0deg) rotateY(0deg)';
                    render();
                });
                btn.addEventListener('pointermove', (e) => {
                    if (reduceMotion || !canHover || openId !== book.id || e.pointerType !== 'mouse') return;
                    const rect = btn.getBoundingClientRect();
                    if (!rect.width) return;
                    const px = Math.min(1, Math.max(0, (e.clientX - rect.left) / rect.width));
                    const py = Math.min(1, Math.max(0, (e.clientY - rect.top) / rect.height));
                    const ry = (px - 0.5) * 2 * MAX_TILT;
                    const rx = (0.5 - py) * 2 * MAX_TILT;
                    tilt.style.transform = `rotateX(${rx}deg) rotateY(${ry}deg)`;
                });

                li.appendChild(btn);
                list.appendChild(li);
                items.push({ book, li, pull, tilt, turn, spine, cover, spineShade, coverShade, btn, thickness });
            });

            list.addEventListener('keydown', (e) => {
                const idx = items.findIndex(item => item.btn === document.activeElement);
                if (idx < 0) return;
                let next = idx;
                if (e.key === 'ArrowRight' || e.key === 'ArrowDown') next = idx + 1;
                else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') next = idx - 1;
                else if (e.key === 'Escape' && openId !== null) {
                    e.preventDefault();
                    soundPush();
                    openId = null;
                    render();
                    return;
                } else return;
                e.preventDefault();
                next = Math.min(items.length - 1, Math.max(0, next));
                items[next].btn.focus();
                if (openId !== null && openId !== items[next].book.id) {
                    soundPull();
                    openId = items[next].book.id;
                    render();
                }
            });

            soundBtn.addEventListener('click', () => {
                soundEnabled = !soundEnabled;
                soundBtn.setAttribute('aria-checked', soundEnabled ? 'true' : 'false');
            });

            function render() {
                const frameWidth = stage.clientWidth || 500;
                const fit = Math.min(1, frameWidth / (closedLayout.width + COVER * 0.5));
                stage.style.height = Math.round((HEIGHT + 54) * fit) + 'px';
                center.style.height = HEIGHT + 'px';
                center.style.marginTop = (-HEIGHT / 2) + 'px';
                center.style.transform = `scale(${fit})`;
                list.style.height = HEIGHT + 'px';

                const openIdx = BOOKS.findIndex(b => b.id === openId);
                const shelf = layoutShelf(openIdx);
                const visible = frameWidth / fit;
                let rowX = -shelf.width / 2;
                if (openIdx >= 0 && shelf.width > visible) {
                    const bookCenter = shelf.slots[openIdx] + COVER / 2;
                    rowX = Math.min(-visible / 2, Math.max(visible / 2 - shelf.width, -bookCenter));
                }

                items.forEach((item, i) => {
                    const isOpen = i === openIdx;
                    const isHovered = canHover && hoverId === item.book.id && !isOpen;
                    const x = rowX + shelf.slots[i];
                    const turnOffset = (COVER - item.thickness) / 2;

                    item.li.classList.toggle('is-open', isOpen);
                    item.li.style.transform = `translateX(${x}px)`;
                    item.li.style.zIndex = isOpen ? '5' : (isHovered ? '3' : '1');
                    item.btn.style.width = (isOpen ? COVER : item.thickness) + 'px';
                    item.btn.setAttribute('aria-pressed', isOpen ? 'true' : 'false');

                    if (reduceMotion) {
                        item.pull.style.transform = 'none';
                        item.turn.style.transform = 'none';
                        item.spine.style.opacity = isOpen ? '0' : '1';
                        item.cover.style.opacity = isOpen ? '1' : '0';
                        item.spineShade.style.opacity = '0';
                        item.coverShade.style.opacity = '0';
                    } else {
                        item.pull.style.transform = isOpen
                            ? `translateZ(${PULL_DEPTH}px)`
                            : (isHovered ? `translateY(${-HOVER_LIFT}px) translateZ(${HOVER_DEPTH}px) rotateX(${-HOVER_TIP}deg)` : 'translateZ(0px)');
                        item.turn.style.transform = isOpen
                            ? `translateX(${turnOffset}px) translateZ(${turnOffset}px) rotateY(-90deg)`
                            : 'rotateY(0deg)';
                        item.spineShade.style.opacity = isOpen ? '0.45' : '0';
                        item.coverShade.style.opacity = isOpen ? '0' : '0.45';
                    }
                });

                if (openIdx >= 0) {
                    const active = BOOKS[openIdx];
                    caption.innerHTML = `<strong class="text-dark">${active.title}</strong> — ${active.author}`;
                    meta.textContent = `Rak ${active.rak} • Stok Tersedia: ${active.stok}`;
                } else {
                    caption.textContent = 'Klik buku untuk menariknya keluar. Gunakan tombol panah untuk menelusuri rak.';
                    meta.textContent = `${BOOKS.length} Koleksi Siap Dipinjam`;
                }
            }

            window.addEventListener('resize', render);
            render();
        })();
    </script>
</body>
</html>
