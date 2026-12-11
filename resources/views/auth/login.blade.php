<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — PustakaKu | Perpustakaan Digital SMP</title>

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
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            position: relative;
            background: #0B1528;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            color: var(--ink);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .bg-backdrop {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
            background: #0B1528;
        }

        .bg-parallax {
            position: absolute;
            inset: -6%;
            will-change: transform;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .bg-layer {
            position: absolute;
            inset: 0;
            background-image: url("{{ asset('images/login-library.jpg') }}");
            background-size: cover;
            background-position: center;
            filter: blur(2.5px);
            animation: bgDrift 36s ease-in-out infinite alternate;
            will-change: transform;
        }

        .bg-vignette {
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at center, rgba(15, 23, 42, 0.28) 0%, rgba(15, 23, 42, 0.62) 100%);
        }

        @keyframes bgDrift {
            0% {
                transform: scale(1.03) translate3d(-0.8%, -0.5%, 0);
            }
            50% {
                transform: scale(1.06) translate3d(0.6%, 0.4%, 0);
            }
            100% {
                transform: scale(1.04) translate3d(0.9%, -0.4%, 0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .bg-layer {
                animation: none;
                transform: scale(1.03);
            }
            .bg-parallax {
                transition: none;
                transform: none !important;
            }
        }

        .font-display {
            font-family: 'Fraunces', Georgia, serif;
            letter-spacing: -0.02em;
        }

        .login-split-card {
            position: relative;
            z-index: 1;
            background: var(--surface);
            border: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow: 0 28px 65px -15px rgba(5, 12, 30, 0.65), 0 0 0 1px rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            overflow: hidden;
            width: 100%;
            max-width: 940px;
            display: flex;
            flex-direction: row;
            min-height: 560px;
        }

        .login-left {
            width: 46%;
            background: #1E3A8A;
            color: #F8FAFC;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 700;
            font-size: 1.25rem;
            color: #FFFFFF;
            text-decoration: none;
        }

        .school-photo-wrapper {
            margin: 1.75rem 0;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.16);
            aspect-ratio: 16 / 10;
            background: #143326;
        }

        .school-photo-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            filter: saturate(0.92);
        }

        .left-headline {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 1.55rem;
            margin-bottom: 0.65rem;
            line-height: 1.22;
            color: #FFFFFF;
        }

        .left-desc {
            font-size: 0.875rem;
            color: rgba(246, 243, 236, 0.82);
            line-height: 1.65;
            margin-bottom: 0;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            color: #F8FAFC;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 0.6rem;
        }
        .back-home:hover { color: #FFFFFF; text-decoration: underline; }

        .left-footer {
            font-size: 0.76rem;
            color: rgba(246, 243, 236, 0.58);
        }

        .login-right {
            width: 54%;
            padding: 2.5rem 2.75rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--surface);
        }

        .role-switcher {
            background: var(--paper);
            border: 1px solid var(--line);
            padding: 0.25rem;
            border-radius: 10px;
            display: flex;
            gap: 0.25rem;
            margin-bottom: 1.5rem;
        }

        .role-switcher .nav-link {
            flex: 1;
            border: none;
            border-radius: 8px;
            padding: 0.55rem 0.75rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--ink-muted);
            background: transparent;
            transition: all 0.15s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
        }

        .role-switcher .nav-link:hover { color: var(--ink); }

        .role-switcher .nav-link.active {
            background: var(--surface);
            color: var(--forest);
            box-shadow: 0 1px 2px rgba(26, 25, 22, 0.08);
        }

        .form-label-upper {
            font-size: 0.73rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--ink-muted);
            margin-bottom: 0.4rem;
        }

        .custom-input-group {
            background: #F8FAFC;
            border: 1px solid var(--line);
            border-radius: 10px;
            display: flex;
            align-items: center;
            padding: 0.15rem 0.85rem;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .custom-input-group:focus-within {
            background: var(--surface);
            border-color: var(--forest);
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
        }

        .custom-input-group .input-icon {
            color: var(--ink-muted);
            font-size: 1rem;
            margin-right: 0.65rem;
        }

        .custom-input-group input {
            border: none;
            background: transparent;
            width: 100%;
            padding: 0.62rem 0;
            font-size: 0.92rem;
            color: var(--ink);
            outline: none;
        }

        .custom-input-group input::placeholder { color: #9E978B; }

        .btn-toggle-pin {
            background: none;
            border: none;
            color: var(--ink-muted);
            padding: 0;
            cursor: pointer;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
        }
        .btn-toggle-pin:hover { color: var(--ink); }

        .btn-submit-primary {
            background: var(--forest);
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.94rem;
            border-radius: 10px;
            padding: 0.78rem 1rem;
            border: none;
            width: 100%;
            transition: background-color 0.15s ease;
        }
        .btn-submit-primary:hover {
            background: var(--forest-hover);
            color: #FFFFFF;
        }

        .link-forest {
            color: var(--forest);
            text-decoration: none;
            font-weight: 600;
        }
        .link-forest:hover { text-decoration: underline; color: var(--forest-hover); }

        .quick-demo-box {
            background: var(--paper);
            border-radius: 10px;
            padding: 0.75rem 0.9rem;
            font-size: 0.78rem;
            color: var(--ink-muted);
            border: 1px dashed #CFC6B8;
            margin-top: 1.25rem;
        }

        @media (max-width: 820px) {
            .login-split-card { flex-direction: column; max-width: 480px; }
            .login-left, .login-right { width: 100%; padding: 2rem 1.5rem; }
            .school-photo-wrapper { margin: 1.25rem 0; }
        }
    </style>
</head>
<body>

    <div class="bg-backdrop" aria-hidden="true">
        <div class="bg-parallax" id="bgParallax">
            <div class="bg-layer"></div>
        </div>
        <div class="bg-vignette"></div>
    </div>

    <div class="login-split-card">
        <div class="login-left">
            <div>
                <a href="{{ url('/') }}" class="brand-logo">
                    <i class="bi bi-book-half"></i>
                    <span>PustakaKu</span>
                </a>

                <div class="school-photo-wrapper">
                    <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=800&q=80" alt="Gedung Sekolah SMP">
                </div>

                <h2 class="left-headline">Gerbang Katalog <span style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600;">&amp;</span> Bacaan Sekolah</h2>
                <p class="left-desc">
                    Masuk menggunakan Nomor Induk Siswa atau akun petugas untuk mengecek koleksi buku, lokasi rak, dan catatan peminjaman.
                </p>
            </div>

            <div>
                <a href="{{ url('/') }}" class="back-home"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke beranda</a>
                <div class="left-footer">PustakaKu • Perpustakaan Digital SMP</div>
            </div>
        </div>

        <div class="login-right">
            <div class="mb-4">
                <h1 class="font-display h3 fw-semibold mb-1">Masuk ke Portal</h1>
                <p class="small mb-0" style="color: var(--ink-muted);">Pilih peran Anda untuk melanjutkan</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 d-flex align-items-center py-2 px-3 mb-3" style="background: #DCFCE7; color: #166534; border-radius: 10px;" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <small>{{ session('success') }}</small>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 d-flex align-items-center py-2 px-3 mb-3" style="background: #FEE2E2; color: #991B1B; border-radius: 10px;" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <small>{{ session('error') }}</small>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label-upper" for="inputIdentifier">Email atau NIS</label>
                    <div class="custom-input-group">
                        <i class="bi bi-person-badge input-icon"></i>
                        <input type="text" name="identifier" id="inputIdentifier" placeholder="Contoh: 2026001 atau petugas@smp.sch.id" value="{{ old('identifier') }}" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label-upper mb-0" for="inputPin">Kode PIN</label>
                        <a href="#" class="link-forest" style="font-size: 0.78rem;" onclick="alert('Silakan hubungi petugas perpustakaan atau Admin IT sekolah untuk pemulihan PIN.'); return false;">Lupa PIN?</a>
                    </div>
                    <div class="custom-input-group">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" name="pin" id="inputPin" placeholder="••••••" required>
                        <button type="button" class="btn-toggle-pin" onclick="togglePin('inputPin', this)" title="Tampilkan/Sembunyikan PIN">
                            <i class="bi bi-eye-slash"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-submit-primary">
                    Masuk ke Portal
                </button>
            </form>

            <div class="quick-demo-box">
                <div class="fw-semibold mb-1" style="color: var(--forest);"><i class="bi bi-lightning-charge-fill me-1"></i>Isi Cepat Akun Demo:</div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm bg-white border py-1 px-2" style="font-size: 0.73rem;" onclick="isiAkun('2026001', '123456')">
                        <strong>Ahmad Rizky</strong> (Siswa)
                    </button>
                    <button type="button" class="btn btn-sm bg-white border py-1 px-2" style="font-size: 0.73rem;" onclick="isiAkun('2026002', '123456')">
                        <strong>Dewi Sartika</strong> (Siswa)
                    </button>
                    <button type="button" class="btn btn-sm bg-white border py-1 px-2" style="font-size: 0.73rem;" onclick="isiAkun('petugas@smp.sch.id', '123456')">
                        <strong>Bu Siti</strong> (Petugas)
                    </button>
                    <button type="button" class="btn btn-sm bg-white border py-1 px-2" style="font-size: 0.73rem;" onclick="isiAkun('admin@smp.sch.id', '123456')">
                        <strong>Pak Hendra</strong> (Admin)
                    </button>
                </div>
            </div>

            <div class="text-center mt-3 small" style="color: var(--ink-muted); font-size: 0.8rem;">
                Kesulitan masuk? <a href="#" class="link-forest" onclick="alert('Silakan temui petugas perpustakaan atau Admin IT sekolah.'); return false;">Hubungi Petugas</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function isiAkun(identifier, pin) {
            document.getElementById('inputIdentifier').value = identifier;
            document.getElementById('inputPin').value = pin;
        }

        function togglePin(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }

        (function initBgParallax() {
            const parallaxEl = document.getElementById('bgParallax');
            if (!parallaxEl) return;

            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const hasFinePointer = window.matchMedia('(pointer: fine)').matches;
            if (prefersReduced || !hasFinePointer) return;

            let rafId = null;
            let targetX = 0;
            let targetY = 0;

            window.addEventListener('mousemove', function (e) {
                const normX = (e.clientX / window.innerWidth) - 0.5;
                const normY = (e.clientY / window.innerHeight) - 0.5;
                targetX = (-normX * 20).toFixed(2);
                targetY = (-normY * 14).toFixed(2);

                if (!rafId) {
                    rafId = window.requestAnimationFrame(function () {
                        parallaxEl.style.transform = 'translate3d(' + targetX + 'px, ' + targetY + 'px, 0)';
                        rafId = null;
                    });
                }
            }, { passive: true });
        })();
    </script>
</body>
</html>
