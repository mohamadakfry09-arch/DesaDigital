<x-app-layout>
    <x-slot name="header">
        Layanan Warga
    </x-slot>



    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Main Content Area -->
        <div class="xl:col-span-2 space-y-6">
            
            <!-- Layanan Tersedia & Berita dgn Auto-Refresh AlpineJS -->
            <div x-data="{
                layanans: {{ Js::from($layanan_tersedia) }},
                beritas: {{ Js::from($berita) }},
                stats: {
                    total: {{ $stats['total_pengajuan'] }},
                    disetujui: {{ $stats['pengajuan_disetujui'] }},
                    diproses: {{ $stats['pengajuan_diproses'] }}
                },
                pengajuans: {{ Js::from($pengajuan_terbaru->map(fn($p) => [
                    'id' => $p->id,
                    'nomor' => $p->nomor_pengajuan,
                    'layanan' => $p->layanan->nama_layanan,
                    'status' => $p->status,
                    'status_label' => $p->status_label,
                    'tanggal' => $p->created_at->format('d M Y, H:i'),
                ])) }},
                toast: { show: false, message: '', type: 'info' },
                init() {
                    setInterval(() => {
                        this.fetchLayanan();
                        this.fetchBerita();
                        this.fetchPengajuan();
                    }, 5000);
                },
                showToast(msg, type = 'info') {
                    this.toast.message = msg;
                    this.toast.type = type;
                    this.toast.show = true;
                    setTimeout(() => { this.toast.show = false; }, 5000);
                },
                async fetchLayanan() {
                    try {
                        let res = await fetch('/api/layanan');
                        let data = await res.json();
                        if (JSON.stringify(this.layanans) !== JSON.stringify(data)) {
                            this.layanans = data;
                        }
                    } catch (e) {}
                },
                async fetchBerita() {
                    try {
                        let res = await fetch('/api/berita');
                        let data = await res.json();
                        this.beritas = data;
                    } catch (e) {}
                },
                async fetchPengajuan() {
                    try {
                        let res = await fetch('/api/pengajuan-saya');
                        let result = await res.json();
                        let newData = result.data;
                        
                        // Update Stats
                        this.stats = result.stats;

                        // Check for status changes to notify user
                        newData.forEach(newP => {
                            let oldP = this.pengajuans.find(p => p.id === newP.id);
                            if (oldP && oldP.status !== newP.status) {
                                let type = 'info';
                                let msg = `Status pengajuan ${newP.nomor} berubah menjadi ${newP.status_label}`;
                                if (newP.status === 'selesai') { msg = `Pengajuan ${newP.nomor} selesai — surat sudah siap!`; type = 'success'; }
                                if (newP.status === 'diserahkan') { msg = `📬 Surat ${newP.nomor} sudah diserahkan. Segera konfirmasi!`; type = 'info'; }
                                if (newP.status === 'diterima') { msg = `✅ Pengajuan ${newP.nomor} selesai. Terima kasih!`; type = 'success'; }
                                if (newP.status === 'ditolak') { msg = `Mohon maaf, pengajuan ${newP.nomor} ditolak.`; type = 'error'; }
                                
                                this.showToast(msg, type);
                            }
                        });

                        this.pengajuans = newData;
                    } catch (e) {}
                }
            }" class="relative">

            <!-- Welcome Banner for New Users (Dynamic) -->
            <template x-if="stats.total === 0">
                <div class="bg-blue-600 rounded-xl shadow-md overflow-hidden mb-6">
                    <div class="px-6 py-8 md:p-10 text-white">
                        <h2 class="text-3xl font-bold mb-4">Selamat Datang di Desa Digital! 👋</h2>
                        <p class="text-blue-100 text-lg max-w-2xl mb-6">Platform layanan administrasi desa online. Ajukan berbagai surat keterangan dengan mudah dari rumah tanpa perlu antre di balai desa.</p>
                        <a href="{{ route('warga.pengajuan.create') }}" class="inline-block bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 transition-colors shadow-sm">
                            Mulai Pengajuan
                        </a>
                    </div>
                </div>
            </template>

            <!-- Alert: Surat Menunggu Konfirmasi Penerimaan -->
            @if($pengajuan_diserahkan->count() > 0)
                @foreach($pengajuan_diserahkan as $pd)
                <div class="mb-4 bg-sky-50 border border-sky-300 rounded-xl p-4 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-sky-100 rounded-full text-xl">📬</div>
                        <div>
                            <p class="text-sm font-bold text-sky-800">Surat siap diambil — {{ $pd->layanan->nama_layanan }}</p>
                            <p class="text-xs text-sky-600">No. {{ $pd->nomor_pengajuan }} · Silakan konfirmasi penerimaan</p>
                        </div>
                    </div>
                    <a href="{{ route('warga.pengajuan.show', $pd->id) }}" class="flex-shrink-0 bg-sky-500 hover:bg-sky-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors">
                        Konfirmasi
                    </a>
                </div>
                @endforeach
            @endif

            <!-- Toast Notification -->
            <div x-show="toast.show" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform translate-y-2"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform translate-y-0"
                 x-transition:leave-end="opacity-0 transform translate-y-2"
                 class="fixed bottom-5 right-5 z-[100] max-w-sm w-full bg-white rounded-2xl shadow-2xl border-l-4 p-4"
                 :class="{
                    'border-blue-500': toast.type === 'info',
                    'border-green-500': toast.type === 'success',
                    'border-red-500': toast.type === 'error'
                 }"
                 x-cloak>
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <template x-if="toast.type === 'success'">
                            <svg class="h-6 w-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </template>
                        <template x-if="toast.type === 'error'">
                            <svg class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </template>
                        <template x-if="toast.type === 'info'">
                            <svg class="h-6 w-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </template>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-bold text-gray-900" x-text="toast.message"></p>
                    </div>
                    <div class="ml-auto pl-3">
                        <button @click="toast.show = false" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Statistik Warga (Dynamic) -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-4 mb-6">
                <div class="bg-white rounded-2xl shadow-sm p-4 flex items-center border border-gray-100 group hover:shadow-md transition-all">
                    <div class="p-2.5 md:p-3 rounded-xl bg-blue-50 text-blue-500 mr-3 md:mr-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] md:text-sm text-gray-400 font-black uppercase tracking-wider">Total</p>
                        <p class="text-xl md:text-2xl font-black text-gray-800" x-text="stats.total"></p>
                    </div>
                </div>
                
                <div class="bg-amber-50 rounded-2xl shadow-sm p-4 flex items-center border border-amber-100 group hover:shadow-md transition-all">
                    <div class="p-2.5 md:p-3 rounded-xl bg-amber-100 text-amber-600 mr-3 md:mr-4 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] md:text-sm text-amber-600 font-black uppercase tracking-wider">Antre</p>
                        <p class="text-xl md:text-2xl font-black text-amber-800" x-text="stats.diproses"></p>
                    </div>
                </div>

                <div class="bg-emerald-50 rounded-2xl shadow-sm p-4 flex items-center border border-emerald-100 group hover:shadow-md transition-all">
                    <div class="p-2.5 md:p-3 rounded-xl bg-emerald-100 text-emerald-600 mr-3 md:mr-4 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] md:text-sm text-emerald-600 font-black uppercase tracking-wider">Selesai</p>
                        <p class="text-xl md:text-2xl font-black text-emerald-800" x-text="stats.disetujui"></p>
                    </div>
                </div>
            </div>

                <!-- Layanan Administrasi -->
                <div>
                    <h3 class="text-lg md:text-xl font-black text-gray-900 mb-4 flex items-center gap-2">
                        <span>🏛️</span> Layanan Administrasi
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <template x-for="layanan in layanans" :key="layanan.id">
                            <div class="bg-white rounded-2xl shadow-sm p-4 md:p-5 border border-gray-100 hover:border-blue-400 hover:shadow-md transition-all group">
                                <div class="flex items-start">
                                    <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                        <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <div class="ml-3 md:ml-4 flex-1">
                                        <h4 class="text-sm md:text-base font-black text-gray-800 group-hover:text-blue-600 transition-colors" x-text="layanan.nama_layanan"></h4>
                                        <p class="text-xs text-gray-400 mt-1 line-clamp-2 leading-relaxed" x-text="layanan.deskripsi"></p>
                                        <div class="mt-3">
                                            <a :href="'/warga/pengajuan/create?layanan=' + layanan.id" class="inline-flex items-center text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1.5 rounded-lg group-hover:bg-blue-600 group-hover:text-white transition-all">
                                                Ajukan Surat
                                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <template x-if="layanans.length === 0">
                            <div class="col-span-full p-8 text-center text-gray-400 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                                <span class="text-3xl mb-2 block">📭</span>
                                Belum ada layanan aktif saat ini.
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Berita Desa -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Berita Terbaru</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <template x-for="b in beritas" :key="b.id">
                            <div class="bg-white rounded-xl shadow-sm p-4 hover:shadow-lg transition-all border border-gray-100 flex flex-col h-full">
                                <img :src="b.gambar_url || (b.gambar ? '/storage/'+b.gambar : 'https://images.unsplash.com/photo-1574686036495-2dfb9f931d87?auto=format&fit=crop&w=600&q=80')" alt="Berita" class="w-full h-32 object-cover rounded-lg mb-3">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="text-[10px] px-2 py-0.5 bg-blue-50 text-blue-600 rounded-full font-medium" x-text="b.kategori || 'Umum'"></span>
                                        <span class="text-xs text-gray-400" x-text="b.tanggal || new Date(b.published_at).toLocaleDateString('id-ID')"></span>
                                    </div>
                                    <h4 class="text-sm font-bold text-gray-800 line-clamp-2 mb-1">
                                        <a href="#" class="hover:text-blue-600 transition-colors" x-text="b.judul"></a>
                                    </h4>
                                    <p class="text-xs text-gray-500 line-clamp-2" x-text="b.ringkasan"></p>
                                </div>
                            </div>
                        </template>
                        <template x-if="beritas.length === 0">
                            <div class="col-span-full p-4 text-center text-gray-500 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                                Belum ada berita terbaru.
                            </div>
                        </template>
                    </div>
                </div>

            </div> <!-- End x-data auto refresh -->

            <!-- Riwayat Pengajuan Terbaru -->
            @if($stats['total_pengajuan'] > 0)
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-800">Status Pengajuan Anda</h3>
                        <a href="{{ route('warga.pengajuan.index') }}" class="text-sm text-blue-500 hover:text-blue-600 font-medium">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto border-t border-gray-100">
                        <table class="w-full text-sm text-left whitespace-nowrap">
                            <thead class="bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="px-6 py-3 font-medium">Layanan</th>
                                    <th class="px-6 py-3 font-medium text-center">Status</th>
                                    <th class="px-6 py-3 font-medium text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template x-for="p in pengajuans" :key="p.id">
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="text-gray-800 font-bold" x-text="p.layanan"></div>
                                            <div class="text-gray-400 text-[10px]" x-text="p.nomor + ' • ' + p.tanggal"></div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-2 py-1 text-[10px] rounded-lg font-bold uppercase tracking-wider" 
                                                :class="{
                                                    'bg-emerald-100 text-emerald-700': p.status === 'diterima',
                                                    'bg-sky-100 text-sky-700': p.status === 'diserahkan',
                                                    'bg-green-100 text-green-700': p.status === 'selesai',
                                                    'bg-red-100 text-red-700': p.status === 'ditolak',
                                                    'bg-indigo-100 text-indigo-700': p.status === 'diproses',
                                                    'bg-blue-100 text-blue-700': p.status === 'diverifikasi',
                                                    'bg-yellow-100 text-yellow-700': p.status === 'menunggu'
                                                }"
                                                x-text="p.status_label">
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a :href="'/warga/pengajuan/' + p.id" class="text-blue-600 hover:text-blue-800 font-bold text-xs flex items-center justify-end">
                                                Detail
                                                <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </a>
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="pengajuans.length === 0">
                                    <tr>
                                        <td colspan="3" class="px-6 py-8 text-center text-gray-500 italic">
                                            Belum ada pengajuan terbaru.
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar / Widget Area -->
        <div class="space-y-6">
            
            <!-- Rekomendasi AI -->
            @if(count($rekomendasi) > 0)
                <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl shadow p-5 text-white overflow-hidden relative group">
                    <div class="absolute -right-4 -top-4 opacity-10 group-hover:scale-110 transition-transform">
                        <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path></svg>
                    </div>
                    
                    <div class="flex items-center mb-4 pb-2 border-b border-blue-500/30">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        <h3 class="text-lg font-bold">Rekomendasi AI</h3>
                    </div>
                    
                    <p class="text-xs text-blue-100 mb-4 leading-relaxed">Berdasarkan data Anda, mungkin Anda membutuhkan layanan ini:</p>
                    
                    <div class="space-y-3">
                        @foreach($rekomendasi as $rek)
                            <a href="{{ route('warga.pengajuan.create') }}?layanan={{ $rek->id }}" class="block bg-white/10 hover:bg-white/20 p-3 rounded-lg border border-white/10 transition-all">
                                <h4 class="text-sm font-bold truncate">{{ $rek->nama_layanan }}</h4>
                                <p class="text-[10px] text-blue-200 line-clamp-1 mt-1">{{ $rek->deskripsi }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Pengumuman Desa -->
            <div class="bg-white rounded-xl shadow p-5">
                <div class="flex items-center mb-4 border-b border-gray-100 pb-3">
                    <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    <h3 class="text-lg font-semibold text-gray-800">Pengumuman Desa</h3>
                </div>
                
                @if(count($pengumuman) > 0)
                    <div class="space-y-4">
                        @foreach($pengumuman as $peng)
                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                                <h4 class="text-sm font-bold text-gray-800">{{ $peng->judul }}</h4>
                                <p class="text-xs text-gray-500 mt-1 mb-2">{{ \Carbon\Carbon::parse($peng->created_at)->format('d M Y') }}</p>
                                <p class="text-sm text-gray-600 line-clamp-3">{{ Str::limit(strip_tags($peng->isi), 100) }}</p>
                                <a href="#" class="inline-block mt-2 text-xs font-medium text-blue-600 hover:text-blue-700">Baca selengkapnya &rarr;</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6 text-gray-500">
                        <p class="text-sm">Belum ada pengumuman terbaru.</p>
                    </div>
                @endif
            </div>

            <!-- Bantuan / Kontak -->
            <div class="bg-gray-900 rounded-xl shadow p-6 text-white text-center">
                <svg class="w-12 h-12 mx-auto text-blue-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <h3 class="text-lg font-semibold mb-2">Butuh Bantuan?</h3>
                <p class="text-gray-400 text-sm mb-4">Jika Anda mengalami kendala saat mengajukan layanan, silakan hubungi admin.</p>
                <a href="https://wa.me/6281234567890" target="_blank" class="inline-flex items-center justify-center w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors font-medium text-sm">
                    Hubungi WhatsApp
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
