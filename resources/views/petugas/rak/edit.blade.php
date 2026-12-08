@extends('layouts.app')

@section('title', 'Edit Rak Buku')
@section('page_title', 'Ubah Data Rak')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card-custom p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h5 class="fw-bold mb-0 text-slate-800">Ubah Data Rak: {{ $rak->kode_rak }}</h5>
                <a href="{{ route('petugas.rak.index') }}" class="btn btn-sm btn-light-blue">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('petugas.rak.update', $rak->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Kode Rak <span class="text-danger">*</span></label>
                    <input type="text" name="kode_rak" class="form-control" value="{{ old('kode_rak', $rak->kode_rak) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Rak <span class="text-danger">*</span></label>
                    <input type="text" name="nama_rak" class="form-control" value="{{ old('nama_rak', $rak->nama_rak) }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $rak->lokasi) }}">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('petugas.rak.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-primary-blue px-4">
                        <i class="bi bi-check2-circle me-1"></i> Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
