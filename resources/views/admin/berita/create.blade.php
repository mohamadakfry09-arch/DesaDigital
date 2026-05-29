<x-app-layout>
    <x-slot name="header">Tulis Berita Baru</x-slot>

    <div class="max-w-4xl">
        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="bg-white rounded-xl shadow p-6 space-y-5">
                <!-- Judul -->
                <div>
                    <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1.5">Judul Berita <span class="text-red-500">*</span></label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 transition @error('judul') border-red-400 @enderror">
                    @error('judul') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Ringkasan -->
                <div>
                    <label for="ringkasan" class="block text-sm font-semibold text-gray-700 mb-1.5">Ringkasan <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <textarea id="ringkasan" name="ringkasan" rows="2" placeholder="Ringkasan singkat berita (maks. 500 karakter)..."
                              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition resize-none @error('ringkasan') border-red-400 @enderror">{{ old('ringkasan') }}</textarea>
                    @error('ringkasan') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Isi -->
                <div>
                    <label for="isi" class="block text-sm font-semibold text-gray-700 mb-1.5">Isi Berita <span class="text-red-500">*</span></label>
                    <textarea id="isi" name="isi" rows="10" required
                              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('isi') border-red-400 @enderror">{{ old('isi') }}</textarea>
                    @error('isi') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Gambar & Kategori -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="gambar" class="block text-sm font-semibold text-gray-700 mb-1.5">Gambar Sampul</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-400 transition-colors cursor-pointer" onclick="document.getElementById('gambar').click()">
                            <img id="preview" src="#" alt="Preview" class="hidden mx-auto h-32 object-cover rounded-lg mb-3">
                            <svg id="uploadIcon" class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p id="uploadText" class="text-sm text-gray-500">Klik untuk upload gambar</p>
                            <p class="text-xs text-gray-400 mt-1">JPG, PNG, WEBP - Maks 2MB</p>
                        </div>
                        <input type="file" id="gambar" name="gambar" accept="image/*" class="hidden" onchange="previewImage(this)">
                        @error('gambar') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-5">
                        <div>
                            <label for="kategori" class="block text-sm font-semibold text-gray-700 mb-1.5">Kategori</label>
                            <select id="kategori" name="kategori" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                <option value="Umum" {{ old('kategori', 'Umum') === 'Umum' ? 'selected' : '' }}>Umum</option>
                                <option value="Kesehatan" {{ old('kategori') === 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                <option value="Pendidikan" {{ old('kategori') === 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                <option value="Pembangunan" {{ old('kategori') === 'Pembangunan' ? 'selected' : '' }}>Pembangunan</option>
                                <option value="UMKM" {{ old('kategori') === 'UMKM' ? 'selected' : '' }}>UMKM</option>
                                <option value="Pemerintahan" {{ old('kategori') === 'Pemerintahan' ? 'selected' : '' }}>Pemerintahan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Status Publikasi</label>
                            <div class="flex gap-3">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="status" value="draft" {{ old('status', 'draft') === 'draft' ? 'checked' : '' }} class="accent-yellow-500">
                                    <span class="text-sm text-gray-700">Simpan Draft</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="status" value="published" {{ old('status') === 'published' ? 'checked' : '' }} class="accent-green-500">
                                    <span class="text-sm text-gray-700">Publish Sekarang</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-lg transition-colors shadow-sm">
                    Simpan Berita
                </button>
                <a href="{{ route('admin.berita.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 px-6 rounded-lg transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById('preview').src = e.target.result;
                    document.getElementById('preview').classList.remove('hidden');
                    document.getElementById('uploadIcon').classList.add('hidden');
                    document.getElementById('uploadText').textContent = input.files[0].name;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>
