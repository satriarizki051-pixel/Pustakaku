@extends('layouts.app')

@section('title', 'Proses Pengembalian')
@section('page_title', 'Proses Pengembalian Buku & Hitung Denda')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-custom p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold mb-0 text-slate-800">Formulir Pengembalian Buku</h5>
                    <small class="text-muted">Kembalikan buku ke stok perpustakaan dan periksa denda keterlambatan</small>
                </div>
                <a href="{{ route('petugas.pengembalian.index') }}" class="btn btn-sm btn-light-blue">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('petugas.pengembalian.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Pilih Transaksi Peminjaman Aktif <span class="text-danger">*</span></label>
                    <select name="id_peminjaman" id="selectPeminjaman" class="form-select searchable-select" data-placeholder="Cari ID pinjam, nama siswa, atau judul buku..." onchange="hitungKeterlambatan()" required>
                        <option value="" disabled {{ !$selectedPeminjaman ? 'selected' : '' }}>-- Pilih Peminjaman yang Sedang Berjalan --</option>
                        @foreach($peminjamanAktifList as $p)
                            @php
                                $bukuStr = $p->detail->pluck('buku.judul_buku')->implode(', ');
                            @endphp
                            <option value="{{ $p->id }}" 
                                    data-jatuh-tempo="{{ $p->tgl_jatuh_tempo }}"
                                    data-siswa="{{ $p->siswa->nama_siswa ?? '-' }}"
                                    data-nis="{{ $p->siswa->nis ?? '-' }}"
                                    data-buku="{{ $bukuStr }}"
                                    {{ ($selectedPeminjaman && $selectedPeminjaman->id == $p->id) ? 'selected' : '' }}>
                                #{{ $p->id }} - {{ $p->siswa->nama_siswa ?? '-' }} ({{ $bukuStr }}) - Jatuh Tempo: {{ \Carbon\Carbon::parse($p->tgl_jatuh_tempo)->format('d/m/Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Tanggal Dikembalikan <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_dikembalikan" id="tglDikembalikan" class="form-control" value="{{ date('Y-m-d') }}" onchange="hitungKeterlambatan()" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Keterlambatan (Hari)</label>
                        <div class="input-group">
                            <input type="number" name="keterlambatan_hari" id="keterlambatanHari" class="form-control bg-light" value="{{ $keterlambatanHari }}" readonly required>
                            <span class="input-group-text bg-light text-muted">Hari</span>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Denda Terutang (Rp 1.000 / Hari)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted">Rp</span>
                            <input type="number" name="denda_terutang" id="dendaTerutang" class="form-control bg-light fw-bold" value="{{ $dendaTerutang }}" readonly required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Status Pembayaran Denda <span class="text-danger">*</span></label>
                        <select name="status_denda" id="statusDenda" class="form-select" required>
                            <option value="Tidak Ada Denda">Tidak Ada Denda (Tepat Waktu)</option>
                            <option value="Lunas">Lunas (Sudah Dibayar)</option>
                            <option value="Belum Lunas">Belum Lunas (Tunggakan)</option>
                        </select>
                    </div>
                </div>

                <!-- Info Box Pengembalian -->
                <div class="alert alert-secondary border-0 p-3 rounded-3 my-3 small" id="boxDetailPeminjaman" style="display: none; background-color: #f8fafc; border: 1px dashed #cbd5e1 !important;">
                    <h6 class="fw-bold mb-2 text-primary"><i class="bi bi-info-circle me-1"></i> Ringkasan Pengembalian:</h6>
                    <div id="ringkasanPeminjam"></div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('petugas.pengembalian.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle-fill me-1"></i> Konfirmasi Pengembalian Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function hitungKeterlambatan() {
        const select = document.getElementById('selectPeminjaman');
        const tglKembali = document.getElementById('tglDikembalikan').value;
        const inputHari = document.getElementById('keterlambatanHari');
        const inputDenda = document.getElementById('dendaTerutang');
        const selectStatusDenda = document.getElementById('statusDenda');
        const box = document.getElementById('boxDetailPeminjaman');
        const ringkasan = document.getElementById('ringkasanPeminjam');

        if (!select.value || !tglKembali) return;

        const opt = select.options[select.selectedIndex];
        const tglJatuhTempoStr = opt.getAttribute('data-jatuh-tempo');
        const siswa = opt.getAttribute('data-siswa');
        const nis = opt.getAttribute('data-nis');
        const buku = opt.getAttribute('data-buku');

        const dateKembali = new Date(tglKembali);
        const dateJatuhTempo = new Date(tglJatuhTempoStr);

        // Selisih hari
        const diffTime = dateKembali.getTime() - dateJatuhTempo.getTime();
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        let lateDays = diffDays > 0 ? diffDays : 0;
        let denda = lateDays * 1000;

        inputHari.value = lateDays;
        inputDenda.value = denda;

        if (denda === 0) {
            selectStatusDenda.value = 'Tidak Ada Denda';
        } else {
            // Denda terlambat dianggap belum dibayar sampai petugas mengonfirmasi pembayarannya.
            selectStatusDenda.value = 'Belum Lunas';
        }

        box.style.display = 'block';
        ringkasan.innerHTML = `
            <div>Siswa: <strong>${siswa} (NIS: ${nis})</strong></div>
            <div>Buku: <strong>${buku}</strong></div>
            <div>Jatuh Tempo: <strong>${tglJatuhTempoStr}</strong> | Dikembalikan: <strong>${tglKembali}</strong></div>
            ${lateDays > 0 ? `<div class="text-danger fw-semibold mt-1">⚠️ Terlambat ${lateDays} hari. Total denda yang harus dibayar: Rp ${denda.toLocaleString('id-ID')}</div>` : `<div class="text-success fw-semibold mt-1">✓ Buku dikembalikan tepat waktu tanpa denda.</div>`}
        `;
    }

    document.addEventListener('DOMContentLoaded', function() {
        hitungKeterlambatan();
    });
</script>
@endpush
@endsection
