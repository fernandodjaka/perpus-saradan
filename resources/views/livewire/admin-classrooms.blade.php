<div>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg,rgba(99,102,241,0.12),rgba(139,92,246,0.12))">
                <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <h1 class="page-title-premium">Data Kelas</h1>
                <p class="text-xs text-slate-400 dark:text-slate-600 font-medium">Kelola kelas dan lihat daftar siswa per kelas</p>
            </div>
        </div>
    </x-slot>

    @php
        $gradeColors = [
            10 => ['from' => '#3b82f6', 'to' => '#6366f1', 'light' => 'rgba(59,130,246,0.08)', 'border' => 'rgba(59,130,246,0.18)', 'text' => '#2563eb'],
            11 => ['from' => '#8b5cf6', 'to' => '#ec4899', 'light' => 'rgba(139,92,246,0.08)', 'border' => 'rgba(139,92,246,0.18)', 'text' => '#7c3aed'],
            12 => ['from' => '#10b981', 'to' => '#06b6d4', 'light' => 'rgba(16,185,129,0.08)', 'border' => 'rgba(16,185,129,0.18)', 'text' => '#059669'],
        ];
    @endphp

    {{-- Toast --}}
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

    {{-- Form Add/Edit --}}
    @if($activeForm)
        <div class="content-card mb-5 max-w-xl">
            <div class="content-card-header bg-white dark:bg-slate-800">
                <h2 class="font-outfit font-bold text-base text-slate-800 dark:text-white">
                    {{ $isEditMode ? '✏️ Edit Kelas' : '➕ Tambah Kelas Baru' }}
                </h2>
                <button wire:click="cancel" class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700">✕</button>
            </div>
            <div class="p-6">
                <form wire:submit.prevent="saveClassroom" class="space-y-5">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tingkat Kelas</label>
                            <select wire:model="grade" class="select-premium w-full">
                                <option value="">Pilih Tingkat...</option>
                                <option value="10">Kelas 10 (X)</option>
                                <option value="11">Kelas 11 (XI)</option>
                                <option value="12">Kelas 12 (XII)</option>
                            </select>
                            @error('grade') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama/Jurusan/Huruf</label>
                            <input wire:model="name" type="text" class="input-premium w-full" placeholder="A, RPL 1, MIPA 2..."/>
                            @error('name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-700">
                        <button type="button" wire:click="cancel" class="btn-premium btn-premium-outline">Batal</button>
                        <button type="submit" class="btn-premium btn-premium-primary">Simpan Kelas</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Main Content --}}
    @if(!$activeForm)
        {{-- Action Bar --}}
        <div class="content-card p-4 mb-5 flex flex-col sm:flex-row justify-between items-center gap-3">
            <div class="flex items-center gap-2">
                <span class="text-sm text-slate-500">Total:</span>
                <span class="font-outfit font-black text-lg text-indigo-600">{{ $classrooms->total() }}</span>
                <span class="text-sm text-slate-400">kelas aktif</span>
            </div>
            <button wire:click="showCreateForm" class="btn-premium btn-premium-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Kelas Baru
            </button>
        </div>

        {{-- Search --}}
        <div class="mb-5">
            <div class="search-premium max-w-sm">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama kelas atau tingkat..." class="input-premium pl-10 w-full"/>
            </div>
        </div>

        {{-- Classroom Grid by Grade --}}
        @php
            $groupedByGrade = $classrooms->groupBy('grade');
        @endphp

        @foreach([10, 11, 12] as $grade)
            @if($groupedByGrade->has($grade))
                <div class="mb-7">
                    {{-- Grade Header --}}
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-white font-outfit font-black text-sm shadow-lg"
                             style="background: linear-gradient(135deg, {{ $gradeColors[$grade]['from'] }}, {{ $gradeColors[$grade]['to'] }})">
                            {{ $grade }}
                        </div>
                        <div>
                            <h2 class="font-outfit font-black text-lg text-slate-800 dark:text-white">Kelas {{ $grade }}</h2>
                            <p class="text-xs text-slate-400 font-medium">{{ $groupedByGrade[$grade]->count() }} kelas aktif</p>
                        </div>
                        <div class="flex-1 h-px ml-2" style="background: linear-gradient(90deg, {{ $gradeColors[$grade]['border'] }}, transparent)"></div>
                    </div>

                    {{-- Class Cards Grid --}}
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        @foreach($groupedByGrade[$grade] as $c)
                            @php $studentCount = $c->students_count ?? $c->students()->count(); @endphp
                            <div class="content-card p-4 flex flex-col gap-3 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 cursor-default group">

                                {{-- Class Badge --}}
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-outfit font-black text-white text-sm shadow-md"
                                     style="background: linear-gradient(135deg, {{ $gradeColors[$grade]['from'] }}, {{ $gradeColors[$grade]['to'] }})">
                                    {{ strtoupper(substr($c->name, 0, 2)) }}
                                </div>

                                {{-- Info --}}
                                <div class="flex-1 min-w-0">
                                    <p class="font-outfit font-black text-slate-800 dark:text-white text-sm">Kelas {{ $c->grade }}</p>
                                    <p class="font-bold text-slate-600 dark:text-slate-300 text-base leading-tight">{{ $c->name }}</p>
                                </div>

                                {{-- Student count --}}
                                <button wire:click="showStudents({{ $c->id }})"
                                    class="flex items-center gap-1.5 text-xs font-bold rounded-xl px-3 py-1.5 transition-all w-full justify-center"
                                    style="background: {{ $gradeColors[$grade]['light'] }}; color: {{ $gradeColors[$grade]['text'] }}; border: 1px solid {{ $gradeColors[$grade]['border'] }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
                                    {{ $studentCount }} Siswa
                                </button>

                                {{-- Actions --}}
                                <div class="flex gap-1.5 pt-1 border-t border-slate-100 dark:border-slate-700">
                                    <button wire:click="showEditForm({{ $c->id }})" class="flex-1 py-1.5 rounded-lg text-[11px] font-bold text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all border border-slate-200 dark:border-slate-700">Edit</button>
                                    <button onclick="confirm('Hapus kelas ini?') || event.stopImmediatePropagation()"
                                        wire:click="deleteClassroom({{ $c->id }})"
                                        class="flex-1 py-1.5 rounded-lg text-[11px] font-bold transition-all"
                                        style="background:rgba(239,68,68,0.08);color:#dc2626;border:1px solid rgba(239,68,68,0.15)">Hapus</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach

        @if($classrooms->isEmpty())
            <div class="content-card p-16 text-center">
                <div class="flex flex-col items-center gap-3 text-slate-400">
                    <svg class="w-14 h-14 opacity-25" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <p class="text-sm font-medium">Belum ada data kelas yang terdaftar.</p>
                    <button wire:click="showCreateForm" class="btn-premium btn-premium-primary mt-2">Tambah Kelas Pertama</button>
                </div>
            </div>
        @endif

        {{-- Pagination --}}
        @if($classrooms->hasPages())
            <div class="flex justify-center mt-5">{{ $classrooms->links() }}</div>
        @endif
    @endif

    {{-- Modal: Daftar Siswa dalam Kelas --}}
    @if($showStudentsModal && $selectedClassroomForStudents)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
            <div class="content-card w-full max-w-2xl mx-4 relative max-h-[85vh] flex flex-col">
                <div class="content-card-header bg-white dark:bg-slate-800 shrink-0">
                    <div class="flex items-center gap-3">
                        @php
                            $g = $selectedClassroomForStudents->grade;
                            $c = $gradeColors[$g] ?? $gradeColors[10];
                        @endphp
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-outfit font-black text-sm"
                             style="background: linear-gradient(135deg, {{ $c['from'] }}, {{ $c['to'] }})">
                            {{ $g }}
                        </div>
                        <div>
                            <h3 class="font-outfit font-bold text-base text-slate-800 dark:text-white">
                                Kelas {{ $selectedClassroomForStudents->grade }} — {{ $selectedClassroomForStudents->name }}
                            </h3>
                            <p class="text-xs text-slate-400">{{ $selectedClassroomForStudents->students->count() }} siswa terdaftar</p>
                        </div>
                    </div>
                    <button wire:click="closeStudentsModal" class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700">✕</button>
                </div>

                <div class="overflow-y-auto flex-1">
                    <table class="table-premium w-full">
                        <thead>
                            <tr>
                                <th class="w-10">No</th>
                                <th>Nama Siswa</th>
                                <th>NISN</th>
                                <th>Email</th>
                                <th>No. HP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($selectedClassroomForStudents->students as $index => $student)
                                <tr>
                                    <td class="text-slate-400 font-medium text-xs">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="flex items-center gap-2.5">
                                            <div class="avatar-initial text-white text-[10px]" style="background: {{ $c['from'] }}; width:28px;height:28px;border-radius:8px">
                                                {{ strtoupper(substr($student->user->name, 0, 1)) }}
                                            </div>
                                            <span class="font-bold text-slate-800 dark:text-white text-sm">{{ $student->user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="font-mono text-xs text-slate-500">{{ $student->nisn }}</td>
                                    <td class="text-xs text-slate-500">{{ $student->user->email }}</td>
                                    <td class="text-xs text-slate-500">{{ $student->phone_number ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-10 text-slate-400">Belum ada siswa di kelas ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-5 border-t border-slate-100 dark:border-slate-700 shrink-0 flex justify-end">
                    <button wire:click="closeStudentsModal" class="btn-premium btn-premium-outline">Tutup</button>
                </div>
            </div>
        </div>
    @endif
</div>
