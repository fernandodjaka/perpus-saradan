<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Student;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\Reservation;
use Carbon\Carbon;

class AdminCirculation extends Component
{
    // Issue form
    public $searchStudent = '';
    public $searchBook = '';
    public $selectedStudentId = null;
    public $selectedBookId = null;
    
    // Auto-complete suggestion arrays
    public $studentSuggestions = [];
    public $bookSuggestions = [];

    // Success/error messages
    public $message = '';
    public $messageType = ''; // 'success' or 'error'

    // Tab control
    public $activeTab = 'borrow'; // 'borrow', 'return', 'reservations'

    // Return search
    public $searchReturnNisn = '';
    public $activeBorrowsForReturn = [];

    // Scan Barcode input
    public $scanCode = '';

    // Class Borrowing fields
    public $selectedClassroomId = '';
    public $selectedClassBookId = null;
    public $searchClassBook = '';
    public $classBookSuggestions = [];

    public function updatedSearchStudent()
    {
        if (strlen($this->searchStudent) > 1) {
            $this->studentSuggestions = Student::with('user')
                ->where('nisn', 'like', '%' . $this->searchStudent . '%')
                ->orWhereHas('user', function ($q) {
                    $q->where('name', 'like', '%' . $this->searchStudent . '%');
                })
                ->take(5)
                ->get()
                ->map(function($student) {
                    return [
                        'id' => $student->id,
                        'nisn' => $student->nisn,
                        'name' => $student->user->name
                    ];
                })
                ->toArray();
        } else {
            $this->studentSuggestions = [];
        }
    }

    public function updatedSearchBook()
    {
        if (strlen($this->searchBook) > 1) {
            $this->bookSuggestions = Book::whereNull('pdf_file') // Physical books only
                ->where(function($q) {
                    $q->where('title', 'like', '%' . $this->searchBook . '%')
                      ->orWhere('isbn', 'like', '%' . $this->searchBook . '%');
                })
                ->take(5)
                ->get()
                ->map(function($book) {
                    return [
                        'id' => $book->id,
                        'isbn' => $book->isbn,
                        'title' => $book->title
                    ];
                })
                ->toArray();
        } else {
            $this->bookSuggestions = [];
        }
    }

    public function selectStudent($id, $name, $nisn)
    {
        $this->selectedStudentId = $id;
        $this->searchStudent = "$name ($nisn)";
        $this->studentSuggestions = [];
    }

    public function selectBook($id, $title, $isbn)
    {
        $this->selectedBookId = $id;
        $this->searchBook = "$title ($isbn)";
        $this->bookSuggestions = [];
    }

    public function updatedScanCode()
    {
        if (empty($this->scanCode)) {
            return;
        }

        // 1. Cari berdasarkan NISN Siswa (10 digit)
        $student = Student::with('user')->where('nisn', $this->scanCode)->first();
        if ($student) {
            $this->selectStudent($student->id, $student->user->name, $student->nisn);
            $this->message = "Siswa " . $student->user->name . " (" . $student->nisn . ") berhasil terpilih!";
            $this->messageType = 'success';
            $this->scanCode = '';
            return;
        }

        // 2. Cari berdasarkan ISBN Buku Fisik
        $book = Book::where('isbn', $this->scanCode)->whereNull('pdf_file')->first();
        if ($book) {
            $this->selectBook($book->id, $book->title, $book->isbn);
            $this->message = "Buku \"" . $book->title . "\" (" . $book->isbn . ") berhasil terpilih!";
            $this->messageType = 'success';
            $this->scanCode = '';
            return;
        }

        // Jika tidak ditemukan
        $this->message = "Barcode '" . $this->scanCode . "' tidak terdaftar sebagai NISN Siswa atau ISBN Buku.";
        $this->messageType = 'error';
        $this->scanCode = '';
    }

    public function processWebcamScan($code)
    {
        $this->scanCode = $code;
        $this->updatedScanCode();
    }

    public function getBorrowDurationInfo()
    {
        if (!$this->selectedBookId) {
            return [
                'label' => '14 Hari',
                'date' => Carbon::today()->addDays(14)->format('d M Y'),
            ];
        }

        $book = Book::find($this->selectedBookId);
        if ($book && $book->category && $book->category->slug === 'buku-paket') {
            $currentYear = Carbon::today()->year;
            $currentMonth = Carbon::today()->month;
            $endYear = $currentMonth >= 7 ? $currentYear + 1 : $currentYear;
            $date = Carbon::create($endYear, 6, 30);
            return [
                'label' => '1 Tahun Ajaran (s.d Kenaikan Kelas)',
                'date' => $date->format('d M Y'),
            ];
        }

        return [
            'label' => '14 Hari',
            'date' => Carbon::today()->addDays(14)->format('d M Y'),
        ];
    }


