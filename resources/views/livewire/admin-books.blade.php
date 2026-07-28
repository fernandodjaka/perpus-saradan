<div>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg,rgba(99,102,241,0.12),rgba(139,92,246,0.12))">
                @if($type === 'ebook')
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                @elseif($physicalFilter === 'buku-paket')
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                @else
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                @endif
            </div>
            <div>
                <h1 class="page-title-premium">
                    @if($type === 'ebook') E-Book Digital
                    @elseif($physicalFilter === 'buku-paket') Buku Paket (2 Semester)
                    @else Buku Umum & Novel
                    @endif
                </h1>
                <p class="text-xs text-slate-400 dark:text-slate-600 font-medium">
                    @if($type === 'ebook') Koleksi buku digital yang bisa dibaca online
                    @elseif($physicalFilter === 'buku-paket') Buku pelajaran yang dipinjamkan selama 2 semester
                    @else Buku cerita dan novel untuk dibaca singkat
                    @endif
                </p>
            </div>
        </div>
    </x-slot>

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

    {{-- Form Add/Edit Book --}}
    @if($activeForm)
        <div class="content-card mb-5">
            <div class="content-card-header bg-white dark:bg-slate-800">
                <h2 class="font-outfit font-bold text-base text-slate-800 dark:text-white">
                    {{ $isEditMode ? '✏️ Edit Buku' : '➕ Tambah Buku Baru' }}
                </h2>
                <button wire:click="cancel" class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700">✕</button>
            </div>
            <div class="p-6">
                <form wire:submit.prevent="saveBook" class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Judul Buku</label>
                            <input wire:model="title" type="text" class="input-premium w-full" placeholder="Laskar Pelangi"/>
                            @error('title') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">ISBN / Barcode</label>
                            <input wire:model="isbn" type="text" class="input-premium w-full" placeholder="9789793062791"/>
                            @error('isbn') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Penulis</label>
                            <input wire:model="author" type="text" class="input-premium w-full" placeholder="Andrea Hirata"/>
                            @error('author') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Penerbit</label>
                            <input wire:model="publisher" type="text" class="input-premium w-full" placeholder="Bentang Pustaka"/>
                            @error('publisher') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tahun Terbit</label>
                            <input wire:model="publication_year" type="number" class="input-premium w-full" placeholder="2005"/>
                            @error('publication_year') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jumlah Halaman</label>
                            <input wire:model="total_pages" type="number" class="input-premium w-full" placeholder="529"/>
                            @error('total_pages') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kategori</label>
                            <select wire:model="category_id" class="select-premium w-full">
                                <option value="">Pilih Kategori...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Lokasi Rak</label>
                            <select wire:model="shelf_id" class="select-premium w-full">
                                <option value="">Pilih Rak...</option>
                                @foreach($shelves as $sh)
                                    <option value="{{ $sh->id }}">{{ $sh->name }} ({{ $sh->description }})</option>
                                @endforeach
                            </select>
                            @error('shelf_id') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        @if($type === 'physical')
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Stok Fisik</label>
                            <input wire:model="stock" type="number" min="1" class="input-premium w-full" placeholder="5"/>
                            @error('stock') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        @endif
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Sampul Buku (JPG/PNG, Maks 2MB)</label>
                            <input wire:model="coverImageFile" type="file" accept="image/*"
                                class="w-full text-sm text-slate-600 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer"/>
                            @error('coverImageFile') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        @if($type === 'ebook')
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">
                                File E-Book PDF {{ $isEditMode ? '(Opsional — unggah untuk memperbarui, Maks 10MB)' : '(Wajib, Format PDF, Maks 10MB)' }}
                            </label>
                            <input wire:model="pdfFileFile" type="file" accept=".pdf"
                                class="w-full text-sm text-slate-600 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer"/>
                            @error('pdfFileFile') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        @endif
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Sinopsis / Ringkasan</label>
                            <textarea wire:model="description" class="input-premium w-full h-24 resize-none" placeholder="Masukkan sinopsis buku..."></textarea>
                            @error('description') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-700">
                        <button type="button" wire:click="cancel" class="btn-premium btn-premium-outline">Batal</button>
                        <button type="submit" class="btn-premium btn-premium-primary">Simpan Buku</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Books List --}}
    @if(!$activeForm)
        {{-- Action Bar --}}
        <div class="content-card p-4 mb-5 flex flex-col sm:flex-row justify-between items-center gap-3">
            <div class="flex items-center gap-2">
                <span class="text-sm text-slate-500">Total:</span>
                <span class="font-outfit font-black text-lg text-indigo-600">{{ $books->total() }}</span>
                <span class="text-sm text-slate-400">{{ $type === 'ebook' ? 'e-book' : 'buku' }}</span>
            </div>
            <div class="flex gap-2.5 flex-wrap">
                <button wire:click="showImport" class="btn-premium btn-premium-outline text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Impor Excel
                </button>
                <a href="{{ route('admin.export.books', ['type' => $type, 'category' => $physicalFilter]) }}" target="_blank" class="btn-premium btn-premium-outline text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Ekspor Excel
                </a>
                <button wire:click="showCreateForm" class="btn-premium btn-premium-primary text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    @if($type === 'ebook') Tambah E-Book
                    @elseif($physicalFilter === 'buku-paket') Tambah Buku Paket
                    @else Tambah Buku Umum
                    @endif
                </button>
            </div>
        </div>

        <div class="content-card">
            {{-- Search --}}
            <div class="p-5 border-b border-slate-100 dark:border-slate-700">
                <div class="search-premium max-w-sm">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari judul, penulis, atau ISBN..." class="input-premium pl-10 w-full"/>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="table-premium w-full">
                    <thead>
                        <tr>
                            <th class="w-14">Sampul</th>
                            <th>Judul & Info</th>
                            <th>Kategori / Rak</th>
                            @if($type === 'physical')
                                <th>Stok</th>
                            @else
                                <th>File PDF</th>
                            @endif
                            <th>Halaman</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $b)
                            <tr>
                                {{-- Cover --}}
                                <td>
                                    <div class="w-11 h-15 rounded-xl overflow-hidden border border-slate-100 dark:border-slate-700 shadow-sm" style="height:56px">
                                        @if($coverUrl = $b->getCoverUrl())
                                            <img src="{{ $coverUrl }}" alt="" class="object-cover w-full h-full">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-xs font-black text-indigo-400 dark:text-indigo-600 bg-indigo-50 dark:bg-indigo-950/50">
                                                {{ strtoupper(substr($b->title, 0, 2)) }}
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                {{-- Title & Info --}}
                                <td>
                                    <p class="font-bold text-slate-800 dark:text-white text-sm leading-tight">{{ $b->title }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $b->author }} · {{ $b->publisher }}</p>
                                    @if($type === 'physical' && $b->isbn)
                                        <div class="mt-2" id="barcode-{{ $b->isbn }}">
                                            {!! App\Helpers\BarcodeGenerator::generateSVG($b->isbn, 28, 1.1) !!}
                                        </div>
                                        <button onclick="printBarcode('{{ $b->isbn }}', '{{ addslashes($b->title) }}')"
                                            class="mt-1 text-[10px] font-bold text-indigo-500 hover:text-indigo-700 flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                            Cetak Label Barcode
                                        </button>
                                    @endif
                                </td>

                                {{-- Category & Shelf --}}
                                <td>
                                    <span class="badge-premium badge-info text-[9px]">{{ $b->category->name }}</span>
                                    <p class="text-xs text-slate-400 mt-1">Rak: {{ $b->shelf->name }}</p>
                                </td>

                                {{-- Stock or PDF --}}
                                <td>
                                    @if($type === 'physical')
                                        @if($b->stock > 5)
                                            <span class="badge-premium badge-success">{{ $b->stock }} eks</span>
                                        @elseif($b->stock > 0)
                                            <span class="badge-premium badge-warning">{{ $b->stock }} eks</span>
                                        @else
                                            <span class="badge-premium badge-danger">Habis</span>
                                        @endif
                                    @else
                                        @if($b->pdf_file)
                                            <a href="{{ asset('storage/' . $b->pdf_file) }}" target="_blank" class="btn-premium btn-premium-emerald text-[10px] px-3 py-1.5">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                Lihat PDF
                                            </a>
                                        @else
                                            <span class="badge-premium badge-neutral text-[9px]">Belum ada</span>
                                        @endif
                                    @endif
                                </td>

                                {{-- Pages --}}
                                <td>
                                    <span class="text-sm text-slate-500">{{ $b->total_pages }}</span>
                                    <span class="text-xs text-slate-400"> hlm</span>
                                </td>

                                {{-- Actions --}}
                                <td>
                                    <div class="flex gap-1.5">
                                        <button wire:click="showEditForm({{ $b->id }})" class="btn-premium btn-premium-outline text-xs px-3 py-1.5">Edit</button>
                                        <button onclick="confirm('Hapus buku ini?') || event.stopImmediatePropagation()"
                                            wire:click="deleteBook({{ $b->id }})"
                                            class="btn-premium btn-premium-danger text-xs px-3 py-1.5">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-14">
                                    <div class="flex flex-col items-center gap-3 text-slate-400">
                                        <svg class="w-12 h-12 opacity-25" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                        <p class="text-sm font-medium">Belum ada koleksi buku.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="flex justify-center p-5 border-t border-slate-100 dark:border-slate-700">
                {{ $books->links() }}
            </div>
        </div>
    @endif

    {{-- Print Barcode Script --}}
    <script>
        function printBarcode(code, title) {
            const printWindow = window.open('', '_blank', 'width=460,height=320');
            printWindow.document.write(`
                {!! '\\x3chtml\\x3e\\x3chead\\x3e' !!}
                {!! '\\x3ctitle\\x3e' !!}Cetak Barcode - ${title}{!! '\\x3c/title\\x3e' !!}
                {!! '\\x3cstyle\\x3e' !!}
                    body { font-family: system-ui,sans-serif; text-align: center; padding: 30px 20px; margin: 0; color: #1e293b; }
                    .title { font-size: 13px; font-weight: 800; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
                    .barcode { margin: 14px auto; display: flex; justify-content: center; }
                    .barcode svg { height: 60px !important; width: auto !important; }
                    .code { font-size: 13px; letter-spacing: 4px; font-family: monospace; font-weight: 700; }
                    .footer { font-size: 9px; color: #64748b; margin-top: 14px; border-top: 1px dashed #cbd5e1; padding-top: 8px; }
                {!! '\\x3c/style\\x3e\\x3c/head\\x3e\\x3cbody\\x3e' !!}
                {!! '\\x3cdiv class="title"\\x3e' !!}${title}{!! '\\x3c/div\\x3e' !!}
                {!! '\\x3cdiv class="barcode"\\x3e' !!}${document.getElementById('barcode-' + code).innerHTML}{!! '\\x3c/div\\x3e' !!}
                {!! '\\x3cdiv class="code"\\x3e' !!}${code}{!! '\\x3c/div\\x3e' !!}
                {!! '\\x3cdiv class="footer"\\x3e' !!}Perpustakaan SMAN 1 Saradan — E-Library{!! '\\x3c/div\\x3e' !!}
                {!! '\\x3c/body\\x3e\\x3c/html\\x3e' !!}`);
            
            // Add script tag dynamically to avoid parser matching inline script tags
            const script = printWindow.document.createElement('script');
            script.type = 'text/javascript';
            script.text = 'window.onload = function() { window.print(); setTimeout(() => window.close(), 500); };';
            printWindow.document.body.appendChild(script);
            
            printWindow.document.close();
        }
    </script>

    {{-- Import Modal --}}
    @if($showImportModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
            <div class="content-card w-full max-w-md mx-4 relative">
                <div class="content-card-header bg-white dark:bg-slate-800">
                    <h3 class="font-outfit font-bold text-base text-slate-800 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        Impor Data Buku (CSV)
                    </h3>
                    <button wire:click="closeImport" class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700">✕</button>
                </div>
                <div class="p-6">
                    <form wire:submit.prevent="importBooks" class="space-y-4">
                        <div class="p-4 rounded-xl text-xs text-slate-600 dark:text-slate-400 space-y-2 leading-relaxed" style="background: rgba(99,102,241,0.06); border: 1px solid rgba(99,102,241,0.12)">
                            <p class="font-bold text-indigo-700 dark:text-indigo-300">Petunjuk Pengisian:</p>
                            <ul class="list-disc pl-4 space-y-1">
                                <li>Format CSV dengan pemisah <code class="bg-slate-200 dark:bg-slate-700 px-1 rounded">(;)</code> atau <code class="bg-slate-200 dark:bg-slate-700 px-1 rounded">(,)</code></li>
                                <li>Kolom wajib: <strong>judul, isbn</strong></li>
                                <li>Kolom opsional: <strong>penulis, penerbit, tahun_terbit, deskripsi, stok, total_halaman, kategori, rak</strong></li>
                                <li>Kategori & rak baru otomatis dibuat jika belum ada</li>
                            </ul>
                            <a href="{{ route('admin.export.template.books') }}" class="flex items-center gap-1.5 text-indigo-600 dark:text-indigo-400 hover:underline font-bold pt-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Unduh Template CSV Buku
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
