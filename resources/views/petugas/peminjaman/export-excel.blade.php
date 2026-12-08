<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Data Peminjaman Buku</title>
</head>
<body>
    <table border="1" cellspacing="0" cellpadding="6" style="border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11pt;">
        <thead>
            <tr>
                <th colspan="9" style="background-color: #1d4ed8; color: #ffffff; font-size: 13pt; text-align: left;">
                    REKAP DATA PEMINJAMAN BUKU PERPUSTAKAAN SMP
                </th>
            </tr>
            <tr>
                <th colspan="9" style="background-color: #eff6ff; color: #1e3a8a; font-weight: normal; text-align: left;">
                    Filter Status: <strong>{{ $labelStatus }}</strong>
                    @if(!empty($search))
                        | Pencarian: <strong>"{{ $search }}"</strong>
                    @endif
                    | Dicetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} WIB
                    | Total Data: {{ $peminjamanList->count() }}
                </th>
            </tr>
            <tr style="background-color: #dbeafe; color: #1e3a8a; font-weight: bold;">
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Judul Buku Dipinjam</th>
                <th>Tgl Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjamanList as $index => $p)
                @php
                    $isTerlambat = ($p->status == 'Dipinjam' && \Carbon\Carbon::parse($p->tgl_jatuh_tempo)->isPast());
                    $daftarBuku = $p->detail->map(fn($item) => $item->buku->judul_buku ?? '-')->implode(', ');
                    $statusLabel = $p->status == 'Dipinjam'
                        ? ($isTerlambat ? 'Terlambat' : 'Sedang Dipinjam')
                        : 'Dikembalikan';
                @endphp
                <tr>
                    <td align="center">{{ $index + 1 }}</td>
                    <td style="mso-number-format:'\@';">{{ $p->siswa->nis ?? '-' }}</td>
                    <td>{{ $p->siswa->nama_siswa ?? '-' }}</td>
                    <td>{{ $p->siswa->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ $daftarBuku ?: '-' }}</td>
                    <td align="center">{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d/m/Y') }}</td>
                    <td align="center">{{ \Carbon\Carbon::parse($p->tgl_jatuh_tempo)->format('d/m/Y') }}</td>
                    <td align="center">{{ $statusLabel }}</td>
                    <td>{{ $p->petugas->name ?? 'Petugas' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" align="center">Tidak ada data peminjaman sesuai filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
