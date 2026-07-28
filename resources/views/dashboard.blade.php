<x-app-layout>
    <x-slot name="header">
        @if(auth()->user()->isAdmin())
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title-premium">Dashboard Administrator</h1>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Ringkasan aktivitas sirkulasi dan koleksi perpustakaan</p>
                    </div>
                </div>

                <div class="hidden sm:flex items-center gap-2">
                    <span class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Sistem Aktif
                    </span>
                </div>
            </div>
        @else
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="font-heading font-extrabold text-2xl text-slate-900 dark:text-white">Beranda Saya</h1>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Selamat datang di Perpustakaan Digital SMA Negeri 1 Saradan</p>
                </div>
                <a href="{{ route('catalog.index') }}" class="btn-premium btn-premium-primary text-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Cari Buku
                </a>
            </div>
        @endif
    </x-slot>

    @if(session('success'))
        <div class="mb-5 flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-5 flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    @if(auth()->user()->isAdmin())
    {{-- ==================== ADMIN DASHBOARD ==================== --}}

        {{-- Metrics Overview --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

            {{-- Stat: Total Koleksi --}}
            <div class="stat-card-premium">
                <div class="flex items-center justify-between mb-3">
                    <span class="stat-label">Total Koleksi</span>
                    <div class="stat-icon bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                </div>
                <div class="stat-value">{{ number_format($totalBooks) }}</div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Buku Fisik & E-Book</p>
            </div>

            {{-- Stat: Dipinjam Aktif --}}
            <div class="stat-card-premium">
                <div class="flex items-center justify-between mb-3">
                    <span class="stat-label">Dipinjam Aktif</span>
                    <div class="stat-icon bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                </div>
                <div class="stat-value text-emerald-600 dark:text-emerald-400">{{ number_format($activeBorrows) }}</div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Transaksi Berjalan</p>
            </div>

            {{-- Stat: Antrean Reservasi --}}
            <div class="stat-card-premium">
                <div class="flex items-center justify-between mb-3">
                    <span class="stat-label">Reservasi Pending</span>
                    <div class="stat-icon bg-amber-50 dark:bg-amber-950 text-amber-600 dark:text-amber-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="stat-value text-amber-600 dark:text-amber-400">{{ number_format($activeReservations) }}</div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Perlu Persetujuan</p>
            </div>

            {{-- Stat: Total Siswa --}}
            <div class="stat-card-premium">
                <div class="flex items-center justify-between mb-3">
                    <span class="stat-label">Siswa Terdaftar</span>
                    <div class="stat-icon bg-violet-50 dark:bg-violet-950 text-violet-600 dark:text-violet-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                </div>
                <div class="stat-value">{{ number_format(\App\Models\Student::count()) }}</div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Anggota Aktif</p>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6 p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300">
                <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Pintasan Cepat Admin:
            </div>
            <div class="flex flex-wrap gap-2.5">
                <a href="{{ route('admin.circulation') }}" class="btn-premium btn-premium-primary text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    Kelola Sirkulasi
                </a>
                <a href="{{ route('admin.books.physical', ['category' => 'buku-paket']) }}" class="btn-premium btn-premium-outline text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Buku Fisik
                </a>
                <a href="{{ route('admin.students') }}" class="btn-premium btn-premium-outline text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Kelola Siswa
                </a>
                <a href="{{ route('admin.export.books') }}" target="_blank" class="btn-premium btn-premium-outline text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Ekspor Excel
                </a>
            </div>
        </div>

        {{-- Recent Circulation Table --}}
        <div class="content-card">
            <div class="content-card-header">
                <div>
                    <h2 class="font-heading font-bold text-base text-slate-900 dark:text-white">Aktivitas Sirkulasi Terbaru</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Daftar transaksi peminjaman dan pengembalian buku</p>
                </div>
                <a href="{{ route('admin.circulation') }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="table-premium w-full">
                    <thead>
                        <tr>
                            <th>Peminjam (Siswa)</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Batas Waktu</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBorrows as $borrow)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($borrow->student->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-900 dark:text-white text-xs">{{ $borrow->student->user->name }}</p>
                                            <p class="text-[11px] text-slate-500 dark:text-slate-400 font-mono">NISN: {{ $borrow->student->nisn }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="font-semibold text-slate-800 dark:text-slate-200 text-xs line-clamp-1">{{ $borrow->book->title }}</p>
                                    <p class="text-[11px] text-slate-400 font-mono">{{ $borrow->book->isbn }}</p>
                                </td>
                                <td class="text-xs font-medium text-slate-600 dark:text-slate-400">
                                    {{ $borrow->borrow_date->format('d M Y') }}
                                </td>
                                <td class="text-xs font-medium text-slate-600 dark:text-slate-400">
                                    {{ $borrow->due_date->format('d M Y') }}
                                </td>
                                <td>
                                    @if($borrow->status === 'returned')
                                        <span class="badge-premium badge-success">Dikembalikan</span>
                                    @elseif($borrow->status === 'late')
                                        <span class="badge-premium badge-danger">Terlambat</span>
                                    @else
                                        <span class="badge-premium badge-info">Dipinjam</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-12 text-slate-400 text-xs">Belum ada aktivitas peminjaman terbaru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @else
    {{-- ==================== STUDENT DASHBOARD ==================== --}}
        <div class="max-w-7xl mx-auto space-y-6">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                {{-- Left Column: Member Card + Status --}}
                <div class="lg:col-span-4 space-y-5">
                    
                    <!-- Digital Card -->
                    <div class="content-card p-6 bg-slate-900 text-white relative overflow-hidden border-slate-800 shadow-lg">
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <span class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest block">KARTU ANGGOTA DIGITAL</span>
                                <span class="font-heading font-extrabold text-sm text-white">E-LIBRARY SMANSAR</span>
                            </div>
                            <div class="w-8 h-8 rounded-lg bg-indigo-600/30 text-indigo-400 flex items-center justify-center font-bold text-xs">
                                S
                            </div>
                        </div>

                        <div class="flex items-center gap-3.5 mb-6">
                            <div class="w-12 h-12 rounded-xl bg-indigo-600 text-white font-extrabold text-base flex items-center justify-center uppercase shrink-0">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="font-heading font-bold text-base text-white leading-tight">{{ auth()->user()->name }}</h3>
                                <p class="text-xs text-slate-400">NISN: {{ auth()->user()->student?->nisn }}</p>
                                <p class="text-[11px] text-indigo-300 font-medium mt-0.5">{{ auth()->user()->student?->class }}</p>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
                            <span class="text-xs font-mono bg-slate-800 px-2.5 py-1 rounded-md text-slate-300">
                                {{ auth()->user()->student?->nisn }}
                            </span>
                            <span class="badge-premium badge-success text-[10px]">Siswa Aktif</span>
                        </div>
                    </div>

                    <!-- Status Box -->
                    <div class="content-card p-5 space-y-3">
                        <h4 class="font-heading font-semibold text-sm text-slate-900 dark:text-white pb-3 border-b border-slate-200/80 dark:border-slate-800">Status Peminjaman</h4>
                        <div class="flex justify-between items-center py-1 text-xs">
                            <span class="text-slate-600 dark:text-slate-400">Sedang Dipinjam</span>
                            <span class="badge-premium badge-info font-bold">{{ $activeBorrowsCount }} Buku</span>
                        </div>
                        <div class="flex justify-between items-center py-1 text-xs">
                            <span class="text-slate-600 dark:text-slate-400">Antrean Reservasi</span>
                            <span class="badge-premium badge-warning font-bold">{{ $activeReservationsCount }} Buku</span>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Borrows & History --}}
                <div class="lg:col-span-8 space-y-6">
                    
                    <!-- Active Borrows -->
                    <div class="content-card">
                        <div class="content-card-header">
                            <h2 class="font-heading font-bold text-base text-slate-900 dark:text-white">Buku Sedang Dipinjam</h2>
                            <a href="{{ route('catalog.index') }}" class="btn-premium btn-premium-primary text-xs">Cari Buku Lagi</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="table-premium w-full">
                                <thead>
                                    <tr>
                                        <th>Buku</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Batas Waktu</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($myActiveBorrows as $borrow)
                                        <tr>
                                            <td>
                                                <p class="font-semibold text-slate-900 dark:text-white text-xs">{{ $borrow->book->title }}</p>
                                                @if($borrow->book->isEbook())
                                                    <span class="badge-premium badge-info text-[9px] mt-1">E-Book</span>
                                                @endif
                                            </td>
                                            <td class="text-xs text-slate-600 dark:text-slate-400">{{ $borrow->borrow_date->format('d M Y') }}</td>
                                            <td class="text-xs text-slate-600 dark:text-slate-400">{{ $borrow->due_date->format('d M Y') }}</td>
                                            <td>
                                                @if($borrow->book->isEbook())
                                                    <div class="flex items-center gap-2">
                                                        <a href="{{ route('ebook.read', $borrow->book->id) }}" class="btn-premium btn-premium-emerald text-xs py-1 px-3">Baca</a>
                                                        <form action="{{ route('ebook.finish', $borrow->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn-premium btn-premium-outline text-xs py-1 px-3">Selesai</button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <span class="text-xs text-slate-400 font-medium">Kembalikan ke petugas</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center py-10 text-slate-400 text-xs">Tidak ada peminjaman aktif saat ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Recommended Books -->
                    <div>
                        <h2 class="font-heading font-bold text-lg text-slate-900 dark:text-white mb-4">Rekomendasi Buku</h2>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            @foreach($recommendedBooks as $recBook)
                                <a href="{{ route('catalog.show', $recBook->id) }}" class="content-card group hover:shadow-md transition-all block overflow-hidden">
                                    <div class="aspect-[3/4] bg-slate-100 dark:bg-slate-800 flex items-center justify-center overflow-hidden">
                                        @if($coverUrl = $recBook->getCoverUrl())
                                            <img src="{{ $coverUrl }}" alt="" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
                                        @else
                                            <div class="p-3 text-center">
                                                <svg class="w-8 h-8 text-slate-300 dark:text-slate-600 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                                <span class="text-xs font-semibold text-slate-400 line-clamp-2">{{ $recBook->title }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-3">
                                        <span class="text-[10px] font-semibold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider block mb-1">{{ $recBook->category->name }}</span>
                                        <h4 class="font-heading font-semibold text-xs text-slate-900 dark:text-white line-clamp-1 group-hover:text-indigo-600 transition-colors">{{ $recBook->title }}</h4>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">{{ $recBook->author }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @endif
</x-app-layout>
