@extends('layouts.app')

@section('title', 'Sumbang Buku')
@section('page_title', 'Sumbang Buku')
@section('page_subtitle', 'Catat donasi buku dari siswa untuk menambah koleksi dan apresiasi di Beranda')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-custom p-4">
            <h5 class="fw-bold mb-1">Catat Sumbangan Buku</h5>
            <p class="text-muted small mb-4">Pilih siswa penyumbang dan masukkan detail buku yang disumbangkan.</p>

            <form action="{{ route('petugas.sumbang-buku.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="donorSiswa" class="form-label fw-semibold small">Siswa Penyumbang <span class="text-danger">*</span></label>
                    <select id="donorSiswa" name="id_siswa" class="form-select searchable-select" data-placeholder="Cari nama atau NIS siswa..." required>
                        <option value="" disabled {{ old('id_siswa') ? '' : 'selected' }}>Pilih siswa aktif</option>
                        @foreach($siswaList as $s)
                            <option value="{{ $s->id }}" {{ old('id_siswa') == $s->id ? 'selected' : '' }}>
                                {{ $s->nis }} · {{ $s->nama_siswa }} ({{ $s->kelas->nama_kelas ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="judulBuku" class="form-label fw-semibold small">Judul Buku <span class="text-danger">*</span></label>
                    <input type="text" id="judulBuku" name="judul_buku" class="form-control" placeholder="Contoh: Laskar Pelangi" value="{{ old('judul_buku') }}" required>
                </div>

                <div class="mb-3">
                    <label for="pengarangBuku" class="form-label fw-semibold small">Pengarang / Penerbit</label>
                    <input type="text" id="pengarangBuku" name="pengarang" class="form-control" placeholder="Contoh: Andrea Hirata" value="{{ old('pengarang') }}">
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-5">
                        <label for="jumlahBuku" class="form-label fw-semibold small">Jumlah (Eks.) <span class="text-danger">*</span></label>
                        <input type="number" id="jumlahBuku" name="jumlah" class="form-control" min="1" max="100" value="{{ old('jumlah', 1) }}" required>
                    </div>
                    <div class="col-sm-7">
                        <label for="tanggalSumbang" class="form-label fw-semibold small">Tanggal Sumbang <span class="text-danger">*</span></label>
                        <input type="date" id="tanggalSumbang" name="tanggal_sumbang" class="form-control" value="{{ old('tanggal_sumbang', date('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="catatanSumbang" class="form-label fw-semibold small">Catatan (Opsional)</label>
                    <textarea id="catatanSumbang" name="catatan" rows="2" class="form-control" placeholder="Kondisi buku atau keterangan tambahan...">{{ old('catatan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="bi bi-heart-fill me-2"></i>Simpan Sumbangan Buku
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <div class="card-custom p-3 d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Siswa Penyumbang</div>
                        <div class="fs-4 fw-bold tabular-nums">{{ $totalPenyumbang }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="card-custom p-3 d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                        <i class="bi bi-book-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Eksemplar Disumbang</div>
                        <div class="fs-4 fw-bold tabular-nums">{{ $totalEksemplar }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-custom overflow-hidden">
            <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Riwayat Sumbangan Buku</h6>
                <span class="badge bg-light text-dark border">{{ $sumbangList->total() }} Catatan</span>
            </div>

            @if($sumbangList->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Buku Disumbang</th>
                                <th class="text-center">Jumlah</th>
                                <th>Tanggal</th>
                                <th class="text-center" style="width: 70px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sumbangList as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $item->siswa->nama_siswa ?? '-' }}</div>
                                        <div class="text-muted small">{{ $item->siswa->nis ?? '-' }} · {{ $item->siswa->kelas->nama_kelas ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $item->judul_buku }}</div>
                                        @if($item->pengarang)
                                            <div class="text-muted small">{{ $item->pengarang }}</div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $item->jumlah }} eks</span>
                                    </td>
                                    <td class="small text-muted tabular-nums">{{ $item->tanggal_sumbang->format('d/m/Y') }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('petugas.sumbang-buku.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus catatan sumbangan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($sumbangList->hasPages())
                    <div class="p-3 border-top">{{ $sumbangList->links('pagination::bootstrap-5') }}</div>
                @endif
            @else
                <div class="p-5 text-center text-muted">
                    <i class="bi bi-gift fs-1 d-block mb-2 opacity-50"></i>
                    <p class="mb-0">Belum ada sumbangan buku yang tercatat.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
