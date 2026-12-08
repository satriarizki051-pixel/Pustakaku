<?php

namespace App\Http\Controllers;

use App\Models\Rak;
use Illuminate\Http\Request;

class RakController extends Controller
{
    public function index()
    {
        $rakList = Rak::withCount('buku')->get();
        return view('petugas.rak.index', compact('rakList'));
    }

    public function create()
    {
        return view('petugas.rak.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_rak' => 'required|string|max:20',
            'nama_rak' => 'required|string|max:80',
            'lokasi' => 'nullable|string|max:100',
        ]);

        Rak::create($validated);

        return redirect()->route('petugas.rak.index')->with('success', 'Data Rak Buku berhasil ditambahkan.');
    }

    public function edit(Rak $rak)
    {
        return view('petugas.rak.edit', compact('rak'));
    }

    public function update(Request $request, Rak $rak)
    {
        $validated = $request->validate([
            'kode_rak' => 'required|string|max:20',
            'nama_rak' => 'required|string|max:80',
            'lokasi' => 'nullable|string|max:100',
        ]);

        $rak->update($validated);

        return redirect()->route('petugas.rak.index')->with('success', 'Data Rak Buku berhasil diperbarui.');
    }

    public function destroy(Rak $rak)
    {
        $rak->delete();
        return redirect()->route('petugas.rak.index')->with('success', 'Data Rak Buku berhasil dihapus.');
    }
}