    public function processBorrow()
    {
        if (!$this->selectedStudentId || !$this->selectedBookId) {
            $this->message = 'Silakan pilih siswa dan buku terlebih dahulu.';
            $this->messageType = 'error';
            return;
        }

        $student = Student::find($this->selectedStudentId);
        $book = Book::find($this->selectedBookId);

        if (!$student) {
            $this->message = 'Siswa tidak ditemukan.';
            $this->messageType = 'error';
            return;
        }

        if (!$book) {
            $this->message = 'Buku tidak ditemukan.';
            $this->messageType = 'error';
            return;
        }

        // Validate stock
        if ($book->stock <= 0) {
            $this->message = 'Stok buku ini habis. Silakan daftarkan siswa ke antrean reservasi.';
            $this->messageType = 'error';
            return;
        }

        // Validate limit
        if (!$student->canBorrow()) {
            $this->message = 'Siswa ini telah mencapai batas peminjaman maksimal (' . $student->max_borrow_limit . ' buku).';
            $this->messageType = 'error';
            return;
        }

        // Check if student has already borrowed this book
        $alreadyBorrowed = Borrow::where('student_id', $student->id)
            ->where('book_id', $book->id)
            ->whereIn('status', ['borrowed', 'late'])
            ->exists();

        if ($alreadyBorrowed) {
            $this->message = 'Siswa ini sedang meminjam buku ini.';
            $this->messageType = 'error';
            return;
        }

        // Menentukan tanggal jatuh tempo berdasarkan kategori buku
        $dueDate = Carbon::today()->addDays(14); // Default buku biasa 14 hari

        if ($book->category && $book->category->slug === 'buku-paket') {
            $currentYear = Carbon::today()->year;
            $currentMonth = Carbon::today()->month;
            
            // Jika dipinjam dari Juli s.d Desember (Semester 1), jatuh tempo Juni tahun depan.
            // Jika dipinjam dari Januari s.d Juni (Semester 2), jatuh tempo Juni tahun yang sama.
            $endYear = $currentMonth >= 7 ? $currentYear + 1 : $currentYear;
            $dueDate = Carbon::create($endYear, 6, 30); // 30 Juni akhir tahun ajaran
        }

        // Create borrow
        Borrow::create([
            'student_id' => $student->id,
            'book_id' => $book->id,
            'borrow_date' => Carbon::today(),
            'due_date' => $dueDate,
            'status' => 'borrowed',
        ]);

        // Decrement stock
        $book->decrement('stock');

        // Reset form
        $this->reset(['selectedStudentId', 'selectedBookId', 'searchStudent', 'searchBook']);
        $this->message = 'Peminjaman berhasil diproses!';
        $this->messageType = 'success';
    }

    public function searchLoansForReturn()
    {
        $student = Student::where('nisn', $this->searchReturnNisn)->first();

        if (!$student) {
            $this->activeBorrowsForReturn = [];
            $this->message = 'NISN siswa tidak ditemukan.';
            $this->messageType = 'error';
            return;
        }

        $this->activeBorrowsForReturn = Borrow::with('book.shelf')
            ->where('student_id', $student->id)
            ->whereIn('status', ['borrowed', 'late'])
            ->get()
            ->map(function($borrow) {
                return [
                    'id'          => $borrow->id,
                    'book_title'  => $borrow->book->title,
                    'book_isbn'   => $borrow->book->isbn,
                    'shelf_name'  => $borrow->book->shelf->name,
                    'borrow_date' => $borrow->borrow_date->format('d/m/Y'),
                    'due_date'    => $borrow->due_date->format('d/m/Y'),
                    'status'      => $borrow->status,
                ];
            })
            ->toArray();

        if (count($this->activeBorrowsForReturn) === 0) {
            $this->message = 'Siswa ini tidak memiliki peminjaman aktif.';
            $this->messageType = 'success';
        } else {
            $this->message = '';
        }
    }

    public function processReturn($borrowId)
    {
        $borrow = Borrow::find($borrowId);

        if (!$borrow) {
            $this->message = 'Transaksi peminjaman tidak ditemukan.';
            $this->messageType = 'error';
            return;
        }

        // Pengembalian gratis — tidak ada denda
        $borrow->update([
            'return_date' => Carbon::today(),
            'fine_amount' => 0,
            'status'      => 'returned',
        ]);

        // Tambah stok kembali
        $borrow->book->increment('stock');

        $this->message = 'Pengembalian berhasil! Buku "' . $borrow->book->title . '" telah dikembalikan.';
        $this->messageType = 'success';

        // Refresh daftar pinjaman aktif
        $this->searchLoansForReturn();
    }

