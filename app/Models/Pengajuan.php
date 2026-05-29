<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pengajuan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan';

    protected $fillable = [
        'nomor_pengajuan',
        'warga_id',
        'layanan_id',
        'petugas_id',
        'status',
        'keterangan',
        'catatan_petugas',
        'data_pengajuan',
        'file_ktp',
        'file_kk',
        'file_pendukung',
        'file_surat',
        'tanggal_pengajuan',
        'tanggal_selesai',
        'tanggal_diserahkan',
        'tanggal_diterima',
        'processed_by',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'data_pengajuan' => 'array',
            'tanggal_pengajuan' => 'datetime',
            'tanggal_selesai' => 'datetime',
            'tanggal_diserahkan' => 'datetime',
            'tanggal_diterima' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->nomor_pengajuan)) {
                $model->nomor_pengajuan = 'PGJ-' . date('Ymd') . '-' . strtoupper(Str::random(6));
            }
            if (empty($model->tanggal_pengajuan)) {
                $model->tanggal_pengajuan = now();
            }
        });
    }

    public function warga()
    {
        return $this->belongsTo(Warga::class);
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'Menunggu',
            'diverifikasi' => 'Diverifikasi',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai (Surat Siap)',
            'diserahkan' => 'Diserahkan',
            'diterima' => 'Diterima ✅',
            'ditolak' => 'Ditolak',
            default => 'Unknown',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'yellow',
            'diverifikasi' => 'blue',
            'diproses' => 'indigo',
            'selesai' => 'green',
            'diserahkan' => 'sky',
            'diterima' => 'emerald',
            'ditolak' => 'red',
            default => 'gray',
        };
    }
}
