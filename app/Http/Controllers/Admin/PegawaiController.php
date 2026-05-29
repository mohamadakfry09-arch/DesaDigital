<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawais = User::where('is_pegawai', true)
                        ->orderByRaw("FIELD(status, 'pending') DESC")
                        ->latest()
                        ->get();
        return view('admin.pegawai.index', compact('pegawais'));
    }

    public function create()
    {
        return view('admin.pegawai.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:admin,petugas'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_pegawai' => true,
            'status' => 'aktif',
        ]);

        return redirect()->route('admin.pegawai.index')->with('success', 'Akun pegawai berhasil ditambahkan!');
    }

    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'aktif']);
        return back()->with('success', 'Akun pegawai berhasil disetujui dan diaktifkan.');
    }

    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'ditolak']);
        return back()->with('success', 'Pendaftaran akun pegawai ditolak.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        $user->delete();
        return back()->with('success', 'Akun pegawai berhasil dihapus.');
    }
}
