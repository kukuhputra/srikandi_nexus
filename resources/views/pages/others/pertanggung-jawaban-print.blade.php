<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan - {{ $report->nomor_laporan }}</title>
    <style>
        @page { size: A4; margin: 20mm; }
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 12px; color: #1e293b; margin: 0; padding: 0; line-height: 1.5; background: #fff; }
        .header { margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid #cbd5e1; display: flex; justify-content: space-between; align-items: flex-end; }
        .header-title h2 { margin: 0 0 4px 0; font-size: 18px; font-weight: 700; color: #0f172a; letter-spacing: -0.025em; }
        .header-title p { margin: 0; color: #64748b; font-size: 12px; font-weight: 500; }
        .header-meta { text-align: right; }
        .header-meta p { margin: 0; font-size: 12px; color: #334155; }

        .info-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 14px 18px; margin-bottom: 24px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 24px; }
        .info-item { display: flex; font-size: 12px; }
        .info-label { width: 110px; color: #64748b; font-weight: 500; }
        .info-value { color: #0f172a; font-weight: 600; flex: 1; }

        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 12px; }
        .data-table th, .data-table td { border: 1px solid #e2e8f0; padding: 8px 12px; text-align: left; }
        .data-table th { background-color: #f1f5f9; color: #334155; font-weight: 600; text-transform: uppercase; font-size: 10.5px; letter-spacing: 0.05em; }
        .data-table tbody tr:nth-child(even) { background-color: #f8fafc; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .summary-section { width: 100%; margin-top: 20px; display: flex; justify-content: flex-end; }
        .summary-table { width: 280px; border-collapse: collapse; font-size: 12px; }
        .summary-table td { padding: 6px 12px; border: 1px solid #e2e8f0; }
        .summary-table td:first-child { color: #475569; font-weight: 500; }
        .summary-table td:last-child { text-align: right; font-weight: 600; color: #0f172a; }
        .summary-table tr.total-row { background-color: #f1f5f9; font-weight: 700; font-size: 13px; }

        .footer { margin-top: 60px; display: flex; justify-content: space-between; align-items: flex-end; page-break-inside: avoid; }
        .signature { width: 200px; text-align: left; }
        .signature p { margin: 0; font-size: 12px; color: #334155; }
        .signature .space { height: 60px; }
        .signature .name { font-weight: 600; color: #0f172a; border-bottom: 1px solid #cbd5e1; display: inline-block; width: 100%; padding-bottom: 2px; }

        @media print {
            .no-print { display: none; }
            body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px; background: #f1f5f9; padding: 12px 18px; border-radius: 8px; display: flex; gap: 10px; align-items: center; border: 1px solid #cbd5e1;">
        <span style="font-weight: 600; font-size: 12px; color: #475569;">Mode Cetak Laporan:</span>
        <button onclick="window.print()" style="padding: 6px 14px; background: #0f172a; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-weight: 500; font-size: 12px;">Cetak Dokumen</button>
        <button onclick="window.close()" style="padding: 6px 14px; background: #64748b; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-weight: 500; font-size: 12px;">Tutup</button>
    </div>

    <div class="header">
        <div class="header-title">
            <h2>LAPORAN PERTANGGUNG JAWABAN</h2>
            <p>Srikandi Nexus Financial System</p>
        </div>
        <div class="header-meta">
            <p><strong>No:</strong> {{ $report->nomor_laporan }}</p>
            <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($report->tanggal)->format('d/m/Y') }}</p>
        </div>
    </div>

    <div class="info-card">
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Kegiatan</span>
                <span class="info-value">: {{ $report->kegiatan }}</span>
            </div>
            @if($report->keterangan)
            <div class="info-item" style="grid-column: span 2;">
                <span class="info-label">Keterangan</span>
                <span class="info-value">: {{ $report->keterangan }}</span>
            </div>
            @endif
        </div>
    </div>

    @php
        $totalMasuk = $report->transactions->where('tipe', 'IN')->sum('jumlah');
        $totalKeluar = $report->transactions->where('tipe', 'OUT')->sum('jumlah');
        $sisaSaldo = $totalMasuk - $totalKeluar;
    @endphp

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 35px;" class="text-center">No</th>
                <th style="width: 90px;">Tanggal</th>
                <th>Uraian / Keterangan</th>
                <th style="width: 110px;" class="text-right">Masuk (Rp)</th>
                <th style="width: 110px;" class="text-right">Keluar (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report->transactions as $index => $txn)
            <tr>
                <td class="text-center" style="color: #64748b;">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($txn->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $txn->uraian }}</td>
                <td class="text-right" style="color: {{ $txn->tipe === 'IN' ? '#059669' : 'inherit' }}; font-weight: {{ $txn->tipe === 'IN' ? '600' : 'normal' }};">
                    @if($txn->tipe === 'IN')
                        {{ number_format($txn->jumlah, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>
                <td class="text-right" style="color: {{ $txn->tipe === 'OUT' ? '#dc2626' : 'inherit' }}; font-weight: {{ $txn->tipe === 'OUT' ? '600' : 'normal' }};">
                    @if($txn->tipe === 'OUT')
                        {{ number_format($txn->jumlah, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center" style="color: #94a3b8; font-style: italic; padding: 20px;">Belum ada transaksi tercatat.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f1f5f9; font-weight: bold;">
                <td colspan="3" class="text-right">TOTAL TRANSAKSI:</td>
                <td class="text-right" style="color: #059669;">{{ number_format($totalMasuk, 0, ',', '.') }}</td>
                <td class="text-right" style="color: #dc2626;">{{ number_format($totalKeluar, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="summary-section">
        <table class="summary-table">
            <tr>
                <td>Total Masuk</td>
                <td>Rp {{ number_format($totalMasuk, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total Keluar</td>
                <td>Rp {{ number_format($totalKeluar, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <td>Saldo Akhir</td>
                <td>Rp {{ number_format($sisaSaldo, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <div class="signature">
            <p>Dibuat oleh,</p>
            <div class="space"></div>
            <span class="name">&nbsp;</span>
        </div>
    </div>
</body>
</html>
