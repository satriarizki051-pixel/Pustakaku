@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page_title', 'Kelola Data Siswa')

@section('content')
<div class="card-custom bg-white">
    <div class="card-header-custom flex-wrap gap-2">
        <div>
            <h6 class="fw-bold mb-0 text-slate-800">Daftar Siswa Perpustakaan</h6>
            <small class="text-muted">Master data keanggotaan siswa SMP</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <form action="{{ route('petugas.siswa.index') }}" method="GET" class="d-flex">
                <input type="text" name="q" class="form-control form-control-sm me-2" placeholder="Cari NIS / Nama Siswa..." value="{{ $search ?? '' }}">
                <button type="submit" class="btn btn-sm btn-light border"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('petugas.siswa.create') }}" class="btn btn-primary-blue btn-sm text-nowrap">
                <i class="bi bi-person-plus me-1"></i> Tambah Siswa
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Status Akun</th>
                    <th style="width: 160px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswaList as $index => $siswa)
                    <tr>
                        <td>{{ $siswaList->firstItem() + $index }}</td>
                        <td class="fw-bold text-slate-800">{{ $siswa->nis }}</td>
                        <td>
                            <div class="fw-semibold text-primary">{{ $siswa->nama_siswa }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border">{{ $siswa->kelas->nama_kelas ?? '-' }}</span>
                        </td>
                        <td>
                            @if(($siswa->total_denda_belum_lunas ?? 0) > \App\Models\Siswa::BATAS_DENDA_NONAKTIF)
                                <span class="badge bg-danger-subtle text-danger">Nonaktif (Denda &gt; Rp {{ number_format(\App\Models\Siswa::BATAS_DENDA_NONAKTIF, 0, ',', '.') }})</span>
                            @else
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="action-buttons">
                                <a href="{{ route('petugas.siswa.edit', $siswa->id) }}" class="btn btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('petugas.siswa.destroy', $siswa->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus siswa ini? Seluruh riwayat kunjungan dan peminjaman terkait akan ikut terhapus.');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Data siswa tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($siswaList->hasPages())
        <div class="p-3 border-top">
            {{ $siswaList->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
