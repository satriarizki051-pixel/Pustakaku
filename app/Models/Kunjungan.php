<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungan';

    protected $fillable = [
        'id_siswa',
        'nama_pengunjung',
        'kelas_atau_instansi',
        'tanggal_kunjungan',
        'jam_masuk',
        'keperluan',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function getDisplayNamaAttribute(): string
    {
        if ($this->nama_pengunjung) {
            return $this->nama_pengunjung;
        }

        return $this->siswa?->nama_siswa ?? 'Pengunjung';
    }

    public function getDisplayAsalAttribute(): string
    {
        if ($this->kelas_atau_instansi) {
            return $this->kelas_atau_instansi;
        }

        return $this->siswa?->kelas?->nama_kelas ?? '-';
    }
}
