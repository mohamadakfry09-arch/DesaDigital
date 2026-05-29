<x-app-layout>
    <x-slot name="header">Manajemen Layanan</x-slot>

    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             class="mb-5 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
            <button @click="show = false"><svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
    @endif

    <div class="mb-5 flex justify-between items-center">
        <p class="text-sm text-gray-600">Kelola layanan administrasi yang tersedia bagi warga desa.</p>
        <a href="{{ route('admin.layanan.create') }}" class="shrink-0 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2 px-4 rounded-lg transition-colors flex items-center shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Layanan
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">
        @forelse($layanans as $l)
            <div class="bg-white rounded-xl shadow p-5 flex flex-col justify-between transition-all hover:shadow-md border border-transparent {{ $l->is_active ? 'border-green-100' : 'opacity-70 border-gray-100' }}">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center {{ $l->is_active ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-400' }} shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $l->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $l->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <div class="flex-1 mb-4">
                    <h3 class="font-semibold text-gray-800 mb-1">{{ $l->nama_layanan }}</h3>
                    <p class="text-sm text-gray-500 line-clamp-2">{{ $l->deskripsi }}</p>
                    <div class="mt-2 flex items-center gap-3 text-xs text-gray-400">
                        @if($l->estimasi_hari)
                            <span>⏱ {{ $l->estimasi_hari }} hari kerja</span>
                        @endif
                        <span>📋 {{ $l->pengajuan_count }} pengajuan</span>
                    </div>
                </div>
                <div class="flex items-center gap-2 pt-3 border-t border-gray-100">
                    <a href="{{ route('admin.layanan.edit', $l) }}" class="flex-1 text-center text-xs bg-blue-50 text-blue-600 hover:bg-blue-100 py-1.5 rounded-lg transition-colors font-medium">Edit</a>
                    <form action="{{ route('admin.layanan.toggle', $l) }}" method="POST" class="flex-1">
                        @csrf @method('PATCH')
                        <button type="submit" class="w-full text-xs {{ $l->is_active ? 'bg-yellow-50 text-yellow-700 hover:bg-yellow-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }} py-1.5 rounded-lg transition-colors font-medium">
                            {{ $l->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                    <form action="{{ route('admin.layanan.destroy', $l) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs bg-red-50 text-red-600 hover:bg-red-100 p-1.5 rounded-lg transition-colors" title="Hapus">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl shadow p-10 text-center text-gray-500">
                <svg class="w-14 h-14 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="font-medium">Belum ada layanan</p>
                <a href="{{ route('admin.layanan.create') }}" class="inline-block mt-3 text-sm text-blue-600 font-medium hover:underline">Tambah layanan pertama →</a>
            </div>
        @endforelse
    </div>

    @if($layanans->hasPages())
        <div class="bg-white rounded-xl shadow px-5 py-4">
            {{ $layanans->links() }}
        </div>
    @endif
</x-app-layout>
