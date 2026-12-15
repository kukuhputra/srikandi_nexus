@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-900 dark:text-white">Manajemen Penawaran Harga</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Pencatatan dan perbandingan harga barang berdasarkan SPPB dari berbagai supplier/toko</p>
            </div>
        </div>
        <div>
            <button type="button" onclick="openAddModal()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-xl shadow-lg shadow-indigo-600/30 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Penawaran Baru
            </button>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-300 rounded-xl text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    <!-- Search & Filter Bar -->
    <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between">
        <form method="GET" action="{{ route('retail.penawaran.index') }}" class="w-full md:w-96 flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. SPPB, Supplier, atau Barang..." class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
            <button type="submit" class="px-4 py-2 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium transition">Cari</button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold border-b border-gray-200 dark:border-gray-800">
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4 min-w-[160px]">No. SPPB</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Customer / Dept</th>
                        <th class="px-6 py-4">Jumlah Penawaran (Supplier)</th>
                        <th class="px-6 py-4">Keterangan</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-sm text-gray-700 dark:text-gray-300">
                    @forelse($penawarans as $index => $penawaran)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                            <td class="px-4 py-1.5 font-medium">{{ $penawarans->firstItem() + $index }}</td>
                            <td class="px-4 py-1.5 font-semibold text-indigo-600 dark:text-indigo-400 whitespace-nowrap">
                                {{ $penawaran->sppb->no_sppb ?? '-' }}
                            </td>
                            <td class="px-4 py-1.5 whitespace-nowrap">{{ $penawaran->tanggal_penawaran->format('d/m/Y') }}</td>
                            <td class="px-4 py-1.5">
                                <span class="font-medium">{{ $penawaran->sppb->customer ?? '-' }}</span> / 
                                <span class="text-gray-500 text-xs">{{ $penawaran->sppb->departement ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-1.5">
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                                    {{ $penawaran->details->groupBy('nama_supplier')->count() }} Toko / Supplier ({{ $penawaran->details->count() }} Item)
                                </span>
                            </td>
                            <td class="px-4 py-1.5 text-gray-500 text-xs">{{ $penawaran->keterangan ?: '-' }}</td>
                            <td class="px-4 py-1.5 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" onclick='openDetailModal(@json($penawaran))' title="Lihat Perbandingan Harga" class="p-1.5 bg-indigo-100 text-indigo-700 hover:bg-indigo-200 dark:bg-indigo-900/30 dark:text-indigo-400 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                    <button type="button" onclick='openEditModal(@json($penawaran))' title="Edit Penawaran" class="p-1.5 bg-emerald-100 text-emerald-700 hover:bg-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-400 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <form action="{{ route('retail.penawaran.destroy', $penawaran->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus penawaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus Penawaran" class="p-1.5 bg-red-100 text-red-700 hover:bg-red-200 dark:bg-red-900/30 dark:text-red-400 rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Belum ada data penawaran harga.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($penawarans->hasPages())
            <div class="p-4 border-t border-gray-200 dark:border-gray-800">
                {{ $penawarans->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add Penawaran Modal -->
<div id="addModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden overflow-y-auto p-4">
    <div class="bg-white dark:bg-gray-900 rounded-2xl w-[87.5%] max-w-7xl border border-gray-200 dark:border-gray-800 shadow-xl overflow-hidden my-8">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50">
            <h3 class="text-base font-bold text-gray-900 dark:text-white" id="modalTitle">Tambah Penawaran Harga Baru</h3>
            <button type="button" onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('retail.penawaran.store') }}" method="POST" class="p-6 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Pilih SPPB (Status: CREATE)</label>
                    <input type="text" id="sppb_search_input" list="sppb_datalist" placeholder="Ketik / Pilih No SPPB..." oninput="onSppbSelected(this)" required class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    <input type="hidden" name="sppb_id" id="sppb_id_hidden" required>
                    <datalist id="sppb_datalist">
                        @foreach($sppbsCreate as $sppb)
                            <option data-id="{{ $sppb->id }}" value="{{ $sppb->no_sppb }}">{{ $sppb->no_sppb }} ({{ $sppb->customer }} - {{ $sppb->departement }})</option>
                        @endforeach
                    </datalist>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tanggal Penawaran</label>
                    <input type="date" name="tanggal_penawaran" id="tanggal_penawaran" value="{{ date('Y-m-d') }}" onclick="this.showPicker()" onkeydown="return false" required class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Keterangan Penawaran</label>
                    <input type="text" name="keterangan" placeholder="Catatan umum..." class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Items Quotation Table -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h4 class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Rincian Harga Barang dari Supplier / Toko</h4>
                    <button type="button" onclick="addQuoteRow()" class="px-3 py-1.5 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-lg text-xs font-semibold hover:bg-indigo-100 transition">
                        + Tambah Baris Supplier
                    </button>
                </div>
                <div class="border border-gray-200 dark:border-gray-800 rounded-xl overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[800px]">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold border-b border-gray-200 dark:border-gray-800">
                                <th class="px-2 py-1.5 w-40">Nama Toko / Supplier</th>
                                <th class="px-2 py-1.5">Nama Barang (SPPB)</th>
                                <th class="px-2 py-1.5 w-32">Merk / Ukuran</th>
                                <th class="px-2 py-1.5 text-center">Qty</th>
                                <th class="px-2 py-1.5 w-20">Satuan</th>
                                <th class="px-2 py-1.5 w-32">Harga Satuan (Rp)</th>
                                <th class="px-2 py-1.5 w-32">Total Harga</th>
                                <th class="px-2 py-1.5 w-10 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="quoteItemsContainer" class="divide-y divide-gray-200 dark:divide-gray-800 text-xs">
                            <!-- Dynamically loaded -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-800">
                <button type="button" onclick="closeAddModal()" class="px-4 py-2 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-xl text-xs transition">Batal</button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl text-xs transition shadow-sm">Simpan Penawaran</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Penawaran Modal -->
<div id="editModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden overflow-y-auto p-4">
    <div class="bg-white dark:bg-gray-900 rounded-2xl w-[87.5%] max-w-7xl border border-gray-200 dark:border-gray-800 shadow-xl overflow-hidden my-8">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50">
            <h3 class="text-base font-bold text-gray-900 dark:text-white" id="editModalTitle">Edit Penawaran Harga Baru</h3>
            <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('retail.penawaran.store') }}" method="POST" class="p-6 space-y-6">
            @csrf
            <input type="hidden" name="penawaran_id" id="editPenawaranId" value="">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Pilih SPPB (Status: CREATE)</label>
                    <input type="text" name="sppb_id" id="editSppbSelect" list="edit_sppb_datalist" required class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    <datalist id="edit_sppb_datalist">
                        @foreach($sppbsCreate as $sppb)
                            <option value="{{ $sppb->id }}">{{ $sppb->no_sppb }} ({{ $sppb->customer }} - {{ $sppb->departement }})</option>
                        @endforeach
                    </datalist>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tanggal Penawaran</label>
                    <input type="date" name="tanggal_penawaran" id="editTanggalPenawaran" required class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Keterangan Penawaran</label>
                    <input type="text" name="keterangan" placeholder="Catatan umum..." class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Items Quotation Table -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h4 class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Rincian Harga Barang dari Supplier / Toko</h4>
                    <button type="button" onclick="addQuoteRow()" class="px-3 py-1.5 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-lg text-xs font-semibold hover:bg-indigo-100 transition">
                        + Tambah Baris Supplier
                    </button>
                </div>
                <div class="border border-gray-200 dark:border-gray-800 rounded-xl overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[800px]">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold border-b border-gray-200 dark:border-gray-800">
                                <th class="px-2 py-1.5 w-40">Nama Toko / Supplier</th>
                                <th class="px-2 py-1.5">Nama Barang (SPPB)</th>
                                <th class="px-2 py-1.5 w-32">Merk / Ukuran</th>
                                <th class="px-2 py-1.5 text-center">Qty</th>
                                <th class="px-2 py-1.5 w-20">Satuan</th>
                                <th class="px-2 py-1.5 w-32">Harga Satuan (Rp)</th>
                                <th class="px-2 py-1.5 w-32">Total Harga</th>
                                <th class="px-2 py-1.5 w-10 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="editQuoteItemsContainer" class="divide-y divide-gray-200 dark:divide-gray-800 text-xs">
                            <!-- Dynamically loaded -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-800">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-xl text-xs transition">Batal</button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl text-xs transition shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<!-- Detail / Compare Modal -->
