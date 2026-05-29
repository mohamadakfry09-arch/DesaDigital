<x-app-layout>
    <x-slot name="header">
        Ajukan Layanan Baru
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('warga.pengajuan.index') }}" class="text-blue-600 hover:text-blue-800 font-bold flex items-center justify-center sm:justify-start">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Riwayat
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100">
            <div class="p-4 md:p-6 border-b bg-gray-50">
                <h3 class="text-lg md:text-xl font-black text-gray-800">Formulir Pengajuan</h3>
                <p class="text-xs md:text-sm text-gray-500 font-medium">Isi formulir di bawah ini dengan data yang benar.</p>
            </div>

            <form action="{{ route('warga.pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="p-4 md:p-6 space-y-5 md:space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block text-xs font-black text-gray-400 mb-2 uppercase tracking-widest">Nama Lengkap</label>
                        <input type="text" value="{{ $warga->nama }}" disabled class="w-full p-3 border rounded-xl bg-gray-100 text-gray-500 border-gray-200 font-medium text-sm">
                    </div>

                    <!-- NIK -->
                    <div>
                        <label class="block text-xs font-black text-gray-400 mb-2 uppercase tracking-widest">NIK</label>
                        <input type="text" value="{{ $warga->nik }}" disabled class="w-full p-3 border rounded-xl bg-gray-100 text-gray-500 border-gray-200 font-medium text-sm">
                    </div>
                </div>

                <!-- Jenis Layanan -->
                <div>
                    <label for="layanan_id" class="block text-xs font-black text-gray-400 mb-2 uppercase tracking-widest">Pilih Layanan <span class="text-red-500">*</span></label>
                    <select name="layanan_id" id="layanan_id" required class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-blue-500 border-gray-200 bg-gray-50 text-sm font-bold">
                        <option value="">-- Klik untuk memilih --</option>
                        @foreach($layanans as $layanan)
                            <option value="{{ $layanan->id }}" {{ (old('layanan_id') ?? $selectedLayananId) == $layanan->id ? 'selected' : '' }}>{{ $layanan->nama_layanan }}</option>
                        @endforeach
                    </select>
                    @error('layanan_id') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Alamat -->
                <div>
                    <label for="alamat" class="block text-xs font-black text-gray-400 mb-2 uppercase tracking-widest">Alamat Domisili <span class="text-red-500">*</span></label>
                    <textarea name="alamat" id="alamat" rows="2" required class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-blue-500 border-gray-200 bg-gray-50 text-sm font-medium" placeholder="Alamat lengkap Anda saat ini...">{{ old('alamat', $warga->alamat) }}</textarea>
                    @error('alamat') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Keterangan -->
                <div x-data="{ 
                    loading: false,
                    async generateText() {
                        const layananId = document.getElementById('layanan_id').value;
                        if (!layananId) {
                            alert('Silakan pilih jenis layanan terlebih dahulu.');
                            return;
                        }
                        this.loading = true;
                        try {
                            const response = await fetch('{{ route('ai.generate-keterangan') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ layanan_id: layananId })
                            });
                            const data = await response.json();
                            document.getElementById('keterangan').value = data.text;
                        } catch (e) {
                            alert('Gagal mengambil data dari AI.');
                        } finally {
                            this.loading = false;
                        }
                    }
                }">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-2">
                        <label for="keterangan" class="block text-xs font-black text-gray-400 uppercase tracking-widest">Alasan / Keperluan <span class="text-red-500">*</span></label>
                        <button type="button" @click="generateText()" :disabled="loading" class="text-[10px] flex items-center gap-1.5 text-blue-600 hover:text-white hover:bg-blue-600 font-black bg-blue-50 px-2.5 py-1.5 rounded-lg border border-blue-100 transition-all uppercase tracking-tighter">
                            <svg x-show="!loading" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            <svg x-show="loading" class="w-3 h-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            <span x-text="loading ? 'MENYUSUN...' : 'BANTU ISI DENGAN AI 🤖'"></span>
                        </button>
                    </div>
                    <textarea name="keterangan" id="keterangan" rows="3" required class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-blue-500 border-gray-200 bg-gray-50 text-sm font-medium transition-all" placeholder="Jelaskan tujuan pengajuan Anda...">{{ old('keterangan') }}</textarea>
                    @error('keterangan') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Upload Dokumen -->
                <div class="space-y-4 pt-4 border-t border-gray-100">
                    <h4 class="text-xs font-black text-gray-800 uppercase tracking-widest">Dokumen Lampiran (PDF/JPG/PNG)</h4>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- KTP -->
                        <div class="p-3 border border-gray-100 bg-gray-50 rounded-xl">
                            <label for="file_ktp" class="block text-xs font-bold text-gray-700 mb-2">Foto KTP <span class="text-red-500">*</span></label>
                            <input type="file" name="file_ktp" id="file_ktp" required class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition-colors">
                            @error('file_ktp') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- KK -->
                        <div class="p-3 border border-gray-100 bg-gray-50 rounded-xl">
                            <label for="file_kk" class="block text-xs font-bold text-gray-700 mb-2">Foto KK <span class="text-red-500">*</span></label>
                            <input type="file" name="file_kk" id="file_kk" required class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition-colors">
                            @error('file_kk') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Dokumen Lainnya -->
                    <div class="p-3 border border-gray-100 bg-gray-50 rounded-xl">
                        <label for="file_pendukung" class="block text-xs font-bold text-gray-700 mb-2">Dokumen Tambahan (Opsional)</label>
                        <input type="file" name="file_pendukung" id="file_pendukung" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gray-400 file:text-white hover:file:bg-gray-500 transition-colors">
                        @error('file_pendukung') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-2xl shadow-lg transform transition active:scale-95 text-sm uppercase tracking-widest">
                        Kirim Pengajuan Sekarang
                    </button>
                    <p class="text-center text-[10px] text-gray-400 mt-3 font-medium">Dengan menekan tombol di atas, Anda menyatakan data yang diisi adalah benar.</p>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
