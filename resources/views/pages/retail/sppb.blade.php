@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <div class="p-2.5 rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Surat Permintaan Pemenuhan Barang</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Manajemen SPPB, Rincian Barang, Master Item, dan Dokumen Fisik</p>
                </div>
            </div>
            <div>
                <button onclick="openCreateModal()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-xl shadow-lg shadow-indigo-600/30 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah SPPB Baru
                </button>
            </div>
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 dark:bg-gray-800 dark:text-emerald-400 border border-emerald-200" role="alert">
                <span class="font-medium">Berhasil!</span> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 border border-red-200" role="alert">
                <span class="font-medium">Error!</span> {{ session('error') }}
            </div>
        @endif

        <!-- Filter & Search Bar -->
        <div class="p-4 bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm">
            <form method="GET" action="{{ route('retail.sppb.index') }}" class="flex flex-col sm:flex-row gap-4 items-center justify-between">
                <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. SPPB / Dept..." class="px-4 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-sm text-gray-900 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
                    <select name="customer" class="px-4 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-sm text-gray-900 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Customer</option>
                        <option value="LED" {{ request('customer') == 'LED' ? 'selected' : '' }}>LED</option>
                        <option value="CFK" {{ request('customer') == 'CFK' ? 'selected' : '' }}>CFK</option>
                        <option value="IED" {{ request('customer') == 'IED' ? 'selected' : '' }}>IED</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-gray-800 dark:bg-gray-700 hover:bg-gray-900 text-white text-sm font-medium rounded-lg transition">Filter</button>
                    @if(request('search') || request('customer'))
                        <a href="{{ route('retail.sppb.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition text-center">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Master SPPB Table -->
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold border-b border-gray-200 dark:border-gray-800">
                            <th class="px-6 py-4 w-16">No</th>
                            <th class="px-6 py-4 min-w-[180px]">No. SPPB</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Departemen</th>
                            <th class="px-6 py-4">Item Barang</th>
                            <th class="px-6 py-4 text-center">Dokumen Fisik</th>
                            <th class="px-6 py-4">Keterangan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-sm text-gray-700 dark:text-gray-300">
                        @if(isset($sppbs) && $sppbs)
                        @forelse($sppbs as $index => $sppb)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                                <td class="px-6 py-4 font-medium">{{ $sppbs->firstItem() + $index }}</td>
                                <td class="px-6 py-4 font-semibold text-indigo-600 dark:text-indigo-400 whitespace-nowrap">{{ $sppb->no_sppb }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($sppb->tgl_sppb)->format('d/m/Y') }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full 
                                        {{ $sppb->customer == 'LED' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300' : '' }}
                                        {{ $sppb->customer == 'CFK' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300' : '' }}
                                        {{ $sppb->customer == 'IED' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' : '' }}">
                                        {{ $sppb->customer }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">{{ $sppb->departement }}</td>
                                <td class="px-6 py-4">
                                    <button type="button" onclick="viewDetails({{ $sppb->id }})" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline font-medium">
                                        {{ $sppb->details->count() }} Item Barang (Lihat)
                                    </button>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($sppb->dokumen_fisik_data || $sppb->dokumen_fisik_nama)
                                        <a href="{{ route('retail.sppb.document', $sppb->id) }}" target="_blank" title="Lihat Dokumen PDF" class="inline-flex items-center justify-center p-2 bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 rounded-lg hover:bg-red-200 transition">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/></svg>
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400 dark:text-gray-500 italic">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-600 dark:text-gray-400 max-w-[220px] truncate" title="{{ $sppb->keterangan ?? $sppb->details->pluck('keterangan')->filter()->implode(', ') }}">
                                    {{ $sppb->keterangan ?: ($sppb->details->pluck('keterangan')->filter()->implode(', ') ?: '-') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full uppercase
                                        {{ ($sppb->status ?? 'create') == 'create' ? 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300' : '' }}
                                        {{ ($sppb->status ?? 'create') == 'find' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' : '' }}
                                        {{ ($sppb->status ?? 'create') == 'buy' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300' : '' }}
                                        {{ ($sppb->status ?? 'create') == 'send' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : '' }}">
                                        {{ $sppb->status ?? 'create' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Lock/Unlock -->
                                        <form action="{{ route('retail.sppb.lock', $sppb->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" title="{{ $sppb->is_locked ? 'Buka Kunci' : 'Kunci' }}" class="p-1.5 rounded-lg {{ $sppb->is_locked ? 'bg-amber-100 text-amber-700 hover:bg-amber-200' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300' }} transition">
                                                @if($sppb->is_locked)
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                                @else
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                                                @endif
                                            </button>
                                        </form>

                                        @if(!$sppb->is_locked)
                                            <!-- Edit Button -->
                                            <button type="button" onclick="editSppb({{ $sppb->id }})" title="Edit SPPB" class="p-1.5 bg-blue-100 text-blue-700 hover:bg-blue-200 dark:bg-blue-900/30 dark:text-blue-400 rounded-lg transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>

                                            <!-- Delete Button -->
                                            <form action="{{ route('retail.sppb.destroy', $sppb->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus SPPB ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus SPPB" class="p-1.5 bg-red-100 text-red-700 hover:bg-red-200 dark:bg-red-900/30 dark:text-red-400 rounded-lg transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Belum ada data SPPB yang tercatat.</td>
                            </tr>
                        @endforelse
                        @endif
                        </table>
                        </div>
                        @if(isset($sppbs) && $sppbs->hasPages())
                        <div class="p-4 border-t border-gray-200 dark:border-gray-800">
                        {{ $sppbs->links() }}
                        </div>
                        @endif
                        </div>
                        </div>
    </div>

    <!-- Create / Edit Modal -->
    <div id="sppbModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden overflow-y-auto py-10">
        <div class="bg-white dark:bg-gray-900 rounded-xl w-[87.5%] max-w-7xl mx-4 shadow-2xl border border-gray-200 dark:border-gray-800 overflow-hidden my-auto">
            <div class="flex items-center justify-between px-5 py-3 border-b border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50">
                <h3 id="modalTitle" class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Surat Permintaan Pemenuhan Barang</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form id="sppbForm" method="POST" action="{{ route('retail.sppb.store') }}" enctype="multipart/form-data" class="p-4 space-y-3 max-h-[85vh] overflow-y-auto">
                @csrf
                <div id="methodField"></div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-700 dark:text-gray-300 uppercase mb-1">No. SPPB</label>
                        <input type="text" name="no_sppb" id="no_sppb" required class="w-full px-3 py-1.5 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white" placeholder="SPPB/2026/001">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-700 dark:text-gray-300 uppercase mb-1">Tanggal</label>
                        <input type="date" name="tgl_sppb" id="tgl_sppb" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-1.5 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white cursor-pointer" onclick="this.showPicker()" onkeydown="return false" onpaste="return false" title="Klik untuk memilih tanggal dari kalender">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-700 dark:text-gray-300 uppercase mb-1">Customer</label>
                        <select name="customer" id="customer" required class="w-full px-3 py-1.5 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white">
                            <option value="LED">LED</option>
                            <option value="CFK">CFK</option>
                            <option value="IED">IED</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-700 dark:text-gray-300 uppercase mb-1">Departemen</label>
                        <input type="text" name="departement" id="departement" required class="w-full px-3 py-1.5 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white" placeholder="Logistik">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-700 dark:text-gray-300 uppercase mb-1">Dokumen Fisik (PDF / Scan)</label>
                        <div class="flex items-center gap-3 p-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg">
                            <label class="cursor-pointer px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950 dark:hover:bg-indigo-900 text-indigo-700 dark:text-indigo-300 text-xs font-semibold rounded-md shadow-sm transition flex items-center gap-1.5 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <span>Pilih Berkas</span>
                                <input type="file" name="dokumen_fisik" accept=".pdf,.jpg,.jpeg,.png" class="hidden" onchange="document.getElementById('fileNameDisplay').textContent = this.files[0] ? this.files[0].name : 'Belum ada berkas dipilih'">
                            </label>
                            <span id="fileNameDisplay" class="text-xs text-gray-500 dark:text-gray-400 italic truncate">Belum ada berkas dipilih</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-700 dark:text-gray-300 uppercase mb-1">Keterangan SPPB</label>
                        <input type="text" name="keterangan" id="keterangan" class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white" placeholder="Keterangan SPPB...">
                    </div>
                </div>

                <!-- Items Section -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-[11px] font-bold text-gray-900 dark:text-white uppercase tracking-wider">Rincian Item Barang</h4>
                        <button type="button" onclick="addItemRow()" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Tambah Item</span>
                        </button>
                    </div>

                    <div class="border border-gray-200 dark:border-gray-800 rounded-xl overflow-x-auto shadow-sm">
                        <table class="w-full text-left border-collapse min-w-[850px]">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-800/80 text-gray-600 dark:text-gray-300 text-[11px] uppercase font-bold border-b border-gray-200 dark:border-gray-800">
                                    <th class="px-3 py-2.5 w-12 text-center">No</th>
                                    <th class="px-3 py-2.5 min-w-[240px]">Nama Barang <span class="text-red-500">*</span></th>
                                    <th class="px-3 py-2.5 min-w-[160px]">Merk / Ukuran</th>
                                    <th class="px-2 py-2.5 w-16 text-center">Jumlah <span class="text-red-500">*</span></th>
                                    <th class="px-2 py-2.5 w-32 text-center">Satuan <span class="text-red-500">*</span></th>
                                    <th class="px-3 py-2.5 min-w-[180px]">Keterangan</th>
                                    <th class="px-3 py-2.5 w-14 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="itemsContainer" class="divide-y divide-gray-200 dark:divide-gray-800 text-xs">
                                <!-- Dynamic rows inserted here -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-gray-200 dark:border-gray-800">
                    <button type="button" onclick="closeModal()" class="px-3 py-1.5 bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 text-gray-700 dark:text-gray-300 text-xs font-medium rounded-lg transition">Batal</button>
                    <button type="submit" class="px-4 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg shadow transition">Simpan SPPB</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Detail View Modal -->
    <div id="detailModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden overflow-y-auto py-10">
        <div class="bg-white dark:bg-gray-900 rounded-2xl w-full max-w-4xl mx-4 shadow-2xl border border-gray-200 dark:border-gray-800 overflow-hidden my-auto">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white" id="detailModalTitle">Rincian Barang SPPB</h3>
                <button type="button" onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 bg-gray-50 dark:bg-gray-800/50 rounded-xl text-xs">
                    <div><span class="text-gray-400 block">No. SPPB</span><strong id="viewNoSppb" class="text-gray-900 dark:text-white text-sm"></strong></div>
                    <div><span class="text-gray-400 block">Customer</span><strong id="viewCustomer" class="text-gray-900 dark:text-white text-sm"></strong></div>
                    <div><span class="text-gray-400 block">Tanggal</span><strong id="viewTanggal" class="text-gray-900 dark:text-white text-sm"></strong></div>
                    <div><span class="text-gray-400 block">Departemen</span><strong id="viewDept" class="text-gray-900 dark:text-white text-sm"></strong></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 bg-gray-50 dark:bg-gray-800/50 rounded-xl text-xs">
                    <div><span class="text-gray-400 block">Keterangan SPPB</span><strong id="viewKeterangan" class="text-gray-900 dark:text-white text-sm">-</strong></div>
                    <div>
                        <span class="text-gray-400 block">Dokumen Fisik</span>
                        <div id="viewDokumenContainer" class="mt-1">
                            <span class="text-gray-400 italic">Tidak ada dokumen</span>
                        </div>
                    </div>
                </div>

                <div class="border border-gray-200 dark:border-gray-800 rounded-xl overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold border-b border-gray-200 dark:border-gray-800">
                                <th class="px-4 py-3 w-12 text-center">No</th>
                                <th class="px-4 py-3">Nama Barang</th>
                                <th class="px-4 py-3">Merk / Ukuran</th>
                                <th class="px-4 py-3">Jumlah</th>
                                <th class="px-4 py-3">Satuan</th>
                                <th class="px-4 py-3">Telah Dikirim</th>
                                <th class="px-4 py-3">Harga Penawaran / Supplier</th>
                                <th class="px-4 py-3">Keterangan Item</th>
                            </tr>
                        </thead>
                        <tbody id="detailItemsContainer" class="divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        const masterItems = @json($masterItems);

        function openCreateModal() {
            document.getElementById('modalTitle').innerText = 'Surat Permintaan Pemenuhan Barang';
            document.getElementById('sppbForm').action = "{{ route('retail.sppb.store') }}";
            document.getElementById('methodField').innerHTML = '';
            document.getElementById('no_sppb').value = '';
            document.getElementById('customer').value = 'LED';
            document.getElementById('tgl_sppb').value = new Date().toISOString().split('T')[0];
            document.getElementById('departement').value = '';
            document.getElementById('keterangan').value = '';
            document.getElementById('fileNameDisplay').textContent = 'Belum ada berkas dipilih';
            
            document.getElementById('itemsContainer').innerHTML = '';
            addItemRow(); // Add initial row
            
            document.getElementById('sppbModal').classList.remove('hidden');
        }

        const sppbMap = {
            @foreach($sppbs as $s)
                {{ $s->id }}: {
                    sppb: @json($s),
                    details: @json($s->details)
                },
            @endforeach
        };

        function viewDetails(id) {
            const item = sppbMap[id];
            if (item) {
                openDetailModal(item.details, item.sppb);
            }
        }

        function editSppb(id) {
            const item = sppbMap[id];
            if (item) {
                openEditModal(item.sppb, item.details);
            }
        }

        function openEditModal(sppb, details) {
            document.getElementById('modalTitle').innerText = 'Edit SPPB: ' + sppb.no_sppb;
            document.getElementById('sppbForm').action = "/retail/sppb/" + sppb.id;
            document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
            document.getElementById('no_sppb').value = sppb.no_sppb;
            document.getElementById('customer').value = sppb.customer;
            document.getElementById('tgl_sppb').value = sppb.tgl_sppb ? sppb.tgl_sppb.substring(0, 10) : '';
            document.getElementById('departement').value = sppb.departement;
            document.getElementById('keterangan').value = sppb.keterangan || '';
            document.getElementById('fileNameDisplay').textContent = sppb.dokumen_fisik_nama || 'Belum ada berkas dipilih';

            const tbody = document.getElementById('itemsContainer');
            tbody.innerHTML = '';

            if (details && details.length > 0) {
                details.forEach((item, index) => {
                    addItemRow(item);
                });
            } else {
                addItemRow();
            }

            document.getElementById('sppbModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('sppbModal').classList.add('hidden');
        }

        
    function formatTelahDikirim(item) {
        if (!item.delivery_details || item.delivery_details.length === 0) {
            return `<span class="text-gray-400">0</span>`;
        }

        let totalDikirim = 0;
        let detailsHtml = '<div class="space-y-1 mt-1 border-t border-gray-200 dark:border-gray-700 pt-1">';
        item.delivery_details.forEach(d => {
            const qty = parseFloat(d.jumlah_kirim) || 0;
            totalDikirim += qty;
            const sj = d.delivery ? d.delivery.no_delivery : '-';
            let tgl = '-';
            if (d.delivery && d.delivery.tanggal_kirim) {
                const parts = d.delivery.tanggal_kirim.substring(0, 10).split('-');
                if (parts.length === 3) tgl = `${parts[2]}/${parts[1]}/${parts[0]}`;
            }
            detailsHtml += `<div class="text-[11px] text-gray-600 dark:text-gray-300">• <strong class="text-indigo-600 dark:text-indigo-400">${sj}</strong> (${tgl}): <span class="font-bold">${qty}</span></div>`;
        });
        detailsHtml += '</div>';

        const jumlahTotal = parseFloat(item.jumlah) || 0;
        const sisaQty = jumlahTotal - totalDikirim;

        let badge = `<span class="font-bold text-emerald-600">${totalDikirim} (Lunas)</span>`;
        if (totalDikirim < jumlahTotal && totalDikirim > 0) {
            badge = `<span class="font-bold text-amber-600">${totalDikirim} <span class="text-xs font-normal text-gray-500">(Sisa: ${sisaQty})</span></span>`;
        }

        return `<div>${badge}${detailsHtml}</div>`;
    }

        function openDetailModal(details, sppb) {
            document.getElementById('viewNoSppb').innerText = sppb.no_sppb || '-';
            document.getElementById('viewCustomer').innerText = sppb.customer || '-';
            
            let tglFormatted = '-';
            if (sppb.tgl_sppb) {
                const d = new Date(sppb.tgl_sppb);
                if (!isNaN(d.getTime())) {
                    tglFormatted = d.toLocaleDateString('id-ID');
                } else {
                    tglFormatted = sppb.tgl_sppb.substring(0, 10);
                }
            }
            document.getElementById('viewTanggal').innerText = tglFormatted;
            document.getElementById('viewDept').innerText = sppb.departement || '-';
            document.getElementById('viewKeterangan').innerText = sppb.keterangan || '-';

            const dokumenContainer = document.getElementById('viewDokumenContainer');
            if (sppb.dokumen_fisik_nama) {
                dokumenContainer.innerHTML = `
                    <a href="/retail/sppb/${sppb.id}/document" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-lg text-xs font-medium hover:bg-red-200 transition">
                        <svg class="w-4 h-4 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/></svg>
                        <span class="truncate max-w-[250px]">${sppb.dokumen_fisik_nama}</span>
                    </a>
                `;
            } else {
                dokumenContainer.innerHTML = `<span class="text-gray-400 italic">Tidak ada dokumen</span>`;
            }

            const tbody = document.getElementById('detailItemsContainer');
            if (!tbody) return;
            tbody.innerHTML = '';

            if (details && details.length > 0) {
                details.forEach((item, index) => {
                    let penawaranHtml = '<span class="text-gray-400 italic text-xs">Belum ada penawaran</span>';
                    if (item.penawaran_details && item.penawaran_details.length > 0) {
                        const quotes = item.penawaran_details;
                        if (quotes.length === 1) {
                            const q = quotes[0];
                            const harga = parseFloat(q.harga_satuan) || 0;
                            penawaranHtml = `<span class="font-medium text-indigo-600 dark:text-indigo-400">${q.nama_supplier}</span>: Rp ${harga.toLocaleString('id-ID')}`;
                        } else {
                            let minPrice = Math.min(...quotes.map(q => parseFloat(q.harga_satuan) || 0));
                            penawaranHtml = '<div class="space-y-1">';
                            quotes.forEach(q => {
                                const harga = parseFloat(q.harga_satuan) || 0;
                                const isCheapest = harga === minPrice && harga > 0;
                                penawaranHtml += `
                                    <div class="text-xs flex items-center justify-between gap-3 ${isCheapest ? 'font-bold text-emerald-600 dark:text-emerald-400' : 'text-gray-600 dark:text-gray-300'}">
                                        <span>• ${q.nama_supplier} ${isCheapest ? '(Termurah)' : ''}</span>
                                        <span class="font-mono">Rp ${harga.toLocaleString('id-ID')}</span>
                                    </div>
                                `;
                            });
                            penawaranHtml += '</div>';
                        }
                    }

                    tbody.innerHTML += `
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                            <td class="px-4 py-3 text-center">${index + 1}</td>
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">${item.nama_barang || ''}</td>
                            <td class="px-4 py-3 text-gray-500">${item.merk_ukuran || '-'}</td>
                            <td class="px-4 py-3 font-semibold">${parseFloat(item.jumlah) || 0}</td>
                            <td class="px-4 py-3">${item.satuan || ''}</td>
                            <td class="px-4 py-3">${formatTelahDikirim(item)}</td>
                            <td class="px-4 py-3">${penawaranHtml}</td>
                            <td class="px-4 py-3 text-gray-500">${item.keterangan || '-'}</td>
                        </tr>
                    `;
                });
            } else {
                tbody.innerHTML = `<tr><td colspan="8" class="px-4 py-6 text-center text-gray-400">Tidak ada item barang.</td></tr>`;
            }

            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        function addItemRow(data = null) {
            const tbody = document.getElementById('itemsContainer');
            const rowCount = tbody.children.length;

            const nama = data ? data.nama_barang : '';
            const merk = data ? data.merk_ukuran : '';
            const jumlah = data ? data.jumlah : 1;
            const satuan = data ? data.satuan : 'Pcs';
            const ket = data ? data.keterangan : '';

            const rowId = 'row_' + Math.random().toString(36).substr(2, 9);
            const tr = document.createElement('tr');
            tr.id = rowId;
            tr.className = 'item-row hover:bg-gray-50 dark:hover:bg-gray-800/50 transition';
            tr.innerHTML = `
                <td class="px-3 py-2 text-center text-gray-500 font-semibold row-number">${rowCount + 1}</td>
                <td class="px-3 py-2">
                    <input type="text" name="items[${rowCount}][nama_barang]" value="${nama}" list="masterItemsList" required placeholder="Nama barang..." class="w-full px-2.5 py-1.5 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white item-nama focus:ring-2 focus:ring-indigo-500" onchange="autoFillItem(this)">
                </td>
                <td class="px-3 py-2">
                    <input type="text" name="items[${rowCount}][merk_ukuran]" value="${merk}" placeholder="Merk / Ukuran" class="w-full px-2.5 py-1.5 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white item-merk focus:ring-2 focus:ring-indigo-500">
                </td>
                <td class="px-2 py-2 w-16">
                    <input type="number" step="1" name="items[${rowCount}][jumlah]" value="${parseInt(jumlah) || 1}" required min="1" class="w-full px-2.5 py-1.5 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white text-center focus:ring-2 focus:ring-indigo-500">
                </td>
                <td class="px-2 py-2 w-32">
                    <input type="text" name="items[${rowCount}][satuan]" value="${satuan}" list="satuanList" required placeholder="Pcs/Ketik..." class="w-full px-2.5 py-1.5 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white text-center focus:ring-2 focus:ring-indigo-500">
                </td>
                <td class="px-3 py-2">
                    <input type="text" name="items[${rowCount}][keterangan]" value="${ket}" placeholder="Keterangan..." class="w-full px-2.5 py-1.5 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </td>
                <td class="px-3 py-2 text-center">
                    <button type="button" onclick="removeRow('${rowId}')" class="p-1 text-red-500 hover:text-red-700 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/30 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </td>
            `;

            tbody.appendChild(tr);
            updateRowNumbers();
        }

        function removeRow(rowId) {
            const tbody = document.getElementById('itemsContainer');
            if (tbody.children.length <= 1) {
                alert('Minimal harus ada 1 item barang.');
                return;
            }
            document.getElementById(rowId).remove();
            updateRowNumbers();
        }

        function updateRowNumbers() {
            const rows = document.querySelectorAll('#itemsContainer .item-row');
            rows.forEach((row, index) => {
                const numCell = row.querySelector('.row-number');
                if (numCell) numCell.innerText = index + 1;

                row.querySelectorAll('input').forEach(input => {
                    const name = input.getAttribute('name');
                    if (name) {
                        const newName = name.replace(/items\[\d*\]/, `items[${index}]`);
                        input.setAttribute('name', newName);
                    }
                });
            });
        }

        function autoFillItem(input) {
            const val = input.value;
            const matched = masterItems.find(m => m.nama_barang.toLowerCase() === val.toLowerCase());
            if (matched) {
                const row = input.closest('.item-row');
                if (matched.merk_ukuran) {
                    const merkInput = row.querySelector('.item-merk');
                    if (merkInput) merkInput.value = matched.merk_ukuran;
                }
                if (matched.satuan) {
                    const satuanInput = row.querySelector('input[name*="[satuan]"]');
                    if (satuanInput) satuanInput.value = matched.satuan;
                }
                if (matched.keterangan) {
                    const ketInput = row.querySelector('input[name*="[keterangan]"]');
                    if (ketInput && !ketInput.value) {
                        ketInput.value = matched.keterangan;
                    }
                }
            }
        }
    </script>

    <datalist id="masterItemsList">
        @foreach($masterItems as $m)
            <option value="{{ $m->nama_barang }}" data-merk="{{ $m->merk_ukuran }}" data-satuan="{{ $m->satuan }}" data-keterangan="{{ $m->keterangan }}">
        @endforeach
    </datalist>

    <datalist id="satuanList">
        <option value="Pcs">
        <option value="Box">
        <option value="Set">
        <option value="Meter">
        <option value="Kg">
        <option value="Ltr">
        <option value="Unit">
        <option value="Roll">
        <option value="Batang">
        <option value="Lembar">
        <option value="Pack">
    </datalist>
@endsection
