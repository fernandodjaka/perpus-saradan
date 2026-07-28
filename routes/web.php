<?php

use App\Http\Controllers\DashboardController;
use App\Livewire\BookCatalog;
use App\Livewire\BookDetail;
use App\Livewire\EbookReader;
use App\Livewire\AdminCirculation;
use App\Livewire\AdminBooks;
use App\Livewire\AdminClassrooms;
use App\Livewire\AdminStudents;

Route::get('/', function () {
    return view('welcome', [
        'featuredBooks' => \App\Models\Book::with('category')->latest()->take(4)->get(),
        'totalBooks' => \App\Models\Book::count(),
        'totalEbooks' => \App\Models\Book::whereNotNull('pdf_file')->count(),
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/catalog', BookCatalog::class)->name('catalog.index');
    Route::get('/catalog/{book}', BookDetail::class)->name('catalog.show');
    Route::get('/ebook/{book}', EbookReader::class)->name('ebook.read');
    Route::post('/ebook/borrow/{borrow}/finish', [App\Http\Controllers\DashboardController::class, 'finishEbook'])->name('ebook.finish');
    
    // Admin only routes
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/circulation', AdminCirculation::class)->name('circulation');
        Route::get('/books', function() {
            return redirect()->route('admin.books.physical');
        })->name('books');
        Route::get('/books/physical', AdminBooks::class)->name('books.physical');
        Route::get('/books/ebook', AdminBooks::class)->name('books.ebook');
        Route::get('/classrooms', AdminClassrooms::class)->name('classrooms');
        Route::get('/students', AdminStudents::class)->name('students');
        
        // Export routes
        Route::get('/export/books', [\App\Http\Controllers\AdminExportController::class, 'exportBooks'])->name('export.books');
        Route::get('/export/students', [\App\Http\Controllers\AdminExportController::class, 'exportStudents'])->name('export.students');
        Route::get('/export/circulations', [\App\Http\Controllers\AdminExportController::class, 'exportCirculations'])->name('export.circulations');
        
        // Export templates
        Route::get('/export/template/books', [\App\Http\Controllers\AdminExportController::class, 'downloadBooksTemplate'])->name('export.template.books');
        Route::get('/export/template/students', [\App\Http\Controllers\AdminExportController::class, 'downloadStudentsTemplate'])->name('export.template.students');
    });
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
