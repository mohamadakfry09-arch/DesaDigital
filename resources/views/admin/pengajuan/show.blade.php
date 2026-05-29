<x-app-layout>
    <x-slot name="header">
        Detail & Proses Pengajuan
    </x-slot>

    @php 
        $user = auth()->user();
        $role = $user->role ?? 'admin';
    @endphp

    <div class="max-w-5xl mx-auto">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <a href="{{ route($role . '.pengajuan.index') }}" class="w-full sm:w-auto text-blue-600 hover:text-blue-800 font-bold flex items-center justify-center sm:justify-start">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Daftar
            </a>
            
            <div class="flex items-center gap-2 w-full sm:w-auto justify-center sm:justify-end">
                <span class="text-xs font-bold text-gray-500 uppercase">Status:</span>
                @php
                    $badgeClass = match($pengajuan->status) {
                        'selesai' => 'bg-green-100 text-green-700 border-green-200',
                        'diserahkan' => 'bg-sky-100 text-sky-700 border-sky-200',
                        'diterima' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                        'ditolak' => 'bg-red-100 text-red-700 border-red-200',
                        'diproses' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                        'diverifikasi' => 'bg-blue-100 text-blue-700 border-blue-200',
                        default => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                    };
                @endphp
                <span class="px-4 py-1 text-sm font-bold rounded-full border {{ $badgeClass }}">
                    {{ $pengajuan->status_label }}
                </span>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-100 border border-red-200 text-red-700 rounded-xl flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- ==================== --}}
        {{-- STATUS TIMELINE      --}}
        {{-- ==================== --}}
        <div class="mb-6 bg-white rounded-xl shadow-md p-6 border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wider">Timeline Proses</h3>
            @php
                $allSteps = [
                    ['key' => 'menunggu',     'icon' => '📋', 'label' => 'Menunggu'],
                    ['key' => 'diverifikasi', 'icon' => '🔍', 'label' => 'Diverifikasi'],
                    ['key' => 'diproses',     'icon' => '⚙️', 'label' => 'Diproses'],
                    ['key' => 'selesai',      'icon' => '📄', 'label' => 'Surat Siap'],
                    ['key' => 'diserahkan',   'icon' => '📤', 'label' => 'Diserahkan'],
                    ['key' => 'diterima',     'icon' => '✅', 'label' => 'Diterima'],
                ];
                $statusOrder = ['menunggu' => 0, 'diverifikasi' => 1, 'diproses' => 2, 'selesai' => 3, 'diserahkan' => 4, 'diterima' => 5, 'ditolak' => -1];
                $current = $statusOrder[$pengajuan->status] ?? 0;
                $isDitolak = $pengajuan->status === 'ditolak';
            @endphp
            <div class="flex items-center justify-between overflow-x-auto">
                @foreach($allSteps as $i => $step)
                    @php
                        $done = !$isDitolak && $current > $i;
                        $active = !$isDitolak && $current === $i;
                    @endphp
                    <div class="flex flex-col items-center min-w-[80px] relative">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-lg border-2 transition-all duration-300
                            {{ $done ? 'bg-green-500 border-green-500 text-white' : ($active ? 'bg-blue-500 border-blue-500 text-white animate-pulse' : 'bg-gray-100 border-gray-200 text-gray-400') }}">
                            @if($done)
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            @else
                                {{ $step['icon'] }}
                            @endif
                        </div>
                        <span class="text-[10px] font-bold mt-1 text-center {{ $done ? 'text-green-600' : ($active ? 'text-blue-600' : 'text-gray-400') }}">{{ $step['label'] }}</span>
                    </div>
                    @if($i < count($allSteps) - 1)
                        <div class="flex-1 h-0.5 mx-1 {{ $done ? 'bg-green-400' : 'bg-gray-200' }}"></div>
                    @endif
                @endforeach
            </div>
            @if($isDitolak)
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg text-center">
                    <span class="text-red-600 font-bold text-sm">❌ Pengajuan Ditolak</span>
                    @if($pengajuan->catatan_petugas || $pengajuan->catatan_admin)
                        <p class="text-red-500 text-xs mt-1 italic">"{{ $pengajuan->catatan_petugas ?? $pengajuan->catatan_admin }}"</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Data Warga & Pengajuan -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Info Warga -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
                    <div class="p-6 border-b bg-gray-50 flex justify-between items-center">
                        <h3 class="font-bold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Profil Pemohon
                        </h3>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4 text-sm">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Nama Lengkap</label>
                            <p class="text-gray-900 font-bold text-base">{{ $pengajuan->warga->nama }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">NIK</label>
                            <p class="text-gray-700 font-medium">{{ $pengajuan->warga->nik }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">No. HP / WhatsApp</label>
                            <p class="text-gray-700 font-medium">{{ $pengajuan->warga->no_hp ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Email</label>
                            <p class="text-gray-700 font-medium">{{ $pengajuan->warga->user->email ?? '-' }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Alamat Asal</label>
                            <p class="text-gray-700 font-medium italic">{{ $pengajuan->data_pengajuan['alamat'] ?? $pengajuan->warga->alamat }}</p>
                        </div>
                    </div>
                </div>

                <!-- Info Layanan -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
                    <div class="p-6 border-b bg-gray-50 flex justify-between items-center">
                        <h3 class="font-bold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Detail Pengajuan ({{ $pengajuan->nomor_pengajuan }})
                        </h3>
                    </div>
                    <div class="p-6 space-y-4 text-sm">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Jenis Layanan</label>
                            <p class="text-gray-900 font-bold text-lg text-blue-600">{{ $pengajuan->layanan->nama_layanan }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Keterangan / Alasan Pengajuan</label>
                            <div class="bg-gray-50 p-4 rounded-xl border italic text-gray-700">
                                "{{ $pengajuan->keterangan }}"
                            </div>
                        </div>

                        <!-- Dokumen Lampiran -->
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Dokumen Lampiran (Preview)</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="p-4 border rounded-xl flex items-center justify-between hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center">
                                        <svg class="w-8 h-8 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"></path></svg>
                                        <span class="font-bold text-gray-800">KTP</span>
                                    </div>
                                    <a href="{{ asset('storage/' . $pengajuan->file_ktp) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-bold flex items-center text-xs">
                                        LIHAT
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    </a>
                                </div>
                                <div class="p-4 border rounded-xl flex items-center justify-between hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center">
                                        <svg class="w-8 h-8 text-blue-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"></path></svg>
                                        <span class="font-bold text-gray-800">KK</span>
                                    </div>
                                    <a href="{{ asset('storage/' . $pengajuan->file_kk) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-bold flex items-center text-xs">
                                        LIHAT
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    </a>
                                </div>
                                @if($pengajuan->file_pendukung)
                                <div class="p-4 border rounded-xl flex items-center justify-between hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center">
                                        <svg class="w-8 h-8 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"></path></svg>
                                        <span class="font-bold text-gray-800">Pendukung</span>
                                    </div>
                                    <a href="{{ asset('storage/' . $pengajuan->file_pendukung) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-bold flex items-center text-xs">
                                        LIHAT
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel Aksi -->
            <div class="space-y-6">
                <!-- Status & Petugas -->
                <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
                    <h3 class="font-bold text-gray-800 mb-4 pb-2 border-b">Informasi Proses</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500 font-medium">Petugas Pemroses:</span>
                            <span class="text-gray-900 font-bold">{{ $pengajuan->petugas->name ?? 'Belum ada' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 font-medium">Tanggal Selesai:</span>
                            <span class="text-gray-900 font-bold">{{ $pengajuan->tanggal_selesai ? $pengajuan->tanggal_selesai->format('d M Y') : '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 font-medium">Tanggal Diserahkan:</span>
                            <span class="text-gray-900 font-bold">{{ $pengajuan->tanggal_diserahkan ? $pengajuan->tanggal_diserahkan->format('d M Y, H:i') : '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 font-medium">Tanggal Diterima:</span>
                            <span class="text-gray-900 font-bold">{{ $pengajuan->tanggal_diterima ? $pengajuan->tanggal_diterima->format('d M Y, H:i') : '-' }}</span>
                        </div>
                    </div>

                    @if(in_array($pengajuan->status, ['selesai', 'diserahkan', 'diterima']) && $pengajuan->file_surat)
                        <div class="mt-6">
                            <a href="{{ asset('storage/' . $pengajuan->file_surat) }}" target="_blank" class="w-full flex items-center justify-center bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl transition-all shadow-lg">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Unduh / Lihat Surat PDF
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Tombol Kendali / Proses Pengajuan -->
                <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
                    <h3 class="font-black text-gray-900 mb-4 pb-2 border-b flex items-center">
                        <span class="mr-2">⚙️</span> Proses Pengajuan
                    </h3>
                    
                    @if(in_array($pengajuan->status, ['diterima', 'ditolak']))
                        <div class="p-6 bg-gray-50 border border-dashed border-gray-200 rounded-xl text-center">
                            <p class="text-xs font-bold text-gray-400 italic leading-relaxed">
                                Pengajuan ini sudah bersifat final ({{ $pengajuan->status_label }}) dan tidak dapat diubah kembali.
                            </p>
                        </div>

                    @elseif($pengajuan->status === 'diserahkan')
                        <div class="p-5 bg-sky-50 border border-sky-200 rounded-xl text-center">
                            <div class="text-3xl mb-2">📤</div>
                            <p class="text-sm font-bold text-sky-700">Surat Sudah Diserahkan</p>
                            <p class="text-xs text-sky-500 mt-1">Menunggu konfirmasi penerimaan dari warga.</p>
                        </div>

                    @elseif($pengajuan->status === 'selesai')
                        {{-- Surat sudah jadi, admin bisa serahkan --}}
                        <form action="{{ route($role . '.pengajuan.update-status', $pengajuan->id) }}" method="POST" class="space-y-4">
                            @csrf
                            <div class="p-4 bg-green-50 border border-green-200 rounded-xl">
                                <p class="text-sm font-bold text-gray-900 mb-1">📄 Surat sudah di-generate!</p>
                                <p class="text-xs text-gray-700">Klik tombol di bawah untuk menandai bahwa surat telah diserahkan ke warga.</p>
                            </div>
                            <button type="submit" name="status" value="diserahkan" class="w-full bg-sky-300 hover:bg-sky-400 text-gray-900 font-bold px-4 py-3 rounded-xl transition-all shadow-sm active:scale-95 flex items-center justify-center gap-2" onclick="return confirm('Pastikan surat sudah diserahkan ke warga?');">
                                📤 Serahkan ke Warga
                            </button>
                        </form>

                    @else
                        {{-- Standard flow: menunggu/diverifikasi/diproses --}}
                        <form action="{{ route($role . '.pengajuan.update-status', $pengajuan->id) }}" method="POST" class="space-y-4">
                            @csrf
                            
                            <!-- CATATAN -->
                            <div>
                                <label class="block text-xs font-black text-gray-400 mb-2 uppercase tracking-widest">Catatan / Alasan (Wajib jika ditolak)</label>
                                <textarea name="catatan" rows="3" class="w-full p-3 border border-gray-200 bg-gray-50 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" placeholder="Tuliskan pesan atau alasan penolakan..."></textarea>
                                @error('catatan')
                                    <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- BUTTONS -->
                            <div class="flex flex-col gap-2">
                                <div class="flex flex-wrap gap-2">
                                    @if($pengajuan->status === 'menunggu')
                                        <button type="submit" name="status" value="diverifikasi" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm active:scale-95 text-sm">
                                            🔍 Verifikasi
                                        </button>
                                    @endif

                                    @if(in_array($pengajuan->status, ['menunggu', 'diverifikasi']))
                                        <button type="submit" name="status" value="diproses" class="flex-1 bg-indigo-300 hover:bg-indigo-400 text-gray-900 font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm active:scale-95 text-sm">
                                            ⚙️ Proses
                                        </button>
                                    @endif
                                </div>

                                @if($pengajuan->status === 'diproses' && $role === 'admin')
                                    <button type="submit" name="status" value="selesai" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm active:scale-95 text-sm" onclick="return confirm('ACC & Generate Surat? Surat PDF akan dibuat otomatis.');">
                                        🧾 ACC & Generate Surat
                                    </button>
                                @endif

                                <button type="submit" name="status" value="ditolak" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm active:scale-95 text-sm" onclick="return confirm('Apakah Anda yakin ingin menolak pengajuan ini?');">
                                    ❌ Tolak Pengajuan
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
