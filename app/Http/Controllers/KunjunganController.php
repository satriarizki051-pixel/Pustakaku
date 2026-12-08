<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->query('tanggal', Carbon::today()->toDateString());

        $query = Kunjungan::with('siswa.kelas')
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('jam_masuk')
            ->latest('id');

        if ($tanggal && $tanggal !== 'all') {
            $query->whereDate('tanggal_kunjungan', $tanggal);
        }

        $kunjunganList = $query->paginate(15)->withQueryString();
        $siswaList = Siswa::with('kelas')->where('status', 'Aktif')->orderBy('nama_siswa')->get();

        $totalHariIni = Kunjungan::whereDate('tanggal_kunjungan', Carbon::today())->count();

        return view('petugas.kunjungan.index', compact('kunjunganList', 'siswaList', 'tanggal', 'totalHariIni'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|exists:siswa,id',
            'tanggal_kunjungan' => 'required|date',
            'jam_masuk' => 'required',
            'keperluan' => 'nullable|string|max:100',
        ]);

        Kunjungan::create([
            'id_siswa' => $request->id_siswa,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'jam_masuk' => $request->jam_masuk,
            'keperluan' => $request->keperluan ?? 'Membaca Buku Perpustakaan',
        ]);

        return redirect()->route('petugas.kunjungan.index', ['tanggal' => $request->tanggal_kunjungan])
            ->with('success', 'Presensi kunjungan siswa berhasil dicatat.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();
        return back()->with('success', 'Data kunjungan berhasil dihapus.');
    }
}
