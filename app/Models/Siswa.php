<?php

namespace App\Models;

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

    public const BATAS_DENDA_NONAKTIF = 10000;

    public function totalDendaBelumLunas(): float
    {
        return (float) Pengembalian::where('status_denda', 'Belum Lunas')
            ->whereHas('peminjaman', function ($q) {
                $q->where('id_siswa', $this->id);
            })
            ->sum('denda_terutang');
    }

    public function punyaDendaBelumLunas(): bool
    {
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
        return $query->whereRaw(
            '(SELECT COALESCE(SUM(pengembalian.denda_terutang), 0)
              FROM pengembalian
              INNER JOIN peminjaman ON peminjaman.id = pengembalian.id_peminjaman
              WHERE peminjaman.id_siswa = siswa.id
                AND pengembalian.status_denda = ?) <= ?',
            ['Belum Lunas', self::BATAS_DENDA_NONAKTIF]
        );
    }
}
