<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class PetugasMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('pegawai')->check() || Auth::guard('pegawai')->user()->role !== 'petugas') {
            abort(403, 'Akses ditolak. Hanya Petugas yang dapat mengakses halaman ini.');
        }

        return $next($request);
    }
}
