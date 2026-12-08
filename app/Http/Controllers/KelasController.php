<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelasList = Kelas::withCount('siswa')->latest()->get();
        return view('petugas.kelas.index', compact('kelasList'));
    }

    public function create()
    {
        return view('petugas.kelas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:20',
            'tingkat' => 'required|string|max:10',
            'tahun_ajaran' => 'required|string|max:15',
        ]);

        Kelas::create($validated);

        return redirect()->route('petugas.kelas.index')->with('success', 'Data Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kela)
    {
        return view('petugas.kelas.edit', ['kelas' => $kela]);
    }

    public function update(Request $request, Kelas $kela)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:20',
            'tingkat' => 'required|string|max:10',
            'tahun_ajaran' => 'required|string|max:15',
        ]);

        $kela->update($validated);

        return redirect()->route('petugas.kelas.index')->with('success', 'Data Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();
        return redirect()->route('petugas.kelas.index')->with('success', 'Data Kelas berhasil dihapus.');
    }
}
