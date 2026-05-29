<x-app-layout>
    <x-slot name="header">Tambah Layanan Baru</x-slot>

    <div class="max-w-2xl">
        <form action="{{ route('admin.layanan.store') }}" method="POST" class="space-y-5">
            @csrf
            <div class="bg-white rounded-xl shadow p-6 space-y-5">
                <div>
                    <label for="nama_layanan" class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Layanan <span class="text-red-500">*</span></label>
                    <input type="text" id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan') }}" required placeholder="Cth: Surat Keterangan Domisili"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('nama_layanan') border-red-400 @enderror">
                    @error('nama_layanan') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="kode_layanan" class="block text-sm font-semibold text-gray-700 mb-1.5">Kode Layanan <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <input type="text" id="kode_layanan" name="kode_layanan" value="{{ old('kode_layanan') }}" placeholder="Cth: SKD-001"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('kode_layanan') border-red-400 @enderror">
                    @error('kode_layanan') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi <span class="text-red-500">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" required placeholder="Jelaskan layanan ini, persyaratan, dan ketentuannya..."
                              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition resize-none @error('deskripsi') border-red-400 @enderror">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="estimasi_hari" class="block text-sm font-semibold text-gray-700 mb-1.5">Estimasi Selesai (hari)</label>
                        <input type="number" id="estimasi_hari" name="estimasi_hari" value="{{ old('estimasi_hari', 3) }}" min="1"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Status Layanan</label>
                        <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }} class="w-4 h-4 accent-blue-600">
                            <span class="text-sm text-gray-700">Aktifkan layanan (dapat diajukan warga)</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-lg transition-colors shadow-sm">Simpan Layanan</button>
                <a href="{{ route('admin.layanan.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 px-6 rounded-lg transition-colors">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
