@extends('layouts.app')

@section('title', 'Peminjaman Buku')
@section('page_title', 'Transaksi Peminjaman Buku')

@push('styles')
<style>
    .loan-page { --loan-blue: #1d4ed8; --loan-ink: #0f172a; --loan-border: #e2e8f0; }
    .loan-intro { display:flex; justify-content:space-between; align-items:flex-end; gap:1rem; margin-bottom:1.25rem; }
    .loan-intro h2 { color:var(--loan-ink); font-size:1.2rem; font-weight:700; margin:0 0 .25rem; }
    .loan-intro p { color:#64748b; font-size:.88rem; margin:0; }
    .loan-count { background:#eff6ff; border:1px solid #dbeafe; color:#1d4ed8; border-radius:9px; padding:.45rem .7rem; font-weight:650; font-size:.82rem; white-space:nowrap; }
    .loan-toolbar { background:#fff; border:1px solid var(--loan-border); border-radius:12px; padding:1rem; margin-bottom:1rem; }
    .loan-filters { display:flex; gap:.45rem; flex-wrap:wrap; }
    .loan-filter { border:1px solid var(--loan-border); border-radius:8px !important; color:#475569; font-size:.82rem; font-weight:550; padding:.45rem .75rem; text-decoration:none; background:#fff; }
    .loan-filter:hover { background:#f8fafc; color:#1d4ed8; }
    .loan-filter.active { background:#eff6ff; border-color:#bfdbfe; color:#1d4ed8; }
    .loan-toolbar-bottom { display:flex; justify-content:space-between; align-items:center; gap:.75rem; margin-top:.9rem; }
    .loan-search { width:min(100%, 390px); }
    .loan-search .form-control, .loan-search .input-group-text { border-color:var(--loan-border); }
    .loan-search .form-control:focus { box-shadow:0 0 0 3px rgba(29,78,216,.1); border-color:#93c5fd; }
    .loan-actions { display:flex; gap:.5rem; flex-wrap:wrap; }
    .loan-table-wrap { background:#fff; border:1px solid var(--loan-border); border-radius:12px; overflow:hidden; }
    .loan-table { min-width:850px; }
    .loan-table thead th { background:#f8fafc; }
    .loan-table tbody tr:last-child td { border-bottom:0; }
    .loan-student { color:#0f172a; font-weight:650; font-size:.88rem; }
    .loan-meta { color:#64748b; font-size:.76rem; margin-top:.15rem; }
    .loan-book { color:#334155; font-size:.82rem; margin-bottom:.2rem; }
    .loan-date { color:#334155; font-size:.82rem; font-variant-numeric:tabular-nums; white-space:nowrap; }
    .loan-empty { text-align:center; padding:3.5rem 1rem; }
    .loan-empty-icon { display:grid; place-items:center; width:54px; height:54px; border-radius:16px; margin:0 auto .85rem; background:#f1f5f9; color:#64748b; font-size:1.35rem; }
    .loan-empty h3 { color:#0f172a; font-size:.98rem; font-weight:700; }
    .loan-empty p { color:#64748b; font-size:.84rem; margin:0; }
    @media(max-width:767.98px) { .loan-intro { align-items:flex-start; flex-direction:column; } .loan-toolbar-bottom { align-items:stretch; flex-direction:column; } .loan-search { width:100%; } .loan-actions > a { flex:1; } }
</style>
@endpush

@section('content')
<div class="loan-page">
    <header class="loan-intro">
        <div>
            <h2>Daftar transaksi peminjaman</h2>
            <p>Pantau buku yang dipinjam, tanggal pengembalian, dan tindak lanjutnya.</p>
        </div>
        <span class="loan-count"><i class="bi bi-journal-bookmark me-1"></i>{{ $peminjamanList->total() }} transaksi</span>
    </header>

    <section class="loan-toolbar" aria-label="Filter dan tindakan transaksi">
        <nav class="loan-filters" aria-label="Filter status peminjaman">
            <a href="{{ route('petugas.peminjaman.index', array_filter(['q' => $search ?? null])) }}" class="loan-filter {{ empty($status) ? 'active' : '' }}">Semua</a>
            <a href="{{ route('petugas.peminjaman.index', array_filter(['status' => 'dipinjam', 'q' => $search ?? null])) }}" class="loan-filter {{ ($status ?? '') == 'dipinjam' ? 'active' : '' }}">Dipinjam</a>
            <a href="{{ route('petugas.peminjaman.index', array_filter(['status' => 'terlambat', 'q' => $search ?? null])) }}" class="loan-filter {{ ($status ?? '') == 'terlambat' ? 'active' : '' }}">Terlambat</a>
            <a href="{{ route('petugas.peminjaman.index', array_filter(['status' => 'selesai', 'q' => $search ?? null])) }}" class="loan-filter {{ ($status ?? '') == 'selesai' ? 'active' : '' }}">Selesai</a>
        </nav>

        <div class="loan-toolbar-bottom">
            <form action="{{ route('petugas.peminjaman.index') }}" method="GET" class="loan-search">
                @if(!empty($status))<input type="hidden" name="status" value="{{ $status }}">@endif
                <label for="loanSearch" class="visually-hidden">Cari siswa, NIS, atau buku</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input id="loanSearch" type="search" name="q" class="form-control" placeholder="Cari nama siswa, NIS, atau judul buku" value="{{ $search ?? '' }}">
                    <button class="btn btn-outline-primary" type="submit">Cari</button>
                </div>
            </form>
            <div class="loan-actions">
                <a href="{{ route('petugas.peminjaman.export-excel', request()->query()) }}" class="btn btn-outline-success btn-sm px-3">
                    <i class="bi bi-file-earmark-excel me-1"></i>Ekspor Excel
                </a>
                <a href="{{ route('petugas.peminjaman.create') }}" class="btn btn-primary-blue btn-sm px-3">
                    <i class="bi bi-plus-lg me-1"></i>Transaksi Baru
                </a>
            </div>
        </div>
    </section>

    <section class="loan-table-wrap" aria-label="Daftar transaksi peminjaman">
        <div class="table-responsive">
            <table class="table loan-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:56px">No.</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tanggal pinjam</th>
                        <th>Jatuh tempo</th>
                        <th>Status</th>
                        <th style="width:155px" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanList as $index => $p)
                        @php($isTerlambat = $p->status === 'Dipinjam' && \Carbon\Carbon::parse($p->tgl_jatuh_tempo)->lt(\Carbon\Carbon::today()))
                        <tr>
                            <td class="text-muted small">{{ $peminjamanList->firstItem() + $index }}</td>
                            <td>
                                <div class="loan-student">{{ $p->siswa->nama_siswa ?? '-' }}</div>
                                <div class="loan-meta">NIS {{ $p->siswa->nis ?? '-' }} <span aria-hidden="true">·</span> {{ $p->siswa->kelas->nama_kelas ?? '-' }}</div>
                            </td>
                            <td>
                                @forelse($p->detail as $item)
                                    <div class="loan-book"><i class="bi bi-book text-primary me-1"></i>{{ $item->buku->judul_buku ?? '-' }}</div>
                                @empty
                                    <span class="text-muted small">Data buku tidak tersedia</span>
                                @endforelse
                            </td>
                            <td class="loan-date">{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d/m/Y') }}</td>
                            <td class="loan-date {{ $isTerlambat ? 'text-danger fw-bold' : '' }}">{{ \Carbon\Carbon::parse($p->tgl_jatuh_tempo)->format('d/m/Y') }}</td>
                            <td>
                                @if($p->status === 'Dipinjam')
                                    @if($isTerlambat)
                                        <span class="badge badge-soft-danger"><i class="bi bi-alarm me-1"></i>Terlambat</span>
                                    @else
                                        <span class="badge badge-soft-warning"><i class="bi bi-hourglass-split me-1"></i>Dipinjam</span>
                                    @endif
                                @else
                                    <span class="badge badge-soft-success"><i class="bi bi-check-circle me-1"></i>Dikembalikan</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @if($p->status === 'Dipinjam')
                                    <a href="{{ route('petugas.pengembalian.create', ['id_peminjaman' => $p->id]) }}" class="btn btn-sm btn-success" title="Proses pengembalian"><i class="bi bi-arrow-return-left me-1"></i>Kembalikan</a>
                                @else
                                    <span class="text-muted small me-1">Selesai</span>
                                @endif
                                <form action="{{ route('petugas.peminjaman.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi peminjaman ini?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus transaksi" aria-label="Hapus transaksi peminjaman"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">
                            <div class="loan-empty">
                                <div class="loan-empty-icon"><i class="bi bi-journal-x"></i></div>
                                <h3>Transaksi tidak ditemukan</h3>
                                <p>Coba ubah kata kunci atau filter status yang dipilih.</p>
                            </div>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($peminjamanList->hasPages())
            <div class="p-3 border-top">{{ $peminjamanList->links('pagination::bootstrap-5') }}</div>
        @endif
    </section>
</div>
@endsection
