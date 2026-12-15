@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-900 dark:text-white">Delivery Status & Pengiriman</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Pencatatan Surat Jalan / Pengiriman barang dari SPPB (Bisa konsolidasi multi-SPPB dan pengiriman parsial)</p>
            </div>
        </div>
        <div>
            <button type="button" onclick="openAddModal()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-xl shadow-lg shadow-indigo-600/30 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Pengiriman Baru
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

    <!-- Search Bar -->
    <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between">
        <form method="GET" action="{{ route('retail.delivery-status') }}" class="w-full md:w-96 flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Surat Jalan, Customer..." class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
            <button type="submit" class="px-4 py-2 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium transition">Cari</button>
        </form>
    </div>

    <!-- Deliveries Table -->
    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold border-b border-gray-200 dark:border-gray-800">
                        <th class="px-6 py-4 w-16">No</th>
                        <th class="px-6 py-4">No. Surat Jalan / Delivery</th>
                        <th class="px-6 py-4">Tanggal Kirim</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Referensi SPPB</th>
                        <th class="px-6 py-4">Keterangan / Ekspedisi</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-sm text-gray-700 dark:text-gray-300">
                    @forelse($deliveries as $index => $deliv)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                            <td class="px-6 py-4 font-medium">{{ $deliveries->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-semibold text-indigo-600 dark:text-indigo-400 whitespace-nowrap">{{ $deliv->no_delivery }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $deliv->tanggal_kirim->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 font-medium">{{ $deliv->customer }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($deliv->sppbs as $sppb)
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300">{{ $sppb->no_sppb }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-500">{{ $deliv->keterangan ?: '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" onclick='openDetailModal(@json($deliv))' title="Lihat Rincian Pengiriman" class="p-1.5 bg-indigo-100 text-indigo-700 hover:bg-indigo-200 dark:bg-indigo-900/30 dark:text-indigo-400 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                    <form action="{{ route('retail.delivery.destroy', $deliv->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pengiriman ini? Status SPPB akan dikembalikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus Pengiriman" class="p-1.5 bg-red-100 text-red-700 hover:bg-red-200 dark:bg-red-900/30 dark:text-red-400 rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-400 italic">Belum ada data pengiriman (Delivery).</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($deliveries->hasPages())
            <div class="p-4 border-t border-gray-200 dark:border-gray-800">
                {{ $deliveries->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add Delivery Modal -->
<div id="addModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden overflow-y-auto p-4">
    <div class="bg-white dark:bg-gray-900 rounded-2xl w-[90%] max-w-6xl border border-gray-200 dark:border-gray-800 shadow-xl overflow-hidden my-8">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50">
            <h3 class="text-base font-bold text-gray-900 dark:text-white">Tambah Pengiriman Barang (Surat Jalan / Delivery)</h3>
            <button type="button" onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('retail.delivery.store') }}" method="POST" class="p-6 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tanggal Kirim</label>
                    <input type="date" name="tanggal_kirim" id="tanggal_kirim" value="{{ date('Y-m-d') }}" onclick="this.showPicker()" onkeydown="return false" required class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Customer / Tujuan</label>
                    <select name="customer" id="customer_select" required onchange="filterSppbsByCustomer(this.value)" class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Pilih Customer --</option>
                        <option value="LED">LED</option>
                        <option value="CFK">CFK</option>
                        <option value="IED">IED</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Keterangan / Ekspedisi / Sopir</label>
                    <input type="text" name="keterangan" placeholder="Contoh: Ekspedisi Darat / Sopir Budi" class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
            <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                <p>No. Surat Jalan / Delivery: <strong id="autoNoDelivery">SJ/{{ date('Ym') }}/0001</strong> (Diotorisasi secara otomatis)</p>
            </div>

            <!-- SPPB Selection Checkboxes -->
            <div class="p-4 bg-gray-50 dark:bg-gray-800/40 rounded-xl border border-gray-200 dark:border-gray-800">
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wider">Pilih Nomor SPPB (Bisa lebih dari 1 SPPB untuk Customer ini):</label>
                <div id="sppbCheckboxesContainer" class="flex flex-wrap gap-3">
                    <span class="text-xs text-gray-400 italic">Silakan pilih Customer terlebih dahulu.</span>
                </div>
            </div>

            <!-- Items Delivery Table -->
            <div>
                <h4 class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-2">Rincian Barang yang Akan Dikirim</h4>
                <div class="border border-gray-200 dark:border-gray-800 rounded-xl overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[700px]">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold border-b border-gray-200 dark:border-gray-800">
                                <th class="px-4 py-3 w-32">No. SPPB</th>
                                <th class="px-4 py-3">Nama Barang</th>
                                <th class="px-4 py-3 w-32">Merk / Ukuran</th>
                                <th class="px-4 py-3 w-20 text-center">Sisa Qty</th>
                                <th class="px-4 py-3 w-24 text-center">Qty Kirim</th>
                                <th class="px-4 py-3 w-20">Satuan</th>
                                <th class="px-4 py-3">Catatan Item</th>
                            </tr>
                        </thead>
                        <tbody id="deliveryItemsContainer" class="divide-y divide-gray-200 dark:divide-gray-800 text-xs">
                            <tr>
                               <td colspan="8" class="px-4 py-6 text-center text-gray-400 italic">Pilih centang SPPB di atas untuk memuat rincian barang.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-800">
                <button type="button" onclick="closeAddModal()" class="px-4 py-2 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-xl text-xs transition">Batal</button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl text-xs transition shadow-sm">Simpan Pengiriman</button>
            </div>
        </form>
    </div>
</div>

<!-- Detail Modal -->
<div id="detailModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden overflow-y-auto p-4">
    <div class="bg-white dark:bg-gray-900 rounded-2xl w-[90%] max-w-5xl border border-gray-200 dark:border-gray-800 shadow-xl overflow-hidden my-8">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50">
            <h3 class="text-base font-bold text-gray-900 dark:text-white">Rincian Surat Jalan / Pengiriman: <span id="viewNoDelivery" class="text-indigo-600 dark:text-indigo-400"></span></h3>
            <button type="button" onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 bg-gray-50 dark:bg-gray-800/40 rounded-xl border border-gray-200 dark:border-gray-800 text-xs">
                <div>
                    <span class="text-gray-500 block">Tanggal Kirim</span>
                    <span class="font-bold text-gray-900 dark:text-white" id="viewTanggal">-</span>
                </div>
                <div>
                    <span class="text-gray-500 block">Customer</span>
                    <span class="font-bold text-gray-900 dark:text-white" id="viewCustomer">-</span>
                </div>
                <div class="col-span-2">
                    <span class="text-gray-500 block">Keterangan / Ekspedisi</span>
                    <span class="font-bold text-gray-900 dark:text-white" id="viewKeterangan">-</span>
                </div>
            </div>

            <div class="border border-gray-200 dark:border-gray-800 rounded-xl overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold border-b border-gray-200 dark:border-gray-800">
                            <th class="px-4 py-3">No. SPPB</th>
                            <th class="px-4 py-3">Nama Barang</th>
                            <th class="px-4 py-3">Merk / Ukuran</th>
                            <th class="px-4 py-3 text-center">Qty Kirim</th>
                            <th class="px-4 py-3">Satuan</th>
                            <th class="px-4 py-3">Catatan</th>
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
    const allSppbsReady = @json($sppbsReady);

    function openAddModal() {
        document.getElementById('addModal').classList.remove('hidden');
        document.getElementById('customer_select').value = '';
        document.getElementById('sppbCheckboxesContainer').innerHTML = '<span class="text-xs text-gray-400 italic">Silakan pilih Customer terlebih dahulu.</span>';
        document.getElementById('deliveryItemsContainer').innerHTML = '<tr><td colspan="8" class="px-4 py-6 text-center text-gray-400 italic">Pilih centang SPPB di atas untuk memuat rincian barang.</td></tr>';
    }

    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
    }

    function openDetailModal(deliv) {
        document.getElementById('viewNoDelivery').innerText = deliv.no_delivery;
        document.getElementById('viewTanggal').innerText = deliv.tanggal_kirim ? new Date(deliv.tanggal_kirim).toLocaleDateString('id-ID') : '-';
        document.getElementById('viewCustomer').innerText = deliv.customer;
        document.getElementById('viewKeterangan').innerText = deliv.keterangan || '-';

        const tbody = document.getElementById('detailItemsContainer');
        tbody.innerHTML = '';

        if (deliv.details && deliv.details.length > 0) {
            deliv.details.forEach(item => {
                const sppbNo = item.sppb ? item.sppb.no_sppb : '-';
                tbody.innerHTML += `
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                        <td class="px-4 py-3 font-semibold text-indigo-600 dark:text-indigo-400">${sppbNo}</td>
                        <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">${item.nama_barang}</td>
                        <td class="px-4 py-3 text-gray-500">${item.merk_ukuran || '-'}</td>
                        <td class="px-4 py-3 text-center font-bold">${item.jumlah_kirim}</td>
                        <td class="px-4 py-3">${item.satuan}</td>
                        <td class="px-4 py-3 text-gray-500">${item.keterangan || '-'}</td>
                    </tr>
                `;
            });
        } else {
            tbody.innerHTML = `<tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">Tidak ada rincian item.</td></tr>`;
        }

        document.getElementById('detailModal').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }

    function filterSppbsByCustomer(customer) {
        const container = document.getElementById('sppbCheckboxesContainer');
        container.innerHTML = '';
        document.getElementById('deliveryItemsContainer').innerHTML = '<tr><td colspan="8" class="px-4 py-6 text-center text-gray-400 italic">Pilih centang SPPB di atas untuk memuat rincian barang.</td></tr>';

        if (!customer) {
            container.innerHTML = '<span class="text-xs text-gray-400 italic">Silakan pilih Customer terlebih dahulu.</span>';
            return;
        }

        const filtered = allSppbsReady.filter(s => s.customer === customer);
        if (filtered.length === 0) {
            container.innerHTML = '<span class="text-xs text-gray-400 italic">Tidak ada SPPB dengan status siap kirim (Buy/Find) untuk customer ini.</span>';
            return;
        }

        filtered.forEach(sppb => {
            container.innerHTML += `
                <label class="inline-flex items-center gap-2 px-3 py-1.5 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg cursor-pointer hover:border-indigo-500 transition">
                    <input type="checkbox" name="selected_sppbs[]" value="${sppb.id}" onchange="fetchSelectedSppbItems()" class="rounded text-indigo-600 focus:ring-indigo-500 sppb-checkbox">
                    <span class="text-xs font-semibold text-gray-800 dark:text-gray-200">${sppb.no_sppb}</span>
                </label>
            `;
        });
    }

    async function fetchSelectedSppbItems() {
        const checkboxes = document.querySelectorAll('.sppb-checkbox:checked');
        const sppbIds = Array.from(checkboxes).map(cb => cb.value);

        if (sppbIds.length === 0) {
            document.getElementById('deliveryItemsContainer').innerHTML = '<tr><td colspan="8" class="px-4 py-6 text-center text-gray-400 italic">Pilih centang SPPB di atas untuk memuat rincian barang.</td></tr>';
            return;
        }

        try {
            const response = await fetch("{{ route('retail.delivery.sppb-data') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ sppb_ids: sppbIds })
            });

            const data = await response.json();
            renderDeliveryItems(data.items);
        } catch (e) {
            console.error('Failed to fetch SPPB items', e);
            alert('Gagal mengambil rincian item SPPB.');
        }
    }

    function renderDeliveryItems(items) {
        const tbody = document.getElementById('deliveryItemsContainer');
        tbody.innerHTML = '';

        if (!items || items.length === 0) {
            tbody.innerHTML = `<tr><td colspan="8" class="px-4 py-6 text-center text-gray-400 italic">Semua item dari SPPB yang dipilih sudah dikirim 100% (lunas).</td></tr>`;
            return;
        }

        items.forEach((item, index) => {
            tbody.innerHTML += `
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                    <td class="px-4 py-2 font-semibold text-indigo-600 dark:text-indigo-400">
                        <input type="hidden" name="items[${index}][sppb_id]" value="${item.sppb_id}">
                        <input type="hidden" name="items[${index}][detail_sppb_id]" value="${item.detail_sppb_id}">
                        ${item.no_sppb}
                    </td>
                    <td class="px-4 py-2 font-medium text-gray-900 dark:text-white">
                        ${item.nama_barang}
                    </td>
                    <td class="px-4 py-2 text-gray-500">
                        ${item.merk_ukuran || '-'}
                    </td>
                    <td class="px-4 py-2 text-center font-bold text-amber-600">
                        ${item.sisa_qty}
                    </td>
                    <td class="px-4 py-2 text-center">
                        <input type="number" step="0.01" min="0.01" max="${item.sisa_qty}" name="items[${index}][jumlah_kirim]" value="${item.sisa_qty}" required class="w-24 px-2 py-1 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded text-center text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    </td>
                    <td class="px-4 py-2">
                        ${item.satuan}
                    </td>
                    <td class="px-4 py-2">
                        <input type="text" name="items[${index}][keterangan]" placeholder="Catatan item..." class="w-full px-2 py-1 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    </td>
                    <td class="px-4 py-2 text-center">
                        <button type="button" onclick="this.closest('tr').remove()" class="p-1 bg-red-100 text-red-600 hover:bg-red-200 dark:bg-red-900/40 dark:text-red-400 rounded transition" title="Hapus Item">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </td>
                </tr>
            `;
        });
    }
</script>
@endsection
