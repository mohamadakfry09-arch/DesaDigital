@php
    $user = auth()->user();
    $isPegawai = $user && $user->is_pegawai;
@endphp

<header class="flex items-center justify-between px-4 md:px-6 py-3 md:py-4 bg-white border-b border-gray-200 sticky top-0 z-40">
    <div class="flex items-center">
        <!-- Mobile menu button -->
        <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none md:hidden hover:text-gray-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
    </div>

    <div class="flex items-center space-x-4">
        <!-- Notifications -->
        <div x-data="{ notificationOpen: false }" class="relative">
            <button @click="notificationOpen = !notificationOpen" class="relative text-gray-400 hover:text-gray-500 focus:outline-none transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                @if($user->unreadNotifications->count() > 0)
                    <span class="absolute -top-1 -right-1 block w-4 h-4 rounded-full bg-red-500 ring-2 ring-white text-[10px] text-white font-bold flex items-center justify-center">
                        {{ $user->unreadNotifications->count() }}
                    </span>
                @endif
            </button>

            <!-- Notification Dropdown -->
            <div x-show="notificationOpen" @click.away="notificationOpen = false" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 w-80 mt-2 overflow-hidden bg-white rounded-2xl shadow-xl border border-gray-100 z-50">
                <div class="px-4 py-3 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                    <span class="text-xs font-black text-gray-800 uppercase tracking-widest">Notifikasi</span>
                    @if($user->unreadNotifications->count() > 0)
                        <form action="{{ route('notifications.read-all') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-[10px] text-blue-600 font-bold hover:underline">Tandai Semua Dibaca</button>
                        </form>
                    @endif
                </div>
                <div class="max-h-80 overflow-y-auto">
                    @forelse($user->notifications->take(5) as $notification)
                        <a href="{{ $notification->data['url'] ?? '#' }}" class="block px-4 py-4 hover:bg-gray-50 transition-colors border-b border-gray-50 {{ $notification->read_at ? 'opacity-60' : '' }}">
                            <div class="flex gap-3">
                                <div class="shrink-0 w-8 h-8 rounded-lg flex items-center justify-center {{ $notification->read_at ? 'bg-gray-100 text-gray-400' : 'bg-blue-100 text-blue-600' }}">
                                    @if(str_contains($notification->type, 'PengajuanBaru'))
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-xs text-gray-800 font-bold leading-snug">{{ $notification->data['message'] }}</p>
                                    <p class="text-[10px] text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="px-4 py-8 text-center">
                            <p class="text-sm text-gray-400 italic">Tidak ada notifikasi.</p>
                        </div>
                    @endforelse
                </div>
                <div class="px-4 py-2 bg-gray-50 text-center">
                    <a href="#" class="text-[10px] text-gray-500 font-bold hover:text-blue-600">Lihat Semua Notifikasi</a>
                </div>
            </div>
        </div>

        <!-- Profile Dropdown -->
        <div x-data="{ dropdownOpen: false }" class="relative">
            <button @click="dropdownOpen = !dropdownOpen" class="flex items-center space-x-2 focus:outline-none">
                <img class="w-8 h-8 rounded-full object-cover border border-gray-200" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=EBF4FF&color=3B82F6" alt="{{ $user->name }}">
                <span class="hidden text-sm font-medium text-gray-700 sm:block">{{ $user->name }}</span>
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="dropdownOpen" @click.away="dropdownOpen = false" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 w-48 mt-2 overflow-hidden bg-white rounded-lg shadow-xl border border-gray-100 z-50">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors">
                    Profil Saya
                </a>
                
                <form method="POST" action="{{ $isPegawai ? route('pegawai.logout') : route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-red-600 transition-colors">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
