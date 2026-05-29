<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PengaturanDesa;

class PengaturanDesaController extends Controller
{
    public function index()
    {
        $setting = PengaturanDesa::first() ?? new PengaturanDesa();
        return view('admin.pengaturan-desa.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_pemerintah' => 'nullable|string|max:255',
            'nama_kecamatan'  => 'nullable|string|max:255',
            'nama_desa'       => 'nullable|string|max:255',
            'nama_kantor'     => 'nullable|string|max:255',
            'alamat'          => 'nullable|string',
            'kode_pos'        => 'nullable|string|max:20',
            'telepon'         => 'nullable|string|max:50',
            'email'           => 'nullable|email|max:255',
            'logo'            => 'nullable|image|max:2048',
        ]);

        $setting = PengaturanDesa::first() ?? new PengaturanDesa();

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('pengaturan', 'public');
            $validated['logo'] = $path;
        }

        $setting->fill($validated);
        $setting->save();

        return redirect()->route('admin.pengaturan-desa.index')
            ->with('success', 'Pengaturan desa berhasil disimpan!');
    }
}
