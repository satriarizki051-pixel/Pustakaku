<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoriList = Kategori::withCount('buku')->get();
        return view('petugas.kategori.index', compact('kategoriList'));
    }

    public function create()
    {
        return view('petugas.kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:50',
        ]);

        Kategori::create($validated);

        return redirect()->route('petugas.kategori.index')->with('success', 'Kategori Buku berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('petugas.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:50',
        ]);

        $kategori->update($validated);

        return redirect()->route('petugas.kategori.index')->with('success', 'Kategori Buku berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        return redirect()->route('petugas.kategori.index')->with('success', 'Kategori Buku berhasil dihapus.');
    }
}
