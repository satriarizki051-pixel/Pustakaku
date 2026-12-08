<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Pengembalian;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Dashboard Siswa (Keanggotaan, Peminjaman, Kunjungan & Katalog Buku)
     */
    public function dashboard(Request $request)
    {
        $siswaId = session('siswa_id');

        $siswa = Siswa::with('kelas')->findOrFail($siswaId);

        // Peminjaman yang sedang berjalan (status Dipinjam)
        $peminjamanAktif = $siswa->peminjaman()
            ->with(['detail.buku'])
            ->where('status', 'Dipinjam')
            ->get();

        $dendaBelumLunas = Pengembalian::with(['peminjaman.detail.buku'])
            ->where('status_denda', 'Belum Lunas')
            ->whereHas('peminjaman', fn ($query) => $query->where('id_siswa', $siswa->id))
            ->latest('tgl_dikembalikan')
            ->get();

        $totalKunjungan = $siswa->kunjungan()->count();

        // Katalog bisa dicari berdasarkan judul, penulis, ISBN, atau kode rak.
        $pencarian = trim((string) $request->query('q'));
        $kategoriAktif = $request->query('kategori');

        $koleksiBuku = Buku::with(['kategori', 'rak'])
            ->when($pencarian !== '', function ($query) use ($pencarian) {
                $query->where(function ($cari) use ($pencarian) {
                    $cari->where('judul_buku', 'like', "%{$pencarian}%")
                        ->orWhere('pengarang', 'like', "%{$pencarian}%")
                        ->orWhere('isbn', 'like', "%{$pencarian}%")
                        ->orWhereHas('rak', fn ($rak) => $rak->where('kode_rak', 'like', "%{$pencarian}%"));
                });
            })
            ->when($kategoriAktif, fn ($query) => $query->where('id_kategori', $kategoriAktif))
            ->orderBy('judul_buku')
            ->paginate(12)
            ->withQueryString();

        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('siswa.dashboard', compact(
            'siswa',
            'peminjamanAktif',
            'dendaBelumLunas',
            'totalKunjungan',
            'koleksiBuku',
            'kategoriList',
            'pencarian',
            'kategoriAktif'
        ));
    }
}
