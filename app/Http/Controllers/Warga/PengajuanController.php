<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Notifications\PengajuanBaruNotification;
use App\Notifications\StatusUpdateNotification;
use Illuminate\Support\Facades\Notification;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $wargaId = $user->warga->id ?? null;

        if (!$wargaId) {
            return redirect()->route('dashboard')->with('error', 'Profil warga tidak ditemukan.');
        }

        $query = Pengajuan::with('layanan')
            ->where('warga_id', $wargaId);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuans = $query->latest()->paginate(10);

        return view('warga.pengajuan.index', compact('pengajuans'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $warga = $user->warga;
        $layanans = Layanan::where('is_active', true)->get();
        $selectedLayananId = $request->query('layanan');

        return view('warga.pengajuan.create', compact('warga', 'layanans', 'selectedLayananId'));
    }

    public function store(\App\Http\Requests\StorePengajuanRequest $request)
    {
        $user = Auth::user();
        $wargaId = $user->warga->id ?? null;

        if (!$wargaId) {
            return back()->with('error', 'Profil warga tidak ditemukan.');
        }

        $data = [
            'warga_id' => $wargaId,
            'layanan_id' => $request->layanan_id,
            'keterangan' => $request->keterangan,
            'status' => 'menunggu',
            'data_pengajuan' => [
                'alamat' => $request->alamat,
            ],
        ];

        if ($request->hasFile('file_ktp')) {
            $data['file_ktp'] = $request->file('file_ktp')->store('pengajuan/ktp', 'public');
        }

        if ($request->hasFile('file_kk')) {
            $data['file_kk'] = $request->file('file_kk')->store('pengajuan/kk', 'public');
        }

        if ($request->hasFile('file_pendukung')) {
            $data['file_pendukung'] = $request->file('file_pendukung')->store('pengajuan/pendukung', 'public');
        }

        $pengajuan = Pengajuan::create($data);

        // Notify Admin & Petugas
        $receivers = User::whereIn('role', ['admin', 'petugas'])->get();
        Notification::send($receivers, new PengajuanBaruNotification($pengajuan));

        return redirect()->route('warga.pengajuan.index')->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function show($id)
    {
        $user = Auth::user();
        $wargaId = $user->warga->id ?? null;

        $pengajuan = Pengajuan::with('layanan', 'petugas')
            ->where('warga_id', $wargaId)
            ->findOrFail($id);

        return view('warga.pengajuan.show', compact('pengajuan'));
    }

    /**
     * Warga confirms receipt of the document (AJAX).
     * Status: diserahkan → diterima
     */
    public function confirmTerima(Request $request, $id)
    {
        $user = Auth::user();
        $wargaId = $user->warga->id ?? null;

        $pengajuan = Pengajuan::where('warga_id', $wargaId)
            ->where('status', 'diserahkan')
            ->findOrFail($id);

        $pengajuan->status = 'diterima';
        $pengajuan->tanggal_diterima = now();
        $pengajuan->save();

        // Notify admin/petugas that warga has confirmed receipt
        $admins = User::whereIn('role', ['admin', 'petugas'])->get();
        Notification::send($admins, new StatusUpdateNotification($pengajuan));

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Terima kasih! Penerimaan surat telah dikonfirmasi.',
                'status' => 'diterima',
                'tanggal_diterima' => now()->format('d M Y, H:i'),
            ]);
        }

        return back()->with('success', 'Penerimaan surat berhasil dikonfirmasi. Terima kasih!');
    }

    public function myPengajuan()
    {
        $user = Auth::user();
        $wargaId = $user->warga->id ?? null;

        if (!$wargaId) return response()->json(['stats' => [], 'data' => []]);

        $query = Pengajuan::where('warga_id', $wargaId);
        
        $stats = [
            'total' => (clone $query)->count(),
            'disetujui' => (clone $query)->whereIn('status', ['selesai', 'diserahkan', 'diterima'])->count(),
            'diproses' => (clone $query)->whereIn('status', ['menunggu', 'diverifikasi', 'diproses'])->count(),
        ];

        $data = $query->with('layanan')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'nomor' => $p->nomor_pengajuan,
                    'layanan' => $p->layanan->nama_layanan,
                    'status' => $p->status,
                    'status_label' => $p->status_label,
                    'tanggal' => $p->created_at->format('d M Y, H:i'),
                    'file_surat' => $p->file_surat ? asset('storage/' . $p->file_surat) : null,
                ];
            });

        return response()->json([
            'stats' => $stats,
            'data' => $data
        ]);
    }
}
