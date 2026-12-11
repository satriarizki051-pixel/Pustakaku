<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Rak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');
        $kategoriId = $request->query('kategori_id');

        $query = Buku::with(['kategori', 'rak'])->latest();

        if ($search) {
            // Kelompok OR ini membatasi pencarian ke judul, pengarang, atau ISBN tanpa melewati filter kategori.
            $query->where(function ($q) use ($search) {
                $q->where('judul_buku', 'like', "%{$search}%")
                    ->orWhere('pengarang', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($kategoriId) {
            $query->where('id_kategori', $kategoriId);
        }

        $bukuList = $query->paginate(10)->withQueryString();
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('petugas.buku.index', compact('bukuList', 'kategoriList', 'search', 'kategoriId'));
    }

    public function create()
    {
        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        $rakList = Rak::orderBy('nama_rak')->get();

        return view('petugas.buku.create', compact('kategoriList', 'rakList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori' => 'required|exists:kategori,id',
            'id_rak' => 'required|exists:rak,id',
            'isbn' => 'nullable|string|max:30',
            'judul_buku' => 'required|string|max:150',
            'pengarang' => 'nullable|string|max:100',
            'penerbit' => 'nullable|string|max:100',
            'tahun_terbit' => 'nullable|integer|min:1900|max:'.(date('Y') + 1),
            'stok_total' => 'required|integer|min:1',
            'cover_buku' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['stok_tersedia'] = $validated['stok_total'];

        // Upload cover jika ada
        if ($request->hasFile('cover_buku')) {
            $validated['cover_buku'] = $request->file('cover_buku')->store('covers', 'public');
        }

        Buku::create($validated);

        return redirect()->route('petugas.buku.index')->with('success', 'Buku baru berhasil ditambahkan ke katalog.');
    }

    public function edit(Buku $buku)
    {
        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        $rakList = Rak::orderBy('nama_rak')->get();

        return view('petugas.buku.edit', compact('buku', 'kategoriList', 'rakList'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'id_kategori' => 'required|exists:kategori,id',
            'id_rak' => 'required|exists:rak,id',
            'isbn' => 'nullable|string|max:30',
            'judul_buku' => 'required|string|max:150',
            'pengarang' => 'nullable|string|max:100',
            'penerbit' => 'nullable|string|max:100',
            'tahun_terbit' => 'nullable|integer|min:1900|max:'.(date('Y') + 1),
            'stok_total' => 'required|integer|min:0',
            'stok_tersedia' => 'required|integer|min:0',
            'cover_buku' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_cover' => 'nullable|boolean',
        ]);

        // Hapus cover jika user centang "Hapus Foto"
        if ($request->boolean('hapus_cover') && $buku->cover_buku) {
            Storage::disk('public')->delete($buku->cover_buku);
            $validated['cover_buku'] = null;
        }

        // Upload cover baru (gantikan yang lama)
        if ($request->hasFile('cover_buku')) {
            if ($buku->cover_buku) {
                Storage::disk('public')->delete($buku->cover_buku);
            }
            $validated['cover_buku'] = $request->file('cover_buku')->store('covers', 'public');
        } else {
            // Jangan hapus cover lama jika tidak ada file baru & tidak dihapus manual
            if (! $request->boolean('hapus_cover')) {
                unset($validated['cover_buku']);
            }
        }

        $buku->update($validated);

        return redirect()->route('petugas.buku.index')->with('success', 'Informasi buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        // Hapus file cover dari storage jika ada
        if ($buku->cover_buku) {
            Storage::disk('public')->delete($buku->cover_buku);
        }

        $buku->delete();

        return redirect()->route('petugas.buku.index')->with('success', 'Buku berhasil dihapus dari sistem.');
    }
}
