<x-app-layout>
    <x-slot name="header">Dashboard Admin</x-slot>

    {{-- ======================== --}}
    {{-- ALERT PEGAWAI PENDING   --}}
    {{-- ======================== --}}
    @if($stats['pegawai_pending'] > 0)
        <div class="mb-6 flex items-center gap-3 bg-amber-50 border border-amber-200 rounded-2xl p-4 shadow-sm animate-pulse">
            <div class="shrink-0 w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-bold text-amber-800 text-sm">{{ $stats['pegawai_pending'] }} pendaftaran petugas menunggu validasi</p>
                <p class="text-xs text-amber-600 mt-0.5">Segera tinjau agar layanan tidak terganggu.</p>
            </div>
            <a href="{{ route('admin.pegawai.index') }}" class="shrink-0 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold px-4 py-2 rounded-xl transition-all shadow-sm active:scale-95">
                Tinjau →
            </a>
        </div>
    @endif

    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 p-4 rounded-2xl flex items-center gap-2 text-sm shadow-sm">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- ======================== --}}
    {{-- HEADER MODERN           --}}
    {{-- ======================== --}}
    <div class="mb-8">
        <h1 class="text-3xl font-black text-gray-800 tracking-tight flex items-center gap-2">
            🏡 Dashboard Admin Desa
        </h1>
        <p class="text-gray-500 font-medium mt-1">Ringkasan statistik & aktivitas layanan desa secara real-time</p>
    </div>

    {{-- ======================== --}}
    {{-- CARD STATISTIK (UPGRADE) --}}
    {{-- ======================== --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3 md:gap-5 mb-8">

        {{-- Total --}}
        <div class="bg-white rounded-2xl p-4 md:p-5 shadow-sm border border-gray-100 hover:shadow-lg transition-all group">
            <div class="flex items-center justify-between">
                <span class="text-gray-500 text-[10px] md:text-xs font-bold uppercase tracking-wider">Total</span>
                <div class="bg-blue-100 p-2 rounded-xl text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors hidden sm:block">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
            </div>
            <h2 class="text-2xl md:text-3xl font-black text-gray-800 mt-2 md:mt-3">{{ number_format($stats['total_pengajuan']) }}</h2>
        </div>

        {{-- Menunggu --}}
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 md:p-5 hover:shadow-lg transition-all group">
            <div class="flex justify-between items-center text-amber-700">
                <span class="text-[10px] md:text-xs font-bold uppercase tracking-wider">Menunggu</span>
                <span class="text-lg md:text-xl">⏳</span>
            </div>
            <h2 class="text-2xl md:text-3xl font-black text-amber-800 mt-2 md:mt-3">{{ number_format($stats['pengajuan_menunggu']) }}</h2>
        </div>

        {{-- Diproses --}}
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 md:p-5 hover:shadow-lg transition-all group">
            <div class="flex justify-between items-center text-blue-700">
                <span class="text-[10px] md:text-xs font-bold uppercase tracking-wider">Diproses</span>
                <span class="text-lg md:text-xl">🔄</span>
            </div>
            <h2 class="text-2xl md:text-3xl font-black text-blue-800 mt-2 md:mt-3">{{ number_format($stats['pengajuan_diproses']) }}</h2>
        </div>

        {{-- Selesai --}}
        <div class="bg-green-50 border border-green-200 rounded-2xl p-4 md:p-5 hover:shadow-lg transition-all group">
            <div class="flex justify-between items-center text-green-700">
                <span class="text-[10px] md:text-xs font-bold uppercase tracking-wider">Selesai</span>
                <span class="text-lg md:text-xl">✅</span>
            </div>
            <h2 class="text-2xl md:text-3xl font-black text-green-800 mt-2 md:mt-3">{{ number_format($stats['pengajuan_disetujui']) }}</h2>
        </div>

        {{-- Ditolak --}}
        <div class="bg-red-50 border border-red-200 rounded-2xl p-4 md:p-5 hover:shadow-lg transition-all group">
            <div class="flex justify-between items-center text-red-700">
                <span class="text-[10px] md:text-xs font-bold uppercase tracking-wider">Ditolak</span>
                <span class="text-lg md:text-xl">❌</span>
            </div>
            <h2 class="text-2xl md:text-3xl font-black text-red-800 mt-2 md:mt-3">{{ number_format($stats['pengajuan_ditolak']) }}</h2>
        </div>

        {{-- Layanan --}}
        <div class="bg-purple-50 border border-purple-200 rounded-2xl p-4 md:p-5 hover:shadow-lg transition-all group">
            <div class="flex justify-between items-center text-purple-700">
                <span class="text-[10px] md:text-xs font-bold uppercase tracking-wider">Layanan</span>
                <span class="text-lg md:text-xl">🏛️</span>
            </div>
            <h2 class="text-2xl md:text-3xl font-black text-purple-800 mt-2 md:mt-3">{{ number_format($stats['layanan_aktif']) }}</h2>
        </div>

    </div>

    {{-- ======================== --}}
    {{-- GRAPHS & SMART SECTION  --}}
    {{-- ======================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        {{-- Chart Pengajuan --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-black text-gray-800 tracking-tight">📈 Grafik Pengajuan</h2>
                    <p class="text-[11px] text-gray-400">Aktivitas 6 bulan terakhir</p>
                </div>
                <a href="{{ route('admin.laporan.index') }}" class="text-[11px] text-blue-600 font-bold hover:underline">Detail Laporan →</a>
            </div>
            <canvas id="pengajuanChart" height="150"></canvas>
        </div>

        {{-- Smart Summary Section --}}
        <div class="flex flex-col gap-6">
            {{-- Ringkasan Desa --}}
            <div class="bg-gradient-to-r from-emerald-500 via-teal-500 to-cyan-500 text-white rounded-2xl p-7 shadow-lg relative overflow-hidden group">
                <div class="relative z-10 flex items-start gap-4">
                    <div class="bg-white/20 p-4 rounded-2xl text-2xl shadow-inner group-hover:scale-110 transition-transform">
                        📢
                    </div>
                    <div>
                        <h2 class="text-xl font-black tracking-tight">Ringkasan Desa</h2>
                        <p class="text-sm mt-1 text-white/90 leading-relaxed max-w-[90%]">
                            Sistem layanan Desa Digital berjalan dengan optimal. Pantau setiap permohonan warga secara real-time dan tingkatkan efisiensi birokrasi desa.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Manajemen Pengajuan Card --}}
            <div class="bg-white rounded-2xl shadow-md p-7 hover:shadow-xl transition-all border border-gray-100 group">
                <div class="flex items-start gap-5">
                    <div class="bg-blue-100 text-blue-600 p-4 rounded-2xl text-2xl group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        📄
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-gray-800 tracking-tight">
                            Manajemen Pengajuan Surat
                        </h2>
                        <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                            Kelola dan proses pengajuan layanan dari warga desa secara cepat, efisien, dan transparan.
                        </p>
                        <a href="{{ route('admin.pengajuan.index') }}"
                           class="inline-flex items-center mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-sm hover:shadow-md active:scale-95 transition-all">
                            Kelola Pengajuan <span class="ml-2">→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ======================== --}}
    {{-- AKTIVITAS TERBARU       --}}
    {{-- ======================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Aktivitas Terbaru --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center">
                <h2 class="text-lg font-black text-gray-800 tracking-tight flex items-center gap-2">
                    📋 Aktivitas Terbaru
                </h2>
                <a href="{{ route('admin.pengajuan.index') }}" class="text-[11px] text-blue-600 font-bold hover:underline">Lihat Semua →</a>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-sm text-left whitespace-nowrap">
                    <thead class="bg-gray-50 text-gray-400 uppercase text-[10px] font-black tracking-widest">
                        <tr>
                            <th class="px-6 py-4">Warga</th>
                            <th class="px-6 py-4">Layanan</th>
                            <th class="px-6 py-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($pengajuan_terbaru as $item)
                            <tr class="hover:bg-gray-50 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs uppercase">
                                            {{ substr($item->warga->nama ?? '?', 0, 1) }}
                                        </div>
                                        <div class="font-bold text-gray-700">{{ $item->warga->nama ?? 'Warga N/A' }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-500 font-medium">{{ $item->layanan->nama_layanan ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2.5 py-1 text-[10px] font-black rounded-full uppercase tracking-tighter
                                        {{ $item->status === 'disetujui' ? 'bg-green-100 text-green-700' : 
                                           ($item->status === 'ditolak' ? 'bg-red-100 text-red-700' : 
                                           ($item->status === 'diproses' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700')) }}">
                                        {{ $item->status_label }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-gray-400 italic">Belum ada aktivitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Layanan Terpopuler (Simplified) --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-black text-gray-800 mb-6 flex items-center gap-2">
                🏆 Layanan Populer
            </h2>
            <div class="space-y-6">
                @forelse($layanan_populer as $i => $lp)
                    @php
                        $max = $layanan_populer->first()->pengajuan_count ?: 1;
                        $pct = round(($lp->pengajuan_count / $max) * 100);
                    @endphp
                    <div class="relative">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-gray-700 truncate max-w-[150px]">{{ $lp->nama_layanan }}</span>
                            <span class="text-[10px] font-black text-gray-400">{{ $lp->pengajuan_count }}</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-1000 {{ $i === 0 ? 'bg-gradient-to-r from-blue-500 to-indigo-500' : 'bg-gray-300' }}" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 text-center py-6 italic">Data tidak tersedia.</p>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Chart.js Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Chart Pengajuan
        new Chart(document.getElementById('pengajuanChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Pengajuan',
                    data: {!! json_encode($chartData) !!},
                    backgroundColor: '#3B82F6',
                    borderRadius: 6,
                    maxBarThickness: 30,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.03)' }, ticks: { stepSize: 1, font: { size: 10 } } },
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } }
                }
            }
        });
    </script>
</x-app-layout>
