<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Siswa;
use App\Models\SumbangBuku;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SumbangBukuController extends Controller
{
    public function index()
    {
        $sumbangList = SumbangBuku::with(['siswa.kelas', 'buku'])
            ->orderByDesc('tanggal_sumbang')
            ->latest('id')
            ->paginate(15);

        $siswaList = Siswa::with('kelas')
            ->where('status', 'Aktif')
            ->orderBy('nama_siswa')
            ->get();

        $totalEksemplar = SumbangBuku::sum('jumlah');
        $totalPenyumbang = SumbangBuku::distinct('id_siswa')->count('id_siswa');

        return view('petugas.sumbang-buku.index', compact(
            'sumbangList',
            'siswaList',
            'totalEksemplar',
            'totalPenyumbang'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|exists:siswa,id',
            'judul_buku' => 'required|string|max:200',
            'pengarang' => 'nullable|string|max:150',
            'jumlah' => 'required|integer|min:1|max:100',
            'tanggal_sumbang' => 'required|date',
            'catatan' => 'nullable|string|max:500',
        ], [
            'id_siswa.required' => 'Siswa penyumbang wajib dipilih.',
            'judul_buku.required' => 'Judul buku wajib diisi.',
            'jumlah.required' => 'Jumlah buku wajib diisi.',
        ]);

        SumbangBuku::create([
            'id_siswa' => $request->id_siswa,
            'id_buku' => null,
            'judul_buku' => trim($request->judul_buku),
            'pengarang' => $request->pengarang ? trim($request->pengarang) : null,
            'jumlah' => $request->jumlah,
            'tanggal_sumbang' => $request->tanggal_sumbang ?? Carbon::today()->toDateString(),
            'catatan' => $request->catatan ? trim($request->catatan) : null,
        ]);

        return redirect()->route('petugas.sumbang-buku.index')
            ->with('success', 'Data sumbangan buku berhasil dicatat dan ditampilkan di Beranda.');
    }

    public function destroy(SumbangBuku $sumbangBuku)
    {
        $sumbangBuku->delete();

        return back()->with('success', 'Catatan sumbangan buku berhasil dihapus.');
    }
}
