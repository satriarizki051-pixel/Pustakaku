<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;

    protected $table = 'pengembalian';

    protected $fillable = [
        'id_peminjaman',
        'id_user',
        'tgl_dikembalikan',
        'keterlambatan_hari',
        'denda_terutang',
        'status_denda',
    ];

    protected $casts = [
        'tgl_dikembalikan' => 'date',
        'denda_terutang' => 'decimal:2',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
