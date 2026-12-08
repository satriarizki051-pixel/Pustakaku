<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $fillable = [
        'id_kategori',
        'id_rak',
        'isbn',
        'judul_buku',
        'cover_buku',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'stok_total',
        'stok_tersedia',
    ];

    /**
     * Mengembalikan URL cover buku. Jika tidak ada, kembalikan placeholder default.
     */
    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_buku && file_exists(storage_path('app/public/' . $this->cover_buku))) {
            return asset('storage/' . $this->cover_buku);
        }

        // Placeholder SVG bawaan (tidak butuh file eksternal)
        return 'data:image/svg+xml;base64,' . base64_encode('
            <svg xmlns="http://www.w3.org/2000/svg" width="120" height="160" viewBox="0 0 120 160">
                <rect width="120" height="160" rx="6" fill="#dbeafe"/>
                <rect x="10" y="10" width="100" height="140" rx="4" fill="#eff6ff" stroke="#bfdbfe" stroke-width="1.5"/>
                <text x="60" y="75" font-family="sans-serif" font-size="30" fill="#3b82f6" text-anchor="middle">📖</text>
                <text x="60" y="105" font-family="sans-serif" font-size="9" fill="#64748b" text-anchor="middle">Belum Ada</text>
                <text x="60" y="118" font-family="sans-serif" font-size="9" fill="#64748b" text-anchor="middle">Foto Sampul</text>
            </svg>
        ');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function rak()
    {
        return $this->belongsTo(Rak::class, 'id_rak');
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_buku');
    }
}
