<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>E-Library Perpustakaan SMA Negeri 1 Saradan</title>
        <meta name="description" content="Sistem Informasi Perpustakaan Digital SMA Negeri 1 Saradan (SMANSAR). Akses katalog koleksi buku fisik dan e-book online.">
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet" />

        <!-- Scripts & Styling -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>
            (function () {
                var saved = localStorage.getItem('theme') || 'light';
                if (saved === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            })();
            function toggleTheme() {
                var isDark = document.documentElement.classList.toggle('dark');
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
            }
        </script>
    </head>
    <body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 antialiased selection:bg-indigo-500 selection:text-white">

        <!-- Header Navigation -->
        <header class="sticky top-0 z-40 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                
                <!-- Logo -->
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-lg bg-indigo-600 flex items-center justify-center text-white shadow-sm font-bold text-lg">
                        S
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading font-bold text-base text-slate-900 dark:text-white leading-none">E-Library</span>
                        <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400">SMAN 1 Saradan</span>
                    </div>
                </a>

                <!-- Nav Links & Actions -->
                <div class="flex items-center gap-3">
                    <!-- Dark Mode Toggle -->
                    <button onclick="toggleTheme()" type="button" class="w-9 h-9 rounded-lg border border-slate-200 dark:border-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" title="Beralih Mode Theme">
                        <svg class="w-4 h-4 hidden dark:block text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <svg class="w-4 h-4 block dark:hidden text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    </button>

                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-premium btn-premium-primary">
                            Dashboard
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-premium btn-premium-outline">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-premium btn-premium-primary">
                                Daftar Siswa
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="relative pt-16 pb-20 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 dark:bg-indigo-950/60 border border-indigo-100 dark:border-indigo-900 text-indigo-700 dark:text-indigo-300 text-xs font-semibold mb-6">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 dark:bg-indigo-400"></span>
                    Perpustakaan Digital Terintegrasi
                </div>
                
                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl text-slate-900 dark:text-white tracking-tight leading-tight max-w-4xl mx-auto">
                    Pusat Literasi & Koleksi Buku Digital <span class="text-indigo-600 dark:text-indigo-400">SMAN 1 Saradan</span>
                </h1>

                <p class="mt-5 text-base sm:text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                    Temukan ribuan koleksi buku pelajaran, ensiklopedia, modul siswa, hingga e-book interaktif yang dapat diakses secara cepat dan mudah.
                </p>

                <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                    @auth
                        <a href="{{ route('catalog.index') }}" class="btn-premium btn-premium-primary px-6 py-2.5 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            Jelajahi Katalog Buku
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-premium btn-premium-primary px-6 py-2.5 text-sm">
                            Masuk Akun Siswa
                        </a>
                        <a href="{{ route('login') }}" class="btn-premium btn-premium-outline px-6 py-2.5 text-sm">
                            Katalog Buku Umum
                        </a>
                    @endauth
                </div>

                <!-- Stats Overview Grid -->
                <div class="mt-14 grid grid-cols-2 md:grid-cols-3 gap-4 max-w-3xl mx-auto">
                    <div class="content-card p-5 text-center">
                        <div class="font-heading font-extrabold text-2xl text-slate-900 dark:text-white">{{ number_format($totalBooks) }}</div>
                        <div class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-1">Buku Physical & Paket</div>
                    </div>
                    <div class="content-card p-5 text-center">
                        <div class="font-heading font-extrabold text-2xl text-indigo-600 dark:text-indigo-400">{{ number_format($totalEbooks) }}</div>
                        <div class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-1">Koleksi E-Book PDF</div>
                    </div>
                    <div class="content-card p-5 text-center col-span-2 md:col-span-1">
                        <div class="font-heading font-extrabold text-2xl text-emerald-600 dark:text-emerald-400">24/7</div>
                        <div class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-1">Akses Perpustakaan Online</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Feature Section -->
        <section class="py-16 bg-white dark:bg-slate-900 border-y border-slate-200/80 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12">
                    <h2 class="font-heading font-bold text-2xl sm:text-3xl text-slate-900 dark:text-white">Layanan Perpustakaan Digital</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">Didesain khusus untuk memudahkan kegiatan belajar mengajar siswa dan guru SMAN 1 Saradan.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="content-card p-6">
                        <div class="w-10 h-10 rounded-lg bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <h3 class="font-heading font-semibold text-lg text-slate-900 dark:text-white mb-2">Katalog Buku Terstruktur</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Pencarian mudah berdasarkan judul, ISBN, pengarang, kategori umum, maupun buku paket sesuai tingkatan kelas.</p>
                    </div>

                    <div class="content-card p-6">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <h3 class="font-heading font-semibold text-lg text-slate-900 dark:text-white mb-2">Built-in E-Book Reader</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Membaca buku PDF secara langsung melalui browser tanpa memerlukan aplikasi tambahan dengan penanda halaman otomatis.</p>
                    </div>

                    <div class="content-card p-6">
                        <div class="w-10 h-10 rounded-lg bg-violet-50 dark:bg-violet-950 text-violet-600 dark:text-violet-400 flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-6 0h6"/></svg>
                        </div>
                        <h3 class="font-heading font-semibold text-lg text-slate-900 dark:text-white mb-2">Kartu Anggota & Barcode</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Kartu digital siswa lengkap dengan kode NISN & Barcode unik untuk proses peminjaman yang aman di meja sirkulasi.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Books Preview -->
        @if(isset($featuredBooks) && $featuredBooks->count() > 0)
        <section class="py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                    <div>
                        <h2 class="font-heading font-bold text-2xl text-slate-900 dark:text-white">Koleksi Terbaru</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Buku pelajaran dan referensi yang baru saja ditambahkan</p>
                    </div>
                    @auth
                    <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline inline-flex items-center gap-1">
                        Lihat Semua Katalog &rarr;
                    </a>
                    @endauth
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach($featuredBooks as $b)
                        <div class="content-card overflow-hidden flex flex-col group">
                            <div class="aspect-[3/4] bg-slate-100 dark:bg-slate-800 relative overflow-hidden flex items-center justify-center">
                                @if($coverUrl = $b->getCoverUrl())
                                    <img src="{{ $coverUrl }}" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                                @else
                                    <div class="p-4 text-center">
                                        <svg class="w-10 h-10 text-slate-300 dark:text-slate-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                        <span class="text-xs font-medium text-slate-400 line-clamp-2">{{ $b->title }}</span>
                                    </div>
                                @endif
                                
                                @if($b->isEbook())
                                    <span class="absolute top-2 right-2 badge-premium badge-info shadow-sm">E-Book</span>
                                @endif
                            </div>
                            <div class="p-4 flex-1 flex flex-col justify-between">
                                <div>
                                    <span class="text-[11px] font-medium text-slate-400 uppercase tracking-wider block mb-1">{{ $b->category->name ?? 'Umum' }}</span>
                                    <h4 class="font-heading font-semibold text-sm text-slate-900 dark:text-white line-clamp-2 group-hover:text-indigo-600 transition-colors">{{ $b->title }}</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 line-clamp-1">{{ $b->author }}</p>
                                </div>
                                @auth
                                <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                                    <span class="text-xs font-medium {{ $b->stock > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400' }}">
                                        {{ $b->stock > 0 ? 'Tersedia' : 'Habis' }}
                                    </span>
                                    <a href="{{ route('catalog.show', $b->id) }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">Detail &rarr;</a>
                                </div>
                                @endauth
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- Footer -->
        <footer class="bg-slate-900 text-slate-400 text-xs py-10 border-t border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <span class="font-heading font-bold text-sm text-white">Perpustakaan SMA Negeri 1 Saradan</span>
                    <p class="mt-1 text-slate-500">Jl. Raya Saradan No. 1, Saradan, Kab. Madiun, Jawa Timur</p>
                </div>
                <div class="text-slate-500">
                    &copy; {{ date('Y') }} SMANSAR E-Library. All rights reserved.
                </div>
            </div>
        </footer>

    </body>
</html>
