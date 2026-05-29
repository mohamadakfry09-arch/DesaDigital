<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->input('filter', 'bulan'); // hari, bulan, tahun
        $bulan  = $request->input('bulan', now()->format('Y-m'));
        $tahun  = $request->input('tahun', now()->year);

        // === QUERY BASE ===
        $query = Pengajuan::query();
        if ($filter === 'hari') {
            $tanggal = $request->input('tanggal', now()->toDateString());
            $query->whereDate('created_at', $tanggal);
        } elseif ($filter === 'bulan') {
            [$y, $m] = explode('-', $bulan);
            $query->whereYear('created_at', $y)->whereMonth('created_at', $m);
        } else {
            $query->whereYear('created_at', $tahun);
        }

        // === STAT CARDS ===
        $stats = [
            'total'    => (clone $query)->count(),
            'menunggu' => (clone $query)->where('status', 'menunggu')->count(),
            'diproses' => (clone $query)->where('status', 'diproses')->count(),
            'selesai'  => (clone $query)->where('status', 'disetujui')->count(),
            'ditolak'  => (clone $query)->where('status', 'ditolak')->count(),
        ];

        // === CHART LINE: pengajuan per bulan (12 bulan terakhir) ===
        $chartLabels = [];
        $chartData   = [];
        $chartSelesai = [];
        for ($i = 11; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $chartLabels[]  = $m->translatedFormat('M Y');
            $chartData[]    = Pengajuan::whereYear('created_at', $m->year)->whereMonth('created_at', $m->month)->count();
            $chartSelesai[] = Pengajuan::whereYear('created_at', $m->year)->whereMonth('created_at', $m->month)->where('status', 'disetujui')->count();
        }

        // === CHART PIE: distribusi status ===
        $pieData = [
            $stats['menunggu'],
            $stats['diproses'],
            $stats['selesai'],
            $stats['ditolak'],
        ];

        // === LAYANAN POPULER ===
        $layananPopuler = Layanan::withCount(['pengajuan' => function ($q) use ($query) {
            // scope same filter
        }])->withCount('pengajuan')->orderBy('pengajuan_count', 'desc')->take(10)->get();

        // === PENGAJUAN TABLE (filtered) ===
        $pengajuanList = (clone $query)->with(['warga', 'layanan'])
            ->latest()
            ->paginate(15);

        return view('admin.laporan.index', compact(
            'stats', 'filter', 'bulan', 'tahun',
            'chartLabels', 'chartData', 'chartSelesai',
            'pieData', 'layananPopuler', 'pengajuanList'
        ));
    }

    public function exportCsv(Request $request)
    {
        $filter  = $request->input('filter', 'bulan');
        $bulan   = $request->input('bulan', now()->format('Y-m'));
        $tahun   = $request->input('tahun', now()->year);
        $tanggal = $request->input('tanggal', now()->toDateString());

        $query = Pengajuan::with(['warga', 'layanan']);
        if ($filter === 'hari') {
            $query->whereDate('created_at', $tanggal);
        } elseif ($filter === 'bulan') {
            [$y, $m] = explode('-', $bulan);
            $query->whereYear('created_at', $y)->whereMonth('created_at', $m);
        } else {
            $query->whereYear('created_at', $tahun);
        }

        $pengajuans = $query->get();

        $filename = 'laporan-pengajuan-' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($pengajuans) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No', 'Nomor Pengajuan', 'Nama Warga', 'NIK', 'Layanan', 'Status', 'Tanggal']);
            foreach ($pengajuans as $i => $p) {
                fputcsv($handle, [
                    $i + 1,
                    $p->nomor_pengajuan,
                    $p->warga->nama ?? '-',
                    $p->warga->nik ?? '-',
                    $p->layanan->nama_layanan ?? '-',
                    $p->status_label,
                    $p->created_at->format('d/m/Y H:i'),
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
