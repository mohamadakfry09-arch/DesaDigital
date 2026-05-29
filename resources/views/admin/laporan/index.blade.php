<x-app-layout>
    <x-slot name="header">
        Laporan &amp; Statistik Layanan
    </x-slot>

    {{-- ========================== --}}
    {{-- HEADER --}}
    {{-- ========================== --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-800 flex items-center gap-2">
                <span class="p-2 bg-blue-100 rounded-xl text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </span>
                Laporan &amp; Statistik Layanan
            </h1>
            <p class="text-gray-500 text-sm mt-1">Ringkasan aktivitas layanan desa secara real-time</p>
        </div>

        {{-- Export Button --}}
        <a href="{{ route('admin.laporan.export-csv') }}?{{ http_build_query(request()->only('filter','bulan','tahun','tanggal')) }}"
           class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold text-sm px-5 py-2.5 rounded-xl shadow transition-all active:scale-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            Export CSV
        </a>
    </div>

    {{-- ========================== --}}
    {{-- FILTER PANEL --}}
    {{-- ========================== --}}
    <form method="GET" action="{{ route('admin.laporan.index') }}"
          class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6 flex flex-wrap gap-3 items-end"
          x-data="{ filter: '{{ $filter }}' }">
        
        {{-- Filter Type --}}
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Periode</label>
            <select name="filter" x-model="filter" onchange="this.form.submit()"
                    class="text-sm border border-gray-200 rounded-xl px-3 py-2 focus:ring-2 focus:ring-blue-500 bg-gray-50">
                <option value="hari" {{ $filter === 'hari' ? 'selected' : '' }}>Harian</option>
                <option value="bulan" {{ $filter === 'bulan' ? 'selected' : '' }}>Bulanan</option>
                <option value="tahun" {{ $filter === 'tahun' ? 'selected' : '' }}>Tahunan</option>
            </select>
        </div>

        {{-- Harian --}}
        <div x-show="filter === 'hari'">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Tanggal</label>
            <input type="date" name="tanggal" value="{{ request('tanggal', now()->toDateString()) }}"
                   class="text-sm border border-gray-200 rounded-xl px-3 py-2 focus:ring-2 focus:ring-blue-500 bg-gray-50">
        </div>

        {{-- Bulanan --}}
        <div x-show="filter === 'bulan'">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Bulan</label>
            <input type="month" name="bulan" value="{{ $bulan }}"
                   class="text-sm border border-gray-200 rounded-xl px-3 py-2 focus:ring-2 focus:ring-blue-500 bg-gray-50">
        </div>

        {{-- Tahunan --}}
        <div x-show="filter === 'tahun'">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Tahun</label>
            <select name="tahun" class="text-sm border border-gray-200 rounded-xl px-3 py-2 focus:ring-2 focus:ring-blue-500 bg-gray-50">
                @for($y = now()->year; $y >= now()->year - 5; $y--)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>

        <button type="submit"
                class="flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm px-4 py-2.5 rounded-xl transition-all active:scale-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
            Terapkan Filter
        </button>
    </form>

    {{-- ========================== --}}
    {{-- STAT CARDS --}}
    {{-- ========================== --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
        @php
            $cards = [
                ['label' => 'Total',    'value' => $stats['total'],    'color' => 'blue',   'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                ['label' => 'Menunggu', 'value' => $stats['menunggu'], 'color' => 'amber',  'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['label' => 'Diproses', 'value' => $stats['diproses'], 'color' => 'indigo', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                ['label' => 'Selesai',  'value' => $stats['selesai'],  'color' => 'green',  'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['label' => 'Ditolak',  'value' => $stats['ditolak'],  'color' => 'red',    'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
            $colorMap = [
                'blue'   => ['bg' => 'bg-blue-50',   'icon' => 'text-blue-500',   'val' => 'text-blue-700',   'border' => 'border-blue-400'],
                'amber'  => ['bg' => 'bg-amber-50',  'icon' => 'text-amber-500',  'val' => 'text-amber-700',  'border' => 'border-amber-400'],
                'indigo' => ['bg' => 'bg-indigo-50', 'icon' => 'text-indigo-500', 'val' => 'text-indigo-700', 'border' => 'border-indigo-400'],
                'green'  => ['bg' => 'bg-green-50',  'icon' => 'text-green-500',  'val' => 'text-green-700',  'border' => 'border-green-400'],
                'red'    => ['bg' => 'bg-red-50',    'icon' => 'text-red-500',    'val' => 'text-red-700',    'border' => 'border-red-400'],
            ];
        @endphp

        @foreach($cards as $card)
            @php $c = $colorMap[$card['color']]; @endphp
            <div class="bg-white rounded-2xl shadow-sm border-t-4 {{ $c['border'] }} p-5 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <div class="p-2 {{ $c['bg'] }} rounded-xl">
                        <svg class="w-5 h-5 {{ $c['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"></path>
                        </svg>
                    </div>
                    @if($stats['total'] > 0 && $card['label'] !== 'Total')
                        <span class="text-[10px] font-bold text-gray-400">{{ round(($card['value'] / $stats['total']) * 100) }}%</span>
                    @endif
                </div>
                <p class="text-2xl font-black {{ $c['val'] }}">{{ number_format($card['value']) }}</p>
                <p class="text-xs text-gray-500 font-medium mt-0.5">{{ $card['label'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- ========================== --}}
    {{-- GRAFIK --}}
    {{-- ========================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Line Chart --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-gray-800">Grafik Pengajuan Bulanan</h2>
                    <p class="text-xs text-gray-400">12 bulan terakhir</p>
                </div>
                <div class="flex items-center gap-4 text-xs text-gray-500">
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-blue-500 inline-block"></span> Total</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-green-500 inline-block"></span> Selesai</span>
                </div>
            </div>
            <canvas id="lineChart" height="110"></canvas>
        </div>

        {{-- Pie Chart --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="mb-4">
                <h2 class="text-base font-bold text-gray-800">Distribusi Status</h2>
                <p class="text-xs text-gray-400">Periode yang dipilih</p>
            </div>
            <canvas id="pieChart" height="200"></canvas>
            <div class="mt-4 grid grid-cols-2 gap-2">
                @foreach([['Menunggu', 'bg-amber-400', $stats['menunggu']], ['Diproses', 'bg-indigo-500', $stats['diproses']], ['Selesai', 'bg-green-500', $stats['selesai']], ['Ditolak', 'bg-red-400', $stats['ditolak']]] as [$lbl, $clr, $val])
                    <div class="flex items-center gap-1.5 text-xs">
                        <span class="w-2.5 h-2.5 rounded-full {{ $clr }} shrink-0"></span>
                        <span class="text-gray-600">{{ $lbl }}</span>
                        <span class="ml-auto font-bold text-gray-800">{{ $val }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ========================== --}}
    {{-- LAYANAN POPULER + TABEL   --}}
    {{-- ========================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Layanan Terpopuler --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 bg-gray-50">
                <h2 class="text-base font-bold text-gray-800">🏆 Layanan Terpopuler</h2>
                <p class="text-xs text-gray-400">Berdasarkan total pengajuan keseluruhan</p>
            </div>
            <div class="p-5 space-y-4">
                @forelse($layananPopuler as $i => $lp)
                    @php $pct = $layananPopuler->first()->pengajuan_count > 0 ? round(($lp->pengajuan_count / $layananPopuler->first()->pengajuan_count) * 100) : 0; @endphp
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full text-[9px] font-black flex items-center justify-center
                                    {{ $i === 0 ? 'bg-yellow-400 text-white' : ($i === 1 ? 'bg-gray-300 text-gray-700' : ($i === 2 ? 'bg-orange-300 text-white' : 'bg-gray-100 text-gray-500')) }}">
                                    {{ $i + 1 }}
                                </span>
                                <span class="text-xs text-gray-700 font-medium truncate max-w-[150px]">{{ $lp->nama_layanan }}</span>
                            </div>
                            <span class="text-xs font-black text-gray-700">{{ $lp->pengajuan_count }}</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full {{ $i === 0 ? 'bg-yellow-400' : 'bg-blue-400' }}" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 text-center py-6 italic">Belum ada data layanan.</p>
                @endforelse
            </div>
        </div>

        {{-- Tabel Pengajuan --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <div>
                    <h2 class="text-base font-bold text-gray-800">Data Pengajuan</h2>
                    <p class="text-xs text-gray-400">{{ $pengajuanList->total() }} record ditemukan</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left whitespace-nowrap">
                    <thead class="bg-gray-50 text-gray-500 border-b text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Warga / NIK</th>
                            <th class="px-5 py-3 font-semibold">Layanan</th>
                            <th class="px-5 py-3 font-semibold">Tanggal</th>
                            <th class="px-5 py-3 font-semibold text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($pengajuanList as $p)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-5 py-3">
                                    <div class="font-semibold text-gray-800 text-xs">{{ $p->warga->nama ?? '-' }}</div>
                                    <div class="text-gray-400 text-[10px]">{{ $p->warga->nik ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-3 text-gray-600 text-xs">{{ $p->layanan->nama_layanan ?? '-' }}</td>
                                <td class="px-5 py-3 text-gray-400 text-[10px]">{{ $p->created_at->format('d M Y') }}</td>
                                <td class="px-5 py-3 text-center">
                                    <span class="px-2 py-1 text-[10px] font-bold rounded-full
                                        {{ $p->status === 'menunggu' ? 'bg-amber-100 text-amber-700' :
                                           ($p->status === 'diproses' ? 'bg-indigo-100 text-indigo-700' :
                                           ($p->status === 'disetujui' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700')) }}">
                                        {{ $p->status_label }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-gray-400 italic text-sm">Tidak ada data untuk periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($pengajuanList->hasPages())
                <div class="px-5 py-3 border-t border-gray-100 bg-gray-50">
                    {{ $pengajuanList->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Line Chart
        new Chart(document.getElementById('lineChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [
                    {
                        label: 'Total Pengajuan',
                        data: {!! json_encode($chartData) !!},
                        borderColor: '#3B82F6',
                        backgroundColor: 'rgba(59,130,246,0.08)',
                        borderWidth: 2.5,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#3B82F6',
                        pointRadius: 4,
                    },
                    {
                        label: 'Selesai',
                        data: {!! json_encode($chartSelesai) !!},
                        borderColor: '#22C55E',
                        backgroundColor: 'rgba(34,197,94,0.05)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#22C55E',
                        pointRadius: 4,
                        borderDash: [5, 3],
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } }, grid: { color: 'rgba(0,0,0,0.04)' } },
                    x: { ticks: { font: { size: 10 } }, grid: { display: false } }
                }
            }
        });

        // Pie Chart
        new Chart(document.getElementById('pieChart'), {
            type: 'doughnut',
            data: {
                labels: ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'],
                datasets: [{
                    data: {!! json_encode($pieData) !!},
                    backgroundColor: ['#FBBF24', '#6366F1', '#22C55E', '#F87171'],
                    borderWidth: 0,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: { label: (ctx) => ` ${ctx.label}: ${ctx.raw} pengajuan` }
                    }
                }
            }
        });
    </script>
</x-app-layout>
