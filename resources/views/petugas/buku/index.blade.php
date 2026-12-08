@extends('layouts.app')

@section('title', 'Katalog Buku')
@section('page_title', 'Kelola Master Data Buku')

@section('content')
<div class="card-custom bg-white">
    <div class="card-header-custom flex-wrap gap-2">
        <div>
            <h6 class="fw-bold mb-0 text-slate-800">Katalog Pustaka SMP</h6>
            <small class="text-muted">Kelola judul, pengarang, stok buku & penempatan rak</small>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <form action="{{ route('petugas.buku.index') }}" method="GET" class="d-flex gap-2">
                <select name="kategori_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id }}" {{ ($kategoriId ?? '') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari Judul / ISBN..." value="{{ $search ?? '' }}">
                <button type="submit" class="btn btn-sm btn-light border"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('petugas.buku.create') }}" class="btn btn-primary-blue btn-sm text-nowrap">
                <i class="bi bi-plus-lg me-1"></i> Tambah Buku
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 60px;" class="text-center">Cover</th>
                    <th>Judul Buku</th>
                    <th>Kategori</th>
                    <th>Lokasi Rak</th>
                    <th>Pengarang / Penerbit</th>
                    <th class="text-center">Stok (Tersedia / Total)</th>
                    <th style="width: 160px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukuList as $index => $buku)
                    <tr>
                        <td>{{ $bukuList->firstItem() + $index }}</td>
                        {{-- Thumbnail Cover --}}
                        <td class="text-center p-2">
                            <img src="{{ $buku->cover_url }}"
                                 alt="Cover"
                                 style="width: 40px; height: 54px; object-fit: cover; border-radius: 4px; border: 1px solid #e2e8f0; box-shadow: 0 1px 4px rgba(0,0,0,0.08);">
                        </td>
                        <td>
                            <div class="fw-bold text-slate-800">{{ $buku->judul_buku }}</div>
                            <small class="text-muted">ISBN: {{ $buku->isbn ?? '-' }} • Th. {{ $buku->tahun_terbit ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge badge-soft-primary">{{ $buku->kategori->nama_kategori ?? 'Umum' }}</span>
                        </td>
                        <td>
                            <div class="small fw-semibold text-primary"><i class="bi bi-bookshelf me-1"></i>{{ $buku->rak->kode_rak ?? '-' }}</div>
                            <small class="text-muted" style="font-size: 0.75rem;">{{ $buku->rak->lokasi ?? '-' }}</small>
                        </td>
                        <td class="small">
                            <div>{{ $buku->pengarang ?? '-' }}</div>
                            <small class="text-muted">{{ $buku->penerbit ?? '-' }}</small>
                        </td>
                        <td class="text-center">
                            @if($buku->stok_tersedia > 0)
                                <span class="badge bg-success-subtle text-success fw-bold px-2 py-1">
                                    {{ $buku->stok_tersedia }} / {{ $buku->stok_total }}
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger fw-bold px-2 py-1">
                                    Habis (0 / {{ $buku->stok_total }})
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="action-buttons">
                                <a href="{{ route('petugas.buku.edit', $buku->id) }}" class="btn btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('petugas.buku.destroy', $buku->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini dari katalog?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Buku tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bukuList->hasPages())
        <div class="p-3 border-top">
            {{ $bukuList->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
