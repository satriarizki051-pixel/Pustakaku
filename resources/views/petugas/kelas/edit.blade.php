@extends('layouts.app')

@section('title', 'Edit Kelas')
@section('page_title', 'Ubah Data Kelas')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card-custom p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h5 class="fw-bold mb-0 text-slate-800">Ubah Data Kelas: {{ $kelas->nama_kelas }}</h5>
                <a href="{{ route('petugas.kelas.index') }}" class="btn btn-sm btn-light-blue">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('petugas.kelas.update', $kelas->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Kelas <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kelas" class="form-control" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Tingkat Kelas <span class="text-danger">*</span></label>
                    <select name="tingkat" class="form-select" required>
                        <option value="7" {{ old('tingkat', $kelas->tingkat) == '7' ? 'selected' : '' }}>Tingkat 7 (Kelas VII)</option>
                        <option value="8" {{ old('tingkat', $kelas->tingkat) == '8' ? 'selected' : '' }}>Tingkat 8 (Kelas VIII)</option>
                        <option value="9" {{ old('tingkat', $kelas->tingkat) == '9' ? 'selected' : '' }}>Tingkat 9 (Kelas IX)</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Tahun Ajaran <span class="text-danger">*</span></label>
                    <input type="text" name="tahun_ajaran" class="form-control" value="{{ old('tahun_ajaran', $kelas->tahun_ajaran) }}" required>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('petugas.kelas.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-primary-blue px-4">
                        <i class="bi bi-check2-circle me-1"></i> Perbarui Kelas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
