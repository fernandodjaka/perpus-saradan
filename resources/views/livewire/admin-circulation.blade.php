<div>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg,rgba(99,102,241,0.12),rgba(139,92,246,0.12))">
                <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                </svg>
            </div>
            <div>
                <h1 class="page-title-premium">Sirkulasi Perpustakaan</h1>
                <p class="text-xs text-slate-400 dark:text-slate-600 font-medium">Peminjaman, pengembalian & reservasi buku</p>
            </div>
        </div>
    </x-slot>

    {{-- Toast Notification --}}
    @if($message)
        <div x-data="{ show: true }" x-show="show"
             x-init="setTimeout(() => { show = false; $wire.set('message', '') }, 3500)"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-8"
             x-transition:enter-end="opacity-1 translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-1" x-transition:leave-end="opacity-0"
             class="fixed top-5 right-5 z-[9999] flex items-center gap-3 px-5 py-4 rounded-2xl text-sm font-semibold shadow-2xl max-w-sm"
             style="{{ $messageType === 'success' ? 'background: linear-gradient(135deg,#059669,#047857); color: white;' : 'background: linear-gradient(135deg,#dc2626,#b91c1c); color: white;' }}">
            @if($messageType === 'success')
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            @else
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            @endif
            <span class="flex-1">{{ $message }}</span>
            <button @click="show = false; $wire.set('message', '')" class="w-6 h-6 flex items-center justify-center rounded-full text-white/70 hover:text-white hover:bg-white/20 transition-all">✕</button>
        </div>
    @endif

    <div class="max-w-4xl mx-auto space-y-5">

        {{-- Export Actions Bar --}}
        <div class="content-card p-4 flex flex-col sm:flex-row justify-between items-center gap-3">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl flex items-center justify-center" style="background:rgba(16,185,129,0.1)">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <span class="text-sm font-bold text-slate-600 dark:text-slate-400">Arsip & Laporan Sirkulasi</span>
            </div>
            <div class="flex gap-2.5">
                <a href="{{ route('admin.export.circulations', ['status' => 'borrowed']) }}" target="_blank" class="btn-premium btn-premium-outline text-xs px-4">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Ekspor Aktif
                </a>
                <a href="{{ route('admin.export.circulations', ['status' => 'all']) }}" target="_blank" class="btn-premium btn-premium-primary text-xs px-4">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Ekspor Semua Riwayat
                </a>
            </div>
        </div>

        {{-- iOS-style Segmented Control Tabs --}}
        <div class="segmented-control">
            <button wire:click="$set('activeTab','borrow')"
                class="segmented-tab {{ $activeTab === 'borrow' ? 'segmented-tab-active' : '' }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"/></svg>
                Peminjaman Baru
            </button>
            <button wire:click="$set('activeTab','return')"
                class="segmented-tab {{ $activeTab === 'return' ? 'segmented-tab-active' : '' }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Pengembalian
            </button>
            <button wire:click="$set('activeTab','class_borrow')"
                class="segmented-tab {{ $activeTab === 'class_borrow' ? 'segmented-tab-active' : '' }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Peminjaman Kelas
            </button>
            <button wire:click="$set('activeTab','reservations')"
                class="segmented-tab {{ $activeTab === 'reservations' ? 'segmented-tab-active' : '' }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Antrean Reservasi
                @if($pendingReservations->count() > 0)
                    <span class="text-[10px] font-black px-1.5 py-0.5 rounded-full" style="background:rgba(239,68,68,0.85);color:white;min-width:18px;text-align:center">{{ $pendingReservations->count() }}</span>
                @endif
            </button>
        </div>

        {{-- Tab: Peminjaman Baru --}}
        @if($activeTab === 'borrow')
            <div class="content-card">
                <div class="content-card-header bg-white dark:bg-slate-800">
                    <h2 class="font-outfit font-bold text-base text-slate-800 dark:text-white">Formulir Peminjaman Buku</h2>
                </div>
                <div class="p-6 space-y-6">

                    {{-- Scan method cards --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Hardware Scanner --}}
                        <div class="p-5 rounded-2xl border flex flex-col gap-4" style="background: linear-gradient(135deg, rgba(99,102,241,0.05), rgba(139,92,246,0.04)); border-color: rgba(99,102,241,0.15)">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <div class="w-7 h-7 rounded-lg flex items-center justify-center" style="background: linear-gradient(135deg,#6366f1,#8b5cf6)">
                                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    </div>
                                    <h4 class="font-bold text-sm text-slate-800 dark:text-white">Mode Scan Cepat</h4>
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-500">Hubungkan barcode scanner hardware, lalu scan kartu siswa atau buku langsung.</p>
                            </div>
                            <input wire:model.live="scanCode" type="text" id="barcode-scanner-input"
                                class="input-premium w-full"
                                placeholder="Fokus di sini lalu scan..." autocomplete="off" />
                        </div>

                        {{-- Webcam Scanner --}}
                        <div class="p-5 rounded-2xl border flex flex-col justify-between gap-4" style="background: rgba(248,250,252,0.8); border-color: #e2e8f0" class="dark:bg-slate-900/30 dark:border-slate-700">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <div class="w-7 h-7 rounded-lg flex items-center justify-center bg-slate-200 dark:bg-slate-700">
                                        <svg class="w-3.5 h-3.5 text-slate-600 dark:text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </div>
                                    <h4 class="font-bold text-sm text-slate-700 dark:text-slate-200">Scan via Kamera</h4>
                                </div>
                                <p class="text-xs text-slate-500">Gunakan webcam untuk memindai barcode buku atau kartu siswa.</p>
                            </div>
                            <button type="button" onclick="startWebcamScanner()"
                                class="btn-premium btn-premium-outline w-full justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
                                Buka Kamera
                            </button>
                        </div>
                    </div>

                    {{-- Divider --}}
                    <div class="flex items-center gap-4">
                        <div class="flex-1 h-px bg-slate-100 dark:bg-slate-700"></div>
                        <span class="text-xs font-bold text-slate-400 dark:text-slate-600 uppercase tracking-widest">atau pencarian manual</span>
                        <div class="flex-1 h-px bg-slate-100 dark:bg-slate-700"></div>
                    </div>

                    <form wire:submit.prevent="processBorrow" class="space-y-5">
                        {{-- Student Search --}}
                        <div class="relative">
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">Cari Siswa (Nama / NISN)</label>
                            <div class="search-premium">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input wire:model.live.debounce.250ms="searchStudent" type="text" placeholder="Ketik minimal 2 karakter..." autocomplete="off" class="input-premium pl-10 w-full" />
                            </div>
                            @if(count($studentSuggestions) > 0)
                                <ul class="absolute z-30 w-full mt-1 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl shadow-xl overflow-hidden">
                                    @foreach($studentSuggestions as $s)
                                        <li>
                                            <button type="button" wire:click="selectStudent({{ $s['id'] }}, '{{ addslashes($s['name']) }}', '{{ $s['nisn'] }}')"
                                                class="w-full text-left px-4 py-3 hover:bg-indigo-50 dark:hover:bg-slate-800 text-sm flex justify-between items-center border-b border-slate-50 dark:border-slate-800 last:border-0">
                                                <div class="flex items-center gap-3">
                                                    <div class="avatar-initial text-white text-xs" style="background: linear-gradient(135deg,#6366f1,#8b5cf6); width:28px;height:28px;border-radius:8px">{{ strtoupper(substr($s['name'],0,1)) }}</div>
                                                    <span class="font-semibold text-slate-800 dark:text-white">{{ $s['name'] }}</span>
                                                </div>
                                                <span class="text-xs text-slate-400 font-mono">{{ $s['nisn'] }}</span>
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        {{-- Book Search --}}
                        <div class="relative">
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">Cari Buku Fisik (Judul / ISBN)</label>
                            <div class="search-premium">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input wire:model.live.debounce.250ms="searchBook" type="text" placeholder="Ketik minimal 2 karakter..." autocomplete="off" class="input-premium pl-10 w-full" />
                            </div>
                            @if(count($bookSuggestions) > 0)
                                <ul class="absolute z-30 w-full mt-1 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl shadow-xl overflow-hidden">
                                    @foreach($bookSuggestions as $b)
                                        <li>
                                            <button type="button" wire:click="selectBook({{ $b['id'] }}, '{{ addslashes($b['title']) }}', '{{ $b['isbn'] }}')"
                                                class="w-full text-left px-4 py-3 hover:bg-indigo-50 dark:hover:bg-slate-800 text-sm flex justify-between items-center border-b border-slate-50 dark:border-slate-800 last:border-0">
                                                <span class="font-semibold text-slate-800 dark:text-white">{{ $b['title'] }}</span>
                                                <span class="text-xs text-slate-400 font-mono">{{ $b['isbn'] }}</span>
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        {{-- Confirmation Summary --}}
                        @if($selectedStudentId && $selectedBookId)
                            @php $durationInfo = $this->getBorrowDurationInfo(); @endphp
                            <div class="p-5 rounded-2xl space-y-4" style="background: linear-gradient(135deg,rgba(99,102,241,0.06),rgba(139,92,246,0.04)); border: 1px solid rgba(99,102,241,0.15)">
                                <h4 class="font-bold text-sm text-indigo-700 dark:text-indigo-300 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Ringkasan Konfirmasi Peminjaman
                                </h4>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="p-3 rounded-xl bg-white dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800">
                                        <p class="text-[10px] text-slate-400 font-medium mb-1">Siswa Penerima</p>
                                        <p class="font-bold text-slate-800 dark:text-white text-sm">{{ $searchStudent }}</p>
                                        <div class="flex items-center gap-1 mt-1.5">
                                            <span class="badge-premium badge-success text-[9px]">✓ Terdaftar</span>
                                        </div>
                                    </div>
                                    <div class="p-3 rounded-xl bg-white dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800">
                                        <p class="text-[10px] text-slate-400 font-medium mb-1">Buku yang Dipinjam</p>
                                        <p class="font-bold text-slate-800 dark:text-white text-sm">{{ $searchBook }}</p>
                                        <div class="flex items-center gap-1 mt-1.5">
                                            <span class="badge-premium badge-success text-[9px]">✓ Stok Tersedia</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center text-xs text-slate-500 border-t border-indigo-100/50 dark:border-indigo-900/30 pt-3">
                                    <span>Durasi: <strong class="text-indigo-600 dark:text-indigo-400">{{ $durationInfo['label'] }}</strong></span>
                                    <span>Jatuh Tempo: <strong class="text-indigo-600 dark:text-indigo-400">{{ $durationInfo['date'] }}</strong></span>
                                </div>
                            </div>
                        @endif

                        {{-- Info kebijakan --}}
                        <div class="p-4 rounded-xl text-xs text-emerald-700 dark:text-emerald-300 space-y-1" style="background: rgba(16,185,129,0.07); border: 1px solid rgba(16,185,129,0.15)">
                            <p>• Durasi peminjaman buku biasa: <strong>14 hari</strong></p>
                            <p>• Durasi Buku Paket: <strong>1 Tahun Ajaran</strong></p>
                            <p>• Layanan ini <strong>gratis</strong> — tidak ada denda keterlambatan</p>
                        </div>

                        <button type="submit" class="btn-premium btn-premium-primary w-full justify-center py-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Proses Konfirmasi Peminjaman
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Tab: Peminjaman Kelas --}}
        @if($activeTab === 'class_borrow')
            <div class="content-card">
                <div class="content-card-header bg-white dark:bg-slate-800">
                    <h2 class="font-outfit font-bold text-base text-slate-800 dark:text-white">Peminjaman Kolektif Per Kelas</h2>
                    <span class="badge-premium badge-info text-xs">Semua siswa sekaligus</span>
                </div>
                <div class="p-6 space-y-5">
                    <p class="text-sm text-slate-500 dark:text-slate-400">Pilih kelas penerima dan buku yang akan dipinjamkan secara kolektif ke seluruh siswa.</p>

                    <form wire:submit.prevent="processClassBorrow" class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">Pilih Kelas</label>
                            <select wire:model.live="selectedClassroomId" class="select-premium w-full">
                                <option value="">-- Pilih Kelas Penerima --</option>
                                @foreach($classrooms as $cls)
                                    <option value="{{ $cls->id }}">Kelas {{ $cls->grade }} - {{ $cls->name }} ({{ $cls->students()->count() }} Siswa)</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="relative">
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">Cari Buku Fisik / Buku Paket</label>
                            <div class="search-premium">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input wire:model.live.debounce.250ms="searchClassBook" type="text" placeholder="Ketik judul atau ISBN..." autocomplete="off" class="input-premium pl-10 w-full" />
                            </div>
                            @if(count($classBookSuggestions) > 0)
                                <ul class="absolute z-30 w-full mt-1 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl shadow-xl overflow-hidden">
                                    @foreach($classBookSuggestions as $b)
                                        <li>
                                            <button type="button" wire:click="selectClassBook({{ $b['id'] }}, '{{ addslashes($b['title']) }}', '{{ $b['isbn'] }}')"
                                                class="w-full text-left px-4 py-3 hover:bg-indigo-50 dark:hover:bg-slate-800 text-sm flex justify-between">
                                                <span class="font-semibold">{{ $b['title'] }}</span>
                                                <span class="text-xs text-slate-400 font-mono">{{ $b['isbn'] }}</span>
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        @if($selectedClassroomId && $selectedClassBookId)
                            @php
                                $cls = \App\Models\Classroom::with('students.user')->find($selectedClassroomId);
                                $bk = \App\Models\Book::find($selectedClassBookId);
                            @endphp
                            @if($cls && $bk)
                                <div class="p-4 rounded-xl space-y-2 text-sm" style="background: rgba(99,102,241,0.06); border: 1px solid rgba(99,102,241,0.15)">
                                    <h4 class="font-bold text-indigo-700 dark:text-indigo-300">Konfirmasi Distribusi Buku</h4>
                                    <p class="text-slate-600 dark:text-slate-400">• Kelas: <strong>{{ $cls->grade }} - {{ $cls->name }}</strong> ({{ $cls->students->count() }} Siswa)</p>
                                    <p class="text-slate-600 dark:text-slate-400">• Buku: <strong>{{ $bk->title }}</strong> (Stok: {{ $bk->stock }} eks)</p>
                                    @if($bk->stock < $cls->students->count())
                                        <p class="font-bold" style="color: #dc2626">⚠️ Stok kurang dari jumlah siswa! Peminjaman berhenti jika stok habis.</p>
                                    @else
                                        <p class="font-bold text-emerald-600">✓ Stok cukup untuk seluruh siswa.</p>
                                    @endif
                                </div>
                            @endif
                        @endif

                        <button type="submit" class="btn-premium btn-premium-primary w-full justify-center py-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Jalankan Peminjaman Kelas Kolektif
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Tab: Pengembalian --}}
        @if($activeTab === 'return')
            <div class="content-card">
                <div class="content-card-header bg-white dark:bg-slate-800">
                    <h2 class="font-outfit font-bold text-base text-slate-800 dark:text-white">Formulir Pengembalian Buku</h2>
                </div>
                <div class="p-6 space-y-5">
                    <p class="text-sm text-slate-500">Masukkan NISN siswa untuk mencari daftar pinjaman aktif mereka.</p>

                    <div class="flex gap-3">
                        <div class="search-premium flex-1">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input wire:model="searchReturnNisn" type="text" placeholder="Masukkan NISN siswa..." class="input-premium pl-10 w-full" />
                        </div>
                        <button wire:click="searchLoansForReturn" class="btn-premium btn-premium-primary px-6">
                            Cari
                        </button>
                    </div>

                    @if(count($activeBorrowsForReturn) > 0)
                        <div class="space-y-3">
                            <h4 class="font-bold text-sm text-slate-500 dark:text-slate-400 uppercase tracking-wider">Daftar Pinjaman Aktif</h4>
                            @foreach($activeBorrowsForReturn as $item)
                                <div class="flex items-center justify-between p-4 rounded-2xl" style="background: #f8fafc; border: 1px solid #e2e8f0" class="dark:bg-slate-900/40 dark:border-slate-700">
                                    <div class="flex-1 min-w-0">
                                        <p class="font-bold text-slate-800 dark:text-white text-sm">{{ $item['book_title'] }}</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Rak: {{ $item['shelf_name'] }} · Pinjam: {{ $item['borrow_date'] }} · JT: {{ $item['due_date'] }}</p>
                                    </div>
                                    <button wire:click="processReturn({{ $item['id'] }})" class="btn-premium btn-premium-emerald ml-4 shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        Terima Kembali
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Tab: Antrean Reservasi --}}
        @if($activeTab === 'reservations')
            <div class="content-card">
                <div class="content-card-header bg-white dark:bg-slate-800">
                    <div>
                        <h2 class="font-outfit font-bold text-base text-slate-800 dark:text-white">Antrean Reservasi</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Siswa memesan buku saat stok sedang kosong</p>
                    </div>
                    @if($pendingReservations->count() > 0)
                        <span class="badge-premium badge-danger">{{ $pendingReservations->count() }} Pending</span>
                    @endif
                </div>
                <div class="overflow-x-auto">
                    <table class="table-premium w-full">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Buku</th>
                                <th>Tgl Pengajuan</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingReservations as $res)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="avatar-initial text-white" style="background: linear-gradient(135deg,#6366f1,#8b5cf6)">{{ strtoupper(substr($res->student->user->name,0,1)) }}</div>
                                            <div>
                                                <p class="font-bold text-slate-800 dark:text-white text-sm">{{ $res->student->user->name }}</p>
                                                <p class="text-xs text-slate-400">{{ $res->student->nisn }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="font-semibold text-slate-700 dark:text-slate-200">{{ $res->book->title }}</td>
                                    <td class="text-sm text-slate-500">{{ $res->reservation_date->format('d M Y') }}</td>
                                    <td>
                                        @if($res->book->stock > 0)
                                            <span class="badge-premium badge-success">{{ $res->book->stock }} eks</span>
                                        @else
                                            <span class="badge-premium badge-danger">Kosong</span>
                                        @endif
                                    </td>
                                    <td class="space-x-2 whitespace-nowrap">
                                        <button wire:click="approveReservation({{ $res->id }})"
                                            class="btn-premium btn-premium-primary text-xs px-3 py-1.5 {{ $res->book->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                            {{ $res->book->stock <= 0 ? 'disabled' : '' }}>Setujui</button>
                                        <button wire:click="cancelReservation({{ $res->id }})"
                                            class="btn-premium btn-premium-danger text-xs px-3 py-1.5">Tolak</button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-10 text-slate-400 text-sm">Tidak ada antrean reservasi saat ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    {{-- Webcam Library CDN --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js" referrerpolicy="no-referrer"></script>

    {{-- Webcam Modal --}}
    <dialog id="webcam_scanner_modal" class="modal">
        <div class="modal-box max-w-md relative p-6 bg-white dark:bg-slate-900 rounded-3xl shadow-2xl border border-slate-200 dark:border-slate-700">
            <form method="dialog">
                <button type="button" onclick="stopWebcamScanner()" class="btn btn-sm btn-circle btn-ghost absolute right-4 top-4">✕</button>
            </form>
            <h3 class="font-outfit font-bold text-lg text-slate-800 dark:text-white flex items-center gap-2 mb-4">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
                Pemindai Barcode Kamera
            </h3>
            <div class="overflow-hidden rounded-xl bg-black border border-slate-800 aspect-video">
                <div id="webcam-reader" class="w-full"></div>
            </div>
            <p class="mt-4 text-xs text-slate-400 text-center">Posisikan barcode buku (ISBN) atau kartu siswa (NISN) di depan kamera.</p>
        </div>
    </dialog>

    <script>
        let html5QrCode = null;
        function startWebcamScanner() {
            document.getElementById('webcam_scanner_modal').showModal();
            html5QrCode = new Html5Qrcode("webcam-reader");
            html5QrCode.start(
                { facingMode: "environment" },
                { fps: 15, qrbox: (w, h) => ({ width: Math.min(w * 0.8, 250), height: Math.min(h * 0.6, 150) }) },
                (decodedText) => { @this.call('processWebcamScan', decodedText); stopWebcamScanner(); },
                () => {}
            ).catch((err) => {
                alert("Gagal mengakses kamera. Pastikan izin kamera telah diberikan.");
                document.getElementById('webcam_scanner_modal').close();
            });
        }
        function stopWebcamScanner() {
            if (html5QrCode) { html5QrCode.stop().catch(() => {}); html5QrCode = null; }
            document.getElementById('webcam_scanner_modal').close();
        }
        document.addEventListener('DOMContentLoaded', () => {
            const si = document.getElementById('barcode-scanner-input');
            if (si) {
                si.focus();
                document.addEventListener('click', (e) => {
                    if (!['INPUT','TEXTAREA','SELECT','BUTTON'].includes(e.target.tagName)) si.focus();
                });
            }
        });
    </script>
</div>
