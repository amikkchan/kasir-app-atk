<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'nickname', // Tambahkan ini
        'email',
        'password',
        'role',
        'photo',    // Tambahkan ini biar bisa simpan path foto
    ];

    // Helper buat ngecek admin (tadi di controller lo manggil ini)
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}