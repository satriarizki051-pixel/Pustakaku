@extends('layouts.app')

@section('title', 'Tambah Siswa')
@section('page_title', 'Tambah Data Siswa Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-custom p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h5 class="fw-bold mb-0 text-slate-800">Formulir Pendaftaran Siswa</h5>
                <a href="{{ route('petugas.siswa.index') }}" class="btn btn-sm btn-light-blue">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('petugas.siswa.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Nomor Induk Siswa (NIS) <span class="text-danger">*</span></label>
                        <input type="text" name="nis" class="form-control" placeholder="Contoh: 2026010" value="{{ old('nis') }}" required>
                        <div class="form-text small">Digunakan siswa untuk login.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Kelas <span class="text-danger">*</span></label>
                        <select name="id_kelas" class="form-select" required>
                            <option value="" disabled selected>Pilih Kelas</option>
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->id }}" {{ old('id_kelas') == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }} (Tingkat {{ $kelas->tingkat }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold small">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                        <input type="text" name="nama_siswa" class="form-control" placeholder="Masukkan nama lengkap siswa..." value="{{ old('nama_siswa') }}" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold small">PIN Siswa (Opsional)</label>
                        <input type="password" name="pin" class="form-control" placeholder="Default: 123456">
                        <div class="form-text small">Jika dikosongkan, default adalah <strong>123456</strong>. Status keanggotaan otomatis <strong>Aktif</strong> (akan nonaktif otomatis jika total denda belum dibayar melebihi Rp {{ number_format(\App\Models\Siswa::BATAS_DENDA_NONAKTIF, 0, ',', '.') }}).</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('petugas.siswa.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-primary-blue px-4">
                        <i class="bi bi-save me-1"></i> Simpan Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
