<x-app-layout>
    <x-slot name="header">
        Buat Surat Manual
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white border border-gray-200 rounded-2xl p-4 md:p-6 mb-6 shadow-md">
            <h1 class="text-xl md:text-2xl font-extrabold flex items-center gap-2 text-gray-900 tracking-tight">
                <span class="text-xl md:text-2xl">✍️</span> Buat Surat Manual
            </h1>
            <p class="text-gray-500 text-xs md:text-sm mt-1">
                Isi formulir di bawah ini untuk menghasilkan surat PDF baru.
            </p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-4 mb-6">
                <ul class="list-disc list-inside text-sm font-medium">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden p-4 md:p-6">
            <form action="{{ route($role . '.surat-manual.store') }}" method="POST" class="space-y-4 md:space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                    <div>
                        <label class="block text-xs md:text-sm font-bold text-gray-700 mb-2">Nama Warga</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm font-medium" placeholder="Masukkan nama lengkap">
                    </div>

                    <div>
                        <label class="block text-xs md:text-sm font-bold text-gray-700 mb-2">NIK</label>
                        <input type="text" name="nik" value="{{ old('nik') }}" required minlength="16" maxlength="16" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm font-medium" placeholder="16 digit NIK">
                    </div>
                </div>

                <div>
                    <label class="block text-xs md:text-sm font-bold text-gray-700 mb-2">Jenis Surat</label>
                    <input type="text" name="jenis_surat" value="{{ old('jenis_surat') }}" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm font-medium" placeholder="Contoh: Surat Keterangan Domisili">
                </div>

                <div>
                    <label class="block text-xs md:text-sm font-bold text-gray-700 mb-2">Keperluan</label>
                    <textarea name="keperluan" rows="3" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm font-medium" placeholder="Jelaskan keperluan pembuatan surat ini secara rinci...">{{ old('keperluan') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs md:text-sm font-bold text-gray-700 mb-2">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm font-medium" placeholder="Alamat lengkap warga">{{ old('alamat') }}</textarea>
                </div>

                <div class="flex flex-col md:flex-row items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route($role . '.surat-manual.index') }}" class="w-full md:w-auto text-center px-5 py-2.5 text-gray-600 font-bold text-sm bg-gray-100 hover:bg-gray-200 rounded-xl transition-all">
                        Batal
                    </a>
                    <button type="submit" class="w-full md:w-auto px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                        📄 Generate Surat
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
