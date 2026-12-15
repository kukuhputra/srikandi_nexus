<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PertanggungJawaban;
use App\Models\PertanggungJawabanTransaction;

class PertanggungJawabanSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing to avoid duplicates on re-seed
        PertanggungJawaban::truncate();

        $trip1 = PertanggungJawaban::create([
            'nomor_laporan' => 'TRIP-2026-003',
            'tanggal' => '2026-12-08',
            'kegiatan' => '',
            'keterangan' => 'Perjalanan dinas dan galadiner S2P Cilacap',
            'status' => 'OPEN',
        ]);

        PertanggungJawabanTransaction::create([
            'pertanggung_jawaban_id' => $trip1->id,
            'tanggal' => '2026-12-08',
            'kategori' => 'Konsumsi',
            'uraian' => 'Makan malam tim',
            'jumlah' => 38000,
        ]);

        PertanggungJawabanTransaction::create([
            'pertanggung_jawaban_id' => $trip1->id,
            'tanggal' => '2026-12-08',
            'kategori' => 'Kopi & Snack',
            'uraian' => 'Coffee break rapat',
            'jumlah' => 36000,
        ]);

        PertanggungJawabanTransaction::create([
            'pertanggung_jawaban_id' => $trip1->id,
            'tanggal' => '2026-12-08',
            'kategori' => 'Lainnya',
            'uraian' => 'Transportasi lokal & parkir',
            'jumlah' => 224000,
        ]);

        $trip2 = PertanggungJawaban::create([
            'nomor_laporan' => 'TRIP-2026-002',
            'tanggal' => '2026-09-30',
            'kegiatan' => 'Pembayaran',
            'keterangan' => 'Pembayaran operasional kantor',
            'status' => 'OPEN',
        ]);

        PertanggungJawabanTransaction::create([
            'pertanggung_jawaban_id' => $trip2->id,
            'tanggal' => '2026-09-30',
            'kategori' => 'Operasional',
            'uraian' => 'Pembelian perlengkapan kantor',
            'jumlah' => 150000,
        ]);
    }
}
