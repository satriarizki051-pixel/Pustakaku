# Alur Aplikasi — Sistem Informasi Perpustakaan Digital SMP (`Tugas_CBT`)

Dokumentasi ini menjelaskan alur terbaru aplikasi **Sistem Informasi Perpustakaan Digital SMP** berdasarkan implementasi pada `routes/web.php` dan controller terkait (`AuthController`, `SiswaController`, `PetugasDashboardController`, `KunjunganController`, `PeminjamanController`, `PengembalianController`, dan Master Data).

---

## 1. Lampiran Gambar Diagram

- **Use Case Diagram**: [`use-case-diagram.png`](./use-case-diagram.png)
- **User Flow Diagram (End-to-End)**: [`user-flow-diagram.png`](./user-flow-diagram.png)

---

## 2. Use Case Diagram (Mermaid)

```mermaid
flowchart LR
    Pengunjung(["👤 Pengunjung"])
    Siswa(["👤 Siswa"])
    Petugas(["👤 Petugas / Admin"])

    subgraph Sistem["Sistem Informasi Perpustakaan Digital SMP"]
        direction TB
        UC1(["Lihat Landing Page & 6 Buku Terbaru"])
        UC2(["Akses Halaman Login Terpadu"])

        UC3(["Login Siswa (NIS & PIN)"])
        UC4(["Lihat Dashboard & Status Keanggotaan"])
        UC5(["Cek Peminjaman Aktif & Denda"])
        UC6(["Cari & Filter Katalog Buku"])

        UC7(["Login Petugas (Email & PIN)"])
        UC8(["Lihat Dashboard Statistik"])
        UC9(["Kelola Master Data\n(Kelas, Siswa, Kategori, Rak, Buku)"])
        UC10(["Catat Kunjungan / Absensi Siswa"])
        UC11(["Kelola Peminjaman & Export Excel"])
        UC12(["Kelola Pengembalian, Denda & Export Excel"])
        UC13(["Lunasi Denda & Sinkron Status Siswa"])
        UC14(["Logout"])
    end

    Pengunjung --- UC1
    Pengunjung --- UC2

    Siswa --- UC3
    Siswa --- UC4
    Siswa --- UC5
    Siswa --- UC6
    Siswa --- UC14

    Petugas --- UC7
    Petugas --- UC8
    Petugas --- UC9
    Petugas --- UC10
    Petugas --- UC11
    Petugas --- UC12
    Petugas --- UC13
    Petugas --- UC14
```

---

## 3. User Flow Diagram End-to-End (Mermaid)

```mermaid
flowchart TD
    Start([Mulai]) --> Landing["Landing Page (/)\nTampil 6 Buku Terbaru"]
    Landing --> LoginPage["Halaman Login Terpadu (/login)"]
    LoginPage --> PilihRole{"Pilih Role?"}

    %% Alur Siswa
    PilihRole -->|Siswa| LoginSiswa["Input NIS & PIN"]
    LoginSiswa --> CekSiswa{"Valid & Status Aktif?"}
    CekSiswa -->|Tidak| ErrorSiswa["Tampil Pesan Error"] --> LoginPage
    CekSiswa -->|Ya| DashSiswa["Dashboard Siswa (/siswa/dashboard)"]
    DashSiswa --> FiturSiswa["- Cek Status Anggota & Total Kunjungan\n- Cek Peminjaman Aktif & Denda Belum Lunas\n- Cari & Filter Katalog Buku (Judul/ISBN/Rak/Kategori)"]
    FiturSiswa --> LogoutSiswa["Logout (/logout)"] --> End([Selesai])

    %% Alur Petugas
    PilihRole -->|Petugas / Admin| LoginPetugas["Input Email & PIN"]
    LoginPetugas --> CekPetugas{"Valid?"}
    CekPetugas -->|Tidak| ErrorPetugas["Tampil Pesan Error"] --> LoginPage
    CekPetugas -->|Ya| DashPetugas["Dashboard Petugas (/petugas/dashboard)"]

    DashPetugas --> MasterData["Master Data\n(CRUD Kelas, Siswa, Kategori, Rak, Buku)"]
    DashPetugas --> Kunjungan["Catat Kunjungan / Absensi Siswa\n(Tambah & Hapus Kunjungan)"]
    DashPetugas --> Peminjaman["Transaksi Peminjaman"]
    DashPetugas --> Pengembalian["Transaksi Pengembalian & Denda"]

    Peminjaman --> CekDenda{"Total Denda Belum Lunas\n> Rp 10.000?"}
    CekDenda -->|Ya| TolakPinjam["Tolak Peminjaman\n(Status Siswa Nonaktif)"]
    CekDenda -->|Tidak| SimpanPinjam["Simpan Peminjaman &\nKurangi Stok Buku"]
    SimpanPinjam --> ExportPinjam["Export Rekap Peminjaman (.xls)"]

    Pengembalian --> HitungDenda["Hitung Keterlambatan\n(Denda Rp 1.000 / hari)"]
    HitungDenda --> KembalikanStok["Update Status Selesai &\nKembalikan Stok Buku"]
    KembalikanStok --> LunasiDenda["Pelunasan Denda (PATCH /lunasi)\n& Sinkron Status Aktif Siswa"]
    LunasiDenda --> ExportKembali["Export Rekap Pengembalian (.xls)"]

    MasterData --> LogoutPetugas["Logout (/logout)"]
    Kunjungan --> LogoutPetugas
    ExportPinjam --> LogoutPetugas
    ExportKembali --> LogoutPetugas
    LogoutPetugas --> End
```
