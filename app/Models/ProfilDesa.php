<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilDesa extends Model
{
    use HasFactory;

    protected $table = 'profil_desa';

    protected $fillable = [
        'nama_desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'telepon',
        'email',
        'website',
        'visi',
        'misi',
        'sejarah',
        'kepala_desa',
        'logo',
        'foto_balai',
        'luas_wilayah',
        'jumlah_penduduk',
        'jumlah_kk',
    ];
}
