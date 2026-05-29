<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::withCount('pengajuan')->latest()->paginate(10);
        return view('admin.layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan'   => ['required', 'string', 'max:255'],
            'kode_layanan'   => ['nullable', 'string', 'max:50', 'unique:layanan'],
            'deskripsi'      => ['required', 'string'],
            'estimasi_hari'  => ['nullable', 'integer', 'min:1'],
            'is_active'      => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Layanan::create($validated);
        Cache::forget('api_layanan_aktif');

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil ditambahkan!');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $validated = $request->validate([
            'nama_layanan'   => ['required', 'string', 'max:255'],
            'kode_layanan'   => ['nullable', 'string', 'max:50', 'unique:layanan,kode_layanan,' . $layanan->id],
            'deskripsi'      => ['required', 'string'],
            'estimasi_hari'  => ['nullable', 'integer', 'min:1'],
            'is_active'      => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $layanan->update($validated);
        Cache::forget('api_layanan_aktif');

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil diperbarui!');
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->delete();
        Cache::forget('api_layanan_aktif');
        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    public function toggleStatus(Layanan $layanan)
    {
        $layanan->update(['is_active' => !$layanan->is_active]);
        Cache::forget('api_layanan_aktif');
        return back()->with('success', 'Status layanan berhasil diubah.');
    }

    // API Endpoint for AJAX auto-refresh
    public function api()
    {
        $layanans = Cache::remember('api_layanan_aktif', 60, function () {
            return Layanan::where('is_active', true)
                ->select('id', 'nama_layanan', 'deskripsi', 'estimasi_hari', 'kode_layanan')
                ->latest()
                ->get();
        });

        return response()->json($layanans);
    }
}
