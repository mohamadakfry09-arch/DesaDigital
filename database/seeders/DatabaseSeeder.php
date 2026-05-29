<?php

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\ProfilDesa;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        User::factory()->create([
            'name' => 'Administrator Desa',
            'email' => 'admin@desadigital.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Create Petugas
        User::factory()->create([
            'name' => 'Petugas Pelayanan',
            'email' => 'petugas@desadigital.com',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
        ]);

        // 3. Create Profil Desa
        ProfilDesa::create([
            'nama_desa' => 'Desa Sukamaju',
            'kecamatan' => 'Kecamatan Makmur',
            'kabupaten' => 'Kabupaten Sejahtera',
            'provinsi' => 'Jawa Barat',
            'kode_pos' => '40123',
            'telepon' => '022-1234567',
            'email' => 'kontak@sukamaju.desa.id',
            'website' => 'sukamaju.desa.id',
            'visi' => 'Mewujudkan Desa Sukamaju yang Mandiri, Sejahtera, dan Berbudaya melalui Tata Kelola yang Baik dan Inovasi Digital.',
            'misi' => '1. Meningkatkan kualitas pelayanan publik berbasis digital. 2. Mendorong pertumbuhan ekonomi desa melalui UMKM. 3. Memelihara nilai-nilai budaya dan gotong royong.',
            'sejarah' => 'Desa Sukamaju didirikan pada tahun 1950, berawal dari pemekaran wilayah...',
            'kepala_desa' => 'Bpk. Budi Santoso',
            'luas_wilayah' => 1500,
            'jumlah_penduduk' => 5400,
            'jumlah_kk' => 1200,
        ]);

        // 4. Create Layanan Dasar
        $layanan = [
            [
                'nama_layanan' => 'Surat Keterangan Domisili',
                'kode_layanan' => 'SKD',
                'deskripsi' => 'Surat keterangan yang menerangkan bahwa seseorang benar berdomisili di Desa Sukamaju.',
                'persyaratan' => json_encode(['Fotokopi KTP', 'Fotokopi KK', 'Surat Pengantar RT/RW']),
                'estimasi_hari' => 1,
                'icon' => 'home',
            ],
            [
                'nama_layanan' => 'Surat Keterangan Usaha (SKU)',
                'kode_layanan' => 'SKU',
                'deskripsi' => 'Surat keterangan yang menerangkan bahwa warga memiliki sebuah usaha yang berdomisili di desa.',
                'persyaratan' => json_encode(['Fotokopi KTP', 'Fotokopi KK', 'Foto Tempat Usaha', 'Surat Pengantar RT/RW']),
                'estimasi_hari' => 2,
                'icon' => 'briefcase',
            ],
            [
                'nama_layanan' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'kode_layanan' => 'SKTM',
                'deskripsi' => 'Surat keterangan yang digunakan untuk berbagai keperluan seperti keringanan biaya sekolah atau rumah sakit.',
                'persyaratan' => json_encode(['Fotokopi KTP', 'Fotokopi KK', 'Surat Pengantar RT/RW', 'Foto Kondisi Rumah']),
                'estimasi_hari' => 3,
                'icon' => 'document-text',
            ],
            [
                'nama_layanan' => 'Surat Pengantar Nikah',
                'kode_layanan' => 'SPN',
                'deskripsi' => 'Surat pengantar untuk keperluan administrasi pernikahan (N1, N2, N3, N4).',
                'persyaratan' => json_encode(['Fotokopi KTP', 'Fotokopi KK', 'Fotokopi Akta Kelahiran', 'Pas Foto 3x4 (4 lembar)', 'Surat Pengantar RT/RW']),
                'estimasi_hari' => 3,
                'icon' => 'heart',
            ],
        ];

        foreach ($layanan as $l) {
            Layanan::create($l);
        }
    }
}
