<x-app-layout>
    <x-slot name="header">
        Pengaturan Desa
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="text-xl font-black text-gray-800">Kop Surat & Profil Desa</h2>
                    <p class="text-sm text-gray-500 font-medium mt-1">Data ini akan digunakan untuk cetak dokumen dan kop surat.</p>
                </div>
            </div>

            <form action="{{ route('admin.pengaturan-desa.update') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Pemerintah -->
                    <div>
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Nama Pemerintah <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_pemerintah" value="{{ old('nama_pemerintah', $setting->nama_pemerintah) }}" 
                               class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-gray-50 text-sm font-medium" 
                               placeholder="PEMERINTAH KABUPATEN ...">
                        @error('nama_pemerintah') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <!-- Nama Kecamatan -->
                    <div>
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Nama Kecamatan <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_kecamatan" value="{{ old('nama_kecamatan', $setting->nama_kecamatan) }}" 
                               class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-gray-50 text-sm font-medium" 
                               placeholder="KECAMATAN ...">
                        @error('nama_kecamatan') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <!-- Nama Desa -->
                    <div>
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Nama Desa <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_desa" value="{{ old('nama_desa', $setting->nama_desa) }}" 
                               class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-gray-50 text-sm font-medium" 
                               placeholder="DESA ...">
                        @error('nama_desa') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <!-- Nama Kantor -->
                    <div>
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Nama Kantor <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_kantor" value="{{ old('nama_kantor', $setting->nama_kantor) }}" 
                               class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-gray-50 text-sm font-medium" 
                               placeholder="KANTOR KEPALA DESA ...">
                        @error('nama_kantor') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <!-- Alamat -->
                    <div class="md:col-span-2">
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Alamat Lengkap <span class="text-red-500">*</span></label>
                        <textarea name="alamat" rows="2" 
                                  class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-gray-50 text-sm font-medium" 
                                  placeholder="Jl. Raya ...">{{ old('alamat', $setting->alamat) }}</textarea>
                        @error('alamat') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <!-- Kode Pos -->
                    <div>
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Kode Pos</label>
                        <input type="text" name="kode_pos" value="{{ old('kode_pos', $setting->kode_pos) }}" 
                               class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-gray-50 text-sm font-medium" 
                               placeholder="16915">
                        @error('kode_pos') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <!-- Telepon -->
                    <div>
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Nomor Telepon / WA</label>
                        <input type="text" name="telepon" value="{{ old('telepon', $setting->telepon) }}" 
                               class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-gray-50 text-sm font-medium" 
                               placeholder="021-...">
                        @error('telepon') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', $setting->email) }}" 
                               class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-gray-50 text-sm font-medium" 
                               placeholder="info@desa.go.id">
                        @error('email') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <!-- Logo Desa -->
                    <div>
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Logo Desa (Opsional)</label>
                        @if($setting->logo)
                            <div class="mb-3 p-3 bg-gray-50 rounded-xl border border-gray-200 inline-block">
                                <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo Desa" class="h-16 object-contain">
                            </div>
                        @endif
                        <input type="file" name="logo" accept="image/*" 
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-colors">
                        @error('logo') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-100 flex justify-end">
                    <button type="submit" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg transform transition active:scale-95 uppercase tracking-wider text-sm">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
