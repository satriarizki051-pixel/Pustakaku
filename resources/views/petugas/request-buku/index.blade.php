@extends('layouts.app')

@section('title', 'Request Buku Siswa')
@section('page_title', 'Request Pengadaan Buku')
@section('page_subtitle', 'Daftar usulan pengadaan buku baru yang dikirim oleh murid')

@section('content')
<div class="card-custom overflow-hidden">
    <div class="p-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <h6 class="fw-bold mb-0">Daftar Usulan Murid</h6>
            @if($jumlahMenunggu > 0)
                <span class="badge bg-warning text-dark">{{ $jumlahMenunggu }} Menunggu</span>
            @endif
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('petugas.request-buku.index') }}" class="btn btn-sm {{ !$statusFilter ? 'btn-primary' : 'btn-light border' }}">Semua</a>
            @foreach(['Menunggu', 'Disetujui', 'Sudah Tersedia', 'Ditolak'] as $st)
                <a href="{{ route('petugas.request-buku.index', ['status' => $st]) }}" class="btn btn-sm {{ $statusFilter === $st ? 'btn-primary' : 'btn-light border' }}">{{ $st }}</a>
            @endforeach
        </div>
    </div>

    @if($requestList->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Siswa Pengusul</th>
                        <th>Judul &amp; Pengarang</th>
                        <th>Alasan / Catatan</th>
                        <th>Status &amp; Tindak Lanjut</th>
                        <th class="text-center" style="width: 70px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requestList as $req)
                        @php
                            $badgeClass = match($req->status) {
                                'Disetujui' => 'bg-info bg-opacity-10 text-info border border-info',
                                'Sudah Tersedia' => 'bg-success bg-opacity-10 text-success border border-success',
                                'Ditolak' => 'bg-danger bg-opacity-10 text-danger border border-danger',
                                default => 'bg-warning bg-opacity-10 text-warning border border-warning',
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $req->siswa->nama_siswa ?? '-' }}</div>
                                <div class="text-muted small">{{ $req->siswa->nis ?? '-' }} · {{ $req->siswa->kelas->nama_kelas ?? '-' }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ $req->created_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $req->judul_buku }}</div>
                                <div class="text-muted small">{{ $req->pengarang ?: 'Pengarang tidak disebutkan' }}</div>
                            </td>
                            <td class="small text-muted" style="max-width: 240px;">
                                {{ $req->alasan ?: '-' }}
                            </td>
                            <td style="min-width: 280px;">
                                <form action="{{ route('petugas.request-buku.update', $req->id) }}" method="POST" class="d-flex flex-column gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <div class="d-flex gap-2">
                                        <select name="status" class="form-select form-select-sm">
                                            @foreach(['Menunggu', 'Disetujui', 'Sudah Tersedia', 'Ditolak'] as $st)
                                                <option value="{{ $st }}" {{ $req->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary text-nowrap">Simpan</button>
                                    </div>
                                    <input type="text" name="catatan_petugas" class="form-control form-control-sm" placeholder="Catatan petugas (opsional)..." value="{{ $req->catatan_petugas }}">
                                </form>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('petugas.request-buku.destroy', $req->id) }}" method="POST" onsubmit="return confirm('Hapus request buku ini?');">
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
        @if($requestList->hasPages())
            <div class="p-3 border-top">{{ $requestList->links('pagination::bootstrap-5') }}</div>
        @endif
    @else
        <div class="p-5 text-center text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
            <p class="mb-0">Belum ada request pengadaan buku dari murid.</p>
        </div>
    @endif
</div>
@endsection
