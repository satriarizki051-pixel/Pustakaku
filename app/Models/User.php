<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'pin',
        'role',
    ];

    protected $hidden = [
        'pin',
        'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->pin;
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_user');
    }

    public function pengembalian()
    {
        return $this->hasMany(Pengembalian::class, 'id_user');
    }
}
