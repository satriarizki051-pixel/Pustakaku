<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'id_kelas',
        'nis',
        'nama_siswa',
        'pin',
        'status',
    ];

    protected $hidden = [
        'pin',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'id_siswa');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_siswa');
    }

    public const BATAS_DENDA_NONAKTIF = 8000;

    public const DENDA_PER_HARI = 1000;

    public function totalDendaBelumLunas(): float
    {
        // Gabungkan denda dari buku yang sudah dikembalikan dengan estimasi denda pinjaman yang masih terlambat.
        $dendaPengembalian = (float) Pengembalian::where('status_denda', 'Belum Lunas')
            ->whereHas('peminjaman', function ($q) {
                $q->where('id_siswa', $this->id);
            })
            ->sum('denda_terutang');

        $hariTerlambatAktif = $this->peminjaman()
            ->where('status', 'Dipinjam')
            ->whereDate('tgl_jatuh_tempo', '<', Carbon::today())
            ->get()
            ->sum(function ($p) {
                return (int) Carbon::parse($p->tgl_jatuh_tempo)->diffInDays(Carbon::today());
            });

        return $dendaPengembalian + ($hariTerlambatAktif * self::DENDA_PER_HARI);
    }

    public function punyaDendaBelumLunas(): bool
    {
        // Status siswa berubah hanya jika total tunggakan melewati batas yang ditetapkan.
        return $this->totalDendaBelumLunas() > self::BATAS_DENDA_NONAKTIF;
    }

    public function sinkronkanStatus(): void
    {
        $statusBaru = $this->punyaDendaBelumLunas() ? 'Tidak Aktif' : 'Aktif';

        if ($this->status !== $statusBaru) {
            $this->update(['status' => $statusBaru]);
        }
    }

    public function getStatusOtomatisAttribute(): string
    {
        return $this->punyaDendaBelumLunas() ? 'Tidak Aktif' : 'Aktif';
    }

    public function scopeAktifOtomatis($query)
    {
        // Perhitungan SQL ini menyamakan daftar siswa aktif dengan aturan totalDendaBelumLunas().
        return $query->whereRaw(
            '(
                COALESCE((
                    SELECT SUM(pg.denda_terutang)
                    FROM pengembalian pg
                    INNER JOIN peminjaman pm ON pm.id = pg.id_peminjaman
                    WHERE pm.id_siswa = siswa.id
                      AND pg.status_denda = ?
                ), 0)
                +
                COALESCE((
                    SELECT SUM(DATEDIFF(CURDATE(), DATE(pm2.tgl_jatuh_tempo)) * ?)
                    FROM peminjaman pm2
                    WHERE pm2.id_siswa = siswa.id
                      AND pm2.status = ?
                      AND DATE(pm2.tgl_jatuh_tempo) < CURDATE()
                ), 0)
            ) <= ?',
            ['Belum Lunas', self::DENDA_PER_HARI, 'Dipinjam', self::BATAS_DENDA_NONAKTIF]
        );
    }
}
