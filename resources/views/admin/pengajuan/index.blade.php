<x-app-layout>
    <x-slot name="header">
        Manajemen Pengajuan Surat
    </x-slot>

    @php 
        $user = auth()->user();
        $role = $user->role ?? 'admin'; 
    @endphp

    {{-- ============================== --}}
    {{-- HEADER BANNER                  --}}
    {{-- ============================== --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-4 md:p-6 mb-6 shadow-md">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <div>
                <h1 class="text-xl md:text-2xl font-extrabold flex items-center gap-2 text-gray-900 tracking-tight">
                    <span class="text-xl md:text-2xl">📄</span> Manajemen Pengajuan Surat
                </h1>
                <p class="text-gray-500 text-xs md:text-sm mt-1">
                    Kelola dan proses pengajuan layanan dari warga secara cepat, efisien, dan transparan.
                </p>
            </div>
            <div class="flex gap-2 flex-wrap sm:flex-nowrap">
                <button onclick="window.location.reload()" class="flex-1 sm:flex-none justify-center bg-gray-100 hover:bg-gray-200 border border-gray-200 text-gray-700 px-4 py-2 rounded-xl text-sm font-semibold transition-all flex items-center gap-1.5">
                    🔄 Refresh
                </button>
                <a href="{{ route('admin.laporan.export-csv') }}" class="flex-1 sm:flex-none justify-center bg-yellow-400 hover:bg-yellow-300 text-gray-900 px-4 py-2 rounded-xl text-sm font-semibold transition-all flex items-center gap-1.5 shadow-sm">
                    📤 Export CSV
                </a>
            </div>
        </div>
    </div>

    {{-- ============================== --}}
    {{-- STATISTIK CARD                 --}}
    {{-- ============================== --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 mb-6">
        <div class="bg-white rounded-2xl shadow-md p-3 md:p-5 flex items-center gap-3 md:gap-4 border border-gray-100 hover:shadow-lg transition-shadow">
            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-slate-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total</p>
                <p class="text-2xl md:text-3xl font-extrabold text-gray-800 leading-none">{{ number_format($stats['total']) }}</p>
            </div>
        </div>

        <div class="bg-amber-50 rounded-2xl shadow-md p-3 md:p-5 flex items-center gap-3 md:gap-4 border border-amber-100 hover:shadow-lg transition-shadow">
            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-amber-600 uppercase tracking-widest">Antre</p>
                <p class="text-2xl md:text-3xl font-extrabold text-amber-800 leading-none">{{ number_format($stats['menunggu']) }}</p>
            </div>
        </div>

        <div class="bg-blue-50 rounded-2xl shadow-md p-3 md:p-5 flex items-center gap-3 md:gap-4 border border-blue-100 hover:shadow-lg transition-shadow">
            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-blue-600 uppercase tracking-widest">Proses</p>
                <p class="text-2xl md:text-3xl font-extrabold text-blue-800 leading-none">{{ number_format($stats['diproses']) }}</p>
            </div>
        </div>

        <div class="bg-emerald-50 rounded-2xl shadow-md p-3 md:p-5 flex items-center gap-3 md:gap-4 border border-emerald-100 hover:shadow-lg transition-shadow">
            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest">Selesai</p>
                <p class="text-2xl md:text-3xl font-extrabold text-emerald-800 leading-none">{{ number_format($stats['selesai'] ?? 0) }}</p>
            </div>
        </div>
    </div>

    {{-- ============================== --}}
    {{-- FLASH MESSAGES                 --}}
    {{-- ============================== --}}
    @if(session('success'))
        <div class="mb-5 p-4 bg-green-50 text-green-700 border border-green-200 font-semibold rounded-xl flex items-center gap-2 shadow-sm">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-5 p-4 bg-red-50 text-red-700 border border-red-200 font-semibold rounded-xl flex items-center gap-2 shadow-sm">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mb-5 p-4 bg-red-50 text-red-700 border border-red-200 font-semibold rounded-xl flex items-center gap-2 shadow-sm">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ $errors->first() }}
        </div>
    @endif

    {{-- ============================== --}}
    {{-- SEARCH + FILTER                --}}
    {{-- ============================== --}}
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-4 mb-5">
        <form method="GET" action="{{ route($role . '.pengajuan.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama warga atau NIK..."
                    class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all bg-gray-50">
            </div>
            <select name="status" onchange="this.form.submit()"
                class="border border-gray-200 py-2.5 px-3 rounded-xl text-sm text-gray-700 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 min-w-[160px]">
                <option value="">Semua Status</option>
                @foreach(['menunggu'=>'Menunggu','diverifikasi'=>'Diverifikasi','diproses'=>'Diproses','selesai'=>'Selesai','diserahkan'=>'Diserahkan','diterima'=>'Diterima','ditolak'=>'Ditolak'] as $val=>$lbl)
                    <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $lbl }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all flex items-center gap-1.5 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                Cari
            </button>
            @if(request()->anyFilled(['search', 'status']))
                <a href="{{ route($role . '.pengajuan.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all flex items-center gap-1.5">
                    ✕ Reset
                </a>
            @endif
        </form>
    </div>

    {{-- ============================== --}}
    {{-- TABEL PENGAJUAN                --}}
    {{-- ============================== --}}
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-widest text-[10px]">Warga</th>
                        <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-widest text-[10px]">Layanan</th>
                        <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-widest text-[10px]">Tanggal</th>
                        <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-widest text-[10px] text-center">Status</th>
                        <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-widest text-[10px] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($pengajuans as $p)
                        @php
                            $badgeClass = match($p->status) {
                                'selesai'    => 'bg-green-100 text-green-700 ring-1 ring-green-200',
                                'diserahkan' => 'bg-sky-100 text-sky-700 ring-1 ring-sky-200',
                                'diterima'   => 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200',
                                'ditolak'    => 'bg-red-100 text-red-700 ring-1 ring-red-200',
                                'diproses'   => 'bg-indigo-100 text-indigo-700 ring-1 ring-indigo-200',
                                'diverifikasi' => 'bg-blue-100 text-blue-700 ring-1 ring-blue-200',
                                default      => 'bg-amber-100 text-amber-700 ring-1 ring-amber-200',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition-colors group">
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-900">{{ $p->warga->nama ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $p->warga->nik ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-800">{{ $p->layanan->nama_layanan ?? 'N/A' }}</p>
                                <p class="text-[11px] text-gray-400 font-mono mt-0.5">{{ $p->nomor_pengajuan }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="font-medium text-gray-700">{{ $p->created_at->format('d M Y') }}</p>
                                <p class="text-xs text-gray-400">{{ $p->created_at->format('H:i') }} WIB</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 text-[11px] font-bold rounded-full {{ $badgeClass }}">
                                    {{ $p->status_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-1.5 flex-wrap">
                                    <a href="{{ route($role . '.pengajuan.show', $p->id) }}"
                                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        Detail
                                    </a>

                                    @if($p->status === 'menunggu')
                                        <form action="{{ route($role . '.pengajuan.update-status', $p->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="diverifikasi">
                                            <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all">✔ Verifikasi</button>
                                        </form>
                                    @endif

                                    @if(in_array($p->status, ['menunggu', 'diverifikasi']))
                                        <form action="{{ route($role . '.pengajuan.update-status', $p->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="diproses">
                                            <button class="bg-indigo-300 hover:bg-indigo-400 text-gray-900 px-3 py-1.5 rounded-lg text-xs font-bold transition-all">⚙ Proses</button>
                                        </form>
                                    @endif

                                    @if($p->status === 'diproses' && $role === 'admin')
                                        <form action="{{ route($role . '.pengajuan.update-status', $p->id) }}" method="POST" onsubmit="return confirm('ACC & generate surat PDF otomatis?');">
                                            @csrf
                                            <input type="hidden" name="status" value="selesai">
                                            <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all shadow-sm">🧾 ACC</button>
                                        </form>
                                    @endif

                                    @if($p->status === 'selesai' && $role === 'admin')
                                        <form action="{{ route($role . '.pengajuan.update-status', $p->id) }}" method="POST" onsubmit="return confirm('Tandai surat sudah diserahkan ke warga?');">
                                            @csrf
                                            <input type="hidden" name="status" value="diserahkan">
                                            <button class="bg-sky-300 hover:bg-sky-400 text-gray-900 px-3 py-1.5 rounded-lg text-xs font-bold transition-all">📤 Serahkan</button>
                                        </form>
                                    @endif

                                    @if(in_array($p->status, ['menunggu', 'diverifikasi', 'diproses']))
                                        <button onclick="tolakPengajuan({{ $p->id }})"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all">✕ Tolak</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <p class="text-gray-500 font-bold">Tidak ada data pengajuan</p>
                                    <p class="text-gray-400 text-xs mt-1">Coba sesuaikan filter status atau pencarian Anda.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pengajuans->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                {{ $pengajuans->links() }}
            </div>
        @endif
    </div>

    {{-- Hidden Form for Reject --}}
    <form id="formTolak" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="status" value="ditolak">
        <input type="hidden" name="catatan" id="catatanTolak">
    </form>

    <script>
        function tolakPengajuan(id) {
            let alasan = prompt("Masukkan alasan penolakan (wajib, min. 5 karakter):");
            if (!alasan) return;
            if (alasan.trim().length < 5) {
                alert("Gagal: Alasan penolakan harus minimal 5 karakter.");
                return;
            }
            let form = document.getElementById('formTolak');
            form.action = `/{{ $role }}/pengajuan/${id}/update-status`;
            document.getElementById('catatanTolak').value = alasan;
            form.submit();
        }
    </script>
</x-app-layout>
