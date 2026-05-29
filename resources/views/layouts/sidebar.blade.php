<!-- Mobile sidebar backrop -->
<div x-show="sidebarOpen" class="fixed inset-0 z-40 bg-gray-600 bg-opacity-75 transition-opacity md:hidden" 
     x-transition:enter="transition-opacity ease-linear duration-300" 
     x-transition:enter-start="opacity-0" 
     x-transition:enter-end="opacity-100" 
     x-transition:leave="transition-opacity ease-linear duration-300" 
     x-transition:leave-start="opacity-100" 
     x-transition:leave-end="opacity-0"></div>

<!-- Sidebar -->
<div :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}" 
     class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 transform transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-0">
    <div class="flex items-center justify-center h-16 bg-indigo-600 dark:bg-indigo-900 border-b border-indigo-700 dark:border-indigo-800">
        <span class="text-white font-bold text-xl tracking-wider">DESA DIGITAL</span>
    </div>

    <div class="flex-1 overflow-y-auto px-4 py-4 h-[calc(100vh-4rem)]">
        <nav class="space-y-1">
            @php $role = auth()->user()->role; @endphp

            @if($role === 'admin')
                <x-sidebar-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" icon="layout-dashboard">
                    Dashboard Admin
                </x-sidebar-link>
                <div class="pt-4 pb-2">
                    <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Manajemen</p>
                </div>
                <x-sidebar-link href="#" icon="users">Data Warga</x-sidebar-link>
                <x-sidebar-link href="#" icon="user-cog">Data Petugas</x-sidebar-link>
                <x-sidebar-link href="#" icon="file-text">Layanan Desa</x-sidebar-link>
                <x-sidebar-link href="#" icon="newspaper">Berita & Pengumuman</x-sidebar-link>
                <x-sidebar-link href="#" icon="map">Potensi Desa</x-sidebar-link>
                <div class="pt-4 pb-2">
                    <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Laporan</p>
                </div>
                <x-sidebar-link href="#" icon="bar-chart-2">Statistik Pengajuan</x-sidebar-link>
            
            @elseif($role === 'petugas')
                <x-sidebar-link :href="route('petugas.dashboard')" :active="request()->routeIs('petugas.dashboard')" icon="layout-dashboard">
                    Dashboard Petugas
                </x-sidebar-link>
                <div class="pt-4 pb-2">
                    <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Pelayanan</p>
                </div>
                <x-sidebar-link href="#" icon="inbox">Daftar Pengajuan</x-sidebar-link>
                <x-sidebar-link href="#" icon="check-circle">Pengajuan Selesai</x-sidebar-link>
            
            @elseif($role === 'warga')
                <x-sidebar-link :href="route('warga.dashboard')" :active="request()->routeIs('warga.dashboard')" icon="layout-dashboard">
                    Dashboard Warga
                </x-sidebar-link>
                <div class="pt-4 pb-2">
                    <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Layanan</p>
                </div>
                <x-sidebar-link href="#" icon="file-plus">Ajukan Surat Baru</x-sidebar-link>
                <x-sidebar-link href="#" icon="history">Riwayat Pengajuan</x-sidebar-link>
            @endif
        </nav>
    </div>
</div>
