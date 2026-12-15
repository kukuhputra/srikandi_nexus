<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\PertanggungJawaban;
use App\Models\PertanggungJawabanTransaction;

echo "=== SYNCING LAPORANKU DATA TO POSTGRESQL NEXUS_DB ===\n";

// Trip 3
$trip3 = PertanggungJawaban::updateOrCreate(
    ['nomor_laporan' => 'TRIP-2026-003'],
    [
        ['tanggal' => '2026-12-08',
                'kegiatan' => 'Trip Bersama',
                'keterangan' => 'Perjalanan dinas dan trip bersama',
        'status' => 'OPEN',
    ]
);

$txns3 = [
    ['tanggal' => '2026-12-09 17:30:29', 'kategori' => 'Lainnya', 'uraian' => 'Grabs dari S2P ke Kontrakan', 'tipe' => 'OUT', 'jumlah' => 53500],
    ['tanggal' => '2026-12-09 17:29:01', 'kategori' => 'Lainnya', 'uraian' => 'Grabs kontrakan ke S2P', 'tipe' => 'OUT', 'jumlah' => 53500],
    ['tanggal' => '2026-12-09 17:28:06', 'kategori' => 'Lainnya', 'uraian' => 'Grabs dari pangkalan perahu ke kontrakan', 'tipe' => 'OUT', 'jumlah' => 12500],
    ['tanggal' => '2026-12-08 10:00:00', 'kategori' => 'Konsumsi', 'uraian' => 'Makan malam tim Galadiner', 'tipe' => 'OUT', 'jumlah' => 178500],
    ['tanggal' => '2026-12-08 08:00:00', 'kategori' => 'Lainnya', 'uraian' => 'Pemasukan awal / Saldo Trip', 'tipe' => 'IN', 'jumlah' => 500000],
];

foreach ($txns3 as $t) {
    PertanggungJawabanTransaction::updateOrCreate(
        [
            'pertanggung_jawaban_id' => $trip3->id,
            'uraian' => $t['uraian'],
        ],
        [
            'tanggal' => $t['tanggal'],
            'kategori' => $t['kategori'],
            'tipe' => $t['tipe'],
            'jumlah' => $t['jumlah'],
        ]
    );
}

// Trip 2
$trip2 = PertanggungJawaban::updateOrCreate(
    ['nomor_laporan' => 'TRIP-2026-002'],
    [
        'tanggal' => '2026-09-30',
        'kegiatan' => 'Pembayaran',
        'keterangan' => 'Pembayaran rutin dan operasional',
        'status' => 'OPEN',
    ]
);

$txns2 = [
    ['tanggal' => '2026-09-30 10:00:00', 'kategori' => 'Lainnya', 'uraian' => 'Pemasukan Kas', 'tipe' => 'IN', 'jumlah' => 1000000],
    ['tanggal' => '2026-09-30 12:00:00', 'kategori' => 'Konsumsi', 'uraian' => 'Konsumsi Rapat', 'tipe' => 'OUT', 'jumlah' => 250000],
];

foreach ($txns2 as $t) {
    PertanggungJawabanTransaction::updateOrCreate(
        [
            'pertanggung_jawaban_id' => $trip2->id,
            'uraian' => $t['uraian'],
        ],
        [
            'tanggal' => $t['tanggal'],
            'kategori' => $t['kategori'],
            'tipe' => $t['tipe'],
            'jumlah' => $t['jumlah'],
        ]
    );
}

echo "Sync completed successfully! Total trips: " . PertanggungJawaban::count() . ", Total transactions: " . PertanggungJawabanTransaction::count() . "\n";
