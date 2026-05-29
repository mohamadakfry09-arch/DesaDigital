<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Pengajuan;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $wargaId = $user->warga->id ?? null;

        $stats = [
            'total_pengajuan'    => $wargaId ? Pengajuan::where('warga_id', $wargaId)->count() : 0,
            'pengajuan_disetujui'=> $wargaId ? Pengajuan::where('warga_id', $wargaId)
                                        ->whereIn('status', ['selesai', 'diserahkan', 'diterima'])->count() : 0,
            'pengajuan_diproses' => $wargaId ? Pengajuan::where('warga_id', $wargaId)
                                        ->whereIn('status', ['menunggu', 'diverifikasi', 'diproses'])->count() : 0,
        ];

        $pengajuan_terbaru = $wargaId ? Pengajuan::with('layanan')
            ->where('warga_id', $wargaId)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get() : collect();

        // Pengajuan that need warga confirmation (diserahkan)
        $pengajuan_diserahkan = $wargaId ? Pengajuan::with('layanan')
            ->where('warga_id', $wargaId)
            ->where('status', 'diserahkan')
            ->get() : collect();

        $pengumuman = Pengumuman::where('is_active', true)
            ->where(function($query) {
                $query->whereNull('tanggal_mulai')
                      ->orWhere('tanggal_mulai', '<=', now());
            })
            ->where(function($query) {
                $query->whereNull('tanggal_selesai')
                      ->orWhere('tanggal_selesai', '>=', now());
            })
            ->orderBy('prioritas', 'asc')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        $layanan_tersedia = Layanan::where('is_active', true)->get();
        $berita = \App\Models\Berita::where('status', 'published')->latest()->take(3)->get();
        $rekomendasi = \App\Http\Controllers\AIController::getRecommendations($wargaId);

        return view('warga.dashboard', compact(
            'stats', 'pengajuan_terbaru', 'pengajuan_diserahkan',
            'pengumuman', 'layanan_tersedia', 'berita', 'rekomendasi'
        ));
    }
}