<div id="detailModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden overflow-y-auto p-4">
    <div class="bg-white dark:bg-gray-900 rounded-2xl w-[87.5%] max-w-7xl border border-gray-200 dark:border-gray-800 shadow-xl overflow-hidden my-8">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50">
            <h3 class="text-base font-bold text-gray-900 dark:text-white">Perbandingan Harga Penawaran: <span id="viewNoSppb" class="text-indigo-600 dark:text-indigo-400"></span></h3>
            <button type="button" onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 bg-gray-50 dark:bg-gray-800/40 rounded-xl border border-gray-200 dark:border-gray-800 text-xs">
                <div>
                    <span class="text-gray-500 block">Tanggal Penawaran</span>
                    <span class="font-bold text-gray-900 dark:text-white" id="viewTanggal">-</span>
                </div>
                <div>
                    <span class="text-gray-500 block">Customer / Dept</span>
                    <span class="font-bold text-gray-900 dark:text-white" id="viewCustomerDept">-</span>
                </div>
                <div class="col-span-2">
                    <span class="text-gray-500 block">Keterangan</span>
                    <span class="font-bold text-gray-900 dark:text-white" id="viewKeterangan">-</span>
                </div>
            </div>

            <div class="border border-gray-200 dark:border-gray-800 rounded-xl overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold border-b border-gray-200 dark:border-gray-800">
                            <th class="px-4 py-3">Nama Toko / Supplier</th>
                            <th class="px-4 py-3">Nama Barang</th>
                            <th class="px-4 py-3">Merk / Ukuran</th>
                            <th class="px-4 py-3 text-center">Qty</th>
                            <th class="px-4 py-3">Satuan</th>
                            <th class="px-4 py-3 text-right">Harga Satuan</th>
                            <th class="px-4 py-3 text-right">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody id="detailItemsContainer" class="divide-y divide-gray-200 dark:divide-gray-800 text-xs">
                        <!-- Loaded via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    let sppbCurrentDetails = [];

    function onSppbSelected(input) {
        const val = input.value;
        const datalist = document.getElementById('sppb_datalist');
        const hiddenInput = document.getElementById('sppb_id_hidden');
        hiddenInput.value = '';
        
        for (let option of datalist.options) {
            if (option.value === val) {
                hiddenInput.value = option.getAttribute('data-id');
                loadSppbItems(hiddenInput.value);
                break;
            }
        }
    }

    function openAddModal() {
        document.getElementById('addModal').classList.remove('hidden');
        document.getElementById('sppb_search_input').value = '';
        document.getElementById('sppb_id_hidden').value = '';
        document.getElementById('quoteItemsContainer').innerHTML = '<tr><td colspan="8" class="px-4 py-6 text-center text-gray-400 italic">Silakan pilih SPPB terlebih dahulu.</td></tr>';
    }

    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
    }

    function openEditModal(penawaran) {
        document.getElementById('editPenawaranId').value = penawaran.id;
        document.getElementById('editSppbSelect').value = penawaran.sppb_id;
        document.getElementById('editTanggalPenawaran').value = penawaran.tanggal_penawaran ? penawaran.tanggal_penawaran.substring(0, 10) : '';
        const ketInput = document.querySelector('#editModal input[name="keterangan"]');
        if (ketInput) ketInput.value = penawaran.keterangan || '';

        const tbody = document.getElementById('editQuoteItemsContainer');
        tbody.innerHTML = '';

        if (penawaran.details && penawaran.details.length > 0) {
            penawaran.details.forEach((item, index) => {
                const total = (parseFloat(item.jumlah) || 0) * (parseFloat(item.harga_satuan) || 0);
                tbody.innerHTML += `
                    <tr class="quote-row hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                        <td class="px-3 py-2">
                            <input type="hidden" name="items[${index}][detail_sppb_id]" value="${item.detail_sppb_id || ''}">
                            <input type="text" name="items[${index}][nama_supplier]" required value="${item.nama_supplier}" placeholder="Nama Toko / Supplier..." class="w-full px-2.5 py-1.5 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                        </td>
                        <td class="px-3 py-2 font-medium text-gray-900 dark:text-white">
                            <input type="hidden" name="items[${index}][nama_barang]" value="${item.nama_barang}">
                            ${item.nama_barang}
                        </td>
                        <td class="px-3 py-2">
                            <input type="hidden" name="items[${index}][merk_ukuran]" value="${item.merk_ukuran || ''}">
                            ${item.merk_ukuran || '-'}
                        </td>
                        <td class="px-3 py-2 text-center">
                            <input type="hidden" name="items[${index}][jumlah]" value="${item.jumlah}">
                            ${item.jumlah}
                        </td>
                        <td class="px-3 py-2">
                            <input type="hidden" name="items[${index}][satuan]" value="${item.satuan}">
                            ${item.satuan}
                        </td>
                        <td class="px-3 py-2">
                            <input type="number" step="1" name="items[${index}][harga_satuan]" required min="0" value="${item.harga_satuan}" placeholder="0" oninput="calculateTotal(this)" class="w-full px-2.5 py-1.5 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white text-right focus:ring-2 focus:ring-indigo-500 harga-input">
                        </td>
                        <td class="px-3 py-2 text-right font-semibold text-emerald-600 dark:text-emerald-400 total-display">
                            Rp ${total.toLocaleString('id-ID')}
                        </td>
                        <td class="px-3 py-2 text-center">
                            <button type="button" onclick="this.closest('tr').remove()" title="Hapus Baris" class="p-1 text-red-500 hover:text-red-700 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/30 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </td>
                    </tr>
                `;
            });
        } else {
            tbody.innerHTML = `<tr><td colspan="8" class="px-4 py-6 text-center text-gray-400 italic">Tidak ada item penawaran.</td></tr>`;
        }

        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    function openDetailModal(penawaran) {
        document.getElementById('viewNoSppb').innerText = penawaran.sppb ? penawaran.sppb.no_sppb : '-';
        document.getElementById('viewTanggal').innerText = penawaran.tanggal_penawaran ? new Date(penawaran.tanggal_penawaran).toLocaleDateString('id-ID') : '-';
        document.getElementById('viewCustomerDept').innerText = (penawaran.sppb ? penawaran.sppb.customer : '-') + ' / ' + (penawaran.sppb ? penawaran.sppb.departement : '-');
        document.getElementById('viewKeterangan').innerText = penawaran.keterangan || '-';

        const tbody = document.getElementById('detailItemsContainer');
        tbody.innerHTML = '';

        if (penawaran.details && penawaran.details.length > 0) {
            penawaran.details.forEach(item => {
                const hargaSatuan = parseFloat(item.harga_satuan) || 0;
                const totalHarga = parseFloat(item.total_harga) || 0;
                tbody.innerHTML += `
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                        <td class="px-4 py-3 font-bold text-indigo-600 dark:text-indigo-400">${item.nama_supplier}</td>
                        <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">${item.nama_barang}</td>
                        <td class="px-4 py-3 text-gray-500">${item.merk_ukuran || '-'}</td>
                        <td class="px-4 py-3 text-center">${item.jumlah}</td>
                        <td class="px-4 py-3">${item.satuan}</td>
                        <td class="px-4 py-3 text-right">Rp ${hargaSatuan.toLocaleString('id-ID')}</td>
                        <td class="px-4 py-3 text-right font-semibold text-emerald-600 dark:text-emerald-400">Rp ${totalHarga.toLocaleString('id-ID')}</td>
                    </tr>
                `;
            });
        } else {
            tbody.innerHTML = `<tr><td colspan="7" class="px-4 py-6 text-center text-gray-400">Tidak ada rincian penawaran.</td></tr>`;
        }

        document.getElementById('detailModal').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }

    async function loadSppbItems(sppbId) {
        if (!sppbId) {
            document.getElementById('quoteItemsContainer').innerHTML = '<tr><td colspan="8" class="px-4 py-6 text-center text-gray-400 italic">Silakan pilih SPPB terlebih dahulu.</td></tr>';
            return;
        }

        try {
            const response = await fetch(`/retail/sppb-json/${sppbId}`);
            const data = await response.json();
            sppbCurrentDetails = data.details || [];
            
            renderQuoteRows();
        } catch (e) {
            console.error('Failed to load SPPB details', e);
            alert('Gagal memuat rincian SPPB.');
        }
    }

    function renderQuoteRows() {
        const tbody = document.getElementById('quoteItemsContainer');
        tbody.innerHTML = '';

        if (sppbCurrentDetails.length === 0) {
            tbody.innerHTML = `<tr><td colspan="8" class="px-4 py-6 text-center text-gray-400 italic">SPPB ini tidak memiliki item barang.</td></tr>`;
            return;
        }

        // For each SPPB item, create default row for Supplier 1
        sppbCurrentDetails.forEach((detail, index) => {
            const rowId = 'quote_row_' + index;
            tbody.innerHTML += `
                <tr id="${rowId}" class="quote-row hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                    <td class="px-3 py-2">
                        <input type="hidden" name="items[${index}][detail_sppb_id]" value="${detail.id}">
                        <input type="text" name="items[${index}][nama_supplier]" required placeholder="Nama Toko / Supplier..." class="w-full px-2.5 py-1.5 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    </td>
                    <td class="px-3 py-2 font-medium text-gray-900 dark:text-white">
                        <input type="hidden" name="items[${index}][nama_barang]" value="${detail.nama_barang}">
                        ${detail.nama_barang}
                    </td>
                    <td class="px-3 py-2">
                        <input type="hidden" name="items[${index}][merk_ukuran]" value="${detail.merk_ukuran || ''}">
                        ${detail.merk_ukuran || '-'}
                    </td>
                    <td class="px-3 py-2 text-center">
                        <input type="hidden" name="items[${index}][jumlah]" value="${detail.jumlah}">
                        ${detail.jumlah}
                    </td>
                    <td class="px-3 py-2">
                        <input type="hidden" name="items[${index}][satuan]" value="${detail.satuan}">
                        ${detail.satuan}
                    </td>
                    <td class="px-3 py-2">
                        <input type="number" step="1" name="items[${index}][harga_satuan]" required min="0" placeholder="0" oninput="calculateTotal(this)" class="w-full px-2.5 py-1.5 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white text-right focus:ring-2 focus:ring-indigo-500 harga-input">
                    </td>
                    <td class="px-3 py-2 text-right font-semibold text-emerald-600 dark:text-emerald-400 total-display">
                        Rp 0
                    </td>
                    <td class="px-3 py-2 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <button type="button" onclick="addExtraSupplierRow(${index}, '${detail.id}', '${escapeHtml(detail.nama_barang)}', '${escapeHtml(detail.merk_ukuran || '')}', ${detail.jumlah}, '${detail.satuan}')" title="Tambah Supplier Lain untuk Item Ini" class="p-1 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-lg hover:bg-indigo-100 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </button>
                            <button type="button" onclick="this.closest('tr').remove()" title="Hapus Baris" class="p-1 text-red-500 hover:text-red-700 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/30 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });
    }

    function addExtraSupplierRow(itemIndex, detailId, namaBarang, merkUkuran, jumlah, satuan) {
        const tbody = document.getElementById('quoteItemsContainer');
        const newIndex = tbody.children.length;
        const rowId = 'quote_row_extra_' + Math.random().toString(36).substr(2, 9);

        const tr = document.createElement('tr');
        tr.id = rowId;
        tr.className = 'quote-row hover:bg-gray-50 dark:hover:bg-gray-800/50 transition bg-indigo-50/30 dark:bg-indigo-950/20';
        tr.innerHTML = `
            <td class="px-3 py-2">
                <input type="hidden" name="items[${newIndex}][detail_sppb_id]" value="${detailId}">
                <input type="text" name="items[${newIndex}][nama_supplier]" required placeholder="Nama Toko / Supplier lain..." class="w-full px-2.5 py-1.5 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
            </td>
            <td class="px-3 py-2 font-medium text-gray-900 dark:text-white">
                <input type="hidden" name="items[${newIndex}][nama_barang]" value="${namaBarang}">
                ${namaBarang} <span class="text-[10px] text-indigo-500">(Alternatif)</span>
            </td>
            <td class="px-3 py-2">
                <input type="hidden" name="items[${newIndex}][merk_ukuran]" value="${merkUkuran}">
                ${merkUkuran || '-'}
            </td>
            <td class="px-3 py-2 text-center">
                <input type="hidden" name="items[${newIndex}][jumlah]" value="${jumlah}">
                ${jumlah}
            </td>
            <td class="px-3 py-2">
                <input type="hidden" name="items[${newIndex}][satuan]" value="${satuan}">
                ${satuan}
            </td>
            <td class="px-3 py-2">
                <input type="number" step="1" name="items[${newIndex}][harga_satuan]" required min="0" placeholder="0" oninput="calculateTotal(this)" class="w-full px-2.5 py-1.5 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white text-right focus:ring-2 focus:ring-indigo-500 harga-input">
            </td>
            <td class="px-3 py-2 text-right font-semibold text-emerald-600 dark:text-emerald-400 total-display">
                Rp 0
            </td>
            <td class="px-3 py-2 text-center">
                <button type="button" onclick="this.closest('tr').remove()" title="Hapus Baris" class="p-1 text-red-500 hover:text-red-700 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/30 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </td>
        `;

        tbody.appendChild(tr);
    }

    function calculateTotal(input) {
        const tr = input.closest('tr');
        // Find jumlah input hidden in the row
        const jumlahInput = tr.querySelector('input[name*="[jumlah]"]');
        const jumlah = jumlahInput ? parseFloat(jumlahInput.value) || 0 : 0;
        const harga = parseFloat(input.value) || 0;
        const total = jumlah * harga;

        const totalDisplay = tr.querySelector('.total-display');
        if (totalDisplay) {
            totalDisplay.innerText = 'Rp ' + total.toLocaleString('id-ID');
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        return text.replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }
</script>
@endsection
