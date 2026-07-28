<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

use Illuminate\Contracts\Console\Kernel;
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

try {
    $html = view('livewire.admin-books', [
        'books' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10),
        'categories' => collect([]),
        'shelves' => collect([]),
        'type' => 'physical',
        'physicalFilter' => 'umum',
        'message' => '',
        'messageType' => '',
        'activeForm' => false,
        'showImportModal' => false,
        'search' => '',
    ])->render();
    
    echo "RENDERED HTML LENGTH: " . strlen($html) . "\n";
    echo "RENDERED HTML:\n";
    echo "====================================\n";
    echo $html;
    echo "\n====================================\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
