@extends('layouts.app')

@section('title', 'Edit Buku')
@section('page_title', 'Ubah Informasi Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card-custom p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h5 class="fw-bold mb-0 text-slate-800">Ubah Data Buku: {{ $buku->judul_buku }}</h5>
                <a href="{{ route('petugas.buku.index') }}" class="btn btn-sm btn-light-blue">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('petugas.buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold small">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="judul_buku" class="form-control" value="{{ old('judul_buku', $buku->judul_buku) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">ISBN</label>
                        <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $buku->isbn) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Kategori Buku <span class="text-danger">*</span></label>
                        <select name="id_kategori" class="form-select" required>
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat->id }}" {{ old('id_kategori', $buku->id_kategori) == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Lokasi Rak <span class="text-danger">*</span></label>
                        <select name="id_rak" class="form-select" required>
                            @foreach($rakList as $rak)
                                <option value="{{ $rak->id }}" {{ old('id_rak', $buku->id_rak) == $rak->id ? 'selected' : '' }}>
                                    {{ $rak->kode_rak }} - {{ $rak->nama_rak }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Pengarang / Penulis</label>
                        <input type="text" name="pengarang" class="form-control" value="{{ old('pengarang', $buku->pengarang) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" value="{{ old('penerbit', $buku->penerbit) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" min="1900" max="{{ date('Y') + 1 }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Stok Total <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="stok_total" class="form-control" value="{{ old('stok_total', $buku->stok_total) }}" min="0" required>
                            <span class="input-group-text bg-light text-muted">Eks</span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Stok Tersedia <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="stok_tersedia" class="form-control" value="{{ old('stok_tersedia', $buku->stok_tersedia) }}" min="0" required>
                            <span class="input-group-text bg-light text-muted">Eks</span>
                        </div>
                    </div>

                    {{-- UPLOAD / GANTI FOTO SAMPUL --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold small">
                            <i class="bi bi-image text-primary me-1"></i> Foto Sampul Buku (Cover)
                        </label>

                        <div class="d-flex align-items-start gap-3">
                            {{-- Preview gambar saat ini / baru --}}
                            <div class="position-relative flex-shrink-0">
                                <img id="previewCover"
                                     src="{{ $buku->cover_url }}"
                                     alt="Cover {{ $buku->judul_buku }}"
                                     class="rounded-3 border shadow-sm"
                                     style="width: 90px; height: 120px; object-fit: cover;">
                                @if($buku->cover_buku)
                                    <span class="position-absolute top-0 start-100 translate-middle badge bg-success rounded-pill" style="font-size: 0.6rem;">Ada</span>
                                @endif
                            </div>

                            <div class="flex-grow-1">
                                <input type="file" name="cover_buku" id="inputCover" class="form-control mb-2"
                                       accept="image/jpg,image/jpeg,image/png,image/webp"
                                       onchange="previewImage(this)">
                                <div class="form-text small mb-2">
                                    Format: JPG, PNG, WEBP. Maks. <strong>2 MB</strong>.
                                    Pilih file baru untuk <strong>mengganti</strong> foto yang sudah ada.
                                </div>
                                @if($buku->cover_buku)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="hapus_cover" value="1" id="checkHapusCover" onchange="toggleHapusCover(this)">
                                        <label class="form-check-label text-danger small" for="checkHapusCover">
                                            <i class="bi bi-trash me-1"></i> Hapus foto sampul saat ini (kembalikan ke placeholder)
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('petugas.buku.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-primary-blue px-4">
                        <i class="bi bi-check2-circle me-1"></i> Perbarui Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Preview gambar yang dipilih sebelum diupload
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewCover').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);

        // Jika user pilih gambar baru, otomatis uncheck "Hapus Cover"
        const checkHapus = document.getElementById('checkHapusCover');
        if (checkHapus) checkHapus.checked = false;
    }
}

// Jika centang "Hapus Cover", reset preview ke placeholder & kosongkan input file
function toggleHapusCover(checkbox) {
    const previewEl = document.getElementById('previewCover');
    const inputFile = document.getElementById('inputCover');

    if (checkbox.checked) {
        previewEl.src = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI5MCIgaGVpZ2h0PSIxMjAiPjxyZWN0IHdpZHRoPSI5MCIgaGVpZ2h0PSIxMjAiIHJ4PSI2IiBmaWxsPSIjZmVlMmUyIi8+PHRleHQgeD0iNDUiIHk9IjYwIiBmb250LXNpemU9IjI2IiBmb250LWZhbWlseT0ic2Fucy1zZXJpZiIgZmlsbD0iI2VmNDQ0NCIgdGV4dC1hbmNob3I9Im1pZGRsZSI+8J+Rk9KWajwvdGV4dD48dGV4dCB4PSI0NSIgeT0iODAiIGZvbnQtc2l6ZT0iNyIgZm9udC1mYW1pbHk9InNhbnMtc2VyaWYiIGZpbGw9IiNiOTFjMWMiIHRleHQtYW5jaG9yPSJtaWRkbGUiPkFrYW4gZGloYXB1czwvdGV4dD48L3N2Zz4=';
        inputFile.value = '';
        inputFile.disabled = true;
    } else {
        previewEl.src = '{{ $buku->cover_url }}';
        inputFile.disabled = false;
    }
}
</script>
@endpush
@endsection
