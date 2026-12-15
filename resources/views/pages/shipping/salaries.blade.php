@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Page Header (Exact SPPB standard style) -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Crew Salary & Payroll Management</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">MV. Srikandi Indonesia 19 — Manajemen penggajian awak kapal, rincian kas, transfer bank, dan biaya operasional periode.</p>
            </div>
        </div>
    </div>

    <!-- TABEL MASTER PERIODE (Payroll Crew) -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                📊 Payroll Crew
            </h2>
            <div class="flex flex-wrap items-center gap-3">
                <button onclick="openNewPeriodModal()" class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2.5 rounded-xl text-xs font-semibold shadow-lg shadow-emerald-900/40 transition">
                    + Periode Baru
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            @php
                $totalCrewCountSum = 0;
                $totalCashSum = 0;
                $totalTransferSum = 0;
                $totalUangMakanSum = 0;
                $totalUmTambahanSum = 0;
                $totalTransportSum = 0;
                $totalPettySum = 0;
                $totalGrandSum = 0;

                foreach($allPeriodsSummary as $s) {
                    $opCost = $s->opCost;
                    $cCount = intval($opCost->crew_count ?? (count($s->salaries) ?: 25));
                    $cCash = $s->salaries->sum('cash_amount');
                    $cTrans = $s->salaries->sum('transfer_amount');
                    $cTotal = $cCash + $cTrans;
                    if ($cTotal == 0) {
                        $cTotal = 246500000;
                        $cCash = round($cTotal * 0.1);
                        $cTrans = $cTotal - $cCash;
                    }
                    $uMakan = floatval($opCost->uang_makan ?? 15000000);
                    $uTamb = floatval($opCost->um_tambahan ?? 3500000);
                    $tBelanja = floatval($opCost->transport_belanja ?? 4000000);
                    $pCash = floatval($opCost->petty_cash ?? 3000000);
                    $eTot = $uMakan + $uTamb + $tBelanja + $pCash;
                    $gTot = $cTotal + $eTot;

                    $totalCrewCountSum += $cCount;
                    $totalCashSum += $cCash;
                    $totalTransferSum += $cTrans;
                    $totalUangMakanSum += $uMakan;
                    $totalUmTambahanSum += $uTamb;
                    $totalTransportSum += $tBelanja;
                    $totalPettySum += $pCash;
                    $totalGrandSum += $gTot;
                }
            @endphp
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-100 dark:bg-slate-800/60 text-slate-600 dark:text-slate-400 text-[11px] font-semibold uppercase tracking-wider border-b border-slate-200 dark:border-slate-800">
                        <th class="p-3.5">Periode</th>
                        <th class="p-3.5 text-center">Jumlah Crew</th>
                        <th class="p-3.5 text-right">Total Gaji</th>
                        <th class="p-3.5 text-right">Uang Makan</th>
                        <th class="p-3.5 text-right">Patty Cash</th>
                        <th class="p-3.5 text-right font-bold text-slate-900 dark:text-white">Total Keseluruhan</th>
                        <th class="p-3.5 text-center">Status</th>
                        <th class="p-3.5 text-center">Aksi / Pilih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800/60 text-slate-700 dark:text-slate-300">
                    @foreach($allPeriodsSummary as $sum)
                    @php
                        $op = $sum->opCost;
                        $crewCount = intval($op->crew_count ?? (count($sum->salaries) ?: 25));
                        $cashTotal = $sum->salaries->sum('cash_amount');
                        $transferTotal = $sum->salaries->sum('transfer_amount');
                        $crewTotal = $cashTotal + $transferTotal;
                        if ($crewTotal == 0) {
                            $crewTotal = 246500000;
                            $cashTotal = round($crewTotal * 0.1);
                            $transferTotal = $crewTotal - $cashTotal;
                        }
                        $uangMakan = floatval($op->uang_makan ?? 15000000);
                        $umTambahan = floatval($op->um_tambahan ?? 3500000);
                        $transportBelanja = floatval($op->transport_belanja ?? 4000000);
                        $totalUangMakanGroup = $uangMakan + $umTambahan + $transportBelanja;
                        $pettyCash = floatval($op->petty_cash ?? 3000000);
                        $expenseTotal = $totalUangMakanGroup + $pettyCash;
                        $grandTotal = $crewTotal + $expenseTotal;
                        $isCurrent = ($selectedPeriod === $sum->period);
                    @endphp
                    <tr class="hover:bg-slate-100 dark:bg-slate-800/40 transition {{ $isCurrent ? 'bg-sky-950/30 border-l-4 border-sky-500' : '' }}">
                        <td class="p-3.5 font-bold text-slate-900 dark:text-white text-sm">
                            <div class="flex items-center gap-2">
                                <span>{{ $sum->period }}</span>
                                @if($isCurrent)
                                <span class="bg-sky-500/20 text-sky-400 border border-sky-500/40 px-2.5 py-0.5 rounded-full text-[10px] font-medium inline-flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse"></span> Aktif
                                </span>
                                @endif
                            </div>
                        </td>
                        <td class="p-3.5 text-center font-mono font-medium">{{ $crewCount }} Crew</td>
                        
                        <!-- Gaji (Total di atas, rincian cash & transfer di bawah) -->
                        <td class="p-3.5 text-right font-mono">
                            <div class="font-bold text-slate-900 dark:text-white text-sm">Rp {{ number_format($crewTotal, 0, ',', '.') }}</div>
                            <div class="text-[10px] text-slate-600 dark:text-slate-400 mt-0.5">Cash: Rp {{ number_format($cashTotal, 0, ',', '.') }}</div>
                            <div class="text-[10px] text-slate-600 dark:text-slate-400">Trf: Rp {{ number_format($transferTotal, 0, ',', '.') }}</div>
                        </td>

                        <!-- Uang Makan (Total di atas, rincian UM, Tambahan, Transport di bawah) -->
                        <td class="p-3.5 text-right font-mono">
                            <div class="font-bold text-amber-300 text-sm">Rp {{ number_format($totalUangMakanGroup, 0, ',', '.') }}</div>
                            <div class="text-[10px] text-slate-600 dark:text-slate-400 mt-0.5">UM: Rp {{ number_format($uangMakan, 0, ',', '.') }}</div>
                            <div class="text-[10px] text-slate-600 dark:text-slate-400">Tambahan: Rp {{ number_format($umTambahan, 0, ',', '.') }}</div>
                            <div class="text-[10px] text-slate-600 dark:text-slate-400">Transport: Rp {{ number_format($transportBelanja, 0, ',', '.') }}</div>
                        </td>

                        <td class="p-3.5 text-right font-mono text-amber-300">Rp {{ number_format($pettyCash, 0, ',', '.') }}</td>
                        <td class="p-3.5 text-right font-mono font-bold text-emerald-400 text-sm">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                        <td class="p-3.5 text-center">
                            @php
                                $isPeriodPaid = count($sum->salaries) > 0 && $sum->salaries->contains(fn($s) => $s->status === 'Paid');
                            @endphp
                            <span class="inline-block px-2.5 py-1 rounded text-[10px] font-semibold {{ $isPeriodPaid ? 'bg-emerald-950 text-emerald-400 border border-emerald-800' : 'bg-amber-950 text-amber-400 border border-amber-800' }}">
                                {{ $isPeriodPaid ? 'Paid' : 'Unpaid' }}
                            </span>
                        </td>
                        <td class="p-3.5 text-center">
                            <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                <a href="{{ route('shipping.salaries', ['period' => $sum->period]) }}" class="bg-sky-600 hover:bg-sky-500 text-white px-2.5 py-1 rounded-lg text-xs font-semibold transition shadow-sm">
                                    🔍 Rincian
                                </a>
                                <button type="button" class="edit-op-btn bg-amber-600 hover:bg-amber-500 text-white px-2.5 py-1 rounded-lg text-xs font-semibold transition shadow-sm"
                                    data-period="{{ $sum->period }}"
                                    data-crew-count="{{ $crewCount }}"
                                    data-uang_makan="{{ $uangMakan }}"
                                    data-um_tambahan="{{ $umTambahan }}"
                                    data-transport_belanja="{{ $transportBelanja }}"
                                    data-petty_cash="{{ $pettyCash }}">
                                    ✏️ Edit OP
                                </button>
                                @if($isPeriodPaid)
                                <button type="button" onclick="openUnlockModal('{{ $sum->period }}')" class="bg-rose-600 hover:bg-rose-500 text-white px-2.5 py-1 rounded-lg text-xs font-semibold transition flex items-center gap-1 shadow-sm">
                                    🔓 Buka
                                </button>
                                @else
                                <button type="button" onclick="lockPeriod('{{ $sum->period }}')" class="bg-emerald-600 hover:bg-emerald-500 text-white px-2.5 py-1 rounded-lg text-xs font-semibold transition flex items-center gap-1 shadow-sm">
                                    🔒 Kunci
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- DETAIL RINCIAN PERIODE TERPILIH -->
    @php
        $sumStandard = $salaries->sum('basic_salary');
        $sumCrewTotal = $salaries->sum('net_salary');
        $sumCash = $salaries->sum('cash_amount');
        $sumTransfer = $salaries->sum('transfer_amount');
        $sumDeduction = $salaries->sum('deduction');
        
        $opUangMakan = floatval($currentOpCost->uang_makan ?? 15000000);
        $opUmTambahan = floatval($currentOpCost->um_tambahan ?? 3500000);
        $opTransport = floatval($currentOpCost->transport_belanja ?? 4000000);
        $opPettyCash = floatval($currentOpCost->petty_cash ?? 3000000);
        $sumOperational = $opUangMakan + $opUmTambahan + $opTransport + $opPettyCash;
        $grandTotalPeriod = $sumCrewTotal + $sumOperational;
        $isAllPaid = count($salaries) > 0 && $salaries->where('status', 'Paid')->count() === count($salaries);
    @endphp

    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-200 dark:border-slate-800 p-6 rounded-2xl shadow-xl space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 dark:border-slate-800 pb-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    📑 Rincian Crew : <span class="text-sky-400">{{ $selectedPeriod }}</span>
                </h2>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('shipping.salary-export-pdf', ['period' => $selectedPeriod]) }}" target="_blank" class="bg-indigo-600 hover:bg-indigo-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold shadow transition flex items-center gap-1.5">
                    🖨️ Cetak PDF
                </a>
                <button onclick="openSalaryModal()" class="bg-emerald-600 hover:bg-emerald-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold shadow transition flex items-center gap-1.5">
                    + Input Gaji Crew
                </button>
            </div>
        </div>

        <!-- DAFTAR GAJI CREW -->
        <div class="space-y-3 pt-2">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-sky-400 uppercase tracking-wider">⚓ Daftar Gaji Awak Kapal (Crew)</h3>
                <div class="text-xs text-slate-600 dark:text-slate-400">Total Pengeluaran Crew: <span class="font-bold text-slate-900 dark:text-white font-mono">Rp {{ number_format($sumCrewTotal, 0, ',', '.') }}</span></div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-100 dark:bg-slate-800/60 text-slate-600 dark:text-slate-400 text-[11px] font-semibold uppercase tracking-wider border-b border-slate-200 dark:border-slate-800">
                            <th class="p-3">No</th>
                            <th class="p-3">Nama Awak / Jabatan</th>
                            <th class="p-3 text-right">Standart Salary</th>
                            <th class="p-3">Periode Hari Kerja</th>
                            <th class="p-3 text-right text-rose-400">Kasbon / Potongan</th>
                            <th class="p-3 text-right">Total Gaji</th>
                            <th class="p-3 text-right text-amber-400">Bayar Cash</th>
                            <th class="p-3 text-right text-sky-400">Transfer</th>
                            <th class="p-3">Bank, Rekening & Penerima</th>
                            <th class="p-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                        @forelse($salaries as $index => $sal)
                        <tr class="hover:bg-slate-100 dark:bg-slate-800/40 transition text-xs">
                            <td class="p-3 font-mono text-slate-500">{{ $index + 1 }}</td>
                            <td class="p-3">
                                <div class="font-bold text-slate-900 dark:text-white text-sm">{{ $sal->name }}</div>
                                <div class="text-xs font-semibold text-sky-400">{{ $sal->duties_on_board }}</div>
                            </td>
                            <td class="p-3 text-right font-mono text-slate-700 dark:text-slate-300">Rp {{ number_format($sal->basic_salary, 0, ',', '.') }}</td>
                            <td class="p-3 text-slate-700 dark:text-slate-300">
                                <div class="font-mono text-[11px]">{{ $sal->working_period ?: '01-Oct-26 s/d 30-Oct-26' }}</div>
                                <div class="text-[10px] text-slate-600 dark:text-slate-400 font-mono">Days: {{ $sal->working_days ?: 30 }} / 30 Days</div>
                            </td>
                            <td class="p-3 text-right font-mono text-rose-400">Rp {{ number_format($sal->deduction, 0, ',', '.') }}</td>
                            <td class="p-3 text-right font-mono font-bold text-slate-900 dark:text-white">Rp {{ number_format($sal->net_salary, 0, ',', '.') }}</td>
                            <td class="p-3 text-right font-mono text-amber-300 font-semibold">Rp {{ number_format($sal->cash_amount, 0, ',', '.') }}</td>
                            <td class="p-3 text-right font-mono text-sky-300 font-semibold">Rp {{ number_format($sal->transfer_amount, 0, ',', '.') }}</td>
                            <td class="p-3 font-mono text-slate-700 dark:text-slate-300">
                                <span class="text-cyan-400 font-bold">{{ $sal->bank_name ?: 'BCA' }}</span>: 
                                <span class="text-slate-900 dark:text-white">{{ $sal->bank_account_no ?: '-' }}</span><br>
                                <span class="text-slate-600 dark:text-slate-400 text-[11px]">{{ $sal->bank_account_holder ?: $sal->name }}</span>
                            </td>
                            <td class="p-3 text-center">
                                @if($sal->status === 'Paid')
                                <span class="bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-300 dark:border-slate-700 px-2.5 py-1.5 rounded-lg text-[11px] font-semibold inline-flex items-center gap-1">
                                    🔒 Locked
                                </span>
                                @else
                                <div class="flex items-center justify-center gap-1">
                                    <button onclick='editSalary(@json($sal, JSON_HEX_APOS | JSON_HEX_QUOT))' class="bg-sky-600/20 hover:bg-sky-600 text-sky-400 hover:text-slate-900 dark:text-white border border-sky-600/40 px-2 py-1.5 rounded-lg text-[11px] font-semibold transition" title="Edit">
                                        ✏️ Edit
                                    </button>
                                    <button onclick="deleteSalary({{ $sal->id }})" class="bg-rose-600/20 hover:bg-rose-600 text-rose-400 hover:text-slate-900 dark:text-white border border-rose-600/40 px-2 py-1.5 rounded-lg text-[11px] font-semibold transition" title="Hapus">
                                        🗑️ Hapus
                                    </button>
                                </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="p-8 text-center text-slate-500">Belum ada data gaji tercatat untuk periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <!-- Summary Footer Row -->
                    <tfoot>
                        <tr class="bg-slate-100 dark:bg-slate-100 dark:bg-slate-800/90 text-slate-900 dark:text-white font-bold text-xs border-t-2 border-slate-300 dark:border-slate-700">
                            <td colspan="2" class="p-3 text-right uppercase tracking-wider">TOTAL / REKAPITULASI:</td>
                            <td class="p-3 text-right font-mono">Rp {{ number_format($sumStandard, 0, ',', '.') }}</td>
                            <td class="p-3 text-center font-mono text-[11px] text-slate-600 dark:text-slate-400">{{ $selectedPeriod }}</td>
                            <td class="p-3 text-right font-mono text-rose-400">Rp {{ number_format($sumDeduction, 0, ',', '.') }}</td>
                            <td class="p-3 text-right font-mono text-sky-400">Rp {{ number_format($sumCrewTotal, 0, ',', '.') }}</td>
                            <td class="p-3 text-right font-mono text-amber-400">Rp {{ number_format($sumCash, 0, ',', '.') }}</td>
                            <td class="p-3 text-right font-mono text-sky-300">Rp {{ number_format($sumTransfer, 0, ',', '.') }}</td>
                            <td colspan="4" class="p-3 text-center font-mono text-[11px] text-slate-600 dark:text-slate-400">Srikandi Indonesia 19</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Rincian Operasional Kapal -->
