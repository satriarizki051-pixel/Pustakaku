@extends('layouts.app')

@section('title', 'Tambah Kelas')
@section('page_title', 'Tambah Data Kelas')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card-custom p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h5 class="fw-bold mb-0 text-slate-800">Formulir Tambah Kelas Baru</h5>
                <a href="{{ route('petugas.kelas.index') }}" class="btn btn-sm btn-light-blue">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('petugas.kelas.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Kelas <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: VII-A, VIII-B, IX-C" value="{{ old('nama_kelas') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Tingkat Kelas <span class="text-danger">*</span></label>
                    <select name="tingkat" class="form-select" required>
                        <option value="" disabled selected>Pilih Tingkat</option>
                        <option value="7" {{ old('tingkat') == '7' ? 'selected' : '' }}>Tingkat 7 (Kelas VII)</option>
                        <option value="8" {{ old('tingkat') == '8' ? 'selected' : '' }}>Tingkat 8 (Kelas VIII)</option>
                        <option value="9" {{ old('tingkat') == '9' ? 'selected' : '' }}>Tingkat 9 (Kelas IX)</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Tahun Ajaran <span class="text-danger">*</span></label>
                    <input type="text" name="tahun_ajaran" class="form-control" placeholder="Contoh: 2026/2027" value="{{ old('tahun_ajaran', '2026/2027') }}" required>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('petugas.kelas.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-primary-blue px-4">
                        <i class="bi bi-save me-1"></i> Simpan Kelas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
