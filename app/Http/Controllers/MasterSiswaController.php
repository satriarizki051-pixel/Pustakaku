<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MasterSiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $query = Siswa::with(['kelas'])
            ->select('siswa.*')
            ->selectSub(function ($q) {
                $q->from('pengembalian')
                    ->join('peminjaman', 'peminjaman.id', '=', 'pengembalian.id_peminjaman')
                    ->whereColumn('peminjaman.id_siswa', 'siswa.id')
                    ->where('pengembalian.status_denda', 'Belum Lunas')
                    ->selectRaw('COALESCE(SUM(pengembalian.denda_terutang), 0)');
            }, 'total_denda_belum_lunas')
            ->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_siswa', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $siswaList = $query->paginate(10)->withQueryString();

        return view('petugas.siswa.index', compact('siswaList', 'search'));
    }

    public function create()
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        return view('petugas.siswa.create', compact('kelasList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kelas' => 'required|exists:kelas,id',
            'nis' => 'required|string|max:25|unique:siswa,nis',
            'nama_siswa' => 'required|string|max:100',
            'pin' => 'nullable|string|min:4|max:20',
        ]);

        $validated['pin'] = Hash::make($request->filled('pin') ? $request->pin : '123456');
        $validated['status'] = 'Aktif';

        Siswa::create($validated);

        return redirect()->route('petugas.siswa.index')->with('success', 'Data Siswa baru berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        return view('petugas.siswa.edit', compact('siswa', 'kelasList'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'id_kelas' => 'required|exists:kelas,id',
            'nis' => ['required', 'string', 'max:25', Rule::unique('siswa', 'nis')->ignore($siswa->id)],
            'nama_siswa' => 'required|string|max:100',
            'pin' => 'nullable|string|min:4|max:20',
        ]);

        if ($request->filled('pin')) {
            $validated['pin'] = Hash::make($request->pin);
        } else {
            unset($validated['pin']);
        }

        $siswa->update($validated);
        $siswa->sinkronkanStatus();

        return redirect()->route('petugas.siswa.index')->with('success', 'Data Siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('petugas.siswa.index')->with('success', 'Data Siswa berhasil dihapus.');
    }
}
