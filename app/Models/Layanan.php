<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanan';

    protected $fillable = [
        'nama_layanan',
        'kode_layanan',
        'deskripsi',
        'persyaratan',
        'estimasi_hari',
        'is_active',
        'icon',
    ];

    protected function casts(): array
    {
        return [
            'persyaratan' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class);
    }

    public function getJumlahPengajuanAttribute(): int
    {
        return $this->pengajuan()->count();
    }
}
