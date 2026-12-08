@extends('layouts.app')

@section('title', 'Pengembalian & Denda')
@section('page_title', 'Riwayat Pengembalian & Denda Keterlambatan')

@section('content')
<div class="card-custom bg-white">
    <div class="card-header-custom flex-wrap gap-2">
        <div>
            <h6 class="fw-bold mb-0 text-slate-800">Daftar Buku Dikembalikan & Denda</h6>
            <small class="text-muted">Pencatatan pengembalian buku fisik, hari keterlambatan, dan status denda</small>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <form action="{{ route('petugas.pengembalian.index') }}" method="GET" class="d-flex align-items-center gap-1 flex-wrap">
                <select name="status_denda" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Status Denda</option>
                    <option value="Tidak Ada Denda" {{ ($statusDenda ?? '') == 'Tidak Ada Denda' ? 'selected' : '' }}>Tidak Ada Denda</option>
                    <option value="Lunas" {{ ($statusDenda ?? '') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="Belum Lunas" {{ ($statusDenda ?? '') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                </select>
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari siswa / NIS / buku..." value="{{ $search ?? '' }}" style="width: 190px;">
                <button type="submit" class="btn btn-sm btn-light border" title="Cari"><i class="bi bi-search"></i></button>
                @if(!empty($search) || !empty($statusDenda))
                    <a href="{{ route('petugas.pengembalian.index') }}" class="btn btn-sm btn-light border text-muted" title="Reset Filter"><i class="bi bi-x-lg"></i></a>
                @endif
            </form>
            <a href="{{ route('petugas.pengembalian.export-excel', request()->query()) }}" class="btn btn-success btn-sm text-nowrap" title="Ekspor data sesuai filter ke Excel">
                <i class="bi bi-file-earmark-excel me-1"></i> Ekspor Excel
            </a>
            <a href="{{ route('petugas.pengembalian.create') }}" class="btn btn-primary-blue btn-sm text-nowrap">
                <i class="bi bi-box-arrow-in-down-left me-1"></i> Proses Pengembalian Baru
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Siswa Peminjam</th>
                    <th>Buku Dikembalikan</th>
                    <th>Tgl Dikembalikan</th>
                    <th class="text-center">Keterlambatan</th>
                    <th>Denda Terutang</th>
                    <th>Status Denda</th>
                    <th>Petugas Penerima</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengembalianList as $index => $item)
                    <tr>
                        <td>{{ $pengembalianList->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-bold text-slate-800">{{ $item->peminjaman->siswa->nama_siswa ?? '-' }}</div>
                            <small class="text-muted d-block">NIS: {{ $item->peminjaman->siswa->nis ?? '-' }}</small>
                            <small class="text-muted d-block">Kelas: {{ $item->peminjaman->siswa->kelas->nama_kelas ?? '-' }}</small>
                        </td>
                        <td>
                            @foreach($item->peminjaman->detail as $d)
                                <div class="fw-medium text-primary">
                                    <i class="bi bi-book me-1"></i> {{ $d->buku->judul_buku ?? '-' }}
                                </div>
                            @endforeach
                            <small class="text-muted">
                                Pinjam: {{ \Carbon\Carbon::parse($item->peminjaman->tgl_pinjam)->format('d/m/Y') }}
                            </small>
                        </td>
                        <td>
                            <span class="fw-semibold text-slate-800">
                                {{ \Carbon\Carbon::parse($item->tgl_dikembalikan)->format('d/m/Y') }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($item->keterlambatan_hari > 0)
                                <span class="badge badge-soft-danger">{{ $item->keterlambatan_hari }} Hari</span>
                            @else
                                <span class="badge badge-soft-success">Tepat Waktu (0)</span>
                            @endif
                        </td>
                        <td class="fw-bold">
                            @if($item->denda_terutang > 0)
                                <span class="text-danger">Rp {{ number_format($item->denda_terutang, 0, ',', '.') }}</span>
                            @else
                                <span class="text-muted">Rp 0</span>
                            @endif
                        </td>
                        <td>
                            @if($item->status_denda == 'Lunas')
                                <span class="badge badge-soft-success">Lunas</span>
                            @elseif($item->status_denda == 'Belum Lunas')
                                <span class="badge badge-soft-danger">Belum Lunas</span>
                            @else
                                <span class="badge bg-light text-secondary border">Tidak Ada Denda</span>
                            @endif
                        </td>
                        <td class="small text-muted">
                            <i class="bi bi-person-badge text-primary me-1"></i>{{ $item->petugas->name ?? 'Petugas' }}
                        </td>
                        <td>
                            @if($item->status_denda === 'Belum Lunas' && $item->denda_terutang > 0)
                                <form action="{{ route('petugas.pengembalian.lunasi', $item) }}" method="POST" onsubmit="return confirm('Pastikan denda {{ $item->peminjaman->siswa->nama_siswa ?? 'siswa ini' }} sudah dibayar. Tandai lunas?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success text-nowrap px-2 py-1" style="font-size: 0.75rem;">
                                        <i class="bi bi-check-circle me-1"></i>Lunasi
                                    </button>
                                </form>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">Belum ada riwayat pengembalian buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pengembalianList->hasPages())
        <div class="p-3 border-top">
            {{ $pengembalianList->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
