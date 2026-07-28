<?php

$html = <<<'HTML'
<div>
     
    
    
    
    
    
            
        <div class="content-card p-4 mb-5 flex flex-col sm:flex-row justify-between items-center gap-3">
            <div class="flex items-center gap-2">
                <span class="text-sm text-slate-500">Total:</span>
                <span class="font-outfit font-black text-lg text-indigo-600">0</span>
                <span class="text-sm text-slate-400">buku</span>
            </div>
            <div class="flex gap-2.5 flex-wrap">
                <button wire:click="showImport" class="btn-premium btn-premium-outline text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Impor Excel
                </button>
                <a href="http://localhost/admin/export/books?type=physical&amp;category=umum" target="_blank" class="btn-premium btn-premium-outline text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Ekspor Excel
                </a>
                <button wire:click="showCreateForm" class="btn-premium btn-premium-primary text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                     Tambah Buku Umum
                                    </button>
            </div>
        </div>

        <div class="content-card">
            
            <div class="p-5 border-b border-slate-100 dark:border-slate-700">
                <div class="search-premium max-w-sm">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari judul, penulis, atau ISBN..." class="input-premium pl-10 w-full"/>
                </div>
            </div>

            
            <div class="overflow-x-auto">
                <table class="table-premium w-full">
                    <thead>
                        <tr>
                            <th class="w-14">Sampul</th>
                            <th>Judul & Info</th>
                            <th>Kategori / Rak</th>
                                                            <th>Stok</th>
                                                        <th>Halaman</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                                                    <tr>
                                <td colspan="6" class="text-center py-14">
                                    <div class="flex flex-col items-center gap-3 text-slate-400">
                                        <svg class="w-12 h-12 opacity-25" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                        <p class="text-sm font-medium">Belum ada koleksi buku.</p>
                                    </div>
                                </td>
                            </tr>
                                            </tbody>
                </table>
            </div>

            
            <div class="flex justify-center p-5 border-t border-slate-100 dark:border-slate-700">
                
            </div>
        </div>
    
    
    <script>
        function printBarcode(code, title) {
            const printWindow = window.open('', '_blank', 'width=460,height=320');
            printWindow.document.write(`
                <html><head>
                <title>Cetak Barcode - ${title}</title>
                <style>
                    body { font-family: system-ui,sans-serif; text-align: center; padding: 30px 20px; margin: 0; color: #1e293b; }
                    .title { font-size: 13px; font-weight: 800; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
                    .barcode { margin: 14px auto; display: flex; justify-content: center; }
                    .barcode svg { height: 60px !important; width: auto !important; }
                    .code { font-size: 13px; letter-spacing: 4px; font-family: monospace; font-weight: 700; }
                    .footer { font-size: 9px; color: #64748b; margin-top: 14px; border-top: 1px dashed #cbd5e1; padding-top: 8px; }
                </style></head><body>
                <div class="title">${title}</div>
                <div class="barcode">${document.getElementById('barcode-' + code).innerHTML}</div>
                <div class="code">${code}</div>
                <div class="footer">Perpustakaan SMANSAR — E-Library</div>
                <script>window.onload=function(){window.print();setTimeout(()=>window.close(),500)}<\/script>
                </body></html>`);
            printWindow.document.close();
        }
    </script>

    
    </div>
HTML;

$dom = new \DOMDocument();
@$dom->loadHTML($html);

$body = $dom->getElementsByTagName('body')->item(0);

foreach ($body->childNodes as $idx => $child) {
    if ($child->nodeType == XML_ELEMENT_NODE) {
        echo "====================================\n";
        echo "CHILD #{$idx}: <" . $child->nodeName . ">\n";
        $temp_dom = new \DOMDocument();
        $temp_dom->appendChild($temp_dom->importNode($child, true));
        echo $temp_dom->saveHTML();
    }
}
