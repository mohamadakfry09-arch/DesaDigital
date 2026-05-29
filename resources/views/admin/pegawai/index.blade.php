<x-app-layout>
    <x-slot name="header">
        Manajemen Pegawai Desa
    </x-slot>

    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <p class="text-gray-600 text-sm">Kelola akun Admin dan Petugas yang memiliki akses ke sistem desa.</p>
        <a href="{{ route('admin.pegawai.create') }}" class="w-full sm:w-auto justify-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors flex items-center shadow-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Pegawai
        </a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="overflow-x-auto border-t border-gray-100">
            <table class="w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Nama Pegawai</th>
                        <th class="px-6 py-4 font-semibold">Email</th>
                        <th class="px-6 py-4 font-semibold">Peran (Role)</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pegawais as $p)
                        <tr class="hover:bg-gray-50 transition-colors {{ $p->status === 'pending' ? 'bg-yellow-50/50' : '' }}">
                            <td class="px-6 py-4 font-medium text-gray-900 flex items-center">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold mr-3">
                                    {{ substr($p->name, 0, 1) }}
                                </div>
                                {{ $p->name }}
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $p->email }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $p->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ ucfirst($p->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($p->status === 'pending')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700 flex items-center w-max">
                                        <span class="w-2 h-2 rounded-full bg-yellow-500 mr-2 animate-pulse"></span> Menunggu Validasi
                                    </span>
                                @elseif($p->status === 'aktif')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Ditolak</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 flex justify-end">
                                @if($p->status === 'pending')
                                    <form action="{{ route('admin.pegawai.approve', $p->id) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-xs bg-green-500 hover:bg-green-600 text-white py-1 px-3 rounded shadow-sm transition">Setujui</button>
                                    </form>
                                    <form action="{{ route('admin.pegawai.reject', $p->id) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-xs bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded shadow-sm transition">Tolak</button>
                                    </form>
                                @endif
                                
                                @if($p->id !== auth()->id())
                                    <form action="{{ route('admin.pegawai.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus akun pegawai ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-red-600 transition" title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                Belum ada data pegawai terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
