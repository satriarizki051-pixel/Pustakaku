@extends('layouts.app')

@section('title', 'Kategori Buku')
@section('page_title', 'Kelola Kategori Buku')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card-custom bg-white">
            <div class="card-header-custom">
                <div>
                    <h6 class="fw-bold mb-0 text-slate-800">Daftar Kategori Buku</h6>
                    <small class="text-muted">Klasifikasi koleksi pustaka</small>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Buku</th>
                            <th style="width: 160px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategoriList as $index => $kategori)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold text-slate-800">
                                    <i class="bi bi-tag-fill text-primary me-2"></i>{{ $kategori->nama_kategori }}
                                </td>
                                <td>
                                    <span class="badge badge-soft-primary">{{ $kategori->buku_count }} Buku</span>
                                </td>
                                <td class="text-center">
                                    <div class="action-buttons">
                                        <a href="{{ route('petugas.kategori.edit', $kategori->id) }}" class="btn btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('petugas.kategori.destroy', $kategori->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini? Buku di dalam kategori ini juga akan terhapus.');" class="d-inline">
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
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada kategori buku.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tambah Kategori Cepat Form -->
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card-custom p-4 bg-white">
            <h6 class="fw-bold text-slate-800 mb-3"><i class="bi bi-plus-circle text-primary me-2"></i>Tambah Kategori Cepat</h6>
            <form action="{{ route('petugas.kategori.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Kategori Baru <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Seni & Budaya" value="{{ old('nama_kategori') }}" required>
                </div>
                <button type="submit" class="btn btn-primary-blue w-100">
                    <i class="bi bi-save me-1"></i> Simpan Kategori
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
