<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use App\Models\Book;
use App\Models\Category;
use App\Models\Shelf;

class AdminBooks extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $type = 'physical'; // 'physical' or 'ebook'
    
    #[Url(as: 'category')]
    public $physicalFilter = 'umum'; // 'umum' or 'buku-paket'
    
    public $search = '';
    public $activeForm = false; // Add/Edit form active or list view
    public $isEditMode = false;
    public $bookId = null;

    // File import properties
    public $importFile = null;
    public $showImportModal = false;

    public function mount()
    {
        if (request()->routeIs('admin.books.ebook')) {
            $this->type = 'ebook';
        } else {
            $this->type = 'physical';
            $this->physicalFilter = request()->query('category') === 'buku-paket' ? 'buku-paket' : 'umum';
        }
    }

    // Form fields
    public $title = '';
    public $isbn = '';
    public $author = '';
    public $publisher = '';
    public $publication_year = '';
    public $description = '';
    public $category_id = '';
    public $shelf_id = '';
    public $stock = 0;
    public $total_pages = 0;
    public $coverImageFile = null;
    public $pdfFileFile = null;

    // Success/error messages
    public $message = '';
    public $messageType = ''; // 'success' or 'error'

    public function rules()
    {
        $rules = [
            'title' => 'required|string|max:255',
            'isbn' => 'required|string|max:50',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'publication_year' => 'required|integer|min:1000|max:2100',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'shelf_id' => 'required|exists:shelves,id',
            'total_pages' => 'required|integer|min:1',
            'coverImageFile' => 'nullable|image|max:2048', // 2MB Max
        ];

        if ($this->type === 'physical') {
            $rules['stock'] = 'required|integer|min:1';
            $rules['pdfFileFile'] = 'nullable';
        } else {
            $rules['stock'] = 'nullable';
            if ($this->isEditMode) {
                $rules['pdfFileFile'] = 'nullable|mimes:pdf|max:10240';
            } else {
                $rules['pdfFileFile'] = 'required|mimes:pdf|max:10240';
            }
        }

        return $rules;
    }

    public function showCreateForm()
    {
        $this->resetForm();
        $this->isEditMode = false;
        
        // Pre-select category if we are inside Buku Paket section
        if ($this->type === 'physical' && $this->physicalFilter === 'buku-paket') {
            $bukuPaketCat = Category::where('slug', 'buku-paket')->first();
            if ($bukuPaketCat) {
                $this->category_id = $bukuPaketCat->id;
            }
        }

        $this->activeForm = true;
    }

    public function showEditForm($id)
    {
        $this->resetForm();
        $book = Book::find($id);
        if (!$book) {
            $this->message = 'Buku tidak ditemukan.';
            $this->messageType = 'error';
            return;
        }

        $this->bookId = $book->id;
        $this->title = $book->title;
        $this->isbn = $book->isbn;
        $this->author = $book->author;
        $this->publisher = $book->publisher;
        $this->publication_year = $book->publication_year;
        $this->description = $book->description;
        $this->category_id = $book->category_id;
        $this->shelf_id = $book->shelf_id;
        $this->stock = $book->stock;
        $this->total_pages = $book->total_pages;

        $this->isEditMode = true;
        $this->activeForm = true;
    }

    public function saveBook()
    {
        $this->validate();

        $coverName = null;
        if ($this->coverImageFile) {
            // Save to public storage books/covers
            $coverName = $this->coverImageFile->hashName();
            $this->coverImageFile->storeAs('books/covers', $coverName, 'public');
        }

        $pdfName = null;
        if ($this->type === 'ebook' && $this->pdfFileFile) {
            // Save to public storage books/pdfs
            $pdfName = $this->pdfFileFile->hashName();
            $this->pdfFileFile->storeAs('books/pdfs', $pdfName, 'public');
        }

        $data = [
            'title' => $this->title,
            'isbn' => $this->isbn,
            'author' => $this->author,
            'publisher' => $this->publisher,
            'publication_year' => $this->publication_year,
            'description' => $this->description,
            'category_id' => $this->category_id,
            'shelf_id' => $this->shelf_id,
            'stock' => $this->type === 'physical' ? $this->stock : 0,
            'total_pages' => $this->total_pages,
        ];

        if ($coverName) {
            $data['cover_image'] = $coverName;
        }
        if ($this->type === 'ebook') {
            if ($pdfName) {
                $data['pdf_file'] = 'books/pdfs/' . $pdfName;
            }
        } else {
            $data['pdf_file'] = null;
        }

        if ($this->isEditMode) {
            $book = Book::find($this->bookId);
            $book->update($data);
            $this->message = 'Buku berhasil diperbarui!';
        } else {
            Book::create($data);
            $this->message = 'Buku baru berhasil ditambahkan!';
        }

        $this->messageType = 'success';
        $this->activeForm = false;
        $this->resetForm();
    }

    public function deleteBook($id)
    {
        $book = Book::find($id);
        if ($book) {
            $book->delete();
            $this->message = 'Buku berhasil dihapus.';
            $this->messageType = 'success';
        }
    }

    public function cancel()
    {
        $this->activeForm = false;
        $this->resetForm();
    }

    public function showImport()
    {
        $this->reset(['importFile']);
        $this->showImportModal = true;
    }

    public function closeImport()
    {
        $this->showImportModal = false;
        $this->reset(['importFile']);
    }

    public function importBooks()
    {
        $this->validate([
            'importFile' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $path = $this->importFile->getRealPath();
        $file = fopen($path, 'r');
        
        // Detect separator
        $headerLine = fgets($file);
        $separator = ';';
        if (strpos($headerLine, ';') === false && strpos($headerLine, ',') !== false) {
            $separator = ',';
        }
        rewind($file);

        // Read header
        $headers = fgetcsv($file, 0, $separator);
        if ($headers && isset($headers[0])) {
            $headers[0] = preg_replace('/[\x{FEFF}\x{FFFE}]/u', '', $headers[0]);
        }

        $importedCount = 0;
        $skippedCount = 0;

        while (($row = fgetcsv($file, 0, $separator)) !== false) {
            if (count($row) < count($headers)) {
                continue;
            }
            $data = array_combine($headers, array_slice($row, 0, count($headers)));

            if (empty($data['judul']) || empty($data['isbn'])) {
                $skippedCount++;
                continue;
            }

            if (Book::where('isbn', trim($data['isbn']))->exists()) {
                $skippedCount++;
                continue;
            }

            $catName = !empty($data['kategori']) ? trim($data['kategori']) : 'Lainnya';
            if ($this->type === 'physical' && $this->physicalFilter === 'buku-paket') {
                $catName = 'Buku Paket';
            }
            $category = Category::firstOrCreate(
                ['slug' => str()->slug($catName)],
                ['name' => $catName]
            );

            $shelfName = !empty($data['rak']) ? trim($data['rak']) : 'Umum';
            $shelf = Shelf::firstOrCreate(
                ['slug' => str()->slug($shelfName)],
                ['name' => $shelfName]
            );

            Book::create([
                'title' => trim($data['judul']),
                'isbn' => trim($data['isbn']),
                'author' => !empty($data['penulis']) ? trim($data['penulis']) : '-',
                'publisher' => !empty($data['penerbit']) ? trim($data['penerbit']) : '-',
                'publication_year' => !empty($data['tahun_terbit']) ? (int)$data['tahun_terbit'] : date('Y'),
                'description' => !empty($data['deskripsi']) ? trim($data['deskripsi']) : null,
                'stock' => !empty($data['stok']) ? (int)$data['stok'] : 1,
                'total_pages' => !empty($data['total_halaman']) ? (int)$data['total_halaman'] : 100,
                'category_id' => $category->id,
                'shelf_id' => $shelf->id,
            ]);

            $importedCount++;
        }

        fclose($file);

        $this->closeImport();
        $this->message = "Berhasil mengimpor {$importedCount} buku. (Dilewati/Sudah Ada: {$skippedCount})";
        $this->messageType = 'success';
    }

    private function resetForm()
    {
        $this->reset([
            'bookId', 'title', 'isbn', 'author', 'publisher', 'publication_year', 
            'description', 'category_id', 'shelf_id', 'stock', 'total_pages', 
            'coverImageFile', 'pdfFileFile'
        ]);
        $this->resetErrorBag();
    }

    public function render()
    {
        $query = Book::with(['category', 'shelf']);

        if ($this->type === 'ebook') {
            $query->whereNotNull('pdf_file');
        } else {
            $query->whereNull('pdf_file');
            
            if ($this->physicalFilter === 'buku-paket') {
                $query->whereHas('category', function($q) {
                    $q->where('slug', 'buku-paket');
                });
            } else {
                $query->whereHas('category', function($q) {
                    $q->where('slug', '!=', 'buku-paket');
                });
            }
        }

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('author', 'like', '%' . $this->search . '%')
                  ->orWhere('isbn', 'like', '%' . $this->search . '%');
            });
        }

        $books = $query->latest()->paginate(10);

        // Filter categories depending on active section
        $categoriesQuery = Category::query();
        if ($this->type === 'physical') {
            if ($this->physicalFilter === 'buku-paket') {
                $categoriesQuery->where('slug', 'buku-paket');
            } else {
                $categoriesQuery->where('slug', '!=', 'buku-paket');
            }
        }
        $categories = $categoriesQuery->get();

        return view('livewire.admin-books', [
            'books' => $books,
            'categories' => $categories,
            'shelves' => Shelf::all(),
        ])->layout('layouts.app');
    }
}