<div id="operationalModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 backdrop-blur-sm hidden p-4">
    <div class="bg-slate-900 border border-slate-300 dark:border-slate-700/60 w-full max-w-sm rounded-2xl shadow-2xl overflow-hidden text-xs">
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200 dark:border-slate-800">
            <h3 class="font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                🛠️ Edit OP (<span id="modalPeriodTitle" class="text-sky-400">{{ $selectedPeriod }}</span>)
            </h3>
            <button onclick="closeOperationalModal()" class="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:text-white px-1.5 py-0.5 rounded">&times;</button>
        </div>
        <form id="operationalForm" onsubmit="saveOperationalCosts(event)" class="p-4 space-y-3">
            <input type="hidden" name="period" id="modalPeriodInput" value="{{ $selectedPeriod }}">
            <div>
                <label class="block text-slate-600 dark:text-slate-400 mb-1 text-[11px]">Jumlah Crew</label>
                <input type="number" id="crew_count" name="crew_count" value="{{ $currentOpCost->crew_count ?? 25 }}" required oninput="calculateUangMakan()" class="w-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg px-2.5 py-1.5 text-slate-900 dark:text-white font-mono focus:outline-none focus:border-sky-500">
            </div>
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="text-slate-600 dark:text-slate-400 text-[11px]">Uang Makan</label>
                    <button type="button" onclick="calculateUangMakan()" class="text-[10px] bg-sky-600 hover:bg-sky-500 text-white px-2 py-0.5 rounded font-semibold">🔄 Auto</button>
                </div>
                <input type="text" inputmode="numeric" id="uang_makan" name="uang_makan" value="{{ number_format($opUangMakan, 0, ',', '.') }}" required oninput="handleRupiahInput(this)" class="w-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg px-2.5 py-1.5 text-slate-900 dark:text-white font-mono focus:outline-none focus:border-sky-500">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-slate-600 dark:text-slate-400 mb-1 text-[11px]">UM Tambahan</label>
                    <input type="text" inputmode="numeric" id="um_tambahan" name="um_tambahan" value="{{ number_format($opUmTambahan, 0, ',', '.') }}" required oninput="handleRupiahInput(this)" class="w-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg px-2.5 py-1.5 text-slate-900 dark:text-white font-mono focus:outline-none focus:border-sky-500">
                </div>
                <div>
                    <label class="block text-slate-600 dark:text-slate-400 mb-1 text-[11px]">Transport Belanja</label>
                    <input type="text" inputmode="numeric" id="transport_belanja" name="transport_belanja" value="{{ number_format($opTransport, 0, ',', '.') }}" required oninput="handleRupiahInput(this)" class="w-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg px-2.5 py-1.5 text-slate-900 dark:text-white font-mono focus:outline-none focus:border-sky-500">
                </div>
            </div>
            <div>
                <label class="block text-slate-600 dark:text-slate-400 mb-1 text-[11px]">Patty Cash</label>
                <input type="text" inputmode="numeric" id="petty_cash" name="petty_cash" value="{{ number_format($opPettyCash, 0, ',', '.') }}" required oninput="handleRupiahInput(this)" class="w-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg px-2.5 py-1.5 text-slate-900 dark:text-white font-mono focus:outline-none focus:border-sky-500">
            </div>
            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-200 dark:border-slate-800">
                <button type="button" onclick="closeOperationalModal()" class="bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 px-3 py-1.5 rounded-lg font-medium">Batal</button>
                <button type="submit" class="bg-amber-600 hover:bg-amber-500 text-white px-4 py-1.5 rounded-lg font-semibold shadow">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Input / Edit Salary -->
