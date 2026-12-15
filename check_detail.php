<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$s = App\Models\Sppb::where('no_sppb', '26102604-LED')->with('details')->first();
if ($s) {
    echo "SPPB Keterangan: " . var_export($s->keterangan, true) . PHP_EOL;
    foreach($s->details as $d) {
        echo " - Item: {$d->nama_barang} | Detail Ket: " . var_export($d->keterangan, true) . PHP_EOL;
    }
} else {
    echo "Not found\n";
}
