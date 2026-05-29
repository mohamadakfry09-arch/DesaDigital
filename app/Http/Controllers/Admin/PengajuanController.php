<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Notifications\StatusUpdateNotification;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengajuan::with(['warga', 'layanan']);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search Nama/NIK
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('warga', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        // Stats for header
        $stats = [
            'total' => Pengajuan::count(),
            'menunggu' => Pengajuan::where('status', 'menunggu')->count(),
            'diproses' => Pengajuan::whereIn('status', ['diverifikasi', 'diproses'])->count(),
            'selesai' => Pengajuan::whereIn('status', ['selesai', 'diserahkan', 'diterima'])->count(),
        ];

        $pengajuans = $query->latest()->paginate(15);

        return view('admin.pengajuan.index', compact('pengajuans', 'stats'));
    }

    public function show($id)
    {
        $pengajuan = Pengajuan::with(['warga', 'layanan', 'petugas'])->findOrFail($id);
        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();
        
        $allStatuses = 'diverifikasi,diproses,ditolak,selesai,diserahkan';
        
        $rules = [
            'status' => 'required|in:' . $allStatuses,
            'catatan' => 'nullable|string',
        ];

        // Petugas restriction: cannot mark as selesai or diserahkan
        if ($user->role === 'petugas') {
            $rules['status'] = 'required|in:diverifikasi,diproses,ditolak';
        }

        $request->validate($rules);

        $pengajuan = Pengajuan::with(['warga', 'layanan'])->findOrFail($id);
        
        // Status Workflow Validation
        // menunggu → diverifikasi → diproses → selesai → diserahkan → diterima
        $validTransitions = [
            'menunggu'     => ['diverifikasi', 'ditolak'],
            'diverifikasi' => ['diproses', 'ditolak'],
            'diproses'     => ['selesai', 'ditolak'],
            'selesai'      => ['diserahkan'],
            'diserahkan'   => [], // diterima only by warga
            'diterima'     => [],
            'ditolak'      => [],
        ];

        $allowed = $validTransitions[$pengajuan->status] ?? [];
        
        if (!in_array($request->status, $allowed)) {
            return back()->with('error', 'Transisi status dari "' . $pengajuan->status . '" ke "' . $request->status . '" tidak diizinkan.');
        }

        $pengajuan->status = $request->status;

        // Assign fields based on role
        if ($user->role === 'admin') {
            $pengajuan->catatan_admin = $request->catatan;
            $pengajuan->processed_by = $user->id;
        } else {
            $pengajuan->catatan_petugas = $request->catatan;
            $pengajuan->petugas_id = $user->id;
        }

        // Handle specific status actions
        if ($request->status === 'selesai') {
            $pengajuan->tanggal_selesai = now();
            
            // Generate PDF surat
            $pdf = Pdf::loadView('pdf.surat', compact('pengajuan'));
            $fileName = 'surat_' . $pengajuan->nomor_pengajuan . '.pdf';
            $filePath = 'pengajuan/surat/' . $fileName;
            Storage::disk('public')->put($filePath, $pdf->output());
            
            $pengajuan->file_surat = $filePath;
        } elseif ($request->status === 'diserahkan') {
            $pengajuan->tanggal_diserahkan = now();
        } elseif ($request->status === 'ditolak') {
            $request->validate(
                ['catatan' => 'required|string|min:5'],
                ['catatan.required' => 'Alasan penolakan wajib diisi.', 'catatan.min' => 'Alasan penolakan minimal 5 karakter.']
            );
        }

        $pengajuan->save();

        // Notify Warga
        if ($pengajuan->warga && $pengajuan->warga->user) {
            $pengajuan->warga->user->notify(new StatusUpdateNotification($pengajuan));
        }

        return back()->with('success', 'Status pengajuan berhasil diperbarui menjadi "' . ucfirst($request->status) . '".');
    }
}