<div id="salaryModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm hidden p-4">
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-200 dark:border-slate-800 w-full max-w-xl rounded-2xl shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between p-6 border-b border-slate-200 dark:border-slate-800">
            <h3 id="modalTitle" class="text-base font-bold text-slate-900 dark:text-white">Input / Edit Gaji Crew</h3>
            <button onclick="closeSalaryModal()" class="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:text-white">&times;</button>
        </div>
        <form id="salaryForm" onsubmit="saveSalary(event)" class="p-6 space-y-4 text-xs">
            <input type="hidden" id="period" name="period" value="{{ $selectedPeriod }}">
            <div>
                <label class="block text-slate-600 dark:text-slate-400 mb-1 font-medium">Awak Kapal (Crew)</label>
                <select id="crew_id" name="crew_id" required class="w-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2 text-slate-900 dark:text-white focus:outline-none focus:border-sky-500 text-xs">
                    <option value="">-- Pilih Crew --</option>
                    @foreach($allCrew as $c)
                        <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->duties_on_board ?? '-' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 dark:text-slate-400 mb-1 font-medium">Tanggal Mulai Kerja</label>
                    <input type="date" id="start_date" name="start_date" onclick="this.showPicker()" onchange="updateWorkingDays()" required class="w-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2 text-slate-900 dark:text-white focus:outline-none focus:border-sky-500 font-mono cursor-pointer">
                </div>
                <div>
                    <label class="block text-slate-600 dark:text-slate-400 mb-1 font-medium">Tanggal Selesai Kerja</label>
                    <input type="date" id="end_date" name="end_date" onclick="this.showPicker()" onchange="updateWorkingDays()" required class="w-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2 text-slate-900 dark:text-white focus:outline-none focus:border-sky-500 font-mono cursor-pointer">
                </div>
            </div>
            <input type="hidden" id="working_period" name="working_period" value="01-Oct-26 s/d 30-Oct-26">

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-slate-600 dark:text-slate-400 mb-1 font-medium">Standart Salary</label>
                    <input type="text" inputmode="numeric" id="basic_salary" name="basic_salary" value="0" required oninput="handleRupiahInput(this)" class="w-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2 text-slate-900 dark:text-white focus:outline-none focus:border-sky-500 font-mono">
                </div>
                <div>
                    <label class="block text-slate-600 dark:text-slate-400 mb-1 font-medium">Hari Kerja (Otomatis)</label>
                    <input type="number" id="working_days" name="working_days" value="30" readonly class="w-full bg-slate-100 dark:bg-slate-800/60 border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2 text-slate-600 dark:text-slate-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-slate-600 dark:text-slate-400 mb-1 font-medium">Kasbon / Potongan</label>
                    <input type="text" inputmode="numeric" id="deduction" name="deduction" value="0" oninput="handleRupiahInput(this)" class="w-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2 text-slate-900 dark:text-white focus:outline-none focus:border-sky-500 font-mono">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 dark:text-slate-400 mb-1 font-medium">Bayar Cash</label>
                    <input type="text" inputmode="numeric" id="cash_amount" name="cash_amount" value="0" required oninput="handleRupiahInput(this)" class="w-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2 text-slate-900 dark:text-white focus:outline-none focus:border-sky-500 font-mono">
                </div>
                <div>
                    <label class="block text-slate-600 dark:text-slate-400 mb-1 font-medium">Transfer (Total - Cash)</label>
                    <input type="text" inputmode="numeric" id="transfer_amount" name="transfer_amount" value="0" readonly class="w-full bg-slate-100 dark:bg-slate-800/60 border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2 text-slate-600 dark:text-slate-400 focus:outline-none font-mono">
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-200 dark:border-slate-800">
                <button type="button" onclick="closeSalaryModal()" class="bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 px-4 py-2 rounded-xl font-medium transition">Batal</button>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2 rounded-xl font-semibold shadow transition">💾 Simpan Gaji</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal New Period -->
