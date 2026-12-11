<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    /**
     * Halaman Buku Tamu Publik (Guest - tanpa perlu login)
     */
    public function guestForm()
    {
        $totalHariIni = Kunjungan::whereDate('tanggal_kunjungan', Carbon::today())->count();
        $kunjunganTerbaru = Kunjungan::whereDate('tanggal_kunjungan', Carbon::today())
            ->orderByDesc('jam_masuk')
            ->latest('id')
            ->limit(8)
            ->get();

        return view('kunjungan.guest', compact('totalHariIni', 'kunjunganTerbaru'));
    }

    /**
     * Simpan Buku Tamu Publik (Guest - input manual)
     */
    public function guestStore(Request $request)
    {
        $request->validate([
            'nama_pengunjung' => 'required|string|max:120',
            'kelas_atau_instansi' => 'nullable|string|max:80',
            'keperluan' => 'nullable|string|max:100',
        ], [
            'nama_pengunjung.required' => 'Nama lengkap wajib diisi.',
        ]);

        Kunjungan::create([
            'id_siswa' => null,
            'nama_pengunjung' => trim($request->nama_pengunjung),
            'kelas_atau_instansi' => $request->kelas_atau_instansi ? trim($request->kelas_atau_instansi) : null,
            'tanggal_kunjungan' => Carbon::today()->toDateString(),
            'jam_masuk' => Carbon::now()->format('H:i'),
            'keperluan' => $request->keperluan ?: 'Membaca Buku di Perpustakaan',
        ]);

        return redirect()->route('kunjungan.guest')
            ->with('success', 'Terima kasih, kunjungan Anda telah tercatat di Buku Tamu!');
    }

    public function index(Request $request)
    {
        $tanggal = $request->query('tanggal', Carbon::today()->toDateString());

        $query = Kunjungan::with('siswa.kelas')
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('jam_masuk')
            ->latest('id');

        // Pilihan 'all' berarti tampilkan semua tanggal; selain itu, batasi ke tanggal yang dipilih.
        if ($tanggal && $tanggal !== 'all') {
            $query->whereDate('tanggal_kunjungan', $tanggal);
        }

        // Filter tanggal tetap ikut di URL saat pengguna berpindah halaman.
        $kunjunganList = $query->paginate(15)->withQueryString();

        $totalHariIni = Kunjungan::whereDate('tanggal_kunjungan', Carbon::today())->count();

        return view('petugas.kunjungan.index', compact('kunjunganList', 'tanggal', 'totalHariIni'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pengunjung' => 'required|string|max:120',
            'kelas_atau_instansi' => 'nullable|string|max:80',
            'tanggal_kunjungan' => 'required|date',
            'jam_masuk' => 'required',
            'keperluan' => 'nullable|string|max:100',
        ], [
            'nama_pengunjung.required' => 'Nama pengunjung wajib diisi.',
        ]);

        Kunjungan::create([
            'id_siswa' => null,
            'nama_pengunjung' => trim($request->nama_pengunjung),
            'kelas_atau_instansi' => $request->kelas_atau_instansi ? trim($request->kelas_atau_instansi) : null,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'jam_masuk' => $request->jam_masuk,
            'keperluan' => $request->keperluan ?: 'Membaca Buku di Perpustakaan',
        ]);

        return redirect()->route('petugas.kunjungan.index', ['tanggal' => $request->tanggal_kunjungan])
            ->with('success', 'Catatan kunjungan pengunjung berhasil disimpan.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();

        return back()->with('success', 'Data kunjungan berhasil dihapus.');
    }
}
