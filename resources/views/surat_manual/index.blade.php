<x-app-layout>
    <x-slot name="header">
        Surat Manual
    </x-slot>

    <div class="bg-white border border-gray-200 rounded-2xl p-4 md:p-6 mb-6 shadow-md">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <div>
                <h1 class="text-xl md:text-2xl font-extrabold flex items-center gap-2 text-gray-900 tracking-tight">
                    <span class="text-xl md:text-2xl">📝</span> Manajemen Surat Manual
                </h1>
                <p class="text-gray-500 text-xs md:text-sm mt-1">
                    Kelola dan buat surat secara manual untuk keperluan desa yang mendadak atau tanpa pengajuan online.
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route($role . '.surat-manual.create') }}" class="w-full md:w-auto justify-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all flex items-center gap-1.5 shadow-sm">
                    ➕ Buat Surat Manual
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 mb-6 shadow-sm flex items-center gap-3">
            <span class="text-xl">✅</span>
            <p class="font-bold text-sm">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50/80 text-gray-600 font-semibold border-b border-gray-100 uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-4 px-5">Tgl Dibuat</th>
                        <th class="py-4 px-5">Nama / NIK</th>
                        <th class="py-4 px-5">Jenis Surat</th>
                        <th class="py-4 px-5">Dibuat Oleh</th>
                        <th class="py-4 px-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-gray-700">
                    @forelse($surat_manuals as $surat)
                        <tr class="hover:bg-gray-50/70 transition-colors">
                            <td class="py-4 px-5">
                                <span class="font-medium text-gray-800">{{ $surat->created_at->format('d M Y') }}</span><br>
                                <span class="text-xs text-gray-400">{{ $surat->created_at->format('H:i') }} WIB</span>
                            </td>
                            <td class="py-4 px-5">
                                <span class="font-bold text-gray-900">{{ $surat->nama }}</span><br>
                                <span class="text-xs text-gray-500 font-mono">{{ $surat->nik }}</span>
                            </td>
                            <td class="py-4 px-5">
                                <span class="font-semibold text-gray-800">{{ $surat->jenis_surat }}</span>
                            </td>
                            <td class="py-4 px-5">
                                <span class="text-gray-600">{{ $surat->pembuat->name ?? '-' }}</span>
                            </td>
                            <td class="py-4 px-5 text-center">
                                @if($surat->file_surat)
                                    <a href="{{ asset('storage/' . $surat->file_surat) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 hover:bg-green-100 px-3 py-1.5 rounded-lg text-xs font-bold transition-all border border-green-200">
                                        📄 Unduh PDF
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-gray-400">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-gray-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <p class="font-semibold">Belum ada surat manual</p>
                                    <p class="text-xs mt-1">Klik "Buat Surat Manual" untuk menambahkan data.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($surat_manuals->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $surat_manuals->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
