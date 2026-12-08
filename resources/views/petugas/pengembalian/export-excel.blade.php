<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Data Pengembalian & Denda</title>
</head>
<body>
    <table border="1" cellspacing="0" cellpadding="6" style="border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11pt;">
        <thead>
            <tr>
                <th colspan="10" style="background-color: #1d4ed8; color: #ffffff; font-size: 13pt; text-align: left;">
                    REKAP DATA PENGEMBALIAN BUKU &amp; DENDA PERPUSTAKAAN SMP
                </th>
            </tr>
            <tr>
                <th colspan="10" style="background-color: #eff6ff; color: #1e3a8a; font-weight: normal; text-align: left;">
                    Filter Status Denda: <strong>{{ $labelStatus }}</strong>
                    @if(!empty($search))
                        | Pencarian: <strong>"{{ $search }}"</strong>
                    @endif
                    | Dicetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} WIB
                    | Total Data: {{ $pengembalianList->count() }}
                </th>
            </tr>
            <tr style="background-color: #dbeafe; color: #1e3a8a; font-weight: bold;">
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Judul Buku Dikembalikan</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Dikembalikan</th>
                <th>Keterlambatan (Hari)</th>
                <th>Denda Terutang (Rp)</th>
                <th>Status Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengembalianList as $index => $item)
                @php
                    $daftarBuku = $item->peminjaman->detail->map(fn($d) => $d->buku->judul_buku ?? '-')->implode(', ');
                @endphp
                <tr>
                    <td align="center">{{ $index + 1 }}</td>
                    <td style="mso-number-format:'\@';">{{ $item->peminjaman->siswa->nis ?? '-' }}</td>
                    <td>{{ $item->peminjaman->siswa->nama_siswa ?? '-' }}</td>
                    <td>{{ $item->peminjaman->siswa->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ $daftarBuku ?: '-' }}</td>
                    <td align="center">{{ \Carbon\Carbon::parse($item->peminjaman->tgl_pinjam)->format('d/m/Y') }}</td>
                    <td align="center">{{ \Carbon\Carbon::parse($item->tgl_dikembalikan)->format('d/m/Y') }}</td>
                    <td align="center">{{ $item->keterlambatan_hari }}</td>
                    <td align="right">{{ (int) $item->denda_terutang }}</td>
                    <td align="center">{{ $item->status_denda }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" align="center">Tidak ada data pengembalian sesuai filter.</td>
                </tr>
            @endforelse
            @if($pengembalianList->count() > 0)
                <tr style="background-color: #f8fafc; font-weight: bold;">
                    <td colspan="8" align="right">Total Denda Terutang</td>
                    <td align="right">{{ (int) $pengembalianList->sum('denda_terutang') }}</td>
                    <td></td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>
