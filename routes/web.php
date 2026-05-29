<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Warga\DashboardController as WargaDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'warga' => redirect()->route('warga.dashboard'),
            default => redirect('/dashboard'),
        };
    }

    try {
        $stats = [
            'penduduk' => \App\Models\ProfilDesa::first()->jumlah_penduduk ?? 5400,
            'kk' => \App\Models\ProfilDesa::first()->jumlah_kk ?? 1200,
            'umkm' => \App\Models\PotensiDesa::where('kategori', 'umkm')->count(),
            'pengajuan' => \App\Models\Pengajuan::count(),
        ];

        $berita = \App\Models\Berita::where('status', 'published')->latest()->take(3)->get();
        $pengumuman = \App\Models\Pengumuman::where('is_active', true)->latest()->take(3)->get();
        $potensi = \App\Models\PotensiDesa::where('is_active', true)->latest()->take(4)->get();
        $profil = \App\Models\ProfilDesa::first();
    } catch (\Exception $e) {
        $stats = [
            'penduduk' => 5400,
            'kk' => 1200,
            'umkm' => 0,
            'pengajuan' => 0,
        ];
        $berita = collect([]);
        $pengumuman = collect([]);
        $potensi = collect([]);
        $profil = null;
    }

    return view('dashboard-desa', compact('stats', 'berita', 'pengumuman', 'potensi', 'profil'));
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'petugas' => redirect()->route('petugas.dashboard'),
        'warga' => redirect()->route('warga.dashboard'),
        default => redirect('/'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

use App\Http\Controllers\Auth\PegawaiAuthController;

Route::middleware('guest')->group(function () {
    Route::get('/pegawai/login', [PegawaiAuthController::class, 'showLogin'])->name('pegawai.login');
    Route::post('/pegawai/login', [PegawaiAuthController::class, 'login']);
    
    Route::get('/pegawai/register', [PegawaiAuthController::class, 'showRegister'])->name('pegawai.register');
    Route::post('/pegawai/register', [PegawaiAuthController::class, 'register']);
});
Route::post('/pegawai/logout', [PegawaiAuthController::class, 'logout'])->name('pegawai.logout')->middleware('auth');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Pegawai Management
    Route::get('/pegawai', [\App\Http\Controllers\Admin\PegawaiController::class, 'index'])->name('pegawai.index');
    Route::get('/pegawai/create', [\App\Http\Controllers\Admin\PegawaiController::class, 'create'])->name('pegawai.create');
    Route::post('/pegawai', [\App\Http\Controllers\Admin\PegawaiController::class, 'store'])->name('pegawai.store');
    Route::patch('/pegawai/{id}/approve', [\App\Http\Controllers\Admin\PegawaiController::class, 'approve'])->name('pegawai.approve');
    Route::patch('/pegawai/{id}/reject', [\App\Http\Controllers\Admin\PegawaiController::class, 'reject'])->name('pegawai.reject');
    Route::delete('/pegawai/{id}', [\App\Http\Controllers\Admin\PegawaiController::class, 'destroy'])->name('pegawai.destroy');
    
    // Warga Management
    Route::get('/warga', [\App\Http\Controllers\Admin\WargaController::class, 'index'])->name('warga.index');
    Route::delete('/warga/{warga}', [\App\Http\Controllers\Admin\WargaController::class, 'destroy'])->name('warga.destroy');
    
    // Berita Management
    Route::get('/berita', [\App\Http\Controllers\Admin\BeritaController::class, 'index'])->name('berita.index');
    Route::get('/berita/create', [\App\Http\Controllers\Admin\BeritaController::class, 'create'])->name('berita.create');
    Route::post('/berita', [\App\Http\Controllers\Admin\BeritaController::class, 'store'])->name('berita.store');
    Route::get('/berita/{beritum}/edit', [\App\Http\Controllers\Admin\BeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/berita/{beritum}', [\App\Http\Controllers\Admin\BeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{beritum}', [\App\Http\Controllers\Admin\BeritaController::class, 'destroy'])->name('berita.destroy');

    // Layanan Management
    Route::get('/layanan', [\App\Http\Controllers\Admin\LayananController::class, 'index'])->name('layanan.index');
    Route::get('/layanan/create', [\App\Http\Controllers\Admin\LayananController::class, 'create'])->name('layanan.create');
    Route::post('/layanan', [\App\Http\Controllers\Admin\LayananController::class, 'store'])->name('layanan.store');
    Route::get('/layanan/{layanan}/edit', [\App\Http\Controllers\Admin\LayananController::class, 'edit'])->name('layanan.edit');
    Route::put('/layanan/{layanan}', [\App\Http\Controllers\Admin\LayananController::class, 'update'])->name('layanan.update');
    Route::delete('/layanan/{layanan}', [\App\Http\Controllers\Admin\LayananController::class, 'destroy'])->name('layanan.destroy');
    Route::patch('/layanan/{layanan}/toggle', [\App\Http\Controllers\Admin\LayananController::class, 'toggleStatus'])->name('layanan.toggle');

    // Pengajuan Management
    Route::get('/pengajuan', [\App\Http\Controllers\Admin\PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{id}', [\App\Http\Controllers\Admin\PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::post('/pengajuan/{id}/update-status', [\App\Http\Controllers\Admin\PengajuanController::class, 'updateStatus'])->name('pengajuan.update-status');

    // Laporan & Statistik
    Route::get('/laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-csv', [\App\Http\Controllers\Admin\LaporanController::class, 'exportCsv'])->name('laporan.export-csv');

    // Surat Manual
    Route::get('/surat-manual', [\App\Http\Controllers\SuratManualController::class, 'index'])->name('surat-manual.index');
    Route::get('/surat-manual/create', [\App\Http\Controllers\SuratManualController::class, 'create'])->name('surat-manual.create');
    Route::post('/surat-manual', [\App\Http\Controllers\SuratManualController::class, 'store'])->name('surat-manual.store');

    // Pengaturan Desa
    Route::get('/pengaturan-desa', [\App\Http\Controllers\Admin\PengaturanDesaController::class, 'index'])->name('pengaturan-desa.index');
    Route::post('/pengaturan-desa', [\App\Http\Controllers\Admin\PengaturanDesaController::class, 'update'])->name('pengaturan-desa.update');
});

// Petugas Routes
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');
    
    // Pengajuan Management
    Route::get('/pengajuan', [\App\Http\Controllers\Admin\PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{id}', [\App\Http\Controllers\Admin\PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::post('/pengajuan/{id}/update-status', [\App\Http\Controllers\Admin\PengajuanController::class, 'updateStatus'])->name('pengajuan.update-status');

    // Surat Manual
    Route::get('/surat-manual', [\App\Http\Controllers\SuratManualController::class, 'index'])->name('surat-manual.index');
    Route::get('/surat-manual/create', [\App\Http\Controllers\SuratManualController::class, 'create'])->name('surat-manual.create');
    Route::post('/surat-manual', [\App\Http\Controllers\SuratManualController::class, 'store'])->name('surat-manual.store');
});

// Warga Routes
Route::middleware(['auth', 'role:warga'])->prefix('warga')->name('warga.')->group(function () {
    Route::get('/dashboard', [WargaDashboardController::class, 'index'])->name('dashboard');
    
    // Pengajuan
    Route::get('/pengajuan', [\App\Http\Controllers\Warga\PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/create', [\App\Http\Controllers\Warga\PengajuanController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [\App\Http\Controllers\Warga\PengajuanController::class, 'store'])->name('pengajuan.store');
    Route::get('/pengajuan/{id}', [\App\Http\Controllers\Warga\PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::post('/pengajuan/{id}/confirm-terima', [\App\Http\Controllers\Warga\PengajuanController::class, 'confirmTerima'])->name('pengajuan.confirm-terima');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Public API routes (no auth required - for AJAX auto-refresh on warga dashboard)
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/berita', [\App\Http\Controllers\Admin\BeritaController::class, 'api'])->name('berita');
    Route::get('/layanan', [\App\Http\Controllers\Admin\LayananController::class, 'api'])->name('layanan');
});

// Notification Routes
Route::middleware(['auth'])->group(function () {
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
});

// Protected API routes
Route::middleware(['auth'])->prefix('api')->group(function () {
    Route::get('/pengajuan-saya', [\App\Http\Controllers\Warga\PengajuanController::class, 'myPengajuan']);

    Route::post('/ai/chat', [\App\Http\Controllers\AIController::class, 'chat'])->name('ai.chat');
    Route::post('/ai/generate-keterangan', [\App\Http\Controllers\AIController::class, 'generateKeterangan'])->name('ai.generate-keterangan');
});
