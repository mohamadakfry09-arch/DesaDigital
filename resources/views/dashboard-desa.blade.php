<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - {{ $profil->nama_desa ?? 'Desa Digital' }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans text-gray-900 antialiased">

    <!-- 1. HERO SECTION -->
    <header class="relative bg-cover bg-center h-[500px] flex items-center justify-center" style="background-image: url('https://rent.indo.rent/assets/location-articles/kuningan.webp');">
        <!-- Dark Overlay -->
        <div class="absolute inset-0 bg-black/50"></div>
        
        <!-- Hero Content -->
        <div class="relative z-10 text-center text-white px-4">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight mb-4 drop-shadow-md">
                Selamat Datang di <br class="md:hidden"> {{ $profil->nama_desa ?? 'Desa Digital' }}
            </h1>
            <p class="mt-4 text-lg md:text-xl max-w-2xl mx-auto font-medium mb-8 drop-shadow">
            {{ $profil->visi ?? 'Mewujudkan desa cerdas, mandiri, dan berbudaya melalui inovasi teknologi dan tata kelola digital.' }}
            </p>
            <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                <a href="{{ route('login') }}" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg shadow-lg transition duration-300 transform hover:-translate-y-1">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="w-full sm:w-auto bg-white/20 hover:bg-white/30 backdrop-blur-md border border-white/50 text-white font-semibold py-3 px-8 rounded-lg shadow-lg transition duration-300 transform hover:-translate-y-1">
                    Daftar Warga
                </a>
            </div>
        </div>
    </header>

    <!-- 2. STATISTIK DESA -->
    <section class="py-12 -mt-16 relative z-20">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1 -->
                <div class="bg-white rounded-xl shadow-md p-6 text-center transform transition duration-300 hover:shadow-lg hover:-translate-y-1">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-blue-100 text-blue-600 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($stats['penduduk']) }}</h3>
                    <p class="text-gray-500 font-medium">Jumlah Penduduk</p>
                </div>
                <!-- Card 2 -->
                <div class="bg-white rounded-xl shadow-md p-6 text-center transform transition duration-300 hover:shadow-lg hover:-translate-y-1">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-100 text-green-600 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($stats['kk']) }}</h3>
                    <p class="text-gray-500 font-medium">Kepala Keluarga</p>
                </div>
                <!-- Card 3 -->
                <div class="bg-white rounded-xl shadow-md p-6 text-center transform transition duration-300 hover:shadow-lg hover:-translate-y-1">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-yellow-100 text-yellow-600 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($stats['umkm']) }}</h3>
                    <p class="text-gray-500 font-medium">Potensi UMKM</p>
                </div>
                <!-- Card 4 -->
                <div class="bg-white rounded-xl shadow-md p-6 text-center transform transition duration-300 hover:shadow-lg hover:-translate-y-1">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-purple-100 text-purple-600 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($stats['pengajuan']) }}</h3>
                    <p class="text-gray-500 font-medium">Layanan Selesai</p>
                </div>
            </div>
        </div>
    </section>

    <div class="container mx-auto px-4 max-w-7xl py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- 3. BERITA DESA -->
            <div class="lg:col-span-2">
                <div class="flex items-center justify-between mb-6 border-b border-gray-200 pb-2">
                    <h2 class="text-2xl font-bold text-gray-800 border-b-4 border-blue-500 pb-1">Berita Desa</h2>
                    <a href="#" class="text-blue-600 hover:text-blue-800 font-medium text-sm transition duration-300">Lihat Semua &rarr;</a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($berita as $b)
                        <div class="bg-white rounded-xl shadow-md overflow-hidden transform transition duration-300 hover:shadow-xl hover:-translate-y-1">
                            <img src="{{ $b->gambar ?? 'https://images.unsplash.com/photo-1574686036495-2dfb9f931d87?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80' }}" alt="{{ $b->judul }}" class="w-full h-48 object-cover">
                            <div class="p-5">
                                <div class="text-xs text-gray-500 mb-2 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ \Carbon\Carbon::parse($b->published_at)->format('d M Y') }}
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2"><a href="#" class="hover:text-blue-600 transition">{{ $b->judul }}</a></h3>
                                <p class="text-gray-600 text-sm line-clamp-3 mb-4">{{ $b->ringkasan ?? Str::limit(strip_tags($b->isi), 100) }}</p>
                                <a href="#" class="inline-block text-blue-600 font-semibold text-sm hover:underline">Baca Selengkapnya</a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-gray-50 rounded-xl p-8 text-center text-gray-500 border border-dashed border-gray-300">
                            Belum ada berita terbaru saat ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- 4. PENGUMUMAN -->
            <div>
                <div class="flex items-center justify-between mb-6 border-b border-gray-200 pb-2">
                    <h2 class="text-2xl font-bold text-gray-800 border-b-4 border-yellow-500 pb-1">Pengumuman</h2>
                </div>
                
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="space-y-6">
                        @forelse($pengumuman as $p)
                            <div class="relative pl-6 border-l-2 border-yellow-400 pb-2">
                                <div class="absolute w-3 h-3 bg-yellow-400 rounded-full -left-[7px] top-1"></div>
                                <h4 class="text-md font-bold text-gray-800">{{ $p->judul }}</h4>
                                <div class="text-xs text-gray-500 mt-1 mb-2">{{ \Carbon\Carbon::parse($p->created_at)->format('d M Y') }}</div>
                                <p class="text-sm text-gray-600 line-clamp-3">{{ Str::limit(strip_tags($p->isi), 80) }}</p>
                            </div>
                        @empty
                            <div class="text-center text-gray-500 py-4">
                                Tidak ada pengumuman.
                            </div>
                        @endforelse
                    </div>
                    @if(count($pengumuman) > 0)
                        <div class="mt-6 text-center">
                            <a href="#" class="text-sm text-blue-600 font-semibold hover:underline">Semua Pengumuman</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- 5. POTENSI DESA -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Potensi & Wisata Desa</h2>
                <p class="text-gray-500 max-w-2xl mx-auto">Jelajahi keindahan wisata, produk unggulan UMKM, dan ragam budaya yang menjadikan desa kami istimewa.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($potensi as $pot)
                    <div class="group relative rounded-xl overflow-hidden shadow-md cursor-pointer h-64">
                        <img src="{{ $pot->gambar ?? 'https://images.unsplash.com/photo-1542332213-9b5a5a3fad35?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80' }}" alt="{{ $pot->nama }}" class="w-full h-full object-cover transform transition duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-5">
                            <span class="inline-block px-2 py-1 bg-blue-600 text-white text-xs font-bold rounded-md mb-2 uppercase">{{ $pot->kategori }}</span>
                            <h3 class="text-white font-bold text-lg leading-tight">{{ $pot->nama }}</h3>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-gray-500 py-8">
                        Data potensi desa belum ditambahkan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 6. FOOTER -->
    <footer class="bg-gray-900 text-white pt-16 pb-8 border-t-4 border-blue-600">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-12">
                <!-- Info -->
                <div>
                    <h3 class="text-2xl font-bold tracking-wider uppercase mb-4">{{ $profil->nama_desa ?? 'Desa Digital' }}</h3>
                    <p class="text-gray-400 mb-4 leading-relaxed">
                        Sistem Informasi Desa Digital mempermudah pelayanan masyarakat dan sebagai media informasi resmi pemerintah desa.
                    </p>
                </div>

                <!-- Kontak -->
                <div>
                    <h4 class="text-lg font-bold mb-4 border-b border-gray-700 pb-2">Kontak Kami</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 mr-3 text-blue-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>{{ $profil->kecamatan ?? 'Kecamatan' }}, {{ $profil->kabupaten ?? 'Kabupaten' }}, {{ $profil->provinsi ?? 'Provinsi' }}</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>{{ $profil->telepon ?? '-' }}</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>{{ $profil->email ?? '-' }}</span>
                        </li>
                    </ul>
                </div>

                <!-- Link Cepat -->
                <div>
                    <h4 class="text-lg font-bold mb-4 border-b border-gray-700 pb-2">Akses Cepat</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition duration-300 flex items-center"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg> Login Pengajuan</a></li>
                        <li><a href="{{ route('register') }}" class="text-gray-400 hover:text-white transition duration-300 flex items-center"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg> Daftar Akun Warga</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300 flex items-center"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg> Profil Lengkap Desa</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-gray-800 text-center text-sm text-gray-500 flex flex-col md:flex-row justify-between items-center">
                <p>&copy; {{ date('Y') }} {{ $profil->nama_desa ?? 'Desa Digital' }}. Hak Cipta Dilindungi.</p>
                <div class="mt-4 md:mt-0 space-x-4">
                    <a href="#" class="hover:text-white transition"><span class="sr-only">Facebook</span>FB</a>
                    <a href="#" class="hover:text-white transition"><span class="sr-only">Instagram</span>IG</a>
                    <a href="#" class="hover:text-white transition"><span class="sr-only">Twitter</span>X</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
