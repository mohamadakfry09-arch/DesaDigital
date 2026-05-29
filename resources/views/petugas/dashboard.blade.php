<x-app-layout>
    <x-slot name="header">
        Dashboard Petugas
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Card 1 -->
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-yellow-500">
            <p class="text-sm text-gray-500 font-medium mb-1">Pengajuan Menunggu</p>
            <div class="flex items-center justify-between">
                <h2 class="text-3xl font-bold text-gray-800">{{ number_format($stats['pengajuan_menunggu']) }}</h2>
                <svg class="w-10 h-10 text-yellow-200" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path></svg>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">
            <p class="text-sm text-gray-500 font-medium mb-1">Sedang Diproses</p>
            <div class="flex items-center justify-between">
                <h2 class="text-3xl font-bold text-gray-800">{{ number_format($stats['pengajuan_diproses']) }}</h2>
                <svg class="w-10 h-10 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
            <p class="text-sm text-gray-500 font-medium mb-1">Disetujui / Selesai</p>
            <div class="flex items-center justify-between">
                <h2 class="text-3xl font-bold text-gray-800">{{ number_format($stats['pengajuan_disetujui']) }}</h2>
                <svg class="w-10 h-10 text-green-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Antrean Pengajuan -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="text-lg font-semibold text-gray-800">Antrean Pengajuan</h3>
            <button class="bg-blue-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-600 transition-colors">Lihat Semua</button>
        </div>
        <div class="overflow-x-auto border-t border-gray-100">
            <table class="w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-6 py-3 font-medium">No. Pengajuan</th>
                        <th class="px-6 py-3 font-medium">Pemohon</th>
                        <th class="px-6 py-3 font-medium">Layanan</th>
                        <th class="px-6 py-3 font-medium">Waktu</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengajuan_terbaru as $p)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-blue-600 font-medium">{{ $p->nomor_pengajuan }}</td>
                            <td class="px-6 py-4">
                                <div class="text-gray-800 font-medium">{{ $p->warga->nama ?? 'Warga N/A' }}</div>
                                <div class="text-gray-500 text-xs">{{ $p->warga->nik ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                <div class="flex items-center">
                                    <span class="w-2 h-2 rounded-full mr-2 {{ $p->status === 'menunggu' ? 'bg-yellow-400' : ($p->status === 'disetujui' ? 'bg-green-400' : 'bg-blue-400') }}"></span>
                                    {{ $p->layanan->nama_layanan ?? 'Layanan N/A' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-500">
                                {{ $p->created_at->diffForHumans() }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="#" class="inline-block bg-blue-50 text-blue-600 px-3 py-1 rounded-lg hover:bg-blue-100 transition-colors">Proses</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Semua pengajuan telah selesai diproses.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
