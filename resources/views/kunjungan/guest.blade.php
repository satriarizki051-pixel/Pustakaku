<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Kunjungan — PustakaKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --paper: #F5F7FA;
            --surface: #FFFFFF;
            --ink: #0F172A;
            --ink-muted: #526071;
            --line: #E2E8F0;
            --forest: #1D4ED8;
            --forest-hover: #1E40AF;
            --forest-soft: #EFF6FF;
        }
        body {
            background: var(--paper);
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }
        .font-display { font-family: 'Fraunces', Georgia, serif; letter-spacing: -0.02em; }
        .site-nav {
            background: rgba(245, 247, 250, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--line);
        }
        .brand-mark {
            width: 38px; height: 38px; border-radius: 10px;
            background: var(--forest); color: #fff;
            display: grid; place-items: center; font-size: 1.05rem;
        }
        .guest-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 1.75rem;
        }
        .btn-forest {
            background: var(--forest); border: 1px solid var(--forest); color: #fff;
            font-weight: 600; border-radius: 10px; padding: 0.7rem 1.25rem;
        }
        .btn-forest:hover { background: var(--forest-hover); border-color: var(--forest-hover); color: #fff; }
        .keperluan-chip {
            border: 1px solid var(--line); background: #F8FAFC; color: var(--ink-muted);
            border-radius: 999px; padding: 0.35rem 0.8rem; font-size: 0.8rem; font-weight: 500;
            cursor: pointer; transition: all 0.15s ease;
        }
        .keperluan-chip:hover, .keperluan-chip.active {
            border-color: var(--forest); background: var(--forest-soft); color: var(--forest);
        }
    </style>
</head>
<body>
    <nav class="site-nav sticky-top">
        <div class="container py-3 d-flex align-items-center justify-content-between gap-3">
            <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark">
                <span class="brand-mark"><i class="bi bi-book-half"></i></span>
                <span>
                    <span class="font-display fw-bold d-block" style="font-size: 1.1rem; line-height: 1.1;">PustakaKu</span>
                    <span class="d-block" style="font-size: 0.72rem; color: var(--ink-muted);">Buku Tamu Perpustakaan</span>
                </span>
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ url('/') }}" class="btn btn-sm btn-light border"><i class="bi bi-arrow-left me-1"></i>Beranda</a>
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">Masuk Portal</a>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-md-5" style="max-width: 960px;">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                <ul class="mb-0 ps-3 small">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <div class="guest-card">
                    <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary mb-2 px-3 py-2">
                        <i class="bi bi-person-lines-fill me-1"></i>Tanpa Perlu Login
                    </span>
                    <h1 class="font-display h3 fw-bold mb-1">Buku Tamu Kunjungan</h1>
                    <p class="text-muted small mb-4">Silakan isi data diri Anda secara manual sebelum memasuki area perpustakaan.</p>

                    <form action="{{ route('kunjungan.guest.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="namaPengunjung" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" id="namaPengunjung" name="nama_pengunjung" class="form-control" placeholder="Contoh: Ahmad Rizky" value="{{ old('nama_pengunjung') }}" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="kelasInstansi" class="form-label fw-semibold small">Kelas / Asal Instansi</label>
                            <input type="text" id="kelasInstansi" name="kelas_atau_instansi" class="form-control" placeholder="Contoh: 8A, Guru, atau Tamu Umum" value="{{ old('kelas_atau_instansi') }}">
                        </div>

                        <div class="mb-4">
                            <label for="keperluanInput" class="form-label fw-semibold small">Keperluan Kunjungan</label>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                @foreach(['Membaca Buku di Perpustakaan', 'Mengerjakan Tugas Sekolah', 'Meminjam / Mengembalikan Buku', 'Kegiatan Literasi'] as $preset)
                                    <button type="button" class="keperluan-chip" onclick="pilihKeperluan('{{ $preset }}', this)">{{ $preset }}</button>
                                @endforeach
                            </div>
                            <input type="text" id="keperluanInput" name="keperluan" class="form-control" placeholder="Atau ketik keperluan secara manual..." value="{{ old('keperluan', 'Membaca Buku di Perpustakaan') }}">
                        </div>

                        <button type="submit" class="btn btn-forest w-100">
                            <i class="bi bi-check2-circle me-2"></i>Catat Kunjungan Sekarang
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="guest-card">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                        <div>
                            <div class="text-muted small">Pengunjung Hari Ini</div>
                            <div class="font-display fs-3 fw-bold text-primary">{{ $totalHariIni }}</div>
                        </div>
                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                    </div>

                    <h2 class="h6 fw-bold mb-3">Kunjungan Terbaru Hari Ini</h2>
                    @if($kunjunganTerbaru->count())
                        <div class="list-group list-group-flush">
                            @foreach($kunjunganTerbaru as $k)
                                <div class="list-group-item px-0 py-2 border-light d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <div class="fw-semibold small">{{ $k->display_nama }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $k->display_asal }} · {{ $k->keperluan }}</div>
                                    </div>
                                    <span class="badge bg-light text-dark border" style="font-size: 0.72rem;">{{ substr($k->jam_masuk, 0, 5) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted small mb-0">Belum ada pengunjung tercatat hari ini. Jadilah yang pertama!</p>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <script>
        function pilihKeperluan(teks, btn) {
            document.getElementById('keperluanInput').value = teks;
            document.querySelectorAll('.keperluan-chip').forEach(el => el.classList.remove('active'));
            btn.classList.add('active');
        }
    </script>
</body>
</html>
