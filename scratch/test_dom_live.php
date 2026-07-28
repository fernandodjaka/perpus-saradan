<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

use Illuminate\Contracts\Console\Kernel;
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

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

file_put_contents(__DIR__ . '/rendered.html', $html);

$lines = explode("\n", $html);
foreach ($lines as $i => $line) {
    printf("%4d: %s\n", $i + 1, $line);
}
