<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    /**
     * Menyatukan filter denda dan pencarian agar halaman daftar dan ekspor memakai hasil yang sama.
     */
    private function buildFilteredQuery(Request $request)
    {
        $statusDenda = $request->query('status_denda');
        $search = trim((string) $request->query('q'));

        $query = Pengembalian::with([
            'peminjaman.siswa.kelas',
            'peminjaman.detail.buku',
            'petugas',
        ])->latest();

        if (in_array($statusDenda, ['Tidak Ada Denda', 'Lunas', 'Belum Lunas'])) {
            $query->where('status_denda', $statusDenda);
        }

        if ($search !== '') {
            // Pencarian siswa dan judul buku digabung dalam satu grup agar tidak melewati filter denda.
            $query->whereHas('peminjaman', function ($qp) use ($search) {
                $qp->whereHas('siswa', function ($qs) use ($search) {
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
        $statusDenda = $request->query('status_denda');
        $search = $request->query('q');

        $pengembalianList = $this->buildFilteredQuery($request)->paginate(10)->withQueryString();

        return view('petugas.pengembalian.index', compact('pengembalianList', 'statusDenda', 'search'));
    }

    public function exportExcel(Request $request)
    {
        $statusDenda = $request->query('status_denda');
        $search = $request->query('q');

        $pengembalianList = $this->buildFilteredQuery($request)->get();
        $labelStatus = $statusDenda ?: 'Semua Status Denda';

        $filename = 'rekap-pengembalian-'.Carbon::now()->format('Ymd-His').'.xls';

        return response()
            ->view('petugas.pengembalian.export-excel', compact('pengembalianList', 'labelStatus', 'search'))
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function markDendaPaid(Pengembalian $pengembalian)
    {
        if ($pengembalian->status_denda !== 'Belum Lunas' || $pengembalian->denda_terutang <= 0) {
            return redirect()->route('petugas.pengembalian.index')
                ->with('error', 'Status denda ini tidak dapat diubah menjadi lunas.');
        }

        $pengembalian->update(['status_denda' => 'Lunas']);
        $pengembalian->loadMissing('peminjaman.siswa');
        $pengembalian->peminjaman?->siswa?->sinkronkanStatus();

        return redirect()->route('petugas.pengembalian.index')
            ->with('success', 'Denda berhasil ditandai lunas dan status anggota siswa telah diperbarui.');
    }

    public function create(Request $request)
    {
        $peminjamanId = $request->query('id_peminjaman');

        // Daftar peminjaman yang masih aktif (belum dikembalikan)
        $peminjamanAktifList = Peminjaman::with(['siswa.kelas', 'detail.buku'])
            ->where('status', 'Dipinjam')
            ->orderBy('tgl_jatuh_tempo')
            ->get();

        $selectedPeminjaman = null;
        $keterlambatanHari = 0;
        $dendaTerutang = 0;

        if ($peminjamanId) {
            $selectedPeminjaman = Peminjaman::with(['siswa.kelas', 'detail.buku'])->find($peminjamanId);

            if ($selectedPeminjaman) {
                $today = Carbon::today();
                $jatuhTempo = Carbon::parse($selectedPeminjaman->tgl_jatuh_tempo);

                if ($today->isAfter($jatuhTempo)) {
                    // Selisih dihitung dari tanggal (bukan jam) karena aturan denda memakai jumlah hari.
                    $keterlambatanHari = (int) $jatuhTempo->diffInDays($today);
                    // Denda Rp 1.000 per hari keterlambatan
                    $dendaTerutang = $keterlambatanHari * 1000;
                }
            }
        }

        return view('petugas.pengembalian.create', compact(
            'peminjamanAktifList',
            'selectedPeminjaman',
            'keterlambatanHari',
            'dendaTerutang'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_peminjaman' => 'required|exists:peminjaman,id',
            'tgl_dikembalikan' => 'required|date',
            'keterlambatan_hari' => 'required|integer|min:0',
            'denda_terutang' => 'required|numeric|min:0',
            'status_denda' => 'required|in:Tidak Ada Denda,Lunas,Belum Lunas',
        ]);

        $peminjaman = Peminjaman::with('detail.buku')->findOrFail($request->id_peminjaman);

        if ($peminjaman->status === 'Selesai') {
            return redirect()->route('petugas.pengembalian.index')
                ->with('error', 'Peminjaman ini sudah pernah dikembalikan sebelumnya.');
        }

        // Keempat perubahan dibuat atomik agar status transaksi, denda, dan stok tidak saling berbeda.
        DB::transaction(function () use ($request, $peminjaman) {
            // 1. Simpan data pengembalian
            Pengembalian::create([
                'id_peminjaman' => $peminjaman->id,
                'id_user' => Auth::id() ?? 1,
                'tgl_dikembalikan' => $request->tgl_dikembalikan,
                'keterlambatan_hari' => $request->keterlambatan_hari,
                'denda_terutang' => $request->denda_terutang,
                'status_denda' => $request->status_denda,
            ]);

            // 2. Ubah status peminjaman jadi Selesai
            $peminjaman->update(['status' => 'Selesai']);

            // 3. Kembalikan stok buku yang tersedia (+1)
            foreach ($peminjaman->detail as $item) {
                Buku::where('id', $item->id_buku)->increment('stok_tersedia', 1);
            }

            // 4. Sinkronkan status anggota siswa (nonaktif otomatis jika total denda belum lunas > Rp 10.000)
            $peminjaman->siswa?->sinkronkanStatus();
        });

        return redirect()->route('petugas.pengembalian.index')
            ->with('success', 'Buku berhasil dikembalikan dan stok telah diperbarui.');
    }
}
