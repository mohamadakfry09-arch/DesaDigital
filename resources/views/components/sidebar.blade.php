<!-- Mobile Sidebar Overlay -->
<div x-show="sidebarOpen" class="fixed inset-0 z-20 transition-opacity bg-black bg-opacity-50 md:hidden" @click="sidebarOpen = false" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

<!-- Sidebar -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto transition duration-300 transform bg-gray-900 md:translate-x-0 md:static md:inset-0 flex flex-col">
    <div class="flex items-center justify-center h-16 bg-gray-900 border-b border-gray-800">
        <span class="text-xl font-bold text-white tracking-widest uppercase">Desa Digital</span>
    </div>

    <nav class="flex-1 px-4 mt-6 space-y-1 pb-6">
        @php 
            $user = auth()->user();
            $role = $user ? $user->role : null; 
            $isPegawai = $user && $user->is_pegawai;
        @endphp

        @php
            function sidebarLink($route, $label, $icon, $active = false) {
                $activeClass = $active ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white';
                return '<a href="'.route($route).'" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 '.$activeClass.'">'.$icon.'<span>'.$label.'</span></a>';
            }
        @endphp

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span>Dashboard</span>
        </a>

        @if($role === 'admin')
            <!-- Admin Section Label -->
            <div class="pt-5 pb-1">
                <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-widest">Manajemen</p>
            </div>

            <!-- Data Pegawai -->
            @php $pendingCount = \App\Models\User::where('is_pegawai', true)->where('status', 'pending')->count(); @endphp
            <a href="{{ route('admin.pegawai.index') }}" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.pegawai.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span>Data Pegawai</span>
                @if($pendingCount > 0)
                    <span class="ml-auto bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-0.5 rounded-full leading-none">{{ $pendingCount }}</span>
                @endif
            </a>

            <!-- Data Warga -->
            <a href="{{ route('admin.warga.index') }}" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.warga.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>Data Warga</span>
            </a>

            <!-- Layanan Desa -->
            <a href="{{ route('admin.layanan.index') }}" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.layanan.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Layanan Desa</span>
            </a>

            <!-- Berita Desa -->
            <a href="{{ route('admin.berita.index') }}" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.berita.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                <span>Berita Desa</span>
            </a>

            <!-- Pengajuan Surat -->
            <a href="{{ route('admin.pengajuan.index') }}" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.pengajuan.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Pengajuan Surat</span>
            </a>

            <!-- Surat Manual -->
            <a href="{{ route('admin.surat-manual.index') }}" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.surat-manual.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                <span>Buat Surat Manual</span>
            </a>

            <!-- Pengaturan Desa -->
            <a href="{{ route('admin.pengaturan-desa.index') }}" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.pengaturan-desa.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>Pengaturan Kop Surat</span>
            </a>

            <div class="pt-5 pb-1">
                <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-widest">Laporan</p>
            </div>
            <a href="{{ route('admin.laporan.index') }}" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.laporan.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                <span>Statistik &amp; Laporan</span>
            </a>

        @elseif($role === 'petugas')
            <div class="pt-5 pb-1">
                <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-widest">Pelayanan</p>
            </div>
            <a href="{{ route('petugas.pengajuan.index') }}" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('petugas.pengajuan.index') && !request()->has('status') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                <span>Daftar Pengajuan</span>
            </a>
            <a href="{{ route('petugas.pengajuan.index', ['status' => 'disetujui']) }}" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 {{ request('status') === 'disetujui' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Pengajuan Selesai</span>
            </a>
            
            <a href="{{ route('petugas.surat-manual.index') }}" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('petugas.surat-manual.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                <span>Buat Surat Manual</span>
            </a>

        @elseif($role === 'warga')
            <div class="pt-5 pb-1">
                <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-widest">Layanan</p>
            </div>
            <a href="{{ route('warga.pengajuan.create') }}" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('warga.pengajuan.create') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Ajukan Layanan</span>
            </a>
            <a href="{{ route('warga.pengajuan.index') }}" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('warga.pengajuan.index') || request()->routeIs('warga.pengajuan.show') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Riwayat Pengajuan</span>
            </a>
        @endif
    </nav>
</aside>
