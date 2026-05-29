<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumuman';

    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'kategori',
        'prioritas',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function penulis()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getPrioritasColorAttribute(): string
    {
        return match ($this->prioritas) {
            'tinggi' => 'red',
            'sedang' => 'yellow',
            'rendah' => 'green',
            default => 'gray',
        };
    }
}
