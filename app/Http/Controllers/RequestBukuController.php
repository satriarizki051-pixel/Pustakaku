<?php

namespace App\Http\Controllers;

use App\Models\RequestBuku;
use Illuminate\Http\Request;

class RequestBukuController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');

        $query = RequestBuku::with('siswa.kelas')->latest('id');

        if ($statusFilter && in_array($statusFilter, ['Menunggu', 'Disetujui', 'Sudah Tersedia', 'Ditolak'])) {
            $query->where('status', $statusFilter);
        }

        $requestList = $query->paginate(15)->withQueryString();
        $jumlahMenunggu = RequestBuku::where('status', 'Menunggu')->count();

        return view('petugas.request-buku.index', compact('requestList', 'statusFilter', 'jumlahMenunggu'));
    }

    public function update(Request $request, RequestBuku $requestBuku)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Disetujui,Sudah Tersedia,Ditolak',
            'catatan_petugas' => 'nullable|string|max:500',
        ]);

        $requestBuku->update([
            'status' => $request->status,
            'catatan_petugas' => $request->catatan_petugas ? trim($request->catatan_petugas) : null,
        ]);

        return back()->with('success', 'Status request buku berhasil diperbarui.');
    }

    public function destroy(RequestBuku $requestBuku)
    {
        $requestBuku->delete();

        return back()->with('success', 'Data request buku berhasil dihapus.');
    }
}
