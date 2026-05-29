<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PegawaiAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.pegawai-login');
    }

    public function showRegister()
    {
        return view('auth.register-pegawai');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'kode_pegawai' => ['required', 'string'],
        ]);

        if ($request->kode_pegawai !== env('KODE_PEGAWAI', 'DESA2026')) {
            return back()->with('error', 'Kode Rahasia Pegawai tidak valid. Pendaftaran ditolak.')->withInput();
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'petugas',
            'is_pegawai' => true,
            'status' => 'pending',
        ]);

        return redirect()->route('pegawai.login')->with('status', 'Pendaftaran berhasil! Akun Anda sedang menunggu persetujuan Admin.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if (!$user->is_pegawai) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun ini bukan akun pegawai.',
                ]);
            }

            if ($user->status !== 'aktif') {
                Auth::logout();
                $message = $user->status === 'ditolak' 
                    ? 'Pendaftaran akun Anda telah ditolak oleh Admin.' 
                    : 'Akun Anda masih menunggu persetujuan Admin.';
                return back()->withErrors(['email' => $message]);
            }

            $request->session()->regenerate();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'petugas') {
                return redirect()->route('petugas.dashboard');
            }
            
            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'Kredensial yang diberikan tidak cocok dengan data kami.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('pegawai.login');
    }
}
