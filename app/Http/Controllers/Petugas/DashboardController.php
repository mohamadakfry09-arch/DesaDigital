<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Pengajuan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_pengajuan' => Pengajuan::count(),
            'pengajuan_menunggu' => Pengajuan::where('status', 'menunggu')->count(),
            'pengajuan_diproses' => Pengajuan::where('status', 'diproses')->count(),
            'pengajuan_disetujui' => Pengajuan::where('status', 'disetujui')->count(),
            'pengajuan_ditolak' => Pengajuan::where('status', 'ditolak')->count(),
        ];

        $pengajuan_terbaru = Pengajuan::with(['warga', 'layanan'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $layanan_aktif = Layanan::where('is_active', true)->count();

        return view('petugas.dashboard', compact('stats', 'pengajuan_terbaru', 'layanan_aktif'));
    }
}