<div id="newPeriodModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 backdrop-blur-sm hidden p-3">
    <div class="bg-slate-900 border border-slate-300 dark:border-slate-700/60 w-full max-w-xs rounded-2xl shadow-2xl overflow-hidden p-3 space-y-2.5 text-xs">
        <div class="flex items-center justify-between pb-1.5 border-b border-slate-200 dark:border-slate-800">
            <h3 class="font-bold text-slate-900 dark:text-white text-xs">✨ Periode Baru</h3>
            <button onclick="closeNewPeriodModal()" class="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:text-white px-1.5 py-0.5 rounded">&times;</button>
        </div>
        <div class="grid grid-cols-2 gap-2">
            <div>
                <label class="block text-slate-600 dark:text-slate-400 mb-1 text-[11px]">Bulan</label>
                <select id="newPeriodMonth" class="w-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg px-2 py-1 text-slate-900 dark:text-white focus:outline-none focus:border-sky-500">
                    <option value="Januari">Januari</option>
                    <option value="Februari">Februari</option>
                    <option value="Maret">Maret</option>
                    <option value="April">April</option>
                    <option value="Mei">Mei</option>
                    <option value="Juni">Juni</option>
                    <option value="Juli">Juli</option>
                    <option value="Agustus">Agustus</option>
                    <option value="September">September</option>
                    <option value="Oktober">Oktober</option>
                    <option value="November" selected>November</option>
                    <option value="Desember">Desember</option>
                </select>
            </div>
            <div>
                <label class="block text-slate-600 dark:text-slate-400 mb-1 text-[11px]">Tahun</label>
                <input type="text" id="newPeriodYear" value="2026" class="w-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg px-2 py-1 text-slate-900 dark:text-white font-mono text-center focus:outline-none focus:border-sky-500">
            </div>
        </div>
        <div class="flex items-center justify-end gap-2 pt-1.5 border-t border-slate-200 dark:border-slate-800">
            <button type="button" onclick="closeNewPeriodModal()" class="bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 px-3 py-1 rounded-lg text-[11px]">Batal</button>
            <button type="button" onclick="createPeriod()" class="bg-emerald-600 hover:bg-emerald-500 text-white px-3.5 py-1 rounded-lg text-[11px] font-semibold shadow">Buat</button>
        </div>
    </div>
