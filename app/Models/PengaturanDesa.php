<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanDesa extends Model
{
    protected $table = 'pengaturan_desa';
    
    protected $fillable = [
        'nama_pemerintah',
        'nama_kecamatan',
        'nama_desa',
        'nama_kantor',
        'alamat',
        'kode_pos',
        'telepon',
        'email',
        'logo',
    ];
}
