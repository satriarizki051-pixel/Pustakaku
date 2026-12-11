<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SumbangBuku extends Model
{
    use HasFactory;

    protected $table = 'sumbang_buku';

    protected $fillable = [
        'id_siswa',
        'id_buku',
        'judul_buku',
        'pengarang',
        'jumlah',
        'tanggal_sumbang',
        'catatan',
    ];

    protected $casts = [
        'tanggal_sumbang' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku');
    }
}