</div>

<script>
function openOperationalModal() {
    document.getElementById('operationalModal').classList.remove('hidden');
}

function getNextMonthDays(periodStr) {
    const parts = periodStr.split(' ');
    const monthName = parts[0]?.toLowerCase();
    let year = parseInt(parts[1]) || 2026;
    const monthMap = {
        'januari': 0, 'februari': 1, 'maret': 2, 'april': 3, 'mei': 4, 'juni': 5,
        'juli': 6, 'agustus': 7, 'september': 8, 'oktober': 9, 'november': 10, 'desember': 11
    };
    let monthIdx = monthMap[monthName] !== undefined ? monthMap[monthName] : 9;
    monthIdx += 1;
    if (monthIdx > 11) {
        monthIdx = 0;
        year += 1;
    }
    return new Date(year, monthIdx + 1, 0).getDate();
}

function calculateUangMakan() {
    const period = document.getElementById('modalPeriodInput').value;
    const crewCount = parseInt(document.getElementById('crew_count').value) || 25;
    const days = getNextMonthDays(period);
    const totalUM = crewCount * 50000 * days;
    document.getElementById('uang_makan').value = formatNumberToIDR(totalUM);
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.edit-op-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const d = btn.dataset;
            document.querySelector('#operationalForm input[name="period"]').value = d.period;
            document.getElementById('modalPeriodTitle').innerText = d.period;
            document.getElementById('crew_count').value = d.crew_count || 25;
            
            document.getElementById('uang_makan').value = formatNumberToIDR(d.uang_makan);
            document.getElementById('um_tambahan').value = formatNumberToIDR(d.um_tambahan);
            document.getElementById('transport_belanja').value = formatNumberToIDR(d.transport_belanja);
            document.getElementById('petty_cash').value = formatNumberToIDR(d.petty_cash);
            
            // Auto calculate UM if empty or zero
            if (!d.uang_makan || d.uang_makan == 0) {
                calculateUangMakan();
            }
            
            document.getElementById('operationalModal').classList.remove('hidden');
        });
    });
});

