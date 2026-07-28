<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Student;
use App\Models\Borrow;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminExportController extends Controller
{
    /**
     * Export books list based on filters.
     */
    public function exportBooks(Request $request): StreamedResponse
    {
        $type = $request->query('type');
        $category = $request->query('category');

        $query = Book::with(['category', 'shelf']);

        if ($type === 'ebook') {
            $query->whereNotNull('pdf_file');
        } else {
            $query->whereNull('pdf_file');
            if ($category === 'buku-paket') {
                $query->whereHas('category', function ($q) {
                    $q->where('slug', 'buku-paket');
                });
            } elseif ($category === 'umum') {
                $query->whereHas('category', function ($q) {
                    $q->where('slug', '!=', 'buku-paket');
                });
            }
        }

        $books = $query->latest()->get();
        
        $filename = 'export_buku_' . ($type ?: 'semua') . '_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['No', 'Judul', 'ISBN/Barcode', 'Penulis', 'Penerbit', 'Tahun Terbit', 'Kategori', 'Rak/Lokasi', 'Stok', 'Total Halaman', 'Tipe Buku'];

        $callback = function () use ($books, $columns) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, $columns, ';');

            foreach ($books as $index => $book) {
                fputcsv($file, [
                    $index + 1,
                    $book->title,
                    $book->isbn,
                    $book->author,
                    $book->publisher,
                    $book->publication_year,
                    $book->category ? $book->category->name : '-',
                    $book->shelf ? $book->shelf->name : '-',
                    $book->pdf_file ? '-' : $book->stock,
                    $book->total_pages,
                    $book->pdf_file ? 'E-Book' : 'Fisik',
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export student records based on classroom/grade filters.
     */
    public function exportStudents(Request $request): StreamedResponse
    {
        $grade = $request->query('grade');
        $classroomId = $request->query('classroom_id');

        $query = Student::with(['user', 'classroom']);

        if (!empty($grade)) {
            $query->whereHas('classroom', function ($q) use ($grade) {
                $q->where('grade', $grade);
            });
        }

        if (!empty($classroomId)) {
            $query->where('classroom_id', $classroomId);
        }

        $students = $query->latest()->get();
        $filename = 'export_siswa_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['No', 'Nama Siswa', 'NISN', 'Email', 'Tingkat Kelas', 'Nama Kelas', 'No. HP', 'Alamat', 'Limit Pinjam', 'Terdaftar Pada'];

        $callback = function () use ($students, $columns) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, $columns, ';');

            foreach ($students as $index => $student) {
                fputcsv($file, [
                    $index + 1,
                    $student->user->name,
                    $student->nisn,
                    $student->user->email,
                    $student->classroom ? 'Kelas ' . $student->classroom->grade : '-',
                    $student->classroom ? $student->classroom->name : '-',
                    $student->phone_number ?: '-',
                    $student->address ?: '-',
                    $student->max_borrow_limit,
                    $student->created_at->format('d-m-Y'),
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export circulation transactions based on statuses.
     */
    public function exportCirculations(Request $request): StreamedResponse
    {
        $status = $request->query('status');

        $query = Borrow::with(['student.user', 'book']);

        if (!empty($status) && $status !== 'all') {
            $query->where('status', $status);
        }

        $borrows = $query->latest()->get();
        $filename = 'export_sirkulasi_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['No', 'Nama Siswa', 'NISN', 'Judul Buku', 'ISBN/Barcode', 'Tanggal Pinjam', 'Batas Kembali', 'Tanggal Dikembalikan', 'Denda Terbayar', 'Status'];

        $callback = function () use ($borrows, $columns) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, $columns, ';');

            foreach ($borrows as $index => $borrow) {
                fputcsv($file, [
                    $index + 1,
                    $borrow->student->user->name,
                    $borrow->student->nisn,
                    $borrow->book->title,
                    $borrow->book->isbn,
                    $borrow->borrow_date ? $borrow->borrow_date->format('d-m-Y') : '-',
                    $borrow->due_date ? $borrow->due_date->format('d-m-Y') : '-',
                    $borrow->return_date ? $borrow->return_date->format('d-m-Y') : '-',
                    $borrow->fine_amount ?: 0,
                    strtoupper($borrow->status),
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Download Books CSV Template.
     */
    public function downloadBooksTemplate(): StreamedResponse
    {
        $filename = 'template_impor_buku.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $columns = ['judul', 'isbn', 'penulis', 'penerbit', 'tahun_terbit', 'deskripsi', 'stok', 'total_halaman', 'kategori', 'rak'];
        
        $callback = function () use ($columns) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, $columns, ';');
            
            // Example row
            fputcsv($file, [
                'Laskar Pelangi',
                '9789793062791',
                'Andrea Hirata',
                'Bentang Pustaka',
                '2005',
                'Novel tentang perjuangan sepuluh anak di Belitung.',
                '5',
                '529',
                'Novel',
                'Rak A-1'
            ], ';');
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Download Students CSV Template.
     */
    public function downloadStudentsTemplate(): StreamedResponse
    {
        $filename = 'template_impor_siswa.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $columns = ['nama', 'email', 'nisn', 'tingkat_kelas', 'nama_kelas', 'nomor_hp', 'alamat', 'limit_pinjam'];

        $callback = function () use ($columns) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, $columns, ';');

            // Example row
            fputcsv($file, [
                'Ahmad Dahlan',
                'ahmad@perpus.sch.id',
                '1029384756',
                '10',
                'RPL 1',
                '08123456789',
                'Jl. Raya Sukajadi No. 12',
                '3'
            ], ';');

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
