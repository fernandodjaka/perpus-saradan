<div>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-indigo-600/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div>
                <h1 class="page-title-premium">Katalog Publik Buku</h1>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Jelajahi seluruh koleksi buku fisik dan e-book SMA Negeri 1 Saradan</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Filter and Search Hub --}}
        <div class="content-card p-4 sm:p-5">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-4 items-center">
                {{-- Search Box --}}
                <div class="md:col-span-6 relative">
                    <div class="search-premium">
                        <svg class="w-4 h-4 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari judul buku, penulis, atau ISBN..." class="input-premium pl-10 w-full text-sm"/>
                    </div>
                </div>

                {{-- Category Filter --}}
                <div class="md:col-span-3">
                    <select wire:model.live="category" class="select-premium w-full text-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Type Filter --}}
                <div class="md:col-span-3">
                    <select wire:model.live="type" class="select-premium w-full text-sm">
                        <option value="">Semua Format</option>
                        <option value="physical">Buku Fisik</option>
                        <option value="ebook">E-Book (Digital)</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Books Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @forelse($books as $book)
                @php $coverUrl = $book->getCoverUrl(); @endphp
                <div class="content-card group hover:shadow-md transition-all duration-200 flex flex-col justify-between overflow-hidden">
                    
                    {{-- Cover Area --}}
                    <div class="aspect-[4/3] sm:aspect-[3/4] relative bg-slate-100 dark:bg-slate-800 flex items-center justify-center overflow-hidden shrink-0">
                        @if($coverUrl)
                            <img src="{{ $coverUrl }}" alt="" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full p-4 flex flex-col items-center justify-center text-center bg-gradient-to-br from-indigo-500/10 via-slate-100 to-slate-200 dark:from-indigo-950/40 dark:via-slate-800 dark:to-slate-900 border-b border-slate-200 dark:border-slate-800">
                                <div class="w-12 h-12 rounded-xl bg-indigo-600/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mb-2">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                </div>
                                <span class="font-heading font-bold text-xs text-slate-700 dark:text-slate-300 line-clamp-2">{{ $book->title }}</span>
                            </div>
                        @endif

                        {{-- Format & Availability Badges --}}
                        <div class="absolute top-2.5 right-2.5 flex flex-col gap-1 items-end z-10">
                            @if($book->isEbook())
                                <span class="badge-premium badge-info font-bold text-[10px] shadow-sm">E-Book</span>
                            @else
                                <span class="badge-premium badge-neutral font-bold text-[10px] shadow-sm">Fisik</span>
                            @endif

                            @if(!$book->isAvailable())
                                <span class="badge-premium badge-danger font-bold text-[10px] shadow-sm">Habis</span>
                            @endif
                        </div>
                    </div>

                    {{-- Card Content --}}
                    <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-[11px] font-semibold text-slate-400">
                                <span class="text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">{{ $book->category->name }}</span>
                                <span class="text-slate-500 dark:text-slate-400">Rak {{ $book->shelf->name }}</span>
                            </div>

                            <h4 class="font-heading font-bold text-slate-900 dark:text-white text-sm line-clamp-1 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                {{ $book->title }}
                            </h4>

                            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium truncate">
                                Oleh: {{ $book->author }}
                            </p>

                            @if($book->description)
                                <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 leading-relaxed pt-0.5">
                                    {{ $book->description }}
                                </p>
                            @endif
                        </div>

                        {{-- Footer Metadata --}}
                        <div class="space-y-3">
                            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Rating</span>
                                    <span class="text-amber-500 font-bold flex items-center gap-0.5 mt-0.5">
                                        ★ {{ number_format($book->averageRating(), 1) }}
                                    </span>
                                </div>
                                <div class="text-right">
                                    @if($book->isEbook())
                                        <span class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider block">Digital</span>
                                        <span class="text-emerald-600 dark:text-emerald-400 font-bold mt-0.5 block">Tersedia</span>
                                    @else
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Stok</span>
                                        <span class="text-slate-700 dark:text-slate-300 font-bold mt-0.5 block">{{ $book->stock }} eks</span>
                                    @endif
                                </div>
                            </div>

                            <a href="{{ route('catalog.show', $book->id) }}" class="btn-premium btn-premium-primary text-xs w-full justify-center py-2" wire:navigate>
                                Lihat Detail & Pinjam
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full content-card p-12 text-center">
                    <div class="flex flex-col items-center gap-3 text-slate-400">
                        <svg class="w-12 h-12 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">Buku tidak ditemukan.</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Coba gunakan kata kunci pencarian atau filter yang berbeda.</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="flex justify-center pt-2">
            {{ $books->links() }}
        </div>
    </div>
</div>
