<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\MasterSiswaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PetugasDashboardController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\RequestBukuController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SumbangBukuController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Informasi Perpustakaan Digital SMP
|--------------------------------------------------------------------------
| Struktur rute dirancang sederhana, rapi, dan mudah dipahami siswa RPL.
*/

// Halaman Awal & Autentikasi
Route::get('/', function () {
    $bukuRak = \App\Models\Buku::with(['kategori', 'rak'])->latest()->limit(6)->get();

    $semuaSumbangan = \App\Models\SumbangBuku::with('siswa.kelas')
        ->orderByDesc('tanggal_sumbang')
        ->latest('id')
        ->get();

    $topPenyumbang = $semuaSumbangan
        ->filter(fn ($item) => $item->siswa !== null)
        ->groupBy('id_siswa')
        ->map(function ($items) {
            $first = $items->first();
            return (object) [
                'siswa' => $first->siswa,
                'total_buku' => $items->sum('jumlah'),
                'total_aksi' => $items->count(),
                'donasi_list' => $items->values(),
            ];
        })
        ->sortByDesc('total_buku')
        ->values()
        ->take(5);

    $penyumbangBuku = $semuaSumbangan->take(5);

    return view('welcome', compact('bukuRak', 'topPenyumbang', 'penyumbangBuku'));
});

// Buku Tamu Kunjungan Publik (Guest - tanpa login)
Route::get('/kunjungan', [KunjunganController::class, 'guestForm'])->name('kunjungan.guest');
Route::post('/kunjungan', [KunjunganController::class, 'guestStore'])->name('kunjungan.guest.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// PORTAL SISWA (Katalog, Riwayat & Request Buku)
// ==========================================
Route::middleware('siswa')->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::post('/request-buku', [SiswaController::class, 'storeRequestBuku'])->name('request-buku.store');
});

// ==========================================
// PORTAL PETUGAS (Master Data & Pelayanan)
// ==========================================
Route::middleware('petugas')->prefix('petugas')->name('petugas.')->group(function () {
    // 1. Dashboard Petugas
    Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');

    // 2. Master Data (Kelas, Siswa, Rak, Kategori, Buku)
    Route::resource('kelas', KelasController::class);
    Route::resource('siswa', MasterSiswaController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('rak', RakController::class);
    Route::resource('buku', BukuController::class);

    // 3. Catat Kunjungan / Absensi Siswa
    Route::resource('kunjungan', KunjunganController::class)->only(['index', 'store', 'destroy']);

    // 5. Transaksi Peminjaman, Pengembalian & Denda
    Route::get('peminjaman/export-excel', [PeminjamanController::class, 'exportExcel'])->name('peminjaman.export-excel');
    Route::resource('peminjaman', PeminjamanController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::get('pengembalian/export-excel', [PengembalianController::class, 'exportExcel'])->name('pengembalian.export-excel');
    Route::patch('pengembalian/{pengembalian}/lunasi', [PengembalianController::class, 'markDendaPaid'])->name('pengembalian.lunasi');
    Route::resource('pengembalian', PengembalianController::class)->only(['index', 'create', 'store']);

    // 6. Sumbang Buku & Request Pengadaan Buku Murid
    Route::resource('sumbang-buku', SumbangBukuController::class)->only(['index', 'store', 'destroy']);
    Route::resource('request-buku', RequestBukuController::class)->only(['index', 'update', 'destroy']);

});