function closeOperationalModal() {
    document.getElementById('operationalModal').classList.add('hidden');
}

function parseDateStr(str) {
    const parts = str.trim().split('-');
    if (parts.length === 3) {
        const day = parts[0].padStart(2, '0');
        const monMap = {'Jan':'01', 'Feb':'02', 'Mar':'03', 'Apr':'04', 'May':'05', 'Jun':'06', 'Jul':'07', 'Aug':'08', 'Sep':'09', 'Oct':'10', 'Nov':'11', 'Dec':'12',
                        'jan':'01', 'feb':'02', 'mar':'03', 'apr':'04', 'may':'05', 'jun':'06', 'jul':'07', 'aug':'08', 'sep':'09', 'oct':'10', 'nov':'11', 'dec':'12'};
        const mon = monMap[parts[1]] || '10';
        let yr = parts[2];
        if (yr.length === 2) yr = '20' + yr;
        return `${yr}-${mon}-${day}`;
    }
    return '';
}

function updateWorkingDays() {
    const startVal = document.getElementById('start_date').value;
    const endVal = document.getElementById('end_date').value;
    if (!startVal || !endVal) return;

    const startD = new Date(startVal);
    const endD = new Date(endVal);

    const diffTime = endD - startD;
    const diffDays = Math.round(diffTime / (1000 * 60 * 60 * 24)) + 1;
    let days = Math.max(1, diffDays);

    const startMonth = startD.getMonth();
    const isFeb = (startMonth === 1);

    if (isFeb) {
        if (days === 28 || days === 29) {
            days = 30;
        }
    } else {
        if (days === 30 || days === 31) {
            days = 30;
        }
    }

    document.getElementById('working_days').value = days;

    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const fmt = (d) => {
        const day = String(d.getDate()).padStart(2, '0');
        const mon = months[d.getMonth()];
        const yr = String(d.getFullYear()).slice(-2);
        return `${day}-${mon}-${yr}`;
    };

    const wp = `${fmt(startD)} s/d ${fmt(endD)}`;
    document.getElementById('working_period').value = wp;
    if (typeof calculateSalary === 'function') calculateSalary();
}

function formatNumberToIDR(val) {
    if (val === undefined || val === null || val === '') return '';
    const clean = String(val).replace(/\D/g, '');
    if (!clean) return '';
    return parseInt(clean, 10).toLocaleString('id-ID');
}

