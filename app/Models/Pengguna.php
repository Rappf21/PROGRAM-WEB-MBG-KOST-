<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'username',
        'email',
        'telepon',
        'gender',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // ── Helper role ───────────────────────────────────────
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPemilik(): bool
    {
        return $this->role === 'pemilik';
    }

    public function isPengguna(): bool
    {
        return $this->role === 'pengguna';
    }

    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'admin'    => '👑 Admin',
            'pemilik'  => '🏠 Pemilik Kost',
            default    => '👤 Pengguna',
        };
    }
}
