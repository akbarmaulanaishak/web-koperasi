<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Matikan updated_at karena di tabel hanya ada created_at
    const UPDATED_AT = null;

    protected $fillable = [
        'nama_lengkap',
        'no_ktp',
        'jenis_kelamin',
        'alamat',
        'no_hp',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function simpanan()
    {
        return $this->hasMany(Simpanan::class, 'user_id');
    }

    public function pinjaman()
    {
        return $this->hasMany(Pinjaman::class, 'user_id');
    }
}