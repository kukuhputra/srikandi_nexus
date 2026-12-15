<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Gaji Crew - {{ $selectedPeriod }} - MV. Srikandi Indonesia 19</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 3mm;
        }
        body { font-family: Arial, sans-serif; font-size: 7pt; color: #000; margin: 0; background: #fff; line-height: 1.1; }
        .header { text-align: center; margin-bottom: 2px; }
        .header h2 { margin: 0 0 1px 0; font-size: 10pt; text-transform: uppercase; font-weight: bold; }
        .header h3 { margin: 0 0 1px 0; font-size: 9pt; text-transform: uppercase; font-weight: bold; }
        .header h4 { margin: 0; font-size: 8pt; text-transform: uppercase; font-weight: bold; color: #333; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 2px; font-size: 7pt; }
        th, td { border: 1px solid #333; padding: 1.5px 3px; text-align: left; vertical-align: middle; }
        th { background-color: #e6e6e6; font-weight: bold; text-align: center; font-size: 7pt; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-mono { font-family: monospace; }
        
        .flex-container { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-top: 4px; page-break-inside: avoid; }
        .summary-box { width: 48%; border: 1px solid #333; padding: 3px 6px; font-size: 7pt; }
        .summary-box table { margin-top: 0; border: none; font-size: 7pt; }
        .summary-box td { border: none; padding: 1px 2px; }

        .signature-section { margin-top: 6px; display: flex; justify-content: space-between; page-break-inside: avoid; }
        .signature-box { text-align: center; width: 180px; font-size: 7.5pt; }
        .signature-space { height: 25px; }

        @media print {
            body { margin: 0; }
            .no-print { display: none; }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 15px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #0284c7; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">🖨️ Cetak / Print PDF</button>
    </div>

    <div class="header">
        <h2>REKAPITULASI GAJI CREW 2026</h2>
        <h3>GAJI BULAN {{ strtoupper($selectedPeriod) }}</h3>
        <h4>MV. SRIKANDI INDONESIA 19</h4>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Nama Awak Kapal</th>
                <th>Jabatan</th>
                <th class="text-right">Standar Gaji</th>
                <th class="text-center">Periode Kerja</th>
                <th class="text-center">Hari</th>
                <th class="text-right">Total Gaji</th>
                <th class="text-right">Bayar Cash</th>
                <th class="text-right">Transfer</th>
                <th>Bank</th>
                <th>No. Rekening</th>
                <th>Nama Rekening / Penerima</th>
            </tr>
        </thead>
        <tbody>
            @php
                $sumBasic = 0;
                $sumTotal = 0;
                $sumCash = 0;
                $sumTransfer = 0;
            @endphp
            @forelse($salaries as $index => $sal)
            @php
                $crewTotal = $sal->cash_amount + $sal->transfer_amount;
                $sumBasic += $sal->basic_salary;
                $sumTotal += $crewTotal;
                $sumCash += $sal->cash_amount;
                $sumTransfer += $sal->transfer_amount;
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><strong>{{ $sal->name }}</strong></td>
                <td>{{ $sal->duties_on_board }}</td>
                <td class="text-right font-mono">{{ number_format($sal->basic_salary, 0, ',', '.') }}</td>
                <td class="text-center" style="font-size: 8.5pt;">{{ $sal->working_period ?: '-' }}</td>
                <td class="text-center">{{ $sal->working_days }}</td>
                <td class="text-right font-mono font-bold">{{ number_format($crewTotal, 0, ',', '.') }}</td>
                <td class="text-right font-mono">{{ $sal->cash_amount > 0 ? number_format($sal->cash_amount, 0, ',', '.') : '-' }}</td>
                <td class="text-right font-mono">{{ $sal->transfer_amount > 0 ? number_format($sal->transfer_amount, 0, ',', '.') : '-' }}</td>
                <td>{{ $sal->bank_name ?: '-' }}</td>
                <td class="font-mono">{{ $sal->bank_account_no ?: '-' }}</td>
                <td>{{ $sal->bank_account_holder ?: $sal->name }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="12" class="text-center">Belum ada data gaji untuk periode ini.</td>
            </tr>
            @endforelse
            <tr style="background-color: #f2f2f2; font-weight: bold;">
                <td colspan="3" class="text-right">TOTAL :</td>
                <td class="text-right font-mono">Rp {{ number_format($sumBasic, 0, ',', '.') }}</td>
                <td colspan="2"></td>
                <td class="text-right font-mono">Rp {{ number_format($sumTotal, 0, ',', '.') }}</td>
                <td class="text-right font-mono">Rp {{ number_format($sumCash, 0, ',', '.') }}</td>
                <td class="text-right font-mono">Rp {{ number_format($sumTransfer, 0, ',', '.') }}</td>
                <td colspan="3"></td>
            </tr>
        </tbody>
    </table>

    @if($opCost)
    <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: flex-start;">
        <div style="width: 50%; border: 1px solid #333; padding: 10px; font-size: 9.5pt;">
            <strong>REKAPITULASI BIAYA OPERASIONAL & UANG MAKAN</strong>
            <table style="margin-top: 5px; width: 100%; border: none;">
                <tr>
                    <td style="border: none; padding: 3px 0;">Jumlah Hari Periode</td>
                    <td style="border: none; padding: 3px 0;" class="text-right">: {{ \Carbon\Carbon::parse($salaries->first()->end_date ?? now())->daysInMonth ?? 30 }} hari</td>
                </tr>
                <tr>
                    <td style="border: none; padding: 3px 0;">Jumlah Crew</td>
                    <td style="border: none; padding: 3px 0;" class="text-right">: {{ count($salaries) }} orang</td>
                </tr>
                <tr>
                    <td style="border: none; padding: 3px 0;">Total Uang Makan</td>
                    <td style="border: none; padding: 3px 0;" class="text-right font-mono">: Rp {{ number_format($opCost->uang_makan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="border: none; padding: 3px 0;">UM Crew Tambahan / Baru</td>
                    <td style="border: none; padding: 3px 0;" class="text-right font-mono">: Rp {{ number_format($opCost->um_tambahan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="border: none; padding: 3px 0;">Transport & Belanja</td>
                    <td style="border: none; padding: 3px 0;" class="text-right font-mono">: Rp {{ number_format($opCost->transport_belanja, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="border: none; padding: 3px 0;">Petty Cash</td>
                    <td style="border: none; padding: 3px 0;" class="text-right font-mono">: Rp {{ number_format($opCost->petty_cash, 0, ',', '.') }}</td>
                </tr>
                <tr style="font-weight: bold; border-top: 1px solid #333;">
                    <td style="border: none; padding: 5px 0 3px 0;">TOTAL BIAYA OPERASIONAL</td>
                    <td style="border: none; padding: 5px 0 3px 0;" class="text-right font-mono">: Rp {{ number_format($opCost->uang_makan + $opCost->um_tambahan + $opCost->transport_belanja + $opCost->petty_cash, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <div style="width: 45%; border: 1px solid #333; padding: 10px; font-size: 9.5pt;">
            <strong>GRAND TOTAL KESELURUHAN</strong>
            <table style="margin-top: 5px; width: 100%; border: none;">
                <tr>
                    <td style="border: none; padding: 3px 0;">Total Gaji Crew</td>
                    <td style="border: none; padding: 3px 0;" class="text-right font-mono">: Rp {{ number_format($sumTotal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="border: none; padding: 3px 0;">Total Biaya Operasional</td>
                    <td style="border: none; padding: 3px 0;" class="text-right font-mono">: Rp {{ number_format($opCost->uang_makan + $opCost->um_tambahan + $opCost->transport_belanja + $opCost->petty_cash, 0, ',', '.') }}</td>
                </tr>
                <tr style="font-weight: bold; font-size: 11pt; border-top: 1px solid #333;">
                    <td style="border: none; padding: 8px 0 3px 0;">GRAND TOTAL</td>
                    <td style="border: none; padding: 8px 0 3px 0;" class="text-right font-mono">: Rp {{ number_format($sumTotal + $opCost->uang_makan + $opCost->um_tambahan + $opCost->transport_belanja + $opCost->petty_cash, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>
    </div>
    @endif

    <div class="signature-section">
        <div class="signature-box">
            <p>Diajukan oleh,</p>
            <div class="signature-space"></div>
            <p><strong>Staff / Operasional</strong></p>
        </div>
        <div class="signature-box">
            <p>Mengetahui,</p>
            <div class="signature-space"></div>
            <p><strong>Capt Djongko</strong></p>
        </div>
    </div>
</body>
</html>