    public function approveReservation($resId)
    {
        $res = Reservation::find($resId);

        if (!$res) {
            $this->message = 'Reservasi tidak ditemukan.';
            $this->messageType = 'error';
            return;
        }

        $student = $res->student;
        $book = $res->book;

        // Check if student has reached limit
        if (!$student->canBorrow()) {
            $this->message = 'Siswa telah mencapai batas peminjaman maksimal.';
            $this->messageType = 'error';
            return;
        }

        // Check stock
        if ($book->stock <= 0) {
            $this->message = 'Stok buku ini masih kosong.';
            $this->messageType = 'error';
            return;
        }

        // Create borrow record
        Borrow::create([
            'student_id' => $student->id,
            'book_id' => $book->id,
            'borrow_date' => Carbon::today(),
            'due_date' => Carbon::today()->addDays(14),
            'status' => 'borrowed',
        ]);

        // Update reservation status
        $res->update(['status' => 'approved']);

        // Decrement stock
        $book->decrement('stock');

        $this->message = 'Reservasi disetujui, buku dipinjamkan!';
        $this->messageType = 'success';
    }

    public function cancelReservation($resId)
    {
        $res = Reservation::find($resId);
        if ($res) {
            $res->update(['status' => 'cancelled']);
            $this->message = 'Reservasi berhasil dibatalkan.';
            $this->messageType = 'success';
        }
    }

    public function updatedSearchClassBook()
    {
        if (strlen($this->searchClassBook) > 1) {
            $this->classBookSuggestions = Book::whereNull('pdf_file')
                ->where(function($q) {
                    $q->where('title', 'like', '%' . $this->searchClassBook . '%')
                      ->orWhere('isbn', 'like', '%' . $this->searchClassBook . '%');
                })
                ->take(5)
                ->get()
                ->map(function($book) {
                    return [
                        'id' => $book->id,
                        'isbn' => $book->isbn,
                        'title' => $book->title
                    ];
                })
                ->toArray();
        } else {
            $this->classBookSuggestions = [];
        }
    }

    public function selectClassBook($id, $title, $isbn)
    {
        $this->selectedClassBookId = $id;
        $this->searchClassBook = "$title ($isbn)";
        $this->classBookSuggestions = [];
    }

    public function processClassBorrow()
    {
        if (empty($this->selectedClassroomId) || !$this->selectedClassBookId) {
            $this->message = 'Silakan pilih kelas dan buku terlebih dahulu.';
            $this->messageType = 'error';
            return;
        }

        $classroom = \App\Models\Classroom::with('students.user')->find($this->selectedClassroomId);
        $book = Book::find($this->selectedClassBookId);

        if (!$classroom) {
            $this->message = 'Kelas tidak ditemukan.';
            $this->messageType = 'error';
            return;
        }

        if (!$book) {
            $this->message = 'Buku tidak ditemukan.';
            $this->messageType = 'error';
            return;
        }

        $students = $classroom->students;

        if ($students->isEmpty()) {
            $this->message = 'Kelas ini tidak memiliki siswa terdaftar.';
            $this->messageType = 'error';
            return;
        }

        $successCount = 0;
        $alreadyBorrowedCount = 0;
        $limitExceededCount = 0;
        $outOfStockCount = 0;

        // Determine due date
        $dueDate = Carbon::today()->addDays(14);
        if ($book->category && $book->category->slug === 'buku-paket') {
            $currentYear = Carbon::today()->year;
            $currentMonth = Carbon::today()->month;
            $endYear = $currentMonth >= 7 ? $currentYear + 1 : $currentYear;
            $dueDate = Carbon::create($endYear, 6, 30);
        }

        foreach ($students as $student) {
            if ($book->stock <= 0) {
                $outOfStockCount++;
                continue;
            }

            $alreadyBorrowed = Borrow::where('student_id', $student->id)
                ->where('book_id', $book->id)
                ->whereIn('status', ['borrowed', 'late'])
                ->exists();

            if ($alreadyBorrowed) {
                $alreadyBorrowedCount++;
                continue;
            }

            if (!$student->canBorrow()) {
                $limitExceededCount++;
                continue;
            }

            Borrow::create([
                'student_id' => $student->id,
                'book_id' => $book->id,
                'borrow_date' => Carbon::today(),
                'due_date' => $dueDate,
                'status' => 'borrowed',
            ]);

            $book->decrement('stock');
            $successCount++;
        }

        $msg = "Peminjaman kelas berhasil diproses! " .
               "{$successCount} siswa berhasil dipinjamkan.";
        
        $details = [];
        if ($alreadyBorrowedCount > 0) $details[] = "{$alreadyBorrowedCount} sudah meminjam";
        if ($limitExceededCount > 0) $details[] = "{$limitExceededCount} melebihi limit";
        if ($outOfStockCount > 0) $details[] = "{$outOfStockCount} gagal karena stok habis";

        if (count($details) > 0) {
            $msg .= " (" . implode(', ', $details) . ")";
        }

        $this->message = $msg;
        $this->messageType = 'success';

        $this->reset(['selectedClassroomId', 'selectedClassBookId', 'searchClassBook', 'classBookSuggestions']);
    }

    public function render()
    {
        return view('livewire.admin-circulation', [
            'pendingReservations' => Reservation::with(['student.user', 'book'])
                ->where('status', 'pending')
                ->latest()
                ->get(),
            'classrooms' => \App\Models\Classroom::orderBy('grade')->orderBy('name')->get(),
        ])->layout('layouts.app');
    }
}
