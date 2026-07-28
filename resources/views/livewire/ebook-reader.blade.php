<div>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('catalog.show', $book->id) }}" class="btn-premium btn-premium-outline text-xs px-4" wire:navigate>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Tutup Pembaca
                </a>
                @if(!auth()->user()->isAdmin())
                    <form action="{{ route('ebook.finish', $borrowId) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="btn-premium btn-premium-primary text-xs px-4">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Selesai Membaca
                        </button>
                    </form>
                @endif
            </div>

            <div class="text-center hidden sm:block">
                <span class="text-[9px] uppercase tracking-widest text-indigo-500 font-extrabold">Digital Reader Hub</span>
                <h4 class="font-outfit font-black text-slate-800 dark:text-white text-sm mt-0.5 leading-none">{{ $book->title }}</h4>
            </div>

            <div>
                <span class="badge-premium badge-info text-[9px] uppercase tracking-wide">{{ $book->category->name }}</span>
            </div>
        </div>
    </x-slot>
    <div class="py-8 bg-slate-950 min-h-screen flex items-center justify-center relative overflow-hidden">
        {{-- Custom background blurs --}}
        <div class="absolute w-[30rem] h-[30rem] bg-indigo-500/5 rounded-full blur-3xl pointer-events-none top-10 left-10"></div>
        <div class="absolute w-[30rem] h-[30rem] bg-violet-500/5 rounded-full blur-3xl pointer-events-none bottom-10 right-10"></div>

        <div class="max-w-5xl w-full mx-auto sm:px-6 lg:px-8 space-y-5 px-4 z-10">
            
            {{-- Copyright Alert --}}
            <div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 p-4 rounded-2xl flex flex-col sm:flex-row items-center justify-between text-slate-400 text-xs shadow-xl gap-3">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span class="font-medium text-center sm:text-left">Mode pembacaan aman aktif. Hak cipta dilindungi undang-undang.</span>
                </div>
                <span class="text-[10px] text-slate-500 uppercase tracking-wider font-bold shrink-0">Penulis: {{ $book->author }}</span>
            </div>

            {{-- PDF Reader Frame --}}
            <div class="bg-slate-900/40 p-2 rounded-3xl border border-slate-800 shadow-2xl relative">
                {{-- Dynamic Watermark --}}
                <div class="absolute inset-0 pointer-events-none flex items-center justify-center select-none opacity-[0.02] z-20">
                    <span class="text-3xl md:text-5xl font-outfit font-black text-white tracking-widest uppercase select-none">E-LIBRARY {{ auth()->user()->student?->nisn ?? 'ADMIN' }}</span>
                </div>
                
                <iframe 
                    src="{{ asset('storage/' . $book->pdf_file) }}#toolbar=0&navpanes=0&statusbar=0" 
                    class="w-full h-[78vh] border-0 rounded-2xl shadow-inner select-none relative z-10"
                    style="-webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; user-select: none;"
                    oncontextmenu="return false;"
                ></iframe>
            </div>

        </div>
    </div>
</div>
