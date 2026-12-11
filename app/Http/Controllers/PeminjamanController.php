<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Menyatukan filter status dan pencarian agar daftar di halaman dan file ekspor tetap sama.
     */
    private function buildFilteredQuery(Request $request)
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));

        $query = Peminjaman::with(['siswa.kelas', 'petugas', 'detail.buku', 'pengembalian'])->latest();

        if ($status == 'dipinjam') {
            $query->where('status', 'Dipinjam');
        } elseif ($status == 'selesai') {
            $query->where('status', 'Selesai');
        } elseif ($status == 'terlambat') {
            $query->where('status', 'Dipinjam')->whereDate('tgl_jatuh_tempo', '<', Carbon::today());
        }

        if ($search !== '') {
            // Kelompokkan kondisi OR supaya hasilnya tetap mengikuti filter status di atas.
            $query->where(function ($q) use ($search) {
                $q->whereHas('siswa', function ($qs) use ($search) {
                    $qs->where('nama_siswa', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%");
                })->orWhereHas('detail.buku', function ($qb) use ($search) {
                    $qb->where('judul_buku', 'like', "%{$search}%");
                });
            });
        }

        return $query;
    }

    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('q');

        $peminjamanList = $this->buildFilteredQuery($request)->paginate(10)->withQueryString();

        return view('petugas.peminjaman.index', compact('peminjamanList', 'status', 'search'));
    }

    public function exportExcel(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('q');

        $peminjamanList = $this->buildFilteredQuery($request)->get();

        $labelStatus = match ($status) {
            'dipinjam' => 'Sedang Dipinjam',
            'terlambat' => 'Terlambat',
            'selesai' => 'Selesai / Dikembalikan',
            default => 'Semua Status',
        };

        $filename = 'rekap-peminjaman-'.Carbon::now()->format('Ymd-His').'.xls';

        return response()
            ->view('petugas.peminjaman.export-excel', compact('peminjamanList', 'labelStatus', 'search'))
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function create()
    {
        // Daftar siswa aktif (otomatis mengecualikan siswa dengan total denda belum lunas > Rp 10.000)
        $siswaList = Siswa::with('kelas')
            ->aktifOtomatis()
            ->orderBy('nama_siswa')
            ->get();

        // Buku yang stoknya masih tersedia
        $bukuList = Buku::with(['kategori', 'rak'])
            ->where('stok_tersedia', '>', 0)
            ->orderBy('judul_buku')
            ->get();

        return view('petugas.peminjaman.create', compact('siswaList', 'bukuList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|exists:siswa,id',
            'id_buku' => 'required|array|min:1',
            'id_buku.*' => 'exists:buku,id',
            'tgl_pinjam' => 'required|date',
            'tgl_jatuh_tempo' => 'required|date|after_or_equal:tgl_pinjam',
        ], [
            'id_siswa.required' => 'Pilih siswa peminjam.',
            'id_buku.required' => 'Pilih minimal 1 judul buku yang dipinjam.',
            'tgl_jatuh_tempo.after_or_equal' => 'Tanggal jatuh tempo harus sama atau setelah tanggal pinjam.',
        ]);

        $siswa = Siswa::findOrFail($request->id_siswa);

        if ($siswa->punyaDendaBelumLunas()) {
            return back()->withInput()->with('error', 'Siswa '.$siswa->nama_siswa.' berstatus Nonaktif karena memiliki denda belum dibayar lebih dari Rp '.number_format(Siswa::BATAS_DENDA_NONAKTIF, 0, ',', '.').'. Harap lunasi denda terlebih dahulu.');
        }

        // Transaksi menjaga data peminjaman, detail, dan stok tetap konsisten jika salah satu langkah gagal.
        DB::transaction(function () use ($request, $siswa) {
            $peminjaman = Peminjaman::create([
                'id_siswa' => $siswa->id,
                'id_user' => Auth::id() ?? 1,
                'tgl_pinjam' => $request->tgl_pinjam,
                'tgl_jatuh_tempo' => $request->tgl_jatuh_tempo,
                'status' => 'Dipinjam',
            ]);

            foreach ($request->id_buku as $bukuId) {
                DetailPeminjaman::create([
                    'id_peminjaman' => $peminjaman->id,
                    'id_buku' => $bukuId,
                ]);

                // Kurangi stok tersedia
                Buku::where('id', $bukuId)->decrement('stok_tersedia', 1);
            }
        });

        return redirect()->route('petugas.peminjaman.index')
            ->with('success', 'Transaksi peminjaman buku berhasil diproses.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {
            // Stok hanya dikembalikan untuk transaksi aktif; transaksi selesai sudah menambah stok saat pengembalian.
            if ($peminjaman->status === 'Dipinjam') {
                foreach ($peminjaman->detail as $item) {
                    Buku::where('id', $item->id_buku)->increment('stok_tersedia', 1);
                }
            }
            $peminjaman->delete();
        });

        return back()->with('success', 'Data transaksi peminjaman berhasil dihapus.');
    }
}
