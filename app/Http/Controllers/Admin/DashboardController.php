<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Layanan;
use App\Models\Pengajuan;
use App\Models\Pengumuman;
use App\Models\ProfilDesa;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_warga' => Warga::count(),
            'total_pengajuan' => Pengajuan::count(),
            'pengajuan_menunggu' => Pengajuan::where('status', 'menunggu')->count(),
            'pengajuan_diproses' => Pengajuan::where('status', 'diproses')->count(),
            'pengajuan_disetujui' => Pengajuan::where('status', 'disetujui')->count(),
            'pengajuan_ditolak' => Pengajuan::where('status', 'ditolak')->count(),
            'total_berita' => Berita::count(),
            'total_pengumuman' => Pengumuman::count(),
            'total_petugas' => User::where('is_pegawai', true)->where('status', 'aktif')->count(),
            'pegawai_pending' => User::where('is_pegawai', true)->where('status', 'pending')->count(),
            'layanan_aktif' => Layanan::where('is_active', true)->count(),
        ];

        // Monthly chart data (last 6 months)
        $chartLabels = [];
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $chartLabels[] = $month->translatedFormat('M Y');
            $chartData[] = Pengajuan::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        $pengajuan_terbaru = Pengajuan::with(['warga', 'layanan'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $berita_terbaru = Berita::with('penulis')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $layanan_populer = Layanan::withCount('pengajuan')
            ->orderBy('pengajuan_count', 'desc')
            ->take(5)
            ->get();

        $profil = ProfilDesa::first();

        return view('admin.dashboard', compact(
            'stats',
            'pengajuan_terbaru',
            'berita_terbaru',
            'layanan_populer',
            'profil',
            'chartLabels',
            'chartData'
        ));
    }
}
