<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratManual extends Model
{
    protected $fillable = [
        'nama',
        'nik',
        'jenis_surat',
        'keperluan',
        'alamat',
        'file_surat',
        'dibuat_oleh'
    ];

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
