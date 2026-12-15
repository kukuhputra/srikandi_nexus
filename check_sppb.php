<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

foreach(App\Models\Sppb::all() as $s) {
    echo "No: {$s->no_sppb} | Ket: " . ($s->keterangan ?? 'NULL') . PHP_EOL;
}
