<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kunjungan;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        // Hitungan Statistik Utama
        $totalBuku = Buku::sum('stok_total');
        $totalJudul = Buku::count();
        $totalSiswa = Siswa::count();
        $pinjamAktif = Peminjaman::where('status', 'Dipinjam')->count();
        $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', Carbon::today())->count();
        $siswaAktif = Siswa::aktifOtomatis()->count();
        $totalDenda = Pengembalian::sum('denda_terutang');

        // Peminjaman Terbaru
        $peminjamanTerbaru = Peminjaman::with(['siswa', 'petugas', 'detail.buku'])
            ->latest()
            ->limit(5)
            ->get();

        // Kunjungan Terbaru
        $kunjunganTerbaru = Kunjungan::with('siswa.kelas')
            ->latest()
            ->limit(5)
            ->get();

        // Stok Buku Sedikit (Perlu Perhatian)
        $bukuMenipis = Buku::where('stok_tersedia', '<=', 2)
            ->with(['kategori', 'rak'])
            ->limit(4)
            ->get();

        return view('petugas.dashboard', compact(
            'totalBuku',
            'totalJudul',
            'totalSiswa',
            'pinjamAktif',
            'kunjunganHariIni',
            'siswaAktif',
            'totalDenda',
            'peminjamanTerbaru',
            'kunjunganTerbaru',
            'bukuMenipis'
        ));
    }
}