function handleRupiahInput(input) {
    const cursorPosition = input.selectionStart;
    const oldLength = input.value.length;
    
    const clean = input.value.replace(/\D/g, '');
    input.value = formatNumberToIDR(clean);
    
    const newLength = input.value.length;
    const diff = newLength - oldLength;
    try {
        input.setSelectionRange(cursorPosition + diff, cursorPosition + diff);
    } catch(e) {}
    
    if (typeof calculateSalary === 'function') {
        calculateSalary();
    }
}

function getRawNumber(val) {
    if (!val) return 0;
    return parseInt(String(val).replace(/\D/g, ''), 10) || 0;
}

function openSalaryModal() {
    document.getElementById('modalTitle').innerText = 'Input Gaji Crew';
    document.getElementById('salaryForm').reset();
    document.getElementById('period').value = "{{ $selectedPeriod }}";
    const crewSelect = document.getElementById('crew_id');
    crewSelect.disabled = false;
    crewSelect.value = "";
    
    const periodStr = "{{ $selectedPeriod }}";
    const parts = periodStr.split(' ');
    const monthMapInd = {'januari':0, 'februari':1, 'maret':2, 'april':3, 'mei':4, 'juni':5, 'juli':6, 'agustus':7, 'september':8, 'oktober':9, 'november':10, 'desember':11};
    const monthMapEng = {'january':0, 'february':1, 'march':2, 'april':3, 'may':4, 'june':5, 'july':6, 'august':7, 'september':8, 'october':9, 'november':10, 'december':11};
    const mKey = parts[0]?.toLowerCase();
    const monthIdx = monthMapInd[mKey] !== undefined ? monthMapInd[mKey] : (monthMapEng[mKey] !== undefined ? monthMapEng[mKey] : 9);
    const year = parseInt(parts[1]) || 2026;

    const pad = (n) => String(n).padStart(2, '0');
    const startStr = `${year}-${pad(monthIdx + 1)}-01`;
    const lastDay = new Date(year, monthIdx + 1, 0).getDate();
    const endStr = `${year}-${pad(monthIdx + 1)}-${pad(lastDay)}`;

    document.getElementById('start_date').value = startStr;
    document.getElementById('end_date').value = endStr;

    document.getElementById('basic_salary').value = formatNumberToIDR(0);
    document.getElementById('deduction').value = formatNumberToIDR(0);
    document.getElementById('cash_amount').value = formatNumberToIDR(0);
    document.getElementById('transfer_amount').value = formatNumberToIDR(0);
    updateWorkingDays();
    document.getElementById('salaryModal').classList.remove('hidden');
}

function editSalary(sal) {
    document.getElementById('modalTitle').innerText = 'Edit Gaji: ' + sal.name;
    const crewSelect = document.getElementById('crew_id');
    crewSelect.value = sal.crew_id;
    crewSelect.disabled = true;
    document.getElementById('period').value = sal.period || '{{ $selectedPeriod }}';
    
    const wp = sal.working_period || '01-Oct-26 s/d 30-Oct-26';
    const parts = wp.split(' s/d ');
    if (parts.length === 2) {
        document.getElementById('start_date').value = parseDateStr(parts[0]);
        document.getElementById('end_date').value = parseDateStr(parts[1]);
    } else {
        document.getElementById('start_date').value = '2026-10-01';
        document.getElementById('end_date').value = '2026-10-30';
    }
    
    document.getElementById('working_period').value = wp;
    document.getElementById('working_days').value = Math.round(sal.working_days || 30);
    document.getElementById('basic_salary').value = formatNumberToIDR(Math.round(sal.basic_salary || 0));
    document.getElementById('deduction').value = formatNumberToIDR(Math.round(sal.deduction || 0));
    document.getElementById('cash_amount').value = formatNumberToIDR(Math.round(sal.cash_amount || 0));
    document.getElementById('transfer_amount').value = formatNumberToIDR(Math.round(sal.transfer_amount || 0));
    updateWorkingDays();
    document.getElementById('salaryModal').classList.remove('hidden');
}

function closeSalaryModal() {
    document.getElementById('salaryModal').classList.add('hidden');
}

async function deleteSalary(id) {
    if (!confirm('Yakin ingin menghapus crew ini dari daftar gaji periode ini?')) return;
    try {
        const res = await fetch('/shipping/api/salary-delete', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ id: id })
        });
        const text = await res.text();
        let result;
        try {
            result = JSON.parse(text);
        } catch (e) {
            console.error('Response text:', text);
            alert('Terjadi kesalahan server (invalid JSON response)');
            return;
        }
        if (result.success) {
            location.reload();
        } else {
            alert('Gagal menghapus data gaji: ' + (result.error || 'Unknown error'));
        }
    } catch (err) {
        console.error(err);
        alert('Terjadi kesalahan koneksi / server.');
    }
}

async function saveOperationalCosts(e) {
    e.preventDefault();
    ['uang_makan', 'um_tambahan', 'transport_belanja', 'petty_cash'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = getRawNumber(el.value);
    });
    const formData = new FormData(document.getElementById('operationalForm'));
    const data = Object.fromEntries(formData.entries());

    const res = await fetch('/shipping/api/operational-costs', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(data)
    });
    const result = await res.json();
    if (result.success) {
        alert('Rincian biaya operasional berhasil disimpan!');
        location.reload();
    } else {
        alert('Gagal menyimpan rincian operasional: ' + (result.error || 'Unknown error'));
    }
}

