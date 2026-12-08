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
use App\Http\Controllers\SiswaController;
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
    return view('welcome', compact('bukuRak'));
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/petugas', [AuthController::class, 'loginPetugas'])->name('login.petugas');
Route::post('/login/siswa', [AuthController::class, 'loginSiswa'])->name('login.siswa');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// PORTAL SISWA (Cek Paket & Riwayat)
// ==========================================
Route::middleware('siswa')->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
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

});
