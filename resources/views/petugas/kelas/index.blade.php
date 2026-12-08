@extends('layouts.app')

@section('title', 'Data Kelas')
@section('page_title', 'Kelola Data Kelas')

@section('content')
<div class="card-custom bg-white">
    <div class="card-header-custom">
        <div>
            <h6 class="fw-bold mb-0 text-slate-800">Daftar Kelas SMP</h6>
            <small class="text-muted">Kelola rombongan belajar siswa</small>
        </div>
        <a href="{{ route('petugas.kelas.create') }}" class="btn btn-primary-blue btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kelas
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Kelas</th>
                    <th>Tingkat</th>
                    <th>Tahun Ajaran</th>
                    <th>Jumlah Siswa</th>
                <th style="width: 160px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelasList as $index => $kelas)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold text-primary">{{ $kelas->nama_kelas }}</td>
                        <td><span class="badge bg-light text-secondary border">Kelas {{ $kelas->tingkat }}</span></td>
                        <td>{{ $kelas->tahun_ajaran }}</td>
                        <td>
                            <span class="badge badge-soft-primary">{{ $kelas->siswa_count }} Siswa</span>
                        </td>
                        <td class="text-center">
                        <div class="action-buttons">
                                <a href="{{ route('petugas.kelas.edit', $kelas->id) }}" class="btn btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('petugas.kelas.destroy', $kelas->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kelas ini? Data siswa terkait juga dapat terpengaruh.');" class="d-inline">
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
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data kelas yang ditambahkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
