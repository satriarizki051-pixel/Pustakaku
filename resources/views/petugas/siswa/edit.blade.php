@extends('layouts.app')

@section('title', 'Edit Siswa')
@section('page_title', 'Ubah Data Siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-custom p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h5 class="fw-bold mb-0 text-slate-800">Ubah Data Siswa: {{ $siswa->nama_siswa }}</h5>
                <a href="{{ route('petugas.siswa.index') }}" class="btn btn-sm btn-light-blue">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('petugas.siswa.update', $siswa->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Nomor Induk Siswa (NIS) <span class="text-danger">*</span></label>
                        <input type="text" name="nis" class="form-control" value="{{ old('nis', $siswa->nis) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Kelas <span class="text-danger">*</span></label>
                        <select name="id_kelas" class="form-select" required>
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->id }}" {{ old('id_kelas', $siswa->id_kelas) == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }} (Tingkat {{ $kelas->tingkat }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold small">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                        <input type="text" name="nama_siswa" class="form-control" value="{{ old('nama_siswa', $siswa->nama_siswa) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Ganti PIN Baru (Opsional)</label>
                        <input type="password" name="pin" class="form-control" placeholder="Biarkan kosong jika tidak diubah">
                        <div class="form-text small">Hanya diisi jika ingin mereset PIN siswa.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Status Keanggotaan (Otomatis)</label>
                        <div class="form-control bg-light d-flex align-items-center justify-content-between">
                            @if($siswa->punyaDendaBelumLunas())
                                <span class="badge bg-danger-subtle text-danger">Nonaktif (Denda &gt; Rp {{ number_format(\App\Models\Siswa::BATAS_DENDA_NONAKTIF, 0, ',', '.') }} Belum Dibayar)</span>
                            @else
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                            @endif
                            <small class="text-muted">Berdasarkan status denda</small>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('petugas.siswa.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-primary-blue px-4">
                        <i class="bi bi-check2-circle me-1"></i> Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
