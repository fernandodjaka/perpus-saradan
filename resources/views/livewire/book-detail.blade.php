<div>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <a href="{{ route('catalog.index') }}" class="btn-premium btn-premium-outline text-xs px-4" wire:navigate>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Katalog
            </a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-6">

        {{-- Toast / Alert message --}}
        @if($message)
            <div x-data="{ show: true }" x-show="show"
                 x-init="setTimeout(() => { show = false; $wire.set('message', '') }, 3500)"
                 x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-1 translate-x-0"
                 class="fixed top-5 right-5 z-[9999] flex items-center gap-3 px-5 py-4 rounded-2xl text-sm font-semibold shadow-2xl max-w-sm"
                 style="{{ $messageType === 'success' ? 'background:linear-gradient(135deg,#059669,#047857);color:white' : 'background:linear-gradient(135deg,#dc2626,#b91c1c);color:white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $messageType === 'success' ? 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' : 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z' }}"/></svg>
                <span class="flex-1">{{ $message }}</span>
                <button @click="show=false;$wire.set('message','')" class="w-6 h-6 rounded-full flex items-center justify-center text-white/70 hover:text-white hover:bg-white/20">✕</button>
            </div>
        @endif

        {{-- Book Info Panel --}}
        <div class="content-card flex flex-col md:flex-row overflow-hidden">
            {{-- Cover panel --}}
            <div class="md:w-[35%] p-6 flex flex-col items-center justify-center relative bg-slate-50 dark:bg-slate-900 border-r border-slate-100 dark:border-slate-800 shrink-0">
                <div class="absolute w-36 h-36 bg-indigo-500/10 dark:bg-indigo-500/5 rounded-full blur-3xl pointer-events-none"></div>

                <div class="w-48 h-72 rounded-2xl overflow-hidden shadow-xl border border-slate-200/50 dark:border-slate-800 z-10 relative">
                    @if($coverUrl = $book->getCoverUrl())
                        <img src="{{ $coverUrl }}" alt="" class="object-cover w-full h-full">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center bg-indigo-50 dark:bg-slate-800">
                            <span class="font-heading font-black text-5xl text-indigo-400 dark:text-indigo-600 uppercase select-none">{{ substr($book->title, 0, 2) }}</span>
                        </div>
                    @endif
                    @if($book->isEbook())
                        <span class="absolute top-3 right-3 badge-premium badge-success text-[8px] uppercase tracking-wide">E-Book</span>
                    @else
                        <span class="absolute top-3 right-3 badge-premium badge-info text-[8px] uppercase tracking-wide">Fisik</span>
                    @endif
                </div>
            </div>

            {{-- Detail panel --}}
            <div class="flex-1 p-6 md:p-8 flex flex-col justify-between gap-6">
                <div class="space-y-4">
                    <div class="space-y-1">
                        <span class="badge-premium badge-info text-[9px] uppercase tracking-wider">{{ $book->category->name }}</span>
                        <h2 class="font-outfit font-black text-2xl md:text-3xl text-slate-800 dark:text-white leading-tight mt-1">{{ $book->title }}</h2>
                        <p class="text-sm text-slate-400 font-medium">Penulis: <span class="text-indigo-600 dark:text-indigo-400 font-semibold">{{ $book->author }}</span></p>
                    </div>

                    {{-- Spec Table Grid --}}
                    <div class="grid grid-cols-2 gap-4 p-4 rounded-xl text-xs border border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/40">
                        <div>
                            <span class="text-[9px] text-slate-400 uppercase tracking-widest font-extrabold block mb-0.5">ISBN</span>
                            <span class="font-bold text-slate-700 dark:text-slate-200 font-mono">{{ $book->isbn }}</span>
                        </div>
                        <div>
                            <span class="text-[9px] text-slate-400 uppercase tracking-widest font-extrabold block mb-0.5">Penerbit</span>
                            <span class="font-bold text-slate-700 dark:text-slate-200">{{ $book->publisher }} ({{ $book->publication_year }})</span>
                        </div>
                        <div>
                            <span class="text-[9px] text-slate-400 uppercase tracking-widest font-extrabold block mb-0.5">Jumlah Halaman</span>
                            <span class="font-bold text-slate-700 dark:text-slate-200">{{ $book->total_pages }} hlm</span>
                        </div>
                        <div>
                            <span class="text-[9px] text-slate-400 uppercase tracking-widest font-extrabold block mb-0.5">Lokasi Rak</span>
                            <span class="font-bold text-slate-700 dark:text-slate-200">{{ $book->shelf->name }}</span>
                        </div>
                    </div>

                    {{-- Synopsis --}}
                    <div class="space-y-2">
                        <h4 class="font-outfit font-bold text-sm text-slate-800 dark:text-white uppercase tracking-wider">Sinopsis Buku</h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">{{ $book->description }}</p>
                    </div>
                </div>

                {{-- Action Bar --}}
                <div class="border-t border-slate-150/40 dark:border-slate-800/40 pt-5 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-1 bg-amber-500/10 px-3 py-1.5 rounded-xl border border-amber-500/20 text-xs">
                        <span class="text-amber-500 font-bold">★</span>
                        <span class="font-bold text-slate-800 dark:text-white">{{ number_format($book->averageRating(), 1) }}</span>
                        <span class="text-[10px] text-slate-400 font-semibold">({{ $reviews->count() }} ulasan)</span>
                    </div>

                    <div class="flex gap-2">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.books.physical', ['category' => 'umum']) }}" class="btn-premium btn-premium-outline text-xs px-4">
                                Kelola Buku
                            </a>
                        @else
                            @if($book->isEbook())
                                <button wire:click="borrowEbook" class="btn-premium btn-premium-emerald text-xs px-5">
                                    Baca E-Book Sekarang
                                </button>
                            @else
                                @if($book->stock > 0)
                                    <button wire:click="requestReservation" class="btn-premium btn-premium-primary text-xs px-5">
                                        Ajukan Peminjaman Fisik
                                    </button>
                                @else
                                    <button wire:click="requestReservation" class="btn-premium btn-premium-danger text-xs px-5 animate-pulse">
                                        Masuk Antrean Reservasi
                                    </button>
                                @endif
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Reviews Section --}}
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            {{-- Write Review form --}}
            <div class="md:col-span-4 space-y-4">
                @if(!auth()->user()->isAdmin())
                    <div class="content-card p-5 space-y-4">
                        <h4 class="font-outfit font-bold text-sm text-slate-800 dark:text-white border-b border-slate-100 dark:border-slate-700 pb-2">Tulis Ulasan Anda</h4>
                        <form wire:submit.prevent="submitReview" class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Rating Buku</label>
                                <div class="flex items-center gap-1.5">
                                    <select wire:model="rating" class="select-premium text-xs w-full">
                                        <option value="5">★★★★★ (5 Bintang)</option>
                                        <option value="4">★★★★☆ (4 Bintang)</option>
                                        <option value="3">★★★☆☆ (3 Bintang)</option>
                                        <option value="2">★★☆☆☆ (2 Bintang)</option>
                                        <option value="1">★☆☆☆☆ (1 Bintang)</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Ulasan</label>
                                <textarea wire:model="reviewText" class="input-premium w-full h-24 text-xs resize-none" placeholder="Bagikan pendapat jujur Anda..."></textarea>
                                @error('reviewText') <span class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</span> @enderror
                            </div>
                            <button type="submit" class="btn-premium btn-premium-primary text-xs w-full justify-center">Kirim Ulasan</button>
                        </form>
                    </div>
                @else
                    <div class="content-card p-5 text-center text-slate-450 text-xs leading-relaxed">
                        Ulasan hanya bisa ditulis oleh anggota aktif perpustakaan.
                    </div>
                @endif
            </div>

            {{-- Reviews List --}}
            <div class="md:col-span-8 space-y-4">
                <h4 class="font-outfit font-bold text-base text-slate-800 dark:text-white">Ulasan Pembaca</h4>

                @forelse($reviews as $rev)
                    <div class="content-card p-5 space-y-3">
                        <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-750 pb-2.5">
                            <div class="flex items-center gap-3">
                                @php
                                    $colors = ['#6366f1','#8b5cf6','#10b981','#f59e0b','#ef4444','#3b82f6'];
                                    $color = $colors[ord(strtolower($rev->student->user->name[0])) % count($colors)];
                                @endphp
                                <div class="avatar-initial text-white text-xs" style="background: {{ $color }}; width:30px;height:30px;border-radius:8px">
                                    {{ strtoupper(substr($rev->student->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h5 class="font-bold text-sm text-slate-800 dark:text-white leading-tight">{{ $rev->student->user->name }}</h5>
                                    <span class="text-[10px] text-slate-400 font-medium">Kelas {{ $rev->student->class }} · {{ $rev->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <div class="flex gap-0.5 text-xs text-amber-500">
                                @for($i=1; $i<=5; $i++)
                                    <span>{{ $i <= $rev->rating ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                        </div>
                        <p class="text-xs text-slate-655 leading-relaxed font-medium">{{ $rev->review_text }}</p>
                    </div>
                @empty
                    <div class="content-card p-10 text-center text-slate-400 text-xs">
                        Belum ada ulasan untuk buku ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
