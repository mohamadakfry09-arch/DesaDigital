<?php

namespace App\Http\Controllers;

use App\Models\SuratManual;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class SuratManualController extends Controller
{
    /**
     * Display a listing of the manual letters.
     */
    public function index()
    {
        $role = auth()->user()->role;
        $surat_manuals = SuratManual::with('pembuat')->latest()->paginate(10);
        return view('surat_manual.index', compact('surat_manuals', 'role'));
    }

    /**
     * Show the form for creating a new manual letter.
     */
    public function create()
    {
        $role = auth()->user()->role;
        return view('surat_manual.create', compact('role'));
    }

    /**
     * Store a newly created manual letter in storage and generate PDF.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|size:16',
            'jenis_surat' => 'required|string|max:255',
            'keperluan' => 'required|string',
            'alamat' => 'required|string',
        ]);

        $surat = new SuratManual();
        $surat->nama = $request->nama;
        $surat->nik = $request->nik;
        $surat->jenis_surat = $request->jenis_surat;
        $surat->keperluan = $request->keperluan;
        $surat->alamat = $request->alamat;
        $surat->dibuat_oleh = Auth::id();
        $surat->save();

        // Generate PDF
        $pdf = Pdf::loadView('pdf.surat_manual', compact('surat'));
        
        // Define file path
        $fileName = 'surat_manual_' . $surat->id . '_' . time() . '.pdf';
        $filePath = 'surat_manual/' . $fileName;
        
        // Save to public storage
        Storage::disk('public')->put($filePath, $pdf->output());

        // Update record with file path
        $surat->file_surat = $filePath;
        $surat->save();

        $role = auth()->user()->role;
        
        return redirect()->route($role . '.surat-manual.index')
            ->with('success', 'Surat manual berhasil dibuat dan disimpan.');
    }
}
