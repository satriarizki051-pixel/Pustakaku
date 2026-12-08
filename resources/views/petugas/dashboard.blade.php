@extends('layouts.app')

@section('title', 'Dashboard Petugas')
@section('page_title', 'Ringkasan Perpustakaan')

@push('styles')
<style>
    .stat-strip {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
        overflow: hidden;
    }
    .stat-cell {
        padding: 1.25rem 1.35rem;
        border-right: 1px solid var(--line);
    }
    .stat-cell:last-child { border-right: 0; }
    .stat-label {
        font-size: 0.74rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--ink-muted);
        font-weight: 700;
    }
    .stat-value {
        font-family: 'Fraunces', Georgia, serif;
        font-size: 2rem;
        font-weight: 600;
        line-height: 1.15;
        color: var(--ink);
        margin: 0.35rem 0 0.2rem;
    }
    .stat-sub {
        font-size: 0.8rem;
        color: var(--ink-muted);
    }
    @media (max-width: 1199.98px) {
        .stat-cell { border-right: 0; border-bottom: 1px solid var(--line); }
        .stat-cell:last-child { border-bottom: 0; }
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-column gap-4">

    <!-- Aksi Cepat Petugas -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="small" style="color: var(--ink-muted);">
            Pantau sirkulasi harian dan akses cepat pencatatan meja pustakawan.
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('petugas.peminjaman.create') }}" class="btn btn-primary-blue btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i>Peminjaman Baru
            </a>
            <a href="{{ route('petugas.pengembalian.create') }}" class="btn btn-light-blue btn-sm px-3">
                <i class="bi bi-arrow-return-left me-1"></i>Proses Pengembalian
            </a>
        </div>
    </div>

    <!-- Ringkasan Angka (Unified Editorial Strip) -->
    <div class="stat-strip">
        <div class="row g-0">
            <div class="col-sm-6 col-xl-3 stat-cell">
                <div class="stat-label">Total Eksemplar</div>
                <div class="stat-value tabular-nums">{{ $totalBuku }}</div>
                <div class="stat-sub">{{ $totalJudul }} judul buku terdaftar</div>
            </div>
            <div class="col-sm-6 col-xl-3 stat-cell">
                <div class="stat-label">Peminjaman Aktif</div>
                <div class="stat-value tabular-nums" style="color: #9A3412;">{{ $pinjamAktif }}</div>
                <div class="stat-sub">Buku sedang dipinjam siswa</div>
            </div>
            <div class="col-sm-6 col-xl-3 stat-cell">
                <div class="stat-label">Kunjungan Hari Ini</div>
                <div class="stat-value tabular-nums" style="color: var(--forest);">{{ $kunjunganHariIni }}</div>
                <div class="stat-sub">Siswa hadir membaca</div>
            </div>
            <div class="col-sm-6 col-xl-3 stat-cell">
                <div class="stat-label">Anggota Aktif</div>
                <div class="stat-value tabular-nums">{{ $siswaAktif }}</div>
                <div class="stat-sub">Dari total {{ $totalSiswa }} siswa</div>
            </div>
        </div>
    </div>

    <!-- Tabel Peminjaman Terbaru & Kunjungan -->
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card-custom h-100">
                <div class="card-header-custom">
                    <div class="fw-semibold" style="color: var(--ink);">
                        <i class="bi bi-journal-text me-2" style="color: var(--forest);"></i>Peminjaman Terbaru
                    </div>
                    <a href="{{ route('petugas.peminjaman.index') }}" class="btn btn-sm btn-light-blue py-1 px-2">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Buku</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjamanTerbaru as $pinjam)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $pinjam->siswa->nama_siswa ?? '-' }}</div>
                                        <small style="color: var(--ink-muted);">NIS: {{ $pinjam->siswa->nis ?? '-' }}</small>
                                    </td>
                                    <td>
                                        @foreach($pinjam->detail as $d)
                                            <div class="small fw-medium">{{ $d->buku->judul_buku ?? '-' }}</div>
                                        @endforeach
                                    </td>
                                    <td class="small tabular-nums">
                                        {{ \Carbon\Carbon::parse($pinjam->tgl_jatuh_tempo)->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        @if($pinjam->status == 'Dipinjam')
                                            <span class="badge badge-soft-warning">Dipinjam</span>
                                        @else
                                            <span class="badge badge-soft-success">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4" style="color: var(--ink-muted);">Belum ada data peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-custom h-100">
                <div class="card-header-custom">
                    <div class="fw-semibold" style="color: var(--ink);">
                        <i class="bi bi-person-walking me-2" style="color: var(--forest);"></i>Absensi Kunjungan Terbaru
                    </div>
                    <a href="{{ route('petugas.kunjungan.index') }}" class="btn btn-sm btn-light-blue py-1 px-2">Lihat Semua</a>
                </div>
                <div class="p-3">
                    @forelse($kunjunganTerbaru as $k)
                        <div class="d-flex align-items-center justify-content-between p-2 mb-2 rounded-3" style="background: #F8FAFC; border: 1px solid var(--line);">
                            <div>
                                <div class="fw-semibold small">{{ $k->siswa->nama_siswa ?? 'Siswa' }}</div>
                                <small style="color: var(--ink-muted);">{{ $k->siswa->kelas->nama_kelas ?? '' }} • {{ $k->keperluan ?? 'Membaca' }}</small>
                            </div>
                            <div class="text-end">
                                <span class="badge tabular-nums" style="background: var(--surface); border: 1px solid var(--line); color: var(--forest);">{{ substr($k->jam_masuk, 0, 5) }} WIB</span>
                                <div class="tabular-nums mt-1" style="font-size: 0.7rem; color: var(--ink-muted);">{{ \Carbon\Carbon::parse($k->tanggal_kunjungan)->format('d/m/Y') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 small" style="color: var(--ink-muted);">Belum ada catatan kunjungan terbaru.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
