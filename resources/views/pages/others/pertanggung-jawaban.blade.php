@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{ openTripModal: false, openTripsModal: false, openTxnModal: false }">
    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Laporan Pertanggung Jawaban</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Pengelolaan perjalanan dinas, rincian transaksi keuangan, dan bukti nota bayar</p>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="p-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 dark:bg-gray-800 dark:text-emerald-400 border border-emerald-200 shadow-sm" role="alert">
            <span class="font-medium">Berhasil!</span> {{ session('success') }}
        </div>
    @endif

    <!-- Trip Selector, Filter Bar & Action Buttons -->
    <div class="p-4 bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm">
        <form method="GET" action="{{ route('pertanggung-jawaban') }}" class="flex flex-col sm:flex-row gap-4 items-center justify-between">
            <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto items-center">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300 whitespace-nowrap">Pilih Trip:</label>
                <select name="trip_id" onchange="this.form.submit()" class="px-4 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-sm text-gray-900 dark:text-white focus:ring-indigo-500 focus:border-indigo-500 w-full sm:w-[420px]">
                    @foreach($allTrips as $t)
                        <option value="{{ $t->id }}" {{ $currentTrip && $currentTrip->id == $t->id ? 'selected' : '' }}>
                            {{ $t->kegiatan }} (Mulai: {{ $t->tanggal }}) 
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-3 flex-wrap">
                <button type="button" onclick="openModal('tripsModal')" class="inline-flex items-center gap-2 px-3.5 py-2 bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition shadow-sm">
                    📋 List Trip
                </button>
                <button type="button" onclick="openModal('tripModal')" class="inline-flex items-center gap-2 px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg shadow transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Trip
                </button>
                @if($currentTrip)
                    <a href="{{ route('pertanggung-jawaban.print', $currentTrip->id) }}" target="_blank" class="px-3.5 py-2 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-800 dark:text-gray-200 text-sm font-medium rounded-lg transition border border-gray-300 dark:border-gray-700">
                        🖨️ Report
                    </a>
                    @if($currentTrip->status === 'OPEN')
                        <form method="POST" action="{{ route('pertanggung-jawaban.close', $currentTrip->id) }}" class="inline m-0 p-0" onsubmit="return confirm('Yakin ingin mengunci (lock) trip ini?')">
                            @csrf
                            <button type="button" onclick="if(confirm('Yakin ingin mengunci (lock) trip ini?')) { document.querySelector('form[action*=\"close\"]').submit(); }" class="px-3.5 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium rounded-lg transition shadow-sm">
                                🔒 Lock
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('pertanggung-jawaban.unlock', $currentTrip->id) }}" class="inline m-0 p-0" onsubmit="return confirm('Yakin ingin membuka (unlock) trip ini?')">
                            @csrf
                            <button type="submit" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition shadow-sm">
                                🔓 Unlock
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </form>
    </div>

    @if($currentTrip)
        <!-- Trip Title & Status Bar -->
        <div class="flex justify-between items-center">
            {{-- Trip title removed for cleaner UI --}}
            {{-- <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $currentTrip->kegiatan }}</h3> --}}
            {{-- <span class="px-3 py-1 text-xs font-semibold rounded-lg bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">Status: {{ $currentTrip->status }}</span> --}}
        </div>

        @php
            $totalMasuk = $currentTrip->transactions->where('tipe', 'IN')->sum('jumlah');
            $totalKeluar = $currentTrip->transactions->where('tipe', 'OUT')->sum('jumlah');
            $sisaSaldo = $totalMasuk - $totalKeluar;

            $categorySummary = $currentTrip->transactions
                ->where('tipe', 'OUT')
                ->groupBy('kategori')
                ->map(function ($group) {
                    return [
                        'total' => $group->sum('jumlah'),
                        'count' => $group->count(),
                    ];
                })
                ->sortByDesc('total');
        @endphp

        <!-- Main Grid: Left Side Cards (Compact width 260px), Right Side Transactions (1fr) -->
        <div style="display: grid; grid-template-columns: 260px 1fr; gap: 24px; align-items: start;">
            <!-- Left Column: 3 Compact Summary Cards & Category Summary Widget -->
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <div class="group bg-gradient-to-br from-emerald-500/10 via-emerald-500/5 to-transparent dark:from-emerald-950/40 dark:via-emerald-900/20 dark:to-slate-900 backdrop-blur-xl p-3.5 rounded-2xl border border-emerald-500/30 dark:border-emerald-500/40 shadow-lg shadow-emerald-500/5 flex flex-col justify-between hover:border-emerald-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] uppercase tracking-wider text-emerald-700 dark:text-emerald-300 font-bold">Total Masuk</span>
                        <span class="text-sm bg-emerald-500/10 p-1.5 rounded-xl border border-emerald-500/20">📥</span>
                    </div>
                    <div class="text-base font-bold text-emerald-600 dark:text-emerald-400 mt-1">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
                </div>

                <div class="group bg-gradient-to-br from-rose-500/10 via-rose-500/5 to-transparent dark:from-rose-950/40 dark:via-rose-900/20 dark:to-slate-900 backdrop-blur-xl p-3.5 rounded-2xl border border-rose-500/30 dark:border-rose-500/40 shadow-lg shadow-rose-500/5 flex flex-col justify-between hover:border-rose-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] uppercase tracking-wider text-rose-700 dark:text-rose-300 font-bold">Total Keluar</span>
                        <span class="text-sm bg-rose-500/10 p-1.5 rounded-xl border border-rose-500/20">📤</span>
                    </div>
                    <div class="text-base font-bold text-rose-600 dark:text-rose-400 mt-1">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
                </div>

                <div class="group bg-gradient-to-br from-blue-500/10 via-blue-500/5 to-transparent dark:from-blue-950/40 dark:via-blue-900/20 dark:to-slate-900 backdrop-blur-xl p-3.5 rounded-2xl border border-blue-500/30 dark:border-blue-500/40 shadow-lg shadow-blue-500/5 flex flex-col justify-between hover:border-blue-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] uppercase tracking-wider text-blue-700 dark:text-blue-300 font-bold">Sisa Saldo</span>
                        <span class="text-sm bg-blue-500/10 p-1.5 rounded-xl border border-blue-500/20">💳</span>
                    </div>
                    <div class="text-base font-bold text-blue-600 dark:text-blue-400 mt-1">Rp {{ number_format($sisaSaldo, 0, ',', '.') }}</div>
                </div>

                <!-- Category Summary Widget -->
                <div class="p-4 bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm space-y-3">
                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">📊 Per Kategori</span>
                        <span class="text-[10px] bg-indigo-50 text-indigo-600 dark:bg-indigo-900/40 dark:text-indigo-300 px-2 py-0.5 rounded-full font-semibold">{{ $categorySummary->count() }} Kategori</span>
                    </div>

                    @if($categorySummary->isEmpty())
                        <div class="text-center py-4 text-xs text-gray-400">Belum ada pengeluaran</div>
                    @else
                        <div class="space-y-2.5 max-h-[180px] overflow-y-auto pr-1">
                            @foreach($categorySummary as $catName => $data)
                                @php
                                    $pct = $totalKeluar > 0 ? round(($data['total'] / $totalKeluar) * 100, 1) : 0;
                                @endphp
                                <div class="p-2.5 rounded-lg bg-gray-50 hover:bg-gray-100 dark:bg-gray-800/50 dark:hover:bg-gray-800 transition border border-gray-100 dark:border-gray-800">
                                    <div class="flex justify-between items-center text-xs mb-1">
                                        <span class="font-semibold text-gray-800 dark:text-gray-200 truncate max-w-[130px]" title="{{ $catName ?: 'Tanpa Kategori' }}">{{ $catName ?: 'Tanpa Kategori' }}</span>
                                        <span class="font-bold text-red-600 dark:text-red-400">Rp {{ number_format($data['total'], 0, ',', '.') }}</span>
                                    </div>
                                    <!-- Progress bar & percentage -->
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 h-1.5 rounded-full overflow-hidden">
                                        <div class="bg-indigo-600 h-full rounded-full transition-all duration-500" style="width: {{ $pct }}%;"></div>
                                    </div>
                                    <div class="flex justify-between items-center text-[10px] text-gray-400 mt-1">
                                        <span>{{ $data['count'] }} transaksi</span>
                                        <span class="font-medium text-gray-500 dark:text-gray-400">{{ $pct }}%</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Transactions Table -->
            <div style="display: flex; flex-direction: column; gap: 16px;">
                <div class="flex justify-between items-center">
                    <h4 class="text-base font-bold text-gray-900 dark:text-white">Riwayat Transaksi Trip</h4>
                    @if($currentTrip->status === 'OPEN')
                        <button type="button" onclick="openModal('txnModal')" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg shadow transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Transaksi
                        </button>
                    @endif
                </div>

                <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold border-b border-gray-200 dark:border-gray-800">
                                    <th class="px-5 py-3.5" style="white-space: nowrap;">Tanggal</th>
                                    <th class="px-5 py-3.5">Kategori</th>
                                    <th class="px-5 py-3.5 w-2/5">Uraian / Keterangan</th>
                                    <th class="px-5 py-3.5 text-right">Masuk (Rp)</th>
                                    <th class="px-5 py-3.5 text-right">Keluar (Rp)</th>
                                    <th class="px-5 py-3.5 text-center">Nota</th>
                                    <th class="px-5 py-3.5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                                @forelse($transactions as $txn)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                        <td class="px-5 py-3.5" style="white-space: nowrap;">{{ date('d-m-Y', strtotime($txn->tanggal)) }}</td>
                                        <td class="px-5 py-3.5 font-medium text-gray-900 dark:text-white">{{ $txn->kategori ?: 'Umum' }}</td>
                                        <td class="px-5 py-3.5">{{ $txn->uraian }}</td>
                                        <td class="px-5 py-3.5 text-right text-emerald-600 dark:text-emerald-400 font-semibold">
                                            @if($txn->tipe === 'IN')
                                                Rp {{ number_format($txn->jumlah, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-right text-red-600 dark:text-red-400 font-semibold">
                                            @if($txn->tipe === 'OUT')
                                                Rp {{ number_format($txn->jumlah, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-center">
                                            @if($txn->nota_foto)
                                                <button type="button" onclick="openNotaModal('{{ route('pertanggung-jawaban.nota', $txn->id) }}', '{{ $txn->nota_mime }}')" class="px-3 py-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:hover:bg-indigo-900/50 dark:text-indigo-300 text-xs font-medium rounded-lg transition inline-flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    Lihat
                                                </button>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-center" style="white-space: nowrap;">
                                            @if($currentTrip->status === 'OPEN')
                                                <div class="inline-flex items-center gap-1.5">
                                                    <button type="button" data-txn="{{ json_encode(['id' => $txn->id, 'tipe' => $txn->tipe, 'tanggal' => $txn->tanggal, 'uraian' => $txn->uraian, 'kategori' => $txn->kategori, 'jumlah' => $txn->jumlah], JSON_HEX_APOS | JSON_HEX_QUOT) }}" onclick="openEditTxnModal(this)" class="p-1.5 bg-amber-50 hover:bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:hover:bg-amber-900/50 dark:text-amber-400 rounded-lg transition" title="Edit Transaksi">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                    </button>
                                                    <form action="{{ route('pertanggung-jawaban.transactions.destroy', $txn->id) }}" method="POST" class="inline m-0 p-0" onsubmit="return confirm('Hapus transaksi ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="p-1.5 bg-red-50 hover:bg-red-100 text-red-600 dark:bg-red-900/30 dark:hover:bg-red-900/50 dark:text-red-400 rounded-lg transition" title="Hapus Transaksi">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-8 text-center text-gray-400 italic">Belum ada transaksi pada trip ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($transactions->hasPages())
                        <div class="p-4 border-t border-gray-200 dark:border-gray-800">
                            {{ $transactions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @else
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm text-center p-12">
            <p class="text-gray-500 dark:text-gray-400 text-sm mb-4">Belum ada Trip / Laporan Pertanggung Jawaban yang aktif.</p>
            <button type="button" onclick="openModal('tripModal')" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg shadow transition">
                New Trip
            </button>
        </div>
    @endif

    <!-- Modal: Buat Trip Baru -->
    <div id="tripModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 hidden" x-cloak>
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl w-full max-w-lg p-6 shadow-2xl relative max-h-[85vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Buat Trip / Perjalanan Baru</h3>
                <button type="button" onclick="closeModal('tripModal')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-2xl font-bold">&times;</button>
            </div>
            <form action="{{ route('pertanggung-jawaban.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Mulai</label>
                    <input type="date" name="tanggal" required value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Kegiatan / Trip</label>
                    <input type="text" name="kegiatan" required placeholder="Contoh: Trip Baru" class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Keterangan (Opsional)</label>
                    <textarea name="keterangan" rows="3" placeholder="Catatan tambahan..." class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal('tripModal')" class="px-4 py-2 bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl shadow transition">Simpan Trip</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Tambah Transaksi -->
    @if($currentTrip)
    <div id="txnModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 hidden" x-cloak>
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl w-full max-w-lg p-6 shadow-2xl relative max-h-[85vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Tambah Transaksi</h3>
                <button type="button" onclick="closeModal('txnModal')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-2xl font-bold">&times;</button>
            </div>
            <form action="{{ route('pertanggung-jawaban.transactions.store', $currentTrip->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Tipe Transaksi</label>
                    <select name="tipe" id="txnTipe" required onchange="updateCategories()" class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                        <option value="OUT">Uang Keluar (Pengeluaran)</option>
                        <option value="IN">Uang Masuk (Pemasukan / Saldo)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Transaksi</label>
                    <input type="date" name="tanggal" required value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                    <select name="kategori" id="txnKategori" required class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Pilih Kategori --</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Uraian / Keterangan</label>
                    <input type="text" name="uraian" required placeholder="Contoh: Makan malam tim / BBM" class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Jumlah (Rp)</label>
                    <input type="number" step="any" name="jumlah" required placeholder="0" class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Upload Nota / Foto (Opsional)</label>
                    <input type="file" name="nota_foto" accept="image/*,application/pdf" class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900/40 dark:file:text-indigo-300">
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal('txnModal')" class="px-4 py-2 bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl shadow transition">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Modal: Edit Transaksi -->
    <div id="editTxnModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 hidden" x-cloak>
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl w-full max-w-lg p-6 shadow-2xl relative max-h-[85vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Edit Transaksi</h3>
                <button type="button" onclick="closeModal('editTxnModal')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-2xl font-bold">&times;</button>
            </div>
            <form id="editTxnForm" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Tipe Transaksi</label>
                    <select name="tipe" id="editTxnTipe" required onchange="updateEditCategories()" class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                        <option value="OUT">Uang Keluar (Pengeluaran)</option>
                        <option value="IN">Uang Masuk (Pemasukan / Saldo)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Transaksi</label>
                    <input type="date" name="tanggal" id="editTxnTanggal" required class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                    <select name="kategori" id="editTxnKategori" required class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Pilih Kategori --</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Uraian / Keterangan</label>
                    <input type="text" name="uraian" id="editTxnUraian" required class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Jumlah (Rp)</label>
                    <input type="number" step="any" name="jumlah" id="editTxnJumlah" required class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Ganti Nota / Foto (Opsional)</label>
                    <input type="file" name="nota_foto" accept="image/*,application/pdf" class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900/40 dark:file:text-indigo-300">
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal('editTxnModal')" class="px-4 py-2 bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl shadow transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal: View Nota -->
    <div id="notaModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 hidden" x-cloak>
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 shadow-2xl relative max-w-2xl w-full max-h-[96vh]">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">📄 Preview Nota / Bukti Transaksi</h3>
                <button type="button" onclick="closeModal('notaModal')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-2xl font-bold">&times;</button>
            </div>
            <div class="bg-gray-100 dark:bg-gray-800 rounded-xl p-3 max-h-[800px] overflow-y-auto flex items-center justify-center">
                <div id="notaPreviewContainer" class="w-full text-center">
                    <!-- Dynamic preview -->
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-4 mt-4 border-t border-gray-200 dark:border-gray-800">
                <button type="button" onclick="printNota()" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-xl transition inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print
                </button>
                <button type="button" onclick="closeModal('notaModal')" class="px-4 py-2 bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl transition">Tutup</button>
            </div>
        </div>
    </div>
    <!-- Modal: List Trip -->
    <div id="tripsModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 hidden" x-cloak>
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl w-full max-w-xl p-6 shadow-2xl relative max-h-[85vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">📋 Daftar List Trip & Manajemen</h3>
                <button type="button" onclick="closeModal('tripsModal')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-2xl font-bold">&times;</button>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Pilih trip untuk melihat laporan atau kelola trip.</p>
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
                <div style="max-height: 380px; overflow-y: auto;">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold border-b border-gray-200 dark:border-gray-800">
                                <th class="px-4 py-3">Nama Trip</th>
                                <th class="px-4 py-3" style="width: 90px;">Status</th>
                                <th class="px-4 py-3 text-center" style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                            @foreach($allTrips as $t)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                    <td class="px-4 py-3">
                                        <strong class="text-gray-900 dark:text-white">{{ $t->kegiatan }}</strong><br>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $t->nomor_laporan }} (Mulai: {{ $t->tanggal }})</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300"></span>
                                    </td>
                                    <td class="px-4 py-3 text-center" style="white-space: nowrap;">
                                        <a href="{{ route('pertanggung-jawaban', ['trip_id' => $t->id]) }}" class="px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded transition mr-1">Buka</a>
                                        <form action="{{ route('pertanggung-jawaban.destroy', $t->id) }}" method="POST" class="inline m-0 p-0" onsubmit="return confirm('Hapus trip ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 bg-red-600 hover:bg-red-700 text-white text-xs rounded transition" title="Hapus">❌</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const categoriesIn = ["Bon Sementara", "Pengembalian"];
    const categoriesOut = ["Transport", "BBM", "E-Toll", "Hotel", "Makan Minum", "Kopi Snack", "Parkir", "Keperluan Kapal", "Lainnya"];

    function updateCategories() {
        const tipeEl = document.getElementById('txnTipe');
        const katEl = document.getElementById('txnKategori');
        if (!tipeEl || !katEl) return;

        const currentVal = katEl.value;
        const tipe = tipeEl.value;
        const cats = tipe === 'IN' ? categoriesIn : categoriesOut;

        katEl.innerHTML = '<option value="">-- Pilih Kategori --</option>';
        cats.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c;
            opt.textContent = c;
            if (c === currentVal) opt.selected = true;
            katEl.appendChild(opt);
        });
    }

    function openEditCategories() {
        const tipeEl = document.getElementById('editTxnTipe');
        const katEl = document.getElementById('editTxnKategori');
        if (!tipeEl || !katEl) return;

        const currentVal = katEl.value;
        const tipe = tipeEl.value;
        const cats = tipe === 'IN' ? categoriesIn : categoriesOut;

        katEl.innerHTML = '<option value="">-- Pilih Kategori --</option>';
        cats.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c;
            opt.textContent = c;
            if (c === currentVal) opt.selected = true;
            katEl.appendChild(opt);
        });
    }

    function openModal(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.remove('hidden');
            el.classList.add('flex');
            if (id === 'txnModal') {
                updateCategories();
            }
        }
    }
    function closeModal(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.remove('flex');
            el.classList.add('hidden');
        }
    }
    function openEditTxnModal(btn) {
        const txn = JSON.parse(btn.getAttribute('data-txn'));
        document.getElementById('editTxnForm').action = `/pertanggung-jawaban/transactions/${txn.id}`;
        document.getElementById('editTxnTipe').value = txn.tipe || 'OUT';
        openEditCategories();
        document.getElementById('editTxnTanggal').value = txn.tanggal || '';
        document.getElementById('editTxnUraian').value = txn.uraian || '';
        document.getElementById('editTxnJumlah').value = txn.jumlah || 0;
        document.getElementById('editTxnKategori').value = txn.kategori || '';
        openModal('editTxnModal');
    }

    let currentNotaUrl = '';
    function openNotaModal(url, mime) {
        currentNotaUrl = url;
        const container = document.getElementById('notaPreviewContainer');
        if (!container) return;
        if (mime && mime.includes('pdf')) {
            container.innerHTML = `<iframe src="${url}" class="w-full h-[300px] rounded border-0"></iframe>`;
        } else {
            container.innerHTML = `<img src="${url}" class="max-w-full max-h-[450px] w-auto h-auto object-contain rounded shadow mx-auto" alt="Nota">`;
        }
        openModal('notaModal');
    }
    function printNota() {
        if (!currentNotaUrl) return;
        const win = window.open(currentNotaUrl, '_blank');
        if (win) {
            win.onload = () => {
                win.print();
            };
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateCategories();
    });
</script>
@endsection
