<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Kategori;
use App\Models\Kelas;
use App\Models\Kunjungan;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Rak;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Users (Petugas & Admin Perpustakaan)
        $petugas = User::create([
            'name' => 'Bu Siti Nurhaliza, S.Pd',
            'email' => 'petugas@smp.sch.id',
            'pin' => Hash::make('123456'),
            'role' => 'petugas',
        ]);

        $admin = User::create([
            'name' => 'Pak Hendra Pratama, M.Kom',
            'email' => 'admin@smp.sch.id',
            'pin' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        // 2. Data Kelas SMP
        $kelas7A = Kelas::create(['nama_kelas' => 'VII-A', 'tingkat' => '7', 'tahun_ajaran' => '2026/2027']);
        $kelas7B = Kelas::create(['nama_kelas' => 'VII-B', 'tingkat' => '7', 'tahun_ajaran' => '2026/2027']);
        $kelas8A = Kelas::create(['nama_kelas' => 'VIII-A', 'tingkat' => '8', 'tahun_ajaran' => '2026/2027']);
        $kelas8B = Kelas::create(['nama_kelas' => 'VIII-B', 'tingkat' => '8', 'tahun_ajaran' => '2026/2027']);
        $kelas9A = Kelas::create(['nama_kelas' => 'IX-A', 'tingkat' => '9', 'tahun_ajaran' => '2026/2027']);

        // 3. Data Siswa
        $siswa1 = Siswa::create([
            'id_kelas' => $kelas7A->id,
            'nis' => '2026001',
            'nama_siswa' => 'Ahmad Rizky Pratama',
            'pin' => Hash::make('123456'),
            'status' => 'Aktif',
        ]);

        $siswa2 = Siswa::create([
            'id_kelas' => $kelas7A->id,
            'nis' => '2026002',
            'nama_siswa' => 'Dewi Sartika Putri',
            'pin' => Hash::make('123456'),
            'status' => 'Aktif',
        ]);

        $siswa3 = Siswa::create([
            'id_kelas' => $kelas8A->id,
            'nis' => '2026003',
            'nama_siswa' => 'Budi Wicaksono',
            'pin' => Hash::make('123456'),
            'status' => 'Aktif',
        ]);

        $siswa4 = Siswa::create([
            'id_kelas' => $kelas8B->id,
            'nis' => '2026004',
            'nama_siswa' => 'Siti Rahmawati',
            'pin' => Hash::make('123456'),
            'status' => 'Aktif',
        ]);

        $siswa5 = Siswa::create([
            'id_kelas' => $kelas9A->id,
            'nis' => '2026005',
            'nama_siswa' => 'Muhammad Fajar',
            'pin' => Hash::make('123456'),
            'status' => 'Aktif',
        ]);

        // 4. Data Kategori Buku
        $katIPA = Kategori::create(['nama_kategori' => 'Ilmu Pengetahuan Alam (IPA)']);
        $katMTK = Kategori::create(['nama_kategori' => 'Matematika & Logika']);
        $katBIndo = Kategori::create(['nama_kategori' => 'Bahasa & Sastra Indonesia']);
        $katBing = Kategori::create(['nama_kategori' => 'Bahasa Inggris']);
        $katIPS = Kategori::create(['nama_kategori' => 'Sejarah & IPS']);
        $katTI = Kategori::create(['nama_kategori' => 'Teknologi Informasi & Komputer']);
        $katNovel = Kategori::create(['nama_kategori' => 'Novel & Cerita Remaja']);
        $katUmum = Kategori::create(['nama_kategori' => 'Ensiklopedia & Pengetahuan Umum']);

        // 7. Data Rak
        $rak1 = Rak::create(['kode_rak' => 'RAK-01', 'nama_rak' => 'Rak Sains & Matematika', 'lokasi' => 'Lantai 1 - Sayap Kanan']);
        $rak2 = Rak::create(['kode_rak' => 'RAK-02', 'nama_rak' => 'Rak Bahasa & Sastra', 'lokasi' => 'Lantai 1 - Sayap Tengah']);
        $rak3 = Rak::create(['kode_rak' => 'RAK-03', 'nama_rak' => 'Rak IPS & Sejarah', 'lokasi' => 'Lantai 1 - Sayap Kiri']);
        $rak4 = Rak::create(['kode_rak' => 'RAK-04', 'nama_rak' => 'Rak Cerita Remaja & Sastra', 'lokasi' => 'Lantai 2 - Area Santai']);
        $rak5 = Rak::create(['kode_rak' => 'RAK-05', 'nama_rak' => 'Rak Komputer & Ensiklopedia', 'lokasi' => 'Lantai 2 - Pojok Digital']);

        // 8. Data Buku
        $buku1 = Buku::create([
            'id_kategori' => $katIPA->id,
            'id_rak' => $rak1->id,
            'isbn' => '978-602-01-0011-1',
            'judul_buku' => 'IPA Terpadu untuk SMP/MTs Kelas VII',
            'pengarang' => 'Tim Abdi Guru',
            'penerbit' => 'Erlangga',
            'tahun_terbit' => 2023,
            'stok_total' => 10,
            'stok_tersedia' => 9,
        ]);

        $buku2 = Buku::create([
            'id_kategori' => $katMTK->id,
            'id_rak' => $rak1->id,
            'isbn' => '978-602-01-0012-8',
            'judul_buku' => 'Matematika Asyik dan Menyenangkan untuk Remaja',
            'pengarang' => 'Prof. Yohanes Surya',
            'penerbit' => 'Kandel',
            'tahun_terbit' => 2022,
            'stok_total' => 8,
            'stok_tersedia' => 8,
        ]);

        $buku3 = Buku::create([
            'id_kategori' => $katBIndo->id,
            'id_rak' => $rak2->id,
            'isbn' => '978-979-407-123-4',
            'judul_buku' => 'Tata Bahasa Baku Bahasa Indonesia Edisi Keempat',
            'pengarang' => 'Anton M. Moeliono',
            'penerbit' => 'Balai Pustaka',
            'tahun_terbit' => 2021,
            'stok_total' => 5,
            'stok_tersedia' => 5,
        ]);

        $buku4 = Buku::create([
            'id_kategori' => $katBing->id,
            'id_rak' => $rak2->id,
            'isbn' => '978-602-298-554-1',
            'judul_buku' => 'English on Sky for Junior High School',
            'pengarang' => 'Mukhto & M. Sukirman',
            'penerbit' => 'Erlangga',
            'tahun_terbit' => 2022,
            'stok_total' => 12,
            'stok_tersedia' => 11,
        ]);

        $buku5 = Buku::create([
            'id_kategori' => $katIPS->id,
            'id_rak' => $rak3->id,
            'isbn' => '978-979-1283-88-2',
            'judul_buku' => 'Sejarah Nusantara: Jejak Peradaban dan Budaya',
            'pengarang' => 'Slamet Muljana',
            'penerbit' => 'LKIS',
            'tahun_terbit' => 2020,
            'stok_total' => 6,
            'stok_tersedia' => 6,
        ]);

        $buku6 = Buku::create([
            'id_kategori' => $katTI->id,
            'id_rak' => $rak5->id,
            'isbn' => '978-623-01-0812-7',
            'judul_buku' => 'Belajar Coding Dasar Python untuk Pemula',
            'pengarang' => 'Jubilee Enterprise',
            'penerbit' => 'Elex Media Komputindo',
            'tahun_terbit' => 2023,
            'stok_total' => 7,
            'stok_tersedia' => 7,
        ]);

        $buku7 = Buku::create([
            'id_kategori' => $katNovel->id,
            'id_rak' => $rak4->id,
            'isbn' => '978-979-1227-02-2',
            'judul_buku' => 'Laskar Pelangi',
            'pengarang' => 'Andrea Hirata',
            'penerbit' => 'Bentang Pustaka',
            'tahun_terbit' => 2019,
            'stok_total' => 10,
            'stok_tersedia' => 10,
        ]);

        $buku8 = Buku::create([
            'id_kategori' => $katNovel->id,
            'id_rak' => $rak4->id,
            'isbn' => '978-602-03-0308-6',
            'judul_buku' => 'Bumi (Serial Dunia Paralel #1)',
            'pengarang' => 'Tere Liye',
            'penerbit' => 'Gramedia Pustaka Utama',
            'tahun_terbit' => 2021,
            'stok_total' => 8,
            'stok_tersedia' => 8,
        ]);

        $buku9 = Buku::create([
            'id_kategori' => $katUmum->id,
            'id_rak' => $rak5->id,
            'isbn' => '978-602-06-3392-3',
            'judul_buku' => 'Ensiklopedia Sains dan Teknologi Dunia',
            'pengarang' => 'Dorling Kindersley Team',
            'penerbit' => 'Bhuana Ilmu Populer',
            'tahun_terbit' => 2022,
            'stok_total' => 4,
            'stok_tersedia' => 4,
        ]);

        // 9. Data Kunjungan (Absensi Perpustakaan)
        Kunjungan::create([
            'id_siswa' => $siswa1->id,
            'tanggal_kunjungan' => Carbon::today()->toDateString(),
            'jam_masuk' => '07:45:00',
            'keperluan' => 'Membaca Buku IPA & Referensi Tugas',
        ]);

        Kunjungan::create([
            'id_siswa' => $siswa2->id,
            'tanggal_kunjungan' => Carbon::today()->toDateString(),
            'jam_masuk' => '09:15:00',
            'keperluan' => 'Meminjam Buku Bahasa Inggris',
        ]);

        Kunjungan::create([
            'id_siswa' => $siswa3->id,
            'tanggal_kunjungan' => Carbon::yesterday()->toDateString(),
            'jam_masuk' => '10:00:00',
            'keperluan' => 'Mengerjakan Tugas Kelompok',
        ]);

        Kunjungan::create([
            'id_siswa' => $siswa5->id,
            'tanggal_kunjungan' => Carbon::yesterday()->toDateString(),
            'jam_masuk' => '13:30:00',
            'keperluan' => 'Mengembalikan Buku Novel',
        ]);

        // 10. Data Peminjaman Aktif & Selesai
        // Peminjaman 1 (Ahmad Rizky - Masih Dipinjam)
        $pinjam1 = Peminjaman::create([
            'id_siswa' => $siswa1->id,
            'id_user' => $petugas->id,
            'tgl_pinjam' => Carbon::now()->subDays(2)->toDateString(),
            'tgl_jatuh_tempo' => Carbon::now()->addDays(5)->toDateString(),
            'status' => 'Dipinjam',
        ]);
        DetailPeminjaman::create([
            'id_peminjaman' => $pinjam1->id,
            'id_buku' => $buku1->id,
        ]);

        // Peminjaman 2 (Dewi Sartika - Masih Dipinjam)
        $pinjam2 = Peminjaman::create([
            'id_siswa' => $siswa2->id,
            'id_user' => $petugas->id,
            'tgl_pinjam' => Carbon::now()->subDays(1)->toDateString(),
            'tgl_jatuh_tempo' => Carbon::now()->addDays(6)->toDateString(),
            'status' => 'Dipinjam',
        ]);
        DetailPeminjaman::create([
            'id_peminjaman' => $pinjam2->id,
            'id_buku' => $buku4->id,
        ]);

        // Peminjaman 3 (Budi Wicaksono - Sudah Kembali Tepat Waktu)
        $pinjam3 = Peminjaman::create([
            'id_siswa' => $siswa3->id,
            'id_user' => $petugas->id,
            'tgl_pinjam' => Carbon::now()->subDays(10)->toDateString(),
            'tgl_jatuh_tempo' => Carbon::now()->subDays(3)->toDateString(),
            'status' => 'Selesai',
        ]);
        DetailPeminjaman::create([
            'id_peminjaman' => $pinjam3->id,
            'id_buku' => $buku7->id,
        ]);
        Pengembalian::create([
            'id_peminjaman' => $pinjam3->id,
            'id_user' => $petugas->id,
            'tgl_dikembalikan' => Carbon::now()->subDays(3)->toDateString(),
            'keterlambatan_hari' => 0,
            'denda_terutang' => 0,
            'status_denda' => 'Tidak Ada Denda',
        ]);

        // Peminjaman 4 (Muhammad Fajar - Terlambat 3 hari, Denda Rp 3.000 Lunas)
        $pinjam4 = Peminjaman::create([
            'id_siswa' => $siswa5->id,
            'id_user' => $petugas->id,
            'tgl_pinjam' => Carbon::now()->subDays(12)->toDateString(),
            'tgl_jatuh_tempo' => Carbon::now()->subDays(5)->toDateString(),
            'status' => 'Selesai',
        ]);
        DetailPeminjaman::create([
            'id_peminjaman' => $pinjam4->id,
            'id_buku' => $buku8->id,
        ]);
        Pengembalian::create([
            'id_peminjaman' => $pinjam4->id,
            'id_user' => $petugas->id,
            'tgl_dikembalikan' => Carbon::now()->subDays(2)->toDateString(),
            'keterlambatan_hari' => 3,
            'denda_terutang' => 3000,
            'status_denda' => 'Lunas',
        ]);
    }
}
