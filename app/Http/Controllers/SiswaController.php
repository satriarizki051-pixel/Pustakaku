<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Pengembalian;
use App\Models\RequestBuku;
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
        $siswa->sinkronkanStatus();

        // Peminjaman yang sedang berjalan (status Dipinjam)
        $peminjamanAktif = $siswa->peminjaman()
            ->with(['detail.buku'])
            ->where('status', 'Dipinjam')
            ->get();

        // Hanya ambil denda yang belum lunas dan terkait pinjaman siswa yang sedang login.
        $daftarDenda = Pengembalian::with(['peminjaman.detail.buku'])
            ->where('denda_terutang', '>', 0)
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
                // Kata kunci boleh cocok pada salah satu kolom, sedangkan filter kategori tetap berlaku.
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

        $riwayatRequest = RequestBuku::where('id_siswa', $siswa->id)
            ->latest('id')
            ->get();

        return view('siswa.dashboard', compact(
            'siswa',
            'peminjamanAktif',
            'daftarDenda',
            'totalKunjungan',
            'koleksiBuku',
            'kategoriList',
            'pencarian',
            'kategoriAktif',
            'riwayatRequest'
        ));
    }

    /**
     * Simpan Request Pengadaan Buku Baru dari Akun Siswa
     */
    public function storeRequestBuku(Request $request)
    {
        $siswaId = session('siswa_id');

        $request->validate([
            'judul_buku' => 'required|string|max:200',
            'pengarang' => 'nullable|string|max:150',
            'alasan' => 'nullable|string|max:500',
        ], [
            'judul_buku.required' => 'Judul buku yang diusulkan wajib diisi.',
        ]);

        $judul = trim($request->judul_buku);

        // Cegah duplikasi jika tombol kirim tertekan berkali-kali atau usulan yang sama masih Menunggu
        $duplikat = RequestBuku::where('id_siswa', $siswaId)
            ->where('judul_buku', $judul)
            ->where('status', 'Menunggu')
            ->exists();

        if ($duplikat) {
            return redirect()->route('siswa.dashboard')
                ->with('success', 'Request untuk buku tersebut sudah tercatat dan sedang menunggu tinjauan petugas.');
        }

        RequestBuku::create([
            'id_siswa' => $siswaId,
            'judul_buku' => $judul,
            'pengarang' => $request->pengarang ? trim($request->pengarang) : null,
            'alasan' => $request->alasan ? trim($request->alasan) : null,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('siswa.dashboard')
            ->with('success', 'Request pengadaan buku berhasil dikirim ke petugas perpustakaan!');
    }
}
