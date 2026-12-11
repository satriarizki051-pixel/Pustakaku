@extends('layouts.siswa')

@section('title', 'Katalog Perpustakaan')

@push('styles')
<style>
    @keyframes student-rise-in {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .student-welcome {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: clamp(1.25rem, 3vw, 2rem);
        border: 1px solid #DBEAFE;
        border-radius: 18px;
        background: linear-gradient(120deg, #EFF6FF 0%, #FFFFFF 58%, #F5F3FF 100%);
        animation: student-rise-in 550ms both;
    }
    .student-welcome::after {
        content: '';
        position: absolute;
        z-index: -1;
        width: 190px;
        height: 190px;
        right: -55px;
        top: -100px;
        border-radius: 50%;
        background: rgba(96, 165, 250, 0.16);
        box-shadow: 0 0 0 28px rgba(96, 165, 250, 0.06), 0 0 0 56px rgba(96, 165, 250, 0.04);
    }
    .welcome-date {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .45rem .7rem;
        border: 1px solid rgba(29, 78, 216, .12);
        border-radius: 999px;
        background: rgba(255,255,255,.8);
        color: var(--ink-muted);
        white-space: nowrap;
    }
    .catalog-search { border-radius: 10px; min-height: 48px; }
    .category-chip {
        border: 1px solid var(--line);
        color: var(--ink-muted);
        background: var(--surface);
        border-radius: 999px;
        padding: .42rem .9rem;
        text-decoration: none;
        font-size: .84rem;
        font-weight: 500;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .category-chip:hover { color: var(--ink); border-color: #CFC6B8; background: var(--paper-well); }
    .category-chip.active {
        color: #FFFFFF;
        border-color: var(--forest);
        background: var(--forest);
        font-weight: 600;
    }

    .book-cover {
        aspect-ratio: 2 / 3;
        object-fit: cover;
        width: 100%;
        background: var(--paper-well);
    }

    .book-title {
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.7em;
        font-size: 0.94rem;
    }

    .floating-request-btn {
        position: fixed;
        bottom: 24px;
        left: 24px;
        z-index: 1040;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: var(--forest);
        color: #FFFFFF;
        border: none;
        box-shadow: 0 10px 25px rgba(29, 78, 216, 0.35);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        cursor: pointer;
        transition: transform 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
    }

    .floating-request-btn:hover {
        background: var(--forest-hover);
        color: #FFFFFF;
        transform: translateY(-3px) scale(1.04);
        box-shadow: 0 14px 30px rgba(29, 78, 216, 0.42);
    }

    .floating-request-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        min-width: 22px;
        height: 22px;
        padding: 0 6px;
        border-radius: 999px;
        background: #EF4444;
        color: #FFFFFF;
        font-size: 0.7rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #FFFFFF;
    }
        line-height: 1.35;
    }

    .catalog-card {
        border: 1px solid var(--line);
        border-radius: 12px;
        overflow: hidden;
        background: var(--surface);
        height: 100%;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.035);
        animation: student-rise-in 450ms both;
        transition: border-color 0.22s ease, transform 0.24s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.24s ease;
    }
    .catalog-card:hover,
    .catalog-card:focus-visible {
        border-color: #93C5FD;
        transform: translateY(-6px);
        box-shadow: 0 14px 28px rgba(30, 64, 175, 0.12);
        outline: none;
    }
    .catalog-card:active {
        transform: translateY(-2px) scale(0.985);
        box-shadow: 0 6px 14px rgba(30, 64, 175, 0.1);
    }
    .catalog-card-cta {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.74rem;
        font-weight: 600;
        color: var(--forest);
        opacity: 0.85;
        transition: opacity 0.18s ease, transform 0.2s ease;
    }
    .catalog-card:hover .catalog-card-cta { opacity: 1; transform: translateX(3px); }

    .detail-meta-item {
        background: #F8FAFC;
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 0.65rem 0.8rem;
        height: 100%;
    }
    .detail-meta-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--ink-muted);
        font-weight: 700;
        margin-bottom: 0.2rem;
    }
    .detail-meta-value {
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--ink);
        word-break: break-word;
    }
    .catalog-card img { transition: transform 350ms ease; }
    .catalog-card:hover img { transform: scale(1.035); }
    .catalog-card:nth-child(3n + 2) { animation-delay: 70ms; }
    .catalog-card:nth-child(3n) { animation-delay: 140ms; }
    .catalog-info { padding: 14px; }

    .stock-pill {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.22rem 0.55rem;
        border-radius: 999px;
        backdrop-filter: blur(6px);
    }
    .stock-pill.available { background: rgba(255, 255, 255, 0.92); color: var(--forest); border: 1px solid rgba(27, 67, 50, 0.15); }
    .stock-pill.empty { background: rgba(254, 226, 226, 0.95); color: #991B1B; }

    .section-kicker {
        color: var(--forest);
        font-size: .74rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .library-card-banner {
        background: radial-gradient(circle at 100% 0%, rgba(147, 197, 253, .34), transparent 38%), linear-gradient(140deg, #1E3A8A, #1D4ED8);
        color: #F8FAFC;
        border-radius: 14px;
        padding: 1.25rem;
        box-shadow: 0 12px 26px rgba(30, 64, 175, .16);
    }

    @media (max-width: 575.98px) {
        .student-main { padding-top: .25rem !important; }
        .catalog-heading { font-size: 1.6rem; }
        .student-welcome { padding: 1.1rem; }
    }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
    }
</style>
@endpush

@section('content')
<main class="student-main">
    <section class="mb-4" aria-labelledby="catalog-heading">
        <div class="student-welcome d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-3">
            <div>
                <p class="section-kicker mb-2"><i class="bi bi-stars me-1"></i>Temukan bacaan favoritmu</p>
                <h1 id="catalog-heading" class="catalog-heading h2 fw-semibold mb-2">Halo, {{ $siswa->nama_siswa }}!</h1>
                <p class="mb-0" style="color: var(--ink-muted);">Cari judul buku, penulis, atau lokasi rak sebelum mengambilnya di perpustakaan.</p>
            </div>
            <div class="welcome-date small">
                <i class="bi bi-calendar3 me-1"></i>{{ now()->isoFormat('D MMMM Y') }}
            </div>
        </div>

        <form action="{{ route('siswa.dashboard') }}" method="GET" role="search" class="card-custom p-2 p-sm-3 mb-3">
            @if($kategoriAktif)<input type="hidden" name="kategori" value="{{ $kategoriAktif }}">@endif
            <div class="row g-2">
                <div class="col-12 col-md">
                    <label class="visually-hidden" for="catalog-query">Cari judul, penulis, ISBN, atau kode rak</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 catalog-search"><i class="bi bi-search" style="color: var(--forest);"></i></span>
                        <input id="catalog-query" type="search" name="q" value="{{ $pencarian }}" class="form-control border-start-0 catalog-search" placeholder="Cari judul, penulis, ISBN, atau kode rak…">
                    </div>
                </div>
                <div class="col-12 col-md-auto">
                    <button class="btn btn-forest w-100 catalog-search px-4" type="submit">Cari Koleksi</button>
                </div>
            </div>
        </form>

        <nav class="d-flex gap-2 overflow-auto pb-1" aria-label="Filter kategori buku">
            <a class="category-chip {{ !$kategoriAktif ? 'active' : '' }}" href="{{ route('siswa.dashboard', array_filter(['q' => $pencarian])) }}">Semua Koleksi</a>
            @foreach($kategoriList as $kategori)
                <a class="category-chip {{ (string) $kategoriAktif === (string) $kategori->id ? 'active' : '' }}" href="{{ route('siswa.dashboard', array_filter(['kategori' => $kategori->id, 'q' => $pencarian])) }}">{{ $kategori->nama_kategori }}</a>
            @endforeach
        </nav>
    </section>

    <div class="row g-4">
        <section class="col-lg-8 col-xl-9" aria-labelledby="collection-heading">
            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 id="collection-heading" class="h4 fw-semibold mb-0">Koleksi Buku</h2>
                    <p class="small mb-0" style="color: var(--ink-muted);">{{ $koleksiBuku->total() }} buku ditemukan</p>
                </div>
                @if($pencarian || $kategoriAktif)
                    <a class="small text-decoration-none fw-semibold" style="color: var(--forest);" href="{{ route('siswa.dashboard') }}">Hapus filter</a>
                @endif
            </div>

            @if($koleksiBuku->count())
                <div class="row g-3">
                    @foreach($koleksiBuku as $b)
                        @php
                            $rakKode = $b->rak->kode_rak ?? '-';
                            $rakNama = $b->rak->nama_rak ?? '';
                            $rakLokasi = $b->rak->lokasi ?? '';
                            $lokasiRakLengkap = 'Rak ' . $rakKode
                                . ($rakNama ? ' — ' . $rakNama : '')
                                . ($rakLokasi ? ' (' . $rakLokasi . ')' : '');
                        @endphp
                        <article class="col-6 col-md-4 col-xl-3">
                            <div class="catalog-card"
                                 role="button"
                                 tabindex="0"
                                 aria-label="Lihat detail buku {{ $b->judul_buku }}"
                                 data-bs-toggle="modal"
                                 data-bs-target="#bookDetailModal"
                                 data-judul="{{ $b->judul_buku }}"
                                 data-pengarang="{{ $b->pengarang ?: 'Penulis belum dicatat' }}"
                                 data-kategori="{{ $b->kategori->nama_kategori ?? 'Umum' }}"
                                 data-penerbit="{{ $b->penerbit ?: '-' }}"
                                 data-tahun="{{ $b->tahun_terbit ?: '-' }}"
                                 data-isbn="{{ $b->isbn ?: '-' }}"
                                 data-stok-tersedia="{{ $b->stok_tersedia }}"
                                 data-stok-total="{{ $b->stok_total }}"
                                 data-rak="{{ $lokasiRakLengkap }}"
                                 data-cover="{{ $b->cover_url }}">
                                <div class="position-relative">
                                    <img class="book-cover" src="{{ $b->cover_url }}" alt="Sampul buku {{ $b->judul_buku }}" loading="lazy">
                                    <span class="stock-pill tabular-nums {{ $b->stok_tersedia > 0 ? 'available' : 'empty' }}">
                                        {{ $b->stok_tersedia > 0 ? 'Stok ' . $b->stok_tersedia : 'Habis' }}
                                    </span>
                                </div>
                                <div class="catalog-info">
                                    <span class="small fw-semibold" style="color: var(--forest); font-size: 0.76rem;">{{ $b->kategori->nama_kategori ?? 'Umum' }}</span>
                                    <h3 class="book-title fw-bold mt-1 mb-1" title="{{ $b->judul_buku }}">{{ $b->judul_buku }}</h3>
                                    <p class="small text-truncate mb-3" style="color: var(--ink-muted);">{{ $b->pengarang ?: 'Penulis belum dicatat' }}</p>
                                    <div class="d-flex justify-content-between align-items-center gap-2 pt-2 small" style="border-top: 1px solid var(--line);">
                                        <span class="text-truncate fw-medium" style="color: var(--ink);" title="{{ $lokasiRakLengkap }}">
                                            <i class="bi bi-bookshelf me-1" style="color: var(--forest);"></i>Rak {{ $rakKode }}
                                        </span>
                                        <span class="catalog-card-cta flex-shrink-0">
                                            Detail <i class="bi bi-arrow-right-short"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-4">{{ $koleksiBuku->links('pagination::bootstrap-5') }}</div>
            @else
                <div class="card-custom p-5 text-center">
                    <i class="bi bi-search display-6" style="color: var(--ink-muted);"></i>
                    <h3 class="h5 fw-semibold mt-3">Belum ada buku yang cocok</h3>
                    <p class="small mb-3" style="color: var(--ink-muted);">Coba kata kunci lain atau tampilkan semua koleksi.</p>
                    <a href="{{ route('siswa.dashboard') }}" class="btn btn-forest btn-sm px-3">Lihat semua koleksi</a>
                </div>
            @endif
        </section>

        <aside class="col-lg-4 col-xl-3" aria-label="Ringkasan akun dan peminjaman">
            {{-- Denda pinjaman aktif masih berupa estimasi; perhitungan berhenti setelah buku dikembalikan. --}}
            @php
                $peminjamanTerlambat = $peminjamanAktif->filter(function ($p) {
                    return \Carbon\Carbon::parse($p->tgl_jatuh_tempo)->lt(\Carbon\Carbon::today());
                });
            @endphp

            @if($peminjamanTerlambat->isNotEmpty())
                <section class="card-custom p-3 mb-3 border border-danger border-2" style="background: linear-gradient(145deg, #fff1f0 0%, #fffaf5 100%); box-shadow: 0 8px 24px rgba(180, 35, 24, 0.14);" role="alert" aria-labelledby="overdue-heading">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <h2 id="overdue-heading" class="h6 fw-bold text-danger mb-0">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>Terlambat Mengembalikan
                        </h2>
                        <span class="badge rounded-pill text-bg-danger">{{ $peminjamanTerlambat->count() }} Buku</span>
                    </div>
                    <p class="small fw-medium mb-3" style="color: #842029;">
                        Segera kembalikan buku ke petugas perpustakaan agar denda tidak terus bertambah (Rp 1.000/hari).
                    </p>
                    @foreach($peminjamanTerlambat as $telat)
                        @php
                            $hariTelat = (int) \Carbon\Carbon::parse($telat->tgl_jatuh_tempo)->diffInDays(\Carbon\Carbon::today());
                            $estimasiDenda = $hariTelat * 1000;
                        @endphp
                        <div class="small {{ !$loop->first ? 'pt-2 mt-2 border-top border-danger-subtle' : '' }}">
                            <div class="fw-semibold mb-1 text-dark">
                                @forelse($telat->detail as $item)
                                    {{ $item->buku->judul_buku ?? 'Buku tidak tersedia' }}@if(!$loop->last), @endif
                                @empty
                                    Detail buku tidak tersedia
                                @endforelse
                            </div>
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span style="color: var(--ink-muted);">Telat {{ $hariTelat }} hari</span>
                                <strong class="text-danger fs-6">Rp {{ number_format($estimasiDenda, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif

            @if($daftarDenda->isNotEmpty())
                @php
                    $adaDendaBelumLunas = $daftarDenda->contains('status_denda', 'Belum Lunas');
                @endphp
                <section class="card-custom p-3 mb-3 border {{ $adaDendaBelumLunas ? 'border-danger border-2' : 'border-success' }}" style="{{ $adaDendaBelumLunas ? 'background: linear-gradient(145deg, #fff1f0 0%, #fffaf5 100%); box-shadow: 0 8px 24px rgba(180, 35, 24, 0.14);' : 'background: linear-gradient(145deg, #effcf3 0%, #ffffff 100%);' }}" aria-labelledby="fines-heading" {{ $adaDendaBelumLunas ? 'role=alert' : '' }}>
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <h2 id="fines-heading" class="h6 fw-bold {{ $adaDendaBelumLunas ? 'text-danger' : 'text-success' }} mb-0">
                            <i class="bi {{ $adaDendaBelumLunas ? 'bi-exclamation-triangle-fill' : 'bi-receipt' }} me-1"></i>Informasi Denda
                        </h2>
                        <span class="badge rounded-pill {{ $adaDendaBelumLunas ? 'text-bg-danger' : 'text-bg-success' }}">{{ $adaDendaBelumLunas ? 'Ada yang belum lunas' : 'Semua sudah lunas' }}</span>
                    </div>
                    <p class="small fw-medium mb-3" style="{{ $adaDendaBelumLunas ? 'color: #842029;' : 'color: #166534;' }}">{{ $adaDendaBelumLunas ? 'Silakan hubungi pustakawan untuk menyelesaikan pembayaran denda.' : 'Berikut riwayat denda keterlambatan buku kamu.' }}</p>
                    @foreach($daftarDenda as $denda)
                        <div class="small {{ !$loop->first ? 'pt-2 mt-2 border-top border-danger-subtle' : '' }}">
                            <div class="fw-semibold mb-1">
                                @forelse($denda->peminjaman->detail as $item)
                                    {{ $item->buku->judul_buku ?? 'Buku tidak tersedia' }}@if(!$loop->last), @endif
                                @empty
                                    Detail buku tidak tersedia
                                @endforelse
                            </div>
                            <div class="d-flex justify-content-between gap-2">
                                <span style="color: var(--ink-muted);">Denda</span>
                                <strong class="badge rounded-pill {{ $denda->status_denda === 'Belum Lunas' ? 'text-bg-danger' : 'text-bg-success' }}">{{ $denda->status_denda }}</strong>
                                <strong class="fs-6">Rp {{ number_format($denda->denda_terutang, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif

            <section class="library-card-banner mb-3">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.08em; color: rgba(246,243,236,0.72); font-weight: 600;">Kartu Anggota</div>
                        <div class="fw-semibold mt-1">{{ $siswa->kelas->nama_kelas ?? 'Siswa' }}</div>
                    </div>
                    <span class="badge {{ $siswa->status === 'Aktif' ? 'bg-light text-dark' : 'bg-secondary text-white' }}">{{ $siswa->status }}</span>
                </div>
                <div class="small mb-3" style="color: rgba(246,243,236,0.8);">NIS <strong class="text-white tabular-nums">{{ $siswa->nis }}</strong></div>
                <div class="pt-2 d-flex justify-content-between small" style="border-top: 1px solid rgba(255,255,255,0.16);">
                    <span style="color: rgba(246,243,236,0.8);">Sedang dipinjam</span>
                    <strong>{{ $peminjamanAktif->sum(fn ($p) => $p->detail->count()) }} buku</strong>
                </div>
                <div class="d-flex justify-content-between small mt-1">
                    <span style="color: rgba(246,243,236,0.8);">Total kunjungan</span>
                    <strong>{{ $totalKunjungan }}x</strong>
                </div>
            </section>

            <section class="card-custom p-3 p-md-4" aria-labelledby="loans-heading">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 id="loans-heading" class="h5 fw-semibold mb-0">Peminjaman Aktif</h2>
                    <span class="badge badge-soft-primary">{{ $peminjamanAktif->count() }}</span>
                </div>
                @forelse($peminjamanAktif as $p)
                    <div class="py-3" style="border-top: 1px solid #F1ECE3;">
                        @foreach($p->detail as $item)
                            <div class="d-flex gap-2 align-items-start mb-2">
                                <i class="bi bi-book mt-1" style="color: var(--forest);"></i>
                                <div class="small fw-semibold">{{ $item->buku->judul_buku ?? 'Buku tidak tersedia' }}</div>
                            </div>
                        @endforeach
                        @php
                            $terlambat = \Carbon\Carbon::parse($p->tgl_jatuh_tempo)->isPast();
                        @endphp
                        <div class="small {{ $terlambat ? 'text-danger fw-semibold' : '' }} tabular-nums" style="{{ !$terlambat ? 'color: var(--ink-muted);' : '' }}">
                            <i class="bi bi-calendar2-week me-1"></i>Jatuh tempo {{ \Carbon\Carbon::parse($p->tgl_jatuh_tempo)->format('d/m/Y') }}
                            @if($terlambat) • Terlambat @endif
                        </div>
                    </div>
                @empty
                    <p class="small pt-3 mb-0" style="border-top: 1px solid #F1ECE3; color: var(--ink-muted);">Belum ada buku yang sedang kamu pinjam.</p>
                @endforelse
                <div class="pt-3 mt-2 small" style="border-top: 1px solid #F1ECE3; color: var(--ink-muted);">
                    <i class="bi bi-info-circle me-1" style="color: var(--forest);"></i>Untuk meminjam atau mengembalikan buku, tunjukkan NIS ke pustakawan.
                </div>
            </section>
        </aside>
    </div>
</main>

<!-- Tombol Bulat Melayang Kiri Bawah: Request Buku Baru -->
<button type="button"
        id="btnFloatingRequestBuku"
        class="floating-request-btn"
        data-bs-toggle="modal"
        data-bs-target="#requestBukuModal"
        title="Request Pengadaan Buku Baru"
        aria-label="Request Pengadaan Buku Baru">
    <i class="bi bi-bookmark-plus-fill"></i>
    @if($riwayatRequest->count() > 0)
        <span class="floating-request-badge">{{ $riwayatRequest->count() }}</span>
    @endif
</button>

<!-- Modal Request Pengadaan Buku Baru -->
<div class="modal fade" id="requestBukuModal" tabindex="-1" aria-labelledby="requestBukuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px; overflow: hidden;">
            <div class="modal-header border-bottom px-4 py-3" style="background: #F8FAFC; border-color: var(--line) !important;">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-bookmark-plus-fill fs-5" style="color: var(--forest);"></i>
                    <h2 id="requestBukuModalLabel" class="h6 fw-bold mb-0">Request Buku Baru</h2>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <p class="small mb-3" style="color: var(--ink-muted);">
                    Buku yang kamu cari belum tersedia? Usulkan pengadaan buku baru ke petugas perpustakaan.
                </p>

                <form id="formRequestBuku" action="{{ route('siswa.request-buku.store') }}" method="POST" class="mb-3" onsubmit="const btn = this.querySelector('button[type=submit]'); if (this.dataset.submitted) { return false; } this.dataset.submitted = '1'; btn.disabled = true; btn.innerHTML = '<span class=\'spinner-border spinner-border-sm me-1\'></span>Mengirim...';">
                    @csrf
                    <div class="mb-2">
                        <label for="reqJudulBuku" class="form-label small fw-semibold mb-1">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" id="reqJudulBuku" name="judul_buku" class="form-control" placeholder="Judul buku yang diusulkan" value="{{ old('judul_buku') }}" required>
                    </div>
                    <div class="mb-2">
                        <label for="reqPengarang" class="form-label small fw-semibold mb-1">Pengarang / Penerbit</label>
                        <input type="text" id="reqPengarang" name="pengarang" class="form-control" placeholder="Opsional" value="{{ old('pengarang') }}">
                    </div>
                    <div class="mb-3">
                        <label for="reqAlasan" class="form-label small fw-semibold mb-1">Alasan / Catatan</label>
                        <textarea id="reqAlasan" name="alasan" rows="2" class="form-control" placeholder="Opsional">{{ old('alasan') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-semibold">
                        <i class="bi bi-send me-1"></i>Kirim Request Buku
                    </button>
                </form>

                @if($riwayatRequest->count())
                    <div class="pt-3 border-top">
                        <div class="small fw-semibold mb-2">Riwayat Request Kamu</div>
                        <div class="d-flex flex-column gap-2" style="max-height: 210px; overflow-y: auto;">
                            @foreach($riwayatRequest as $req)
                                <div class="p-2 rounded-3 bg-light border" style="font-size: 0.8rem;">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <span class="fw-semibold">{{ $req->judul_buku }}</span>
                                        <span class="badge {{ match($req->status) { 'Disetujui' => 'bg-info bg-opacity-10 text-info', 'Sudah Tersedia' => 'bg-success bg-opacity-10 text-success', 'Ditolak' => 'bg-danger bg-opacity-10 text-danger', default => 'bg-warning bg-opacity-10 text-warning' } }}">{{ $req->status }}</span>
                                    </div>
                                    @if($req->catatan_petugas)
                                        <div class="text-muted mt-1">Catatan: {{ $req->catatan_petugas }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Buku -->
<div class="modal fade" id="bookDetailModal" tabindex="-1" aria-labelledby="bookDetailModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px; overflow: hidden;">
            <div class="modal-header border-bottom px-4 py-3" style="background: #F8FAFC; border-color: var(--line) !important;">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-book-half fs-5" style="color: var(--forest);"></i>
                    <span class="fw-semibold small text-uppercase" style="letter-spacing: 0.05em; color: var(--ink-muted);">Detail Informasi Buku</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4 align-items-start">
                    <div class="col-12 col-sm-4">
                        <div class="position-relative rounded-3 overflow-hidden border" style="border-color: var(--line) !important; background: var(--paper-well);">
                            <img id="modalBookCover" src="" alt="Sampul buku" class="w-100" style="aspect-ratio: 2 / 3; object-fit: cover; display: block;">
                        </div>
                        <div id="modalBookStatusBadge" class="mt-3 text-center"></div>
                    </div>
                    <div class="col-12 col-sm-8">
                        <span id="modalBookKategori" class="badge badge-soft-primary mb-2"></span>
                        <h3 id="bookDetailModalTitle" class="font-display h4 fw-bold mb-1"></h3>
                        <p id="modalBookPengarang" class="small mb-3" style="color: var(--ink-muted);"></p>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="detail-meta-item">
                                    <div class="detail-meta-label"><i class="bi bi-building me-1"></i>Penerbit</div>
                                    <div id="modalBookPenerbit" class="detail-meta-value"></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="detail-meta-item">
                                    <div class="detail-meta-label"><i class="bi bi-calendar-event me-1"></i>Tahun Terbit</div>
                                    <div id="modalBookTahun" class="detail-meta-value tabular-nums"></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="detail-meta-item">
                                    <div class="detail-meta-label"><i class="bi bi-upc-scan me-1"></i>ISBN</div>
                                    <div id="modalBookIsbn" class="detail-meta-value tabular-nums"></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="detail-meta-item">
                                    <div class="detail-meta-label"><i class="bi bi-layers me-1"></i>Stok (Tersedia / Total)</div>
                                    <div id="modalBookStok" class="detail-meta-value tabular-nums"></div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="detail-meta-item">
                                    <div class="detail-meta-label"><i class="bi bi-bookshelf me-1"></i>Lokasi Rak</div>
                                    <div id="modalBookRak" class="detail-meta-value"></div>
                                </div>
                            </div>
                        </div>

                        <div class="p-3 rounded-3 small d-flex align-items-start gap-2" style="background: var(--forest-soft); color: var(--ink); border: 1px solid #DBEAFE;">
                            <i class="bi bi-info-circle-fill mt-1 flex-shrink-0" style="color: var(--forest);"></i>
                            <div>Untuk meminjam buku ini, silakan ambil di lokasi rak yang tertera dan tunjukkan <strong>NIS ({{ $siswa->nis }})</strong> ke meja pustakawan.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const modalEl = document.getElementById('bookDetailModal');
        if (!modalEl) return;

        modalEl.addEventListener('show.bs.modal', function (event) {
            const card = event.relatedTarget;
            if (!card) return;

            const d = card.dataset;
            const tersedia = parseInt(d.stokTersedia || '0', 10);
            const total = parseInt(d.stokTotal || '0', 10);

            document.getElementById('modalBookCover').src = d.cover || '';
            document.getElementById('modalBookCover').alt = 'Sampul buku ' + (d.judul || '');
            document.getElementById('modalBookKategori').textContent = d.kategori || 'Umum';
            document.getElementById('bookDetailModalTitle').textContent = d.judul || '-';
            document.getElementById('modalBookPengarang').textContent = 'Oleh ' + (d.pengarang || 'Penulis belum dicatat');
            document.getElementById('modalBookPenerbit').textContent = d.penerbit || '-';
            document.getElementById('modalBookTahun').textContent = d.tahun || '-';
            document.getElementById('modalBookIsbn').textContent = d.isbn || '-';
            document.getElementById('modalBookStok').textContent = tersedia + ' tersedia dari ' + total + ' eksemplar';
            document.getElementById('modalBookRak').textContent = d.rak || '-';

            const badgeWrap = document.getElementById('modalBookStatusBadge');
            badgeWrap.innerHTML = tersedia > 0
                ? '<span class="badge badge-soft-success w-100 py-2"><i class="bi bi-check-circle me-1"></i>Tersedia untuk Dipinjam</span>'
                : '<span class="badge badge-soft-danger w-100 py-2"><i class="bi bi-x-circle me-1"></i>Stok Sedang Habis</span>';
        });

        document.querySelectorAll('.catalog-card[role="button"]').forEach(function (card) {
            card.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    card.click();
                }
            });
        });
    })();
</script>
@endpush
