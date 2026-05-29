<x-app-layout>
    <x-slot name="header">Detail Pengajuan</x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <a href="{{ route('warga.pengajuan.index') }}" class="w-full sm:w-auto text-blue-600 hover:text-blue-800 font-semibold flex items-center justify-center sm:justify-start">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Riwayat
            </a>
            @php
                $bc = match($pengajuan->status) {
                    'selesai' => 'bg-green-100 text-green-700 border-green-200',
                    'diserahkan' => 'bg-sky-100 text-sky-700 border-sky-200',
                    'diterima' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                    'ditolak' => 'bg-red-100 text-red-700 border-red-200',
                    'diproses' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                    'diverifikasi' => 'bg-blue-100 text-blue-700 border-blue-200',
                    default => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                };
            @endphp
            <span class="w-full sm:w-auto text-center px-4 py-1.5 text-sm font-bold rounded-full border {{ $bc }}">{{ $pengajuan->status_label }}</span>
        </div>

        {{-- TIMELINE --}}
        <div class="mb-6 bg-white rounded-xl shadow-md p-6 border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wider">Alur Proses Pengajuan</h3>
            @php
                $steps = [
                    ['key'=>'menunggu','icon'=>'📋','label'=>'Dikirim'],
                    ['key'=>'diverifikasi','icon'=>'🔍','label'=>'Verifikasi'],
                    ['key'=>'diproses','icon'=>'⚙️','label'=>'Diproses'],
                    ['key'=>'selesai','icon'=>'📄','label'=>'Surat Siap'],
                    ['key'=>'diserahkan','icon'=>'📤','label'=>'Diserahkan'],
                    ['key'=>'diterima','icon'=>'✅','label'=>'Diterima'],
                ];
                $order = ['menunggu'=>0,'diverifikasi'=>1,'diproses'=>2,'selesai'=>3,'diserahkan'=>4,'diterima'=>5,'ditolak'=>-1];
                $cur = $order[$pengajuan->status] ?? 0;
                $rejected = $pengajuan->status === 'ditolak';
            @endphp
            <div class="flex items-center justify-between overflow-x-auto">
                @foreach($steps as $i => $s)
                    @php $done = !$rejected && $cur > $i; $active = !$rejected && $cur === $i; @endphp
                    <div class="flex flex-col items-center min-w-[70px]">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-lg border-2 {{ $done ? 'bg-green-500 border-green-500 text-white' : ($active ? 'bg-blue-500 border-blue-500 text-white animate-pulse' : 'bg-gray-100 border-gray-200 text-gray-400') }}">
                            @if($done) <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            @else {{ $s['icon'] }} @endif
                        </div>
                        <span class="text-[10px] font-bold mt-1 {{ $done ? 'text-green-600' : ($active ? 'text-blue-600' : 'text-gray-400') }}">{{ $s['label'] }}</span>
                    </div>
                    @if($i < count($steps)-1) <div class="flex-1 h-0.5 mx-1 {{ $done ? 'bg-green-400' : 'bg-gray-200' }}"></div> @endif
                @endforeach
            </div>
            @if($rejected)
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg text-center">
                    <span class="text-red-600 font-bold text-sm">❌ Pengajuan Ditolak</span>
                    @if($pengajuan->catatan_petugas || $pengajuan->catatan_admin)
                        <p class="text-red-500 text-xs mt-1 italic">"{{ $pengajuan->catatan_petugas ?? $pengajuan->catatan_admin }}"</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                {{-- Info Pengajuan --}}
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="p-6 border-b bg-gray-50"><h3 class="font-bold text-gray-800">Informasi Pengajuan</h3><span class="text-xs text-gray-500">{{ $pengajuan->nomor_pengajuan }}</span></div>
                    <div class="p-6 space-y-4">
                        <div><label class="block text-xs font-semibold text-gray-400 uppercase mb-1">Jenis Layanan</label><p class="text-gray-800 font-semibold">{{ $pengajuan->layanan->nama_layanan }}</p></div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-xs font-semibold text-gray-400 uppercase mb-1">Tanggal Pengajuan</label><p class="text-gray-700 text-sm">{{ $pengajuan->created_at->format('d F Y, H:i') }} WIB</p></div>
                            <div><label class="block text-xs font-semibold text-gray-400 uppercase mb-1">Estimasi</label><p class="text-gray-700 text-sm">{{ $pengajuan->layanan->estimasi_hari ?? '-' }} Hari Kerja</p></div>
                        </div>
                        <div><label class="block text-xs font-semibold text-gray-400 uppercase mb-1">Alamat</label><p class="text-gray-700 text-sm bg-gray-50 p-3 rounded-lg border">{{ $pengajuan->data_pengajuan['alamat'] ?? '-' }}</p></div>
                        <div><label class="block text-xs font-semibold text-gray-400 uppercase mb-1">Keterangan</label><p class="text-gray-700 text-sm bg-gray-50 p-3 rounded-lg border italic">"{{ $pengajuan->keterangan }}"</p></div>
                    </div>
                </div>
                {{-- Dokumen --}}
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="p-6 border-b bg-gray-50"><h3 class="font-bold text-gray-800">Dokumen Lampiran</h3></div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach(['file_ktp'=>['KTP','red'], 'file_kk'=>['KK','blue'], 'file_pendukung'=>['Pendukung','green']] as $field => [$label, $color])
                            @if($pengajuan->$field)
                            <div class="p-4 border rounded-xl flex items-center justify-between hover:bg-gray-50 transition-colors">
                                <div class="flex items-center"><svg class="w-8 h-8 text-{{ $color }}-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"></path></svg><p class="text-sm font-bold text-gray-800">{{ $label }}</p></div>
                                <a href="{{ asset('storage/' . $pengajuan->$field) }}" target="_blank" class="text-blue-600 hover:text-blue-800"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg></a>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-4">
                <div class="bg-white rounded-2xl shadow-md p-6 space-y-4">
                    <h2 class="text-base font-bold text-gray-800 border-b pb-2">Info Proses</h2>
                    @foreach([['Petugas', $pengajuan->petugas->name ?? 'Belum diproses'], ['Tgl Selesai', $pengajuan->tanggal_selesai?->format('d M Y') ?? '-'], ['Diserahkan', $pengajuan->tanggal_diserahkan?->format('d M Y H:i') ?? '-'], ['Diterima', $pengajuan->tanggal_diterima?->format('d M Y H:i') ?? '-']] as [$lbl, $val])
                        <div class="flex items-center justify-between"><span class="text-sm text-gray-500">{{ $lbl }}</span><span class="text-sm font-medium text-gray-700">{{ $val }}</span></div>
                    @endforeach
                </div>

                {{-- ACTION CARDS --}}
                @if(in_array($pengajuan->status, ['selesai','diserahkan','diterima']) && $pengajuan->file_surat)
                    <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl shadow-md p-5 text-white">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="p-2 bg-white/20 rounded-xl"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                            <div><h3 class="font-bold text-sm text-white">Surat Tersedia! 🎉</h3><p class="text-[10px] text-gray-900 font-bold">Surat Anda sudah bisa diunduh</p></div>
                        </div>
                        <a href="{{ asset('storage/' . $pengajuan->file_surat) }}" target="_blank" class="flex items-center justify-center gap-2 w-full bg-white text-gray-900 font-bold text-sm py-2.5 rounded-xl hover:bg-green-50 transition-all shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Unduh Surat PDF
                        </a>
                    </div>
                @endif

                {{-- KONFIRMASI TERIMA (AJAX) --}}
                @if($pengajuan->status === 'diserahkan')
                    <div class="bg-sky-50 rounded-2xl shadow-md p-5 border border-sky-200" x-data="{ loading: false, done: false }">
                        <div class="text-center mb-3">
                            <div class="text-3xl mb-1">📬</div>
                            <p class="text-sm font-bold text-gray-900">Surat sudah diserahkan kepada Anda</p>
                            <p class="text-xs text-gray-700 mt-1">Silakan konfirmasi bahwa Anda telah menerima surat.</p>
                        </div>
                        <div x-show="!done">
                            <button @click="if(confirm('Konfirmasi bahwa Anda sudah menerima surat?')){ loading=true; fetch('{{ route('warga.pengajuan.confirm-terima', $pengajuan->id) }}',{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json','Content-Type':'application/json'}}).then(r=>r.json()).then(d=>{loading=false;if(d.success){done=true;}}).catch(()=>{loading=false;alert('Terjadi kesalahan.');}) }"
                                :disabled="loading"
                                class="w-full bg-emerald-400 hover:bg-emerald-500 text-gray-900 font-bold py-3 rounded-xl transition-all active:scale-95 flex items-center justify-center gap-2 disabled:opacity-50">
                                <template x-if="loading"><svg class="animate-spin w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg></template>
                                <template x-if="!loading"><span>✅ Konfirmasi Terima Surat</span></template>
                            </button>
                        </div>
                        <div x-show="done" x-cloak class="p-4 bg-emerald-100 border border-emerald-300 rounded-xl text-center">
                            <p class="text-emerald-700 font-bold text-sm">✅ Penerimaan surat telah dikonfirmasi!</p>
                            <p class="text-emerald-500 text-xs mt-1">Terima kasih, pengajuan Anda telah selesai.</p>
                        </div>
                    </div>
                @endif

                @if($pengajuan->status === 'diterima')
                    <div class="bg-emerald-50 rounded-2xl border border-emerald-200 p-5 text-center">
                        <div class="text-3xl mb-2">🎉</div>
                        <p class="text-sm font-bold text-emerald-700">Surat Telah Anda Terima</p>
                        <p class="text-xs text-emerald-500 mt-1">Pengajuan selesai pada {{ $pengajuan->tanggal_diterima?->format('d M Y, H:i') }}</p>
                    </div>
                @endif

                @if($pengajuan->status === 'ditolak')
                    <div class="bg-red-50 rounded-2xl border border-red-100 p-5 text-center">
                        <p class="text-sm font-semibold text-red-600 mb-1">Pengajuan Ditolak</p>
                        <p class="text-xs text-red-400">Silakan ajukan kembali dengan dokumen yang diperbaiki.</p>
                        <a href="{{ route('warga.pengajuan.create') }}" class="inline-block mt-3 text-xs font-bold bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Ajukan Ulang</a>
                    </div>
                @endif

                @if(in_array($pengajuan->status, ['menunggu','diverifikasi','diproses']))
                    <div class="bg-gray-50 rounded-2xl border border-gray-100 p-5 text-center">
                        <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-sm font-semibold text-gray-500">Surat Belum Tersedia</p>
                        <p class="text-xs text-gray-400 mt-1">Pengajuan Anda masih dalam proses.</p>
                    </div>
                @endif

                {{-- Catatan --}}
                @if($pengajuan->catatan_petugas || $pengajuan->catatan_admin)
                <div class="bg-amber-50 rounded-2xl shadow-sm p-5 border border-amber-100">
                    <h3 class="text-sm font-bold text-amber-800 mb-2">💬 Catatan</h3>
                    <p class="text-sm text-amber-700 italic">"{{ $pengajuan->catatan_petugas ?? $pengajuan->catatan_admin }}"</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
