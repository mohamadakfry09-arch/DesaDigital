<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_pegawai',
        'status',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_pegawai' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    // Role helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    public function isWarga(): bool
    {
        return $this->role === 'warga';
    }

    // Relationships
    public function warga()
    {
        return $this->hasOne(Warga::class);
    }

    public function pengajuanDiproses()
    {
        return $this->hasMany(Pengajuan::class, 'petugas_id');
    }

    public function berita()
    {
        return $this->hasMany(Berita::class);
    }

    public function pengumuman()
    {
        return $this->hasMany(Pengumuman::class);
    }
}
