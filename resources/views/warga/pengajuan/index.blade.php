<x-app-layout>
    <x-slot name="header">
        Riwayat Pengajuan
    </x-slot>

    <div class="mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
        <div class="w-full sm:w-auto text-center sm:text-left">
            <h2 class="text-xl md:text-2xl font-black text-gray-900 tracking-tight">Daftar Pengajuan Anda</h2>
            <p class="text-xs md:text-sm text-gray-500 font-medium">Pantau status pengajuan layanan administrasi Anda.</p>
        </div>
        <a href="{{ route('warga.pengajuan.create') }}" class="w-full sm:w-auto justify-center bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all flex items-center shadow-md active:scale-95">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Ajukan Layanan Baru
        </a>
    </div>

    <!-- Filter -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 mb-6">
        <form method="GET" action="{{ route('warga.pengajuan.index') }}" class="flex flex-col sm:flex-row items-center gap-3">
            <div class="w-full sm:w-auto">
                <label for="status" class="block text-[10px] font-black text-gray-400 mb-1 uppercase tracking-widest">Filter Status</label>
                <select name="status" id="status" class="w-full text-sm border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 rounded-xl" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach(['menunggu'=>'Menunggu','diverifikasi'=>'Diverifikasi','diproses'=>'Diproses','selesai'=>'Selesai','diserahkan'=>'Diserahkan','diterima'=>'Diterima','ditolak'=>'Ditolak'] as $val=>$lbl)
                        <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            @if(request('status'))
                <div class="sm:mt-5">
                    <a href="{{ route('warga.pengajuan.index') }}" class="text-xs text-red-500 hover:text-red-700 font-bold px-3 py-2 bg-red-50 rounded-lg transition-colors">✕ Hapus Filter</a>
                </div>
            @endif
        </form>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl flex items-center shadow-sm">
            <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="text-sm font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-black tracking-widest border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">Layanan</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($pengajuans as $p)
                        @php
                            $badge = match($p->status) {
                                'selesai'    => 'bg-green-100 text-green-700',
                                'diserahkan' => 'bg-sky-100 text-sky-700',
                                'diterima'   => 'bg-emerald-100 text-emerald-700',
                                'ditolak'    => 'bg-red-100 text-red-700',
                                'diproses'   => 'bg-indigo-100 text-indigo-700',
                                'diverifikasi' => 'bg-blue-100 text-blue-700',
                                default      => 'bg-amber-100 text-amber-700',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-900 leading-tight">{{ $p->layanan->nama_layanan }}</p>
                                <p class="text-[10px] text-gray-400 font-mono mt-0.5">{{ $p->nomor_pengajuan }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-700">{{ $p->created_at->format('d M Y') }}</p>
                                <p class="text-[10px] text-gray-400">{{ $p->created_at->format('H:i') }} WIB</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 text-[10px] font-black rounded-full uppercase tracking-tighter {{ $badge }}">
                                    {{ $p->status_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('warga.pengajuan.show', $p->id) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-bold text-xs bg-blue-50 px-3 py-1.5 rounded-lg transition-all active:scale-95">
                                    Detail
                                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center text-gray-400 italic">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-gray-100 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <p class="font-bold text-gray-300">Belum ada riwayat pengajuan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pengajuans->hasPages())
            <div class="px-6 py-4 border-t border-gray-50 bg-gray-50/30">
                {{ $pengajuans->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
