<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class WargaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'warga')->where('is_pegawai', false)->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $wargas = $query->paginate(15)->withQueryString();

        return view('admin.warga.index', compact('wargas'));
    }

    public function destroy(User $warga)
    {
        if ($warga->role !== 'warga') {
            return back()->with('error', 'Hanya data warga yang dapat dihapus melalui fitur ini.');
        }

        $warga->delete();

        return back()->with('success', 'Data akun warga berhasil dihapus.');
    }
}
