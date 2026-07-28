<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }
}; ?>

<div>
    @if(auth()->user()->isAdmin())
        {{-- ============================================================ --}}
        {{-- ADMIN SIDEBAR — Sleek Quartz Dark Layout                     --}}
        {{-- ============================================================ --}}
        <aside class="hidden md:flex flex-col w-64 h-screen sticky top-0 shrink-0 admin-sidebar z-40">

            {{-- Brand Header --}}
            <div class="flex items-center gap-3 px-5 h-16 shrink-0 border-b border-slate-800/80">
                <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-extrabold text-sm shadow-md shadow-indigo-600/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <div class="font-heading font-extrabold text-sm text-white tracking-wide">E-LIBRARY</div>
                    <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest leading-none mt-0.5">SMAN 1 SARADAN</div>
                </div>
            </div>

            {{-- Navigation Items --}}
            <nav class="flex-1 py-5 px-3 space-y-1 overflow-y-auto">

                <div class="pb-1">
                    <span class="sidebar-group-label">Utama</span>
                </div>

                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}" wire:navigate
                   class="sidebar-item {{ request()->routeIs('dashboard') ? 'sidebar-item-active' : '' }}">
                    <svg class="w-4.5 h-4.5" style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                {{-- Sirkulasi --}}
                @php $pendingCount = \App\Models\Reservation::where('status','pending')->count(); @endphp
                <a href="{{ route('admin.circulation') }}" wire:navigate
                   class="sidebar-item {{ request()->routeIs('admin.circulation') ? 'sidebar-item-active' : '' }}">
                    <svg style="width:18px;height:18px;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                    <span class="flex-1">Sirkulasi</span>
                    @if($pendingCount > 0)
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-500 text-white min-w-[20px] text-center">{{ $pendingCount }}</span>
                    @endif
                </a>

                {{-- Katalog Publik --}}
                <a href="{{ route('catalog.index') }}" wire:navigate
                   class="sidebar-item {{ request()->routeIs('catalog.*') ? 'sidebar-item-active' : '' }}">
                    <svg style="width:18px;height:18px;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span>Katalog Publik</span>
                </a>

                {{-- Group: Koleksi Buku --}}
                <div class="pt-5 pb-1">
                    <span class="sidebar-group-label">Kelola Koleksi</span>
                </div>

                <a href="{{ route('admin.books.physical', ['category' => 'buku-paket']) }}"
                   class="sidebar-item {{ request()->routeIs('admin.books.physical') && request()->query('category') === 'buku-paket' ? 'sidebar-item-active' : '' }}">
                    <svg style="width:17px;height:17px;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    <span>Buku Paket Siswa</span>
                </a>

                <a href="{{ route('admin.books.physical', ['category' => 'umum']) }}"
                   class="sidebar-item {{ request()->routeIs('admin.books.physical') && request()->query('category') !== 'buku-paket' ? 'sidebar-item-active' : '' }}">
                    <svg style="width:17px;height:17px;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span>Buku Umum & Novel</span>
                </a>

                <a href="{{ route('admin.books.ebook') }}"
                   class="sidebar-item {{ request()->routeIs('admin.books.ebook') ? 'sidebar-item-active' : '' }}">
                    <svg style="width:18px;height:18px;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span>Digital E-Book</span>
                </a>

                {{-- Group: Data Master --}}
                <div class="pt-5 pb-1">
                    <span class="sidebar-group-label">Data Pengguna & Kelas</span>
                </div>

                <a href="{{ route('admin.classrooms') }}" wire:navigate
                   class="sidebar-item {{ request()->routeIs('admin.classrooms') ? 'sidebar-item-active' : '' }}">
                    <svg style="width:18px;height:18px;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>Data Kelas</span>
                </a>

                <a href="{{ route('admin.students') }}" wire:navigate
                   class="sidebar-item {{ request()->routeIs('admin.students') ? 'sidebar-item-active' : '' }}">
                    <svg style="width:18px;height:18px;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span>Data Siswa</span>
                </a>

            </nav>

            {{-- Sidebar Footer: Admin Profile & Theme Switcher --}}
            <div class="shrink-0 p-3 border-t border-slate-800/80 bg-slate-950/40">
                <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-slate-900/60 border border-slate-800">
                    <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold text-xs shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-slate-400 truncate">Administrator</p>
                    </div>

                    {{-- Theme toggle --}}
                    <div x-data="{
                        t: localStorage.getItem('theme') || 'light',
                        toggle() {
                            this.t = this.t === 'light' ? 'dark' : 'light';
                            localStorage.setItem('theme', this.t);
                            if (this.t === 'dark') {
                                document.documentElement.classList.add('dark');
                            } else {
                                document.documentElement.classList.remove('dark');
                            }
                        }
                    }">
                        <button @click="toggle()" title="Beralih Mode Theme"
                            class="w-7 h-7 rounded-lg flex items-center justify-center bg-slate-800 text-slate-400 hover:text-white transition-colors">
                            <svg x-show="t==='light'" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                            <svg x-show="t==='dark'" class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex gap-2 mt-2 px-0.5">
                    <a href="{{ route('profile') }}" wire:navigate
                       class="flex-1 text-center py-1.5 rounded-lg text-[11px] font-semibold text-slate-400 bg-slate-900/60 hover:bg-slate-800 hover:text-white transition-colors">
                        Profil
                    </a>
                    <button wire:click="logout"
                        class="flex-1 py-1.5 rounded-lg text-[11px] font-semibold text-rose-400 bg-rose-950/30 hover:bg-rose-900/50 transition-colors">
                        Keluar
                    </button>
                </div>
            </div>
        </aside>

        {{-- Mobile Topbar --}}
        <div class="md:hidden flex items-center justify-between px-4 h-14 sticky top-0 z-40 bg-slate-950 border-b border-slate-800">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold text-xs">
                    S
                </div>
                <span class="font-heading font-extrabold text-sm text-white tracking-wide">SMANSAR E-Library</span>
            </div>
            <button @click="open = !open" class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-800 text-slate-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Drawer Overlay --}}
        <div x-show="open" class="md:hidden fixed inset-0 z-50 flex" style="display: none">
            <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm" @click="open = false"></div>
            <div class="relative flex flex-col max-w-[270px] w-full admin-sidebar">

                <div class="flex items-center justify-between px-5 h-16 border-b border-slate-800">
                    <span class="font-heading font-extrabold text-sm text-white">E-LIBRARY</span>
                    <button @click="open = false" class="w-7 h-7 flex items-center justify-center rounded-lg bg-slate-800 text-slate-400">✕</button>
                </div>

                <nav class="flex-1 py-4 px-3 space-y-1 overflow-y-auto">
                    <a href="{{ route('dashboard') }}" wire:navigate @click="open=false"
                       class="sidebar-item {{ request()->routeIs('dashboard') ? 'sidebar-item-active' : '' }}">
                        <svg style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"/></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.circulation') }}" wire:navigate @click="open=false"
                       class="sidebar-item {{ request()->routeIs('admin.circulation') ? 'sidebar-item-active' : '' }}">
                        <svg style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        <span>Sirkulasi</span>
                    </a>
                    <a href="{{ route('catalog.index') }}" wire:navigate @click="open=false"
                       class="sidebar-item {{ request()->routeIs('catalog.*') ? 'sidebar-item-active' : '' }}">
                        <svg style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span>Katalog Publik</span>
                    </a>
                    <div class="pt-4 pb-1"><span class="sidebar-group-label">Koleksi</span></div>
                    <a href="{{ route('admin.books.physical', ['category' => 'buku-paket']) }}" @click="open=false"
                       class="sidebar-item {{ request()->routeIs('admin.books.physical') && request()->query('category')==='buku-paket' ? 'sidebar-item-active' : '' }}">
                        <span>Buku Paket</span>
                    </a>
                    <a href="{{ route('admin.books.physical', ['category' => 'umum']) }}" @click="open=false"
                       class="sidebar-item {{ request()->routeIs('admin.books.physical') && request()->query('category')!=='buku-paket' ? 'sidebar-item-active' : '' }}">
                        <span>Buku Umum & Novel</span>
                    </a>
                    <a href="{{ route('admin.books.ebook') }}" @click="open=false"
                       class="sidebar-item {{ request()->routeIs('admin.books.ebook') ? 'sidebar-item-active' : '' }}">
                        <span>Digital E-Book</span>
                    </a>
                    <div class="pt-4 pb-1"><span class="sidebar-group-label">Data Master</span></div>
                    <a href="{{ route('admin.classrooms') }}" wire:navigate @click="open=false"
                       class="sidebar-item {{ request()->routeIs('admin.classrooms') ? 'sidebar-item-active' : '' }}">
                        <span>Data Kelas</span>
                    </a>
                    <a href="{{ route('admin.students') }}" wire:navigate @click="open=false"
                       class="sidebar-item {{ request()->routeIs('admin.students') ? 'sidebar-item-active' : '' }}">
                        <span>Data Siswa</span>
                    </a>
                </nav>

                <div class="p-3 border-t border-slate-800">
                    <button wire:click="logout" class="w-full py-2 rounded-lg text-xs font-semibold text-rose-400 bg-rose-950/40">
                        Keluar Akun
                    </button>
                </div>
            </div>
        </div>

    @else
        {{-- ============================================================ --}}
        {{-- STUDENT HORIZONTAL NAV                                        --}}
        {{-- ============================================================ --}}
        <nav x-data="{ open: false }" class="sticky top-0 z-40 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center gap-6">
                        <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold">
                                S
                            </div>
                            <div class="hidden sm:block">
                                <div class="font-heading font-extrabold text-sm text-slate-900 dark:text-white">E-LIBRARY</div>
                                <div class="text-[9px] font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-widest leading-none">SMAN 1 SARADAN</div>
                            </div>
                        </a>

                        <div class="hidden sm:flex items-center gap-1">
                            <a href="{{ route('dashboard') }}" wire:navigate
                               class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-950/50 dark:text-indigo-400' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800' }}">
                                Beranda
                            </a>
                            <a href="{{ route('catalog.index') }}" wire:navigate
                               class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('catalog.*') ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-950/50 dark:text-indigo-400' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800' }}">
                                Katalog Buku
                            </a>
                        </div>
                    </div>

                    <div class="hidden sm:flex items-center gap-3">
                        <div x-data="{
                            t: localStorage.getItem('theme') || 'light',
                            toggle() {
                                this.t = this.t === 'light' ? 'dark' : 'light';
                                localStorage.setItem('theme', this.t);
                                if (this.t === 'dark') { document.documentElement.classList.add('dark'); }
                                else { document.documentElement.classList.remove('dark'); }
                            }
                        }">
                            <button @click="toggle()" class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                                <svg x-show="t==='light'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                                <svg x-show="t==='dark'" class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
                            </button>
                        </div>

                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800">
                                    <div class="w-7 h-7 rounded-md bg-indigo-600 text-white text-xs font-bold flex items-center justify-center">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ auth()->user()->name }}</span>
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile')" wire:navigate>{{ __('Profil') }}</x-dropdown-link>
                                <button wire:click="logout" class="w-full text-start">
                                    <x-dropdown-link>{{ __('Keluar') }}</x-dropdown-link>
                                </button>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <div class="flex items-center sm:hidden">
                        <button @click="open = !open" class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 dark:border-slate-800 text-slate-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                <div class="px-4 py-3 space-y-1">
                    <a href="{{ route('dashboard') }}" wire:navigate @click="open=false"
                       class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-800 dark:text-white">Beranda</a>
                    <a href="{{ route('catalog.index') }}" wire:navigate @click="open=false"
                       class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-800 dark:text-white">Katalog Buku</a>
                </div>
                <div class="px-4 pb-4 pt-2 border-t border-slate-200 dark:border-slate-800 flex gap-2">
                    <a href="{{ route('profile') }}" wire:navigate @click="open=false" class="flex-1 text-center py-2 rounded-lg text-xs font-bold border border-slate-200">Profil</a>
                    <button wire:click="logout" class="flex-1 py-2 rounded-lg text-xs font-bold bg-rose-50 text-rose-600">Keluar</button>
                </div>
            </div>
        </nav>
    @endif
</div>
