@extends('layouts.app')

@section('title', 'Tambah Buku')
@section('page_title', 'Tambah Buku Baru ke Katalog')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card-custom p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h5 class="fw-bold mb-0 text-slate-800">Formulir Buku Baru</h5>
                <a href="{{ route('petugas.buku.index') }}" class="btn btn-sm btn-light-blue">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('petugas.buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold small">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="judul_buku" class="form-control" placeholder="Masukkan judul lengkap buku..." value="{{ old('judul_buku') }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">ISBN</label>
                        <input type="text" name="isbn" class="form-control" placeholder="Contoh: 978-602-01-xxxx-x" value="{{ old('isbn') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Kategori Buku <span class="text-danger">*</span></label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="" disabled selected>Pilih Kategori</option>
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat->id }}" {{ old('id_kategori') == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Lokasi Rak <span class="text-danger">*</span></label>
                        <select name="id_rak" class="form-select" required>
                            <option value="" disabled selected>Pilih Rak Buku</option>
                            @foreach($rakList as $rak)
                                <option value="{{ $rak->id }}" {{ old('id_rak') == $rak->id ? 'selected' : '' }}>
                                    {{ $rak->kode_rak }} - {{ $rak->nama_rak }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Pengarang / Penulis</label>
                        <input type="text" name="pengarang" class="form-control" placeholder="Nama pengarang..." value="{{ old('pengarang') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" placeholder="Nama penerbit..." value="{{ old('penerbit') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" placeholder="{{ date('Y') }}" value="{{ old('tahun_terbit', date('Y')) }}" min="1900" max="{{ date('Y') + 1 }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Stok Total <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="stok_total" class="form-control" placeholder="5" value="{{ old('stok_total', 5) }}" min="1" required>
                            <span class="input-group-text bg-light text-muted">Eks</span>
                        </div>
                    </div>

                    {{-- UPLOAD FOTO SAMPUL BUKU --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold small">
                            <i class="bi bi-image text-primary me-1"></i> Foto Sampul Buku (Cover)
                        </label>
                        <div class="d-flex align-items-start gap-3">
                            <img id="previewCover"
                                 src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4MCIgaGVpZ2h0PSIxMDYiPjxyZWN0IHdpZHRoPSI4MCIgaGVpZ2h0PSIxMDYiIHJ4PSI2IiBmaWxsPSIjZGJlYWZlIi8+PHRleHQgeD0iNDAiIHk9IjU1IiBmb250LXNpemU9IjI2IiBmb250LWZhbWlseT0ic2Fucy1zZXJpZiIgZmlsbD0iIzNiODJmNiIgdGV4dC1hbmNob3I9Im1pZGRsZSI+8J+QqjwvdGV4dD48dGV4dCB4PSI0MCIgeT0iNzUiIGZvbnQtc2l6ZT0iNyIgZm9udC1mYW1pbHk9InNhbnMtc2VyaWYiIGZpbGw9IiM2NDc0OGIiIHRleHQtYW5jaG9yPSJtaWRkbGUiPlByZXZpZXc8L3RleHQ+PC9zdmc+"
                                 alt="Preview Cover" class="rounded-3 border shadow-sm flex-shrink-0"
                                 style="width: 80px; height: 106px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <input type="file" name="cover_buku" id="inputCover" class="form-control"
                                       accept="image/jpg,image/jpeg,image/png,image/webp"
                                       onchange="previewImage(this)">
                                <div class="form-text small mt-1">
                                    Format: JPG, PNG, WEBP. Maks. <strong>2 MB</strong>. Jika dikosongkan, akan tampil gambar placeholder otomatis.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('petugas.buku.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-primary-blue px-4">
                        <i class="bi bi-save me-1"></i> Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewCover').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
