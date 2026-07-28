<div>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg,rgba(99,102,241,0.12),rgba(139,92,246,0.12))">
                <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div>
                <h1 class="page-title-premium">Data Siswa</h1>
                <p class="text-xs text-slate-400 dark:text-slate-600 font-medium">Kelola seluruh data siswa terdaftar</p>
            </div>
        </div>
    </x-slot>

    {{-- Toast --}}
    @if($message)
        <div x-data="{ show: true }" x-show="show"
             x-init="setTimeout(() => { show = false; $wire.set('message', '') }, 3500)"
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-1 translate-x-0"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-1" x-transition:leave-end="opacity-0"
             class="fixed top-5 right-5 z-[9999] flex items-center gap-3 px-5 py-4 rounded-2xl text-sm font-semibold shadow-2xl max-w-sm"
             style="{{ $messageType === 'success' ? 'background:linear-gradient(135deg,#059669,#047857);color:white' : 'background:linear-gradient(135deg,#dc2626,#b91c1c);color:white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $messageType === 'success' ? 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' : 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z' }}"/></svg>
            <span class="flex-1">{{ $message }}</span>
            <button @click="show=false;$wire.set('message','')" class="w-6 h-6 rounded-full flex items-center justify-center text-white/70 hover:text-white hover:bg-white/20">✕</button>
        </div>
    @endif

    {{-- Form Add/Edit --}}
    @if($activeForm)
        <div class="content-card mb-5">
            <div class="content-card-header bg-white dark:bg-slate-800">
                <h2 class="font-outfit font-bold text-base text-slate-800 dark:text-white">
                    {{ $isEditMode ? '✏️ Edit Informasi Siswa' : '➕ Tambah Siswa Baru' }}
                </h2>
                <button wire:click="cancel" class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all">✕</button>
            </div>
            <div class="p-6">
                <form wire:submit.prevent="saveStudent" class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                            <input wire:model="name" type="text" class="input-premium w-full" placeholder="Budi Santoso"/>
                            @error('name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Alamat Email</label>
                            <input wire:model="email" type="email" class="input-premium w-full" placeholder="budi@sekolah.com"/>
                            @error('email') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">
                                Kata Sandi {{ $isEditMode ? '(Kosongkan jika tidak berubah)' : '' }}
                            </label>
                            <input wire:model="password" type="password" class="input-premium w-full" placeholder="Min. 8 karakter"/>
                            @error('password') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">NISN</label>
                            <input wire:model="nisn" type="text" class="input-premium w-full" placeholder="0012345678"/>
                            @error('nisn') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kelas</label>
                            <select wire:model="classroom_id" class="select-premium w-full">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($allClassrooms as $class)
                                    <option value="{{ $class->id }}">Kelas {{ $class->grade }} - {{ $class->name }}</option>
                                @endforeach
                            </select>
                            @error('classroom_id') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Maks. Pinjam Buku</label>
                            <input wire:model="max_borrow_limit" type="number" min="1" max="10" class="input-premium w-full"/>
                            @error('max_borrow_limit') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nomor HP / WA</label>
                            <input wire:model="phone_number" type="text" class="input-premium w-full" placeholder="08123456789"/>
                            @error('phone_number') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Alamat Tempat Tinggal</label>
                            <textarea wire:model="address" class="input-premium w-full h-24 resize-none" placeholder="Alamat lengkap siswa..."></textarea>
                            @error('address') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-700">
                        <button type="button" wire:click="cancel" class="btn-premium btn-premium-outline">Batal</button>
                        <button type="submit" class="btn-premium btn-premium-primary">Simpan Data Siswa</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Main Data Table --}}
    @if(!$activeForm)
        {{-- Action Bar --}}
        <div class="content-card p-4 mb-5 flex flex-col sm:flex-row justify-between items-center gap-3">
            <div class="flex items-center gap-2">
                <span class="text-sm text-slate-500">Total:</span>
                <span class="font-outfit font-black text-lg text-indigo-600">{{ $students->total() }}</span>
                <span class="text-sm text-slate-400">siswa terdaftar</span>
            </div>
            <div class="flex gap-2.5 flex-wrap">
                <button wire:click="showImport" class="btn-premium btn-premium-outline text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Impor Excel
                </button>
                <a href="{{ route('admin.export.students', ['grade' => $selectedGrade, 'classroom_id' => $selectedClassroom]) }}" target="_blank" class="btn-premium btn-premium-outline text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Ekspor Excel
                </a>
                <button wire:click="showCreateForm" class="btn-premium btn-premium-primary text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Siswa
                </button>
            </div>
        </div>

        <div class="content-card">
            {{-- Filter Bar --}}
            <div class="p-5 border-b border-slate-100 dark:border-slate-700 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center gap-4">
                    {{-- Search --}}
                    <div class="search-premium flex-1 max-w-sm">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama, email, atau NISN..." class="input-premium pl-10 w-full text-sm"/>
                    </div>

                    {{-- Grade Filter Chips --}}
                    <div class="flex items-center gap-2 flex-wrap">
                        <button wire:click="$set('selectedGrade','')" class="filter-chip {{ !$selectedGrade ? 'filter-chip-active' : 'filter-chip-default' }}">Semua</button>
                        <button wire:click="$set('selectedGrade','10')" class="filter-chip {{ $selectedGrade=='10' ? 'filter-chip-active' : 'filter-chip-default' }}">Kelas 10</button>
                        <button wire:click="$set('selectedGrade','11')" class="filter-chip {{ $selectedGrade=='11' ? 'filter-chip-active' : 'filter-chip-default' }}">Kelas 11</button>
                        <button wire:click="$set('selectedGrade','12')" class="filter-chip {{ $selectedGrade=='12' ? 'filter-chip-active' : 'filter-chip-default' }}">Kelas 12</button>
                    </div>

                    {{-- Classroom Dropdown --}}
                    <select wire:model.live="selectedClassroom" class="select-premium text-sm">
                        <option value="">Semua Kelas</option>
                        @foreach($filterClassrooms as $class)
                            <option value="{{ $class->id }}">Kelas {{ $class->grade }} - {{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="table-premium w-full">
                    <thead>
                        <tr>
                            <th>Siswa</th>
                            <th>NISN</th>
                            <th>Kelas</th>
                            <th>Kontak</th>
                            <th>Maks Pinjam</th>
                            <th>Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $s)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        @php
                                            $colors = ['#6366f1','#8b5cf6','#10b981','#f59e0b','#ef4444','#3b82f6','#ec4899'];
                                            $color = $colors[ord(strtolower($s->user->name[0])) % count($colors)];
                                        @endphp
                                        <div class="avatar-initial text-white text-xs" style="background: {{ $color }}; flex-shrink:0">
                                            {{ strtoupper(substr($s->user->name, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-800 dark:text-white text-sm truncate">{{ $s->user->name }}</p>
                                            <p class="text-xs text-slate-400 truncate">{{ $s->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="font-mono text-xs font-bold text-slate-600 dark:text-slate-300">{{ $s->nisn }}</span>
                                </td>
                                <td>
                                    @php
                                        $grade = $s->classroom?->grade ?? '';
                                        $badgeClass = $grade == 10 ? 'badge-info' : ($grade == 11 ? 'badge-premium' : 'badge-success');
                                        $bgColor = $grade == 10 ? 'rgba(59,130,246,0.10)' : ($grade == 11 ? 'rgba(139,92,246,0.10)' : 'rgba(16,185,129,0.10)');
                                        $textColor = $grade == 10 ? '#2563eb' : ($grade == 11 ? '#7c3aed' : '#059669');
                                    @endphp
                                    <span class="badge-premium" style="background:{{ $bgColor }};color:{{ $textColor }};border:1px solid {{ $textColor }}30">
                                        Kelas {{ $s->class }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-xs text-slate-500">{{ $s->phone_number ?? '—' }}</span>
                                </td>
                                <td>
                                    <span class="font-bold text-slate-700 dark:text-slate-300 text-sm">{{ $s->max_borrow_limit }}</span>
                                    <span class="text-xs text-slate-400"> buku</span>
                                </td>
                                <td>
                                    <span class="text-xs text-slate-400">{{ $s->created_at->format('d/m/Y') }}</span>
                                </td>
                                <td>
                                    <div class="flex gap-1.5">
                                        <button wire:click="showEditForm({{ $s->id }})" class="btn-premium btn-premium-outline text-xs px-3 py-1.5">Edit</button>
                                        <button onclick="confirm('Hapus siswa ini? Semua data terkait juga akan dihapus.') || event.stopImmediatePropagation()"
                                            wire:click="deleteStudent({{ $s->id }})"
                                            class="btn-premium btn-premium-danger text-xs px-3 py-1.5">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-14">
                                    <div class="flex flex-col items-center gap-3 text-slate-400">
                                        <svg class="w-12 h-12 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                        <span class="text-sm font-medium">Belum ada data siswa yang sesuai filter.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="flex justify-center p-5 border-t border-slate-100 dark:border-slate-700">
                {{ $students->links() }}
            </div>
        </div>
    @endif

    {{-- Import Modal --}}
    @if($showImportModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
            <div class="content-card w-full max-w-md mx-4 relative">
                <div class="content-card-header bg-white dark:bg-slate-800">
                    <h3 class="font-outfit font-bold text-base text-slate-800 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        Impor Data Siswa (CSV)
                    </h3>
                    <button wire:click="closeImport" class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700">✕</button>
                </div>
                <div class="p-6">
                    <form wire:submit.prevent="importStudents" class="space-y-4">
                        <div class="p-4 rounded-xl text-xs text-slate-600 dark:text-slate-400 space-y-2 leading-relaxed" style="background: rgba(99,102,241,0.06); border: 1px solid rgba(99,102,241,0.12)">
                            <p class="font-bold text-indigo-700 dark:text-indigo-300">Petunjuk Pengisian:</p>
                            <ul class="list-disc pl-4 space-y-1">
                                <li>Format CSV dengan pemisah <code class="bg-slate-200 dark:bg-slate-700 px-1 rounded">(;)</code> atau <code class="bg-slate-200 dark:bg-slate-700 px-1 rounded">(,)</code></li>
                                <li>Kolom wajib: <strong>nama, email, nisn, tingkat_kelas, nama_kelas</strong></li>
                                <li>Kolom opsional: <strong>nomor_hp, alamat, limit_pinjam</strong></li>
                                <li>Password default: <code class="bg-rose-100 text-rose-600 px-1 rounded font-bold">password</code></li>
                            </ul>
                            <a href="{{ route('admin.export.template.students') }}" class="flex items-center gap-1.5 text-indigo-600 dark:text-indigo-400 hover:underline font-bold pt-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Unduh Template CSV Siswa
                            </a>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pilih Berkas CSV</label>
                            <input type="file" wire:model="importFile" accept=".csv,.txt"
                                class="w-full text-sm text-slate-600 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer"/>
                            @error('importFile') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex justify-end gap-3 pt-2 border-t border-slate-100 dark:border-slate-700">
                            <button type="button" wire:click="closeImport" class="btn-premium btn-premium-outline">Batal</button>
                            <button type="submit" class="btn-premium btn-premium-primary" wire:loading.attr="disabled">
                                <span wire:loading class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                                Mulai Impor
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