function openNewPeriodModal() {
    document.getElementById('newPeriodModal').classList.remove('hidden');
}
function closeNewPeriodModal() {
    document.getElementById('newPeriodModal').classList.add('hidden');
}
function createPeriod() {
    const month = document.getElementById('newPeriodMonth').value;
    const year = document.getElementById('newPeriodYear').value.trim();
    if (month && year) {
        const p = month + ' ' + year;
        window.location.href = "{{ route('shipping.salaries') }}?period=" + encodeURIComponent(p);
    }
}

document.getElementById('basic_salary').addEventListener('input', calculateSalary);
document.getElementById('working_days').addEventListener('input', calculateSalary);
document.getElementById('deduction').addEventListener('input', calculateSalary);
document.getElementById('cash_amount').addEventListener('input', calculateTransfer);

function calculateSalary() {
    const basic = getRawNumber(document.getElementById('basic_salary').value);
    let days = parseInt(document.getElementById('working_days').value) || 30;
    const deduction = getRawNumber(document.getElementById('deduction').value);
    
    const subtotal = Math.round((basic / 30) * days);
    const net = subtotal - deduction;
    const cash = getRawNumber(document.getElementById('cash_amount').value);
    const transfer = net - cash;
    document.getElementById('transfer_amount').value = formatNumberToIDR(transfer);
}

function calculateTransfer() {
    calculateSalary();
}

async function saveSalary(e) {
    e.preventDefault();
    ['basic_salary', 'deduction', 'cash_amount', 'transfer_amount'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = getRawNumber(el.value);
    });
    const crewIdVal = document.getElementById('crew_id').value;
    const formData = new FormData(document.getElementById('salaryForm'));
    const data = Object.fromEntries(formData.entries());
    data.crew_id = crewIdVal;

    const res = await fetch('/shipping/api/salary', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(data)
    });
    const result = await res.json();
    if (result.success) {
        location.reload();
    } else {
        alert('Gagal menyimpan gaji: ' + (result.error || 'Unknown error'));
    }
}

async function toggleSalaryStatus(id) {
    const res = await fetch('/shipping/api/salary-toggle', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ id })
    });
    const result = await res.json();
    if (result.success) {
        location.reload();
    } else {
        alert('Gagal mengubah status: ' + (result.error || 'Unknown error'));
    }
}

function lockPeriod(period) {
    if (!confirm('Apakah gaji periode ' + period + ' sudah dibayarkan dan ingin dikunci (Paid)?')) return;
    sendTogglePeriod(period, 'Unpaid', '');
}

function openUnlockModal(period) {
    document.getElementById('unlockPeriodName').innerText = period;
    document.getElementById('unlockPeriodInput').value = period;
    document.getElementById('unlockPassword').value = '';
    document.getElementById('unlockModal').classList.remove('hidden');
}

function closeUnlockModal() {
    document.getElementById('unlockModal').classList.add('hidden');
}

async function submitUnlock(e) {
    e.preventDefault();
    const period = document.getElementById('unlockPeriodInput').value;
    const password = document.getElementById('unlockPassword').value;
    await sendTogglePeriod(period, 'Paid', password);
}

async function sendTogglePeriod(period, currentStatus, password) {
    try {
        const res = await fetch('/shipping/api/period-toggle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ period, currentStatus, password })
        });
        const text = await res.text();
        let result;
        try {
            result = JSON.parse(text);
        } catch (e) {
            alert('Respons server tidak valid. Silakan refresh halaman.');
            location.reload();
            return;
        }
        if (result.success) {
            location.reload();
        } else {
            alert('Gagal: ' + (result.error || 'Unknown error'));
        }
    } catch (err) {
        alert('Terjadi kesalahan jaringan: ' + err.message);
    }
}
</script>

<!-- Unlock Password Modal -->
<div id="unlockModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm hidden p-4">
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-200 dark:border-slate-800 w-full max-w-sm rounded-2xl shadow-2xl overflow-hidden p-6 space-y-4 text-xs">
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">🔓 Buka Kunci Periode</h3>
        <p class="text-slate-600 dark:text-slate-400">Masukkan password user <strong>Kukuh</strong> untuk membuka kunci periode <span id="unlockPeriodName" class="text-sky-400 font-bold"></span>.</p>
        <form id="unlockForm" onsubmit="submitUnlock(event)" class="space-y-4">
            <input type="hidden" id="unlockPeriodInput" name="period">
            <div>
                <label class="block text-slate-600 dark:text-slate-400 mb-1 font-medium">Password User Kukuh</label>
                <input type="password" id="unlockPassword" name="password" required placeholder="Masukkan password..." class="w-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2 text-slate-900 dark:text-white focus:outline-none focus:border-sky-500">
            </div>
            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeUnlockModal()" class="bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 px-4 py-2 rounded-xl font-medium transition">Batal</button>
                <button type="submit" class="bg-rose-600 hover:bg-rose-500 text-white px-5 py-2 rounded-xl font-semibold shadow transition">Buka Kunci</button>
            </div>
        </form>
    </div>
</div>
@endsection
