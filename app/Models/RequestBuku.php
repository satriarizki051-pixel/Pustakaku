<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestBuku extends Model
{
    use HasFactory;

    protected $table = 'request_buku';

    protected $fillable = [
        'id_siswa',
        'judul_buku',
        'pengarang',
        'alasan',
        'status',
        'catatan_petugas',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }
}
