@extends('layouts.app')

@section('title', 'Data Rak Buku')
@section('page_title', 'Kelola Lokasi Rak Buku')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card-custom bg-white">
            <div class="card-header-custom">
                <div>
                    <h6 class="fw-bold mb-0 text-slate-800">Daftar Rak Penyimpanan Buku</h6>
                    <small class="text-muted">Kelola nomor rak & lokasi tata letak fisik buku</small>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Kode Rak</th>
                            <th>Nama Rak</th>
                            <th>Lokasi</th>
                            <th>Jumlah Buku</th>
                            <th style="width: 160px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rakList as $index => $rak)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-bold text-primary">{{ $rak->kode_rak }}</td>
                                <td class="fw-medium text-slate-800">{{ $rak->nama_rak }}</td>
                                <td class="text-muted small">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $rak->lokasi ?? '-' }}
                                </td>
                                <td>
                                    <span class="badge badge-soft-primary">{{ $rak->buku_count }} Buku</span>
                                </td>
                                <td class="text-center">
                                    <div class="action-buttons">
                                        <a href="{{ route('petugas.rak.edit', $rak->id) }}" class="btn btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('petugas.rak.destroy', $rak->id) }}" method="POST" onsubmit="return confirm('Hapus rak ini? Buku pada rak ini akan terpengaruh.');" class="d-inline">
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
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data rak buku.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tambah Rak Form -->
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card-custom p-4 bg-white">
            <h6 class="fw-bold text-slate-800 mb-3"><i class="bi bi-plus-circle text-primary me-2"></i>Tambah Rak Buku Baru</h6>
            <form action="{{ route('petugas.rak.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Kode Rak <span class="text-danger">*</span></label>
                    <input type="text" name="kode_rak" class="form-control" placeholder="Contoh: RAK-06" value="{{ old('kode_rak') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Rak <span class="text-danger">*</span></label>
                    <input type="text" name="nama_rak" class="form-control" placeholder="Contoh: Rak Buku Bahasa & Kamus" value="{{ old('nama_rak') }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Lokasi Rak</label>
                    <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Lantai 2 Sayap Timur" value="{{ old('lokasi') }}">
                </div>

                <button type="submit" class="btn btn-primary-blue w-100">
                    <i class="bi bi-save me-1"></i> Simpan Rak
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
