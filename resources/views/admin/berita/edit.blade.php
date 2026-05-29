<x-app-layout>
    <x-slot name="header">Edit Berita</x-slot>

    <div class="max-w-4xl">
        <form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PUT')

            <div class="bg-white rounded-xl shadow p-6 space-y-5">
                <div>
                    <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1.5">Judul Berita <span class="text-red-500">*</span></label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $berita->judul) }}" required
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('judul') border-red-400 @enderror">
                    @error('judul') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="ringkasan" class="block text-sm font-semibold text-gray-700 mb-1.5">Ringkasan</label>
                    <textarea id="ringkasan" name="ringkasan" rows="2"
                              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition resize-none">{{ old('ringkasan', $berita->ringkasan) }}</textarea>
                </div>

                <div>
                    <label for="isi" class="block text-sm font-semibold text-gray-700 mb-1.5">Isi Berita <span class="text-red-500">*</span></label>
                    <textarea id="isi" name="isi" rows="10" required
                              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">{{ old('isi', $berita->isi) }}</textarea>
                    @error('isi') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Gambar Sampul</label>
                        @if($berita->gambar)
                            <div class="mb-3">
                                <img id="preview" src="{{ asset('storage/' . $berita->gambar) }}" class="h-32 object-cover rounded-lg">
                                <p class="text-xs text-gray-500 mt-1">Gambar saat ini. Upload baru untuk mengganti.</p>
                            </div>
                        @else
                            <img id="preview" src="#" alt="Preview" class="hidden h-32 object-cover rounded-lg mb-3">
                        @endif
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 text-center hover:border-blue-400 transition-colors cursor-pointer" onclick="document.getElementById('gambar').click()">
                            <p class="text-sm text-gray-500">Klik untuk ganti gambar</p>
                            <p class="text-xs text-gray-400">JPG, PNG, WEBP - Maks 2MB</p>
                        </div>
                        <input type="file" id="gambar" name="gambar" accept="image/*" class="hidden" onchange="previewImage(this)">
                        @error('gambar') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-5">
                        <div>
                            <label for="kategori" class="block text-sm font-semibold text-gray-700 mb-1.5">Kategori</label>
                            <select id="kategori" name="kategori" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                @foreach(['Umum','Kesehatan','Pendidikan','Pembangunan','UMKM','Pemerintahan'] as $kat)
                                    <option value="{{ $kat }}" {{ old('kategori', $berita->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Status Publikasi</label>
                            <div class="flex gap-3">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="status" value="draft" {{ old('status', $berita->status) === 'draft' ? 'checked' : '' }} class="accent-yellow-500">
                                    <span class="text-sm text-gray-700">Draft</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="status" value="published" {{ old('status', $berita->status) === 'published' ? 'checked' : '' }} class="accent-green-500">
                                    <span class="text-sm text-gray-700">Published</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-lg transition-colors shadow-sm">
                    Update Berita
                </button>
                <a href="{{ route('admin.berita.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 px-6 rounded-lg transition-colors">Batal</a>
            </div>
        </form>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    const preview = document.getElementById('preview');
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>
