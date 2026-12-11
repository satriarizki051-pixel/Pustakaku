@extends('layouts.app')

@section('title', 'Peminjaman Baru')
@section('page_title', 'Form Transaksi Peminjaman Buku')

@push('styles')
<style>
    .loan-create { --loan-blue:#1d4ed8; --loan-ink:#0f172a; --loan-border:#e2e8f0; }
    .loan-create-intro { margin-bottom:1.25rem; }
    .loan-create-intro h2 { color:var(--loan-ink); font-size:1.2rem; font-weight:700; margin:0 0 .25rem; }
    .loan-create-intro p { color:#64748b; font-size:.88rem; margin:0; }
    .loan-form-card, .loan-help-card { background:#fff; border:1px solid var(--loan-border); border-radius:14px; box-shadow:0 1px 2px rgba(0,0,0,.04); }
    .loan-form-card { border-top:3px solid var(--loan-blue); padding:clamp(1.1rem,2.4vw,1.8rem); }
    .loan-form-head { display:flex; justify-content:space-between; gap:1rem; align-items:flex-start; padding-bottom:1.1rem; margin-bottom:1.25rem; border-bottom:1px solid var(--loan-border); }
    .loan-form-head h3 { color:var(--loan-ink); font-size:1.05rem; font-weight:700; margin:0 0 .2rem; }
    .loan-form-head p { color:#64748b; font-size:.82rem; margin:0; }
    .loan-form-label { color:#334155; font-size:.84rem; font-weight:650; margin-bottom:.45rem; }
    .loan-form-control { min-height:46px; border-color:var(--loan-border); border-radius:9px; }
    .loan-form-control:focus { border-color:#93c5fd; box-shadow:0 0 0 3px rgba(29,78,216,.1); }
    .loan-field-hint { color:#64748b; font-size:.76rem; margin-top:.4rem; }
    .loan-help-card { padding:1.2rem; }
    .loan-help-title { color:var(--loan-ink); font-size:.9rem; font-weight:700; }
    .loan-help-item { display:flex; gap:.7rem; align-items:flex-start; padding:.8rem 0; border-top:1px solid #f1f5f9; color:#475569; font-size:.82rem; }
    .loan-help-item i { color:var(--loan-blue); font-size:1rem; margin-top:.05rem; }
    .loan-help-note { color:#1e40af; background:#eff6ff; border:1px solid #dbeafe; border-radius:9px; padding:.75rem; font-size:.78rem; }
    .loan-form-actions { display:flex; justify-content:flex-end; gap:.6rem; padding-top:1rem; margin-top:1.3rem; border-top:1px solid var(--loan-border); }
    @media(max-width:575.98px) { .loan-form-head { flex-direction:column; } .loan-form-actions { flex-direction:column-reverse; } .loan-form-actions .btn { width:100%; min-height:44px; } }
</style>
@endpush

@section('content')
<div class="loan-create">
    <header class="loan-create-intro">
        <h2>Catat peminjaman baru</h2>
        <p>Isi data siswa, buku, dan jadwal pengembalian untuk membuat transaksi.</p>
    </header>

    <div class="row g-4 align-items-start">
        <section class="col-lg-8" aria-labelledby="loan-form-heading">
            <div class="loan-form-card">
                <div class="loan-form-head">
                    <div>
                        <h3 id="loan-form-heading">Detail peminjaman</h3>
                        <p>Kolom bertanda <span class="text-danger">*</span> wajib diisi.</p>
                    </div>
                    <a href="{{ route('petugas.peminjaman.index') }}" class="btn btn-sm btn-light border text-nowrap"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>

                <form action="{{ route('petugas.peminjaman.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="borrower" class="form-label loan-form-label">Siswa peminjam <span class="text-danger">*</span></label>
                        <select id="borrower" name="id_siswa" class="form-select loan-form-control searchable-select" data-placeholder="Cari nama atau NIS siswa..." required>
                            <option value="" disabled {{ old('id_siswa') ? '' : 'selected' }}>Pilih siswa aktif</option>
                            @foreach($siswaList as $s)
                                <option value="{{ $s->id }}" {{ old('id_siswa') == $s->id ? 'selected' : '' }}>{{ $s->nis }} · {{ $s->nama_siswa }} ({{ $s->kelas->nama_kelas ?? '-' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="book" class="form-label loan-form-label">Buku yang dipinjam <span class="text-danger">*</span></label>
                        <select id="book" name="id_buku[]" class="form-select loan-form-control searchable-select" data-placeholder="Cari judul, pengarang, atau rak buku..." required>
                            <option value="" disabled {{ old('id_buku.0') ? '' : 'selected' }}>Pilih buku yang stoknya tersedia</option>
                            @foreach($bukuList as $b)
                                <option value="{{ $b->id }}" {{ old('id_buku.0') == $b->id ? 'selected' : '' }}>{{ $b->judul_buku }} · {{ $b->pengarang ?? 'Penulis tidak dicatat' }} · Rak {{ $b->rak->kode_rak ?? '-' }} · Stok {{ $b->stok_tersedia }}</option>
                            @endforeach
                        </select>
                        <div class="loan-field-hint">Daftar hanya menampilkan buku yang masih tersedia.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="borrowDate" class="form-label loan-form-label">Tanggal pinjam <span class="text-danger">*</span></label>
                            <input id="borrowDate" type="date" name="tgl_pinjam" class="form-control loan-form-control" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="dueDate" class="form-label loan-form-label">Tanggal jatuh tempo <span class="text-danger">*</span></label>
                            <input id="dueDate" type="date" name="tgl_jatuh_tempo" class="form-control loan-form-control" value="{{ old('tgl_jatuh_tempo', date('Y-m-d', strtotime('+7 days'))) }}" required>
                            <div class="loan-field-hint">Durasi standar peminjaman: 7 hari.</div>
                        </div>
                    </div>

                    <div class="loan-form-actions">
                        <a href="{{ route('petugas.peminjaman.index') }}" class="btn btn-light border px-4">Batal</a>
                        <button type="submit" class="btn btn-primary-blue px-4"><i class="bi bi-check2-circle me-1"></i>Proses Peminjaman</button>
                    </div>
                </form>
            </div>
        </section>

        <aside class="col-lg-4" aria-label="Informasi peminjaman">
            <div class="loan-help-card">
                <h3 class="loan-help-title mb-3"><i class="bi bi-info-circle text-primary me-2"></i>Sebelum diproses</h3>
                <div class="loan-help-item"><i class="bi bi-person-check"></i><span>Pastikan siswa memiliki paket langganan yang masih aktif.</span></div>
                <div class="loan-help-item"><i class="bi bi-book"></i><span>Jumlah buku yang dipinjam harus sesuai batas paket siswa.</span></div>
                <div class="loan-help-item"><i class="bi bi-calendar-check"></i><span>Periksa kembali tanggal jatuh tempo sebelum menyimpan.</span></div>
                <div class="loan-help-note mt-2"><i class="bi bi-lightbulb me-1"></i>Setelah transaksi tersimpan, stok buku akan diperbarui otomatis.</div>
            </div>
        </aside>
    </div>
</div>
@endsection
