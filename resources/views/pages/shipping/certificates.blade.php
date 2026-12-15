@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Ship Certificates, Endorsements & Expiry Monitor</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Manajemen Arsip Sertifikat Kapal, Endorse, dan Pemantauan Masa Berlaku</p>
            </div>
        </div>
        <div>
            <button onclick="openModal()" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-medium text-xs rounded-lg shadow-sm hover:shadow transition-all duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                <span>Upload Doc</span>
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="group bg-gradient-to-br from-blue-500/10 via-blue-500/5 to-transparent dark:from-blue-950/40 dark:via-blue-900/20 dark:to-slate-900 backdrop-blur-xl p-5 rounded-2xl border border-blue-500/30 dark:border-blue-500/40 shadow-lg shadow-blue-500/5 flex items-center justify-between hover:border-blue-500/60 transition-all duration-300">
            <div>
                <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">Total Sertifikat</div>
                <div id="statTotal" class="text-2xl font-bold text-blue-600 dark:text-blue-400 mono mt-1">{{ $stats['total'] ?? 0 }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/30 flex items-center justify-center text-blue-600 dark:text-blue-400 text-lg">📁</div>
        </div>
        <div class="group bg-gradient-to-br from-emerald-500/10 via-emerald-500/5 to-transparent dark:from-emerald-950/40 dark:via-emerald-900/20 dark:to-slate-900 backdrop-blur-xl p-5 rounded-2xl border border-emerald-500/30 dark:border-emerald-500/40 shadow-lg shadow-emerald-500/5 flex items-center justify-between hover:border-emerald-500/60 transition-all duration-300">
            <div>
                <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">Sertifikat Aktif</div>
                <div id="statActive" class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mono mt-1">{{ $stats['active'] ?? 0 }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400 text-lg">✅</div>
        </div>
        <div class="group bg-gradient-to-br from-amber-500/10 via-amber-500/5 to-transparent dark:from-amber-950/40 dark:via-amber-900/20 dark:to-slate-900 backdrop-blur-xl p-5 rounded-2xl border border-amber-500/30 dark:border-amber-500/40 shadow-lg shadow-amber-500/5 flex items-center justify-between hover:border-amber-500/60 transition-all duration-300">
            <div>
                <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">Mendekati Expired (&le; 30 Hari)</div>
                <div id="statSoon" class="text-2xl font-bold text-amber-500 dark:text-amber-400 mono mt-1">{{ $stats['soon'] ?? 0 }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-600 dark:text-amber-400 text-lg">⚠️</div>
        </div>
        <div class="group bg-gradient-to-br from-rose-500/10 via-rose-500/5 to-transparent dark:from-rose-950/40 dark:via-rose-900/20 dark:to-slate-900 backdrop-blur-xl p-5 rounded-2xl border border-rose-500/30 dark:border-rose-500/40 shadow-lg shadow-rose-500/5 flex items-center justify-between hover:border-rose-500/60 transition-all duration-300">
            <div>
                <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">Sudah Expired</div>
                <div id="statExpired" class="text-2xl font-bold text-rose-500 dark:text-rose-400 mono mt-1">{{ $stats['expired'] ?? 0 }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-500/10 border border-rose-500/30 flex items-center justify-center text-rose-600 dark:text-rose-400 text-lg">❌</div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-xl overflow-hidden flex-grow flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800 flex justify-between items-center bg-gray-50 dark:bg-gray-800/50">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-200">Daftar Sertifikat & Riwayat Renew</h2>
            <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Cari sertifikat..." class="bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-1.5 text-xs text-gray-900 dark:text-white w-64 focus:outline-none focus:border-indigo-500 mono">
        </div>
        <div class="overflow-x-auto flex-grow">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold border-b border-gray-200 dark:border-gray-800">
                        <th class="py-3 px-6">Sertifikat</th>
                        <th class="py-3 px-5 whitespace-nowrap">Tipe</th>
                        <th class="py-3 px-5 min-w-[150px]">Terbit / Expired</th>
                        <th class="py-3 px-4">Jadwal Endorse (1, 2, 3, 4)</th>
                        <th class="py-3 px-4">Status & History</th>
                        <th class="py-3 px-4 text-center">Dokumen</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="certTableBody" class="divide-y divide-gray-200 dark:divide-gray-800 text-xs text-gray-700 dark:text-gray-300">
                    @forelse($certificates as $c)
                    @php
                        $status = 'ACTIVE';
                        $certType = $c->cert_type ?? 'FULL';
                        if ($certType === 'PERMANENT') {
                            $status = 'PERMANENT';
                        } elseif ($c->expiry_date) {
                            $daysLeft = now()->diffInDays(\Carbon\Carbon::parse($c->expiry_date), false);
                            if ($daysLeft < 0) {
                                $status = 'EXPIRED';
                            } elseif ($daysLeft <= 30) {
                                $status = 'EXPIRING SOON';
                            }
                        }
                        $badgeColor = match($status) {
                            'EXPIRED' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300 border-rose-200 dark:border-rose-800',
                            'EXPIRING SOON' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 border-amber-200 dark:border-amber-800',
                            'PERMANENT' => 'bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300 border-purple-200 dark:border-purple-800',
                            default => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
                        };
                        $typeBadge = match($certType) {
                            'INTERIM' => '<span class="px-2.5 py-1 rounded-full bg-cyan-100 text-cyan-800 dark:bg-cyan-900/40 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-800 text-[10px] font-semibold whitespace-nowrap inline-block">INTERIM</span>',
                            'PERMANENT' => '<span class="px-2.5 py-1 rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300 border border-purple-200 dark:border-purple-800 text-[10px] font-semibold whitespace-nowrap inline-block">PERMANENT</span>',
                            default => '<span class="px-2.5 py-1 rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300 border border-blue-200 dark:border-blue-800 text-[10px] font-semibold whitespace-nowrap inline-block">FULL TERM</span>',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-900 dark:text-white">{{ $c->cert_name }}</div>
                            <div class="text-[11px] text-gray-500 dark:text-gray-400 mono">No: {{ $c->cert_number }} ({{ $c->issuing_authority ?? '-' }})</div>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">{!! $typeBadge !!}</td>
                        <td class="px-5 py-4 mono text-xs whitespace-nowrap">
                            <div class="font-medium text-gray-900 dark:text-white">Terbit: {{ $c->issue_date ? \Carbon\Carbon::parse($c->issue_date)->format('Y-m-d') : '-' }}</div>
                            <div class="text-gray-500 dark:text-gray-400 mt-0.5">Exp: {{ $c->expiry_date ? \Carbon\Carbon::parse($c->expiry_date)->format('Y-m-d') : '-' }}</div>
                        </td>
                        <td class="px-4 py-4">
                            @if($certType === 'FULL')
                                <div class="text-xs font-bold text-amber-400 mono leading-relaxed">
                                    E1:{{ $c->endorse_1_date ? \Carbon\Carbon::parse($c->endorse_1_date)->format('Y-m-d') : '-' }} | 
                                    E2:{{ $c->endorse_2_date ? \Carbon\Carbon::parse($c->endorse_2_date)->format('Y-m-d') : '-' }} | 
                                    E3:{{ $c->endorse_3_date ? \Carbon\Carbon::parse($c->endorse_3_date)->format('Y-m-d') : '-' }} | 
                                    E4:{{ $c->endorse_4_date ? \Carbon\Carbon::parse($c->endorse_4_date)->format('Y-m-d') : '-' }}
                                </div>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badgeColor }}">{{ $status }}</span>
                            @if($c->history && $c->history->count() > 0)
                                <button onclick='openHistoryModal(@json($c->history), @json($c->cert_name))' class="inline-flex items-center gap-1 text-xs text-indigo-600 dark:text-indigo-400 hover:underline mt-1 block">History ({{ $c->history->count() }})</button>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-center">
                            @if($c->document_path)
                                <button onclick="viewDoc('{{ $c->document_path }}', '{{ $c->cert_name }}')" class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 hover:bg-blue-100 rounded-lg text-xs font-medium transition">Lihat</button>
                            @else
                                <span class="text-gray-400 dark:text-gray-600">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 justify-center">
                                @if($status === 'EXPIRED' || $status === 'EXPIRING SOON')
                                    <button onclick="openRenewModal({{ $c->id }}, '{{ $c->cert_name }}')" class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 hover:bg-amber-100 rounded-lg text-xs font-medium transition">Renew</button>
                                @endif
                                <button onclick="editCert({{ $c->id }})" class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 rounded-lg text-xs font-medium transition">Edit</button>
                                <button onclick="deleteCert({{ $c->id }})" class="inline-flex items-center gap-1 px-2.5 py-1 bg-red-50 dark:bg-red-950/40 text-red-600 dark:text-red-400 hover:bg-red-100 rounded-lg text-xs font-medium transition">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-6 text-slate-500">Belum ada arsip sertifikat tersimpan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Upload / Add New -->
    <div id="uploadModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden overflow-y-auto py-10">
        <div class="bg-white dark:bg-gray-900 rounded-xl w-[87.5%] max-w-2xl mx-4 shadow-2xl border border-gray-200 dark:border-gray-800 overflow-hidden my-auto p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-800 pb-3">
                <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Tambah Sertifikat Baru</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">&times;</button>
            </div>
            <form id="certForm" onsubmit="submitCert(event)" class="space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Nama Kapal</label>
                        <input type="text" id="ship_name" required value="MV. Srikandi Indonesia 19" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Tipe Sertifikat</label>
                        <select id="cert_type" onchange="toggleEndorseFields()" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono">
                            <option value="FULL">Full Term (Perlu Endorse)</option>
                            <option value="INTERIM">Interim (Masa Berlaku Pendek)</option>
                            <option value="PERMANENT">Permanent (Tanpa Expired)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Nama Sertifikat</label>
                        <input type="text" id="cert_name" required placeholder="Contoh: IOPP / Safety Equipment" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Nomor Sertifikat</label>
                        <input type="text" id="cert_number" required placeholder="No. Dokumen" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono">
                    </div>
                </div>
                <div id="dateFieldsGrid" class="grid grid-cols-3 gap-3">
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Instansi Penerbit</label>
                        <input type="text" id="issuing_authority" required placeholder="BKI / Biro Klasifikasi" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Tanggal Terbit</label>
                        <input type="date" id="issue_date" required class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono cursor-pointer" onclick="this.showPicker()">
                    </div>
                    <div class="space-y-1" id="expiryFieldContainer">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Tanggal Expired</label>
                        <input type="date" id="expiry_date" required class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono cursor-pointer" onclick="this.showPicker()">
                    </div>
                </div>
                <div id="endorseDatesSection" class="space-y-2 pt-2 border-t border-gray-200 dark:border-gray-800">
                    <label class="text-[11px] font-semibold text-gray-700 dark:text-gray-300 uppercase block">Jadwal Tanggal Endorse (Annual / Intermediate Endorsement)</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <div>
                            <span class="text-[10px] text-gray-500 block mb-1">Endorse 1</span>
                            <input type="date" id="endorse_1_date" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-2 py-1.5 text-xs text-gray-900 dark:text-white mono cursor-pointer" onclick="this.showPicker()">
                        </div>
                        <div>
                            <span class="text-[10px] text-gray-500 block mb-1">Endorse 2</span>
                            <input type="date" id="endorse_2_date" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-2 py-1.5 text-xs text-gray-900 dark:text-white mono cursor-pointer" onclick="this.showPicker()">
                        </div>
                        <div>
                            <span class="text-[10px] text-gray-500 block mb-1">Endorse 3</span>
                            <input type="date" id="endorse_3_date" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-2 py-1.5 text-xs text-gray-900 dark:text-white mono cursor-pointer" onclick="this.showPicker()">
                        </div>
                        <div>
                            <span class="text-[10px] text-gray-500 block mb-1">Endorse 4</span>
                            <input type="date" id="endorse_4_date" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-2 py-1.5 text-xs text-gray-900 dark:text-white mono cursor-pointer" onclick="this.showPicker()">
                        </div>
                    </div>
                </div>
                <div class="space-y-1.5 pt-2">
                    <label class="text-[11px] font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wide flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        Upload Berkas PDF / Scan (Opsional)
                    </label>
                    <label class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-xl cursor-pointer bg-gray-50/50 dark:bg-gray-800/50 hover:bg-indigo-50/30 dark:hover:bg-indigo-950/20 hover:border-indigo-500/50 transition-all group">
                        <div class="flex flex-col items-center justify-center pt-3 pb-3 px-4 text-center">
                            <svg class="w-6 h-6 mb-1 text-gray-400 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            <p class="text-xs text-gray-600 dark:text-gray-400 font-medium"><span class="text-indigo-600 dark:text-indigo-400 font-semibold">Klik untuk upload</span> atau pilih berkas</p>
                            <p id="fileNameDisplay" class="text-[10px] text-gray-400 dark:text-gray-500 mt-0.5 mono">PDF, JPG, PNG (Maks. 10MB)</p>
                        </div>
                        <input type="file" id="cert_file" accept=".pdf,.jpg,.jpeg,.png" onchange="updateFileName(this)" class="hidden">
                    </label>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-gray-200 dark:border-gray-800">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium rounded-lg transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg shadow transition">Simpan Sertifikat</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden overflow-y-auto py-10">
        <div class="bg-white dark:bg-gray-900 rounded-xl w-[87.5%] max-w-2xl mx-4 shadow-2xl border border-gray-200 dark:border-gray-800 overflow-hidden my-auto p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-800 pb-3">
                <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Edit Data Sertifikat</h3>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">&times;</button>
            </div>
            <form id="editForm" onsubmit="submitEdit(event)" class="space-y-3">
                <input type="hidden" id="edit_id">
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Nama Kapal</label>
                        <input type="text" id="edit_ship_name" required class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Tipe Sertifikat</label>
                        <select id="edit_cert_type" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono">
                            <option value="FULL">Full Term (Perlu Endorse)</option>
                            <option value="INTERIM">Interim (Masa Berlaku Pendek)</option>
                            <option value="PERMANENT">Permanent (Tanpa Expired)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Nama Sertifikat</label>
                        <input type="text" id="edit_cert_name" required class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Nomor Sertifikat</label>
                        <input type="text" id="edit_cert_number" required class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Instansi Penerbit</label>
                        <input type="text" id="edit_issuing_authority" required class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Tanggal Terbit</label>
                        <input type="date" id="edit_issue_date" required class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono cursor-pointer" onclick="this.showPicker()">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Tanggal Expired</label>
                        <input type="date" id="edit_expiry_date" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono cursor-pointer" onclick="this.showPicker()">
                    </div>
                </div>
                <div class="space-y-2 pt-2 border-t border-gray-200 dark:border-gray-800">
                    <label class="text-[11px] font-semibold text-gray-700 dark:text-gray-300 uppercase block">Jadwal Tanggal Endorse</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <div>
                            <span class="text-[10px] text-gray-500 block mb-1">Endorse 1</span>
                            <input type="date" id="edit_endorse_1_date" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-2 py-1.5 text-xs text-gray-900 dark:text-white mono cursor-pointer" onclick="this.showPicker()">
                        </div>
                        <div>
                            <span class="text-[10px] text-gray-500 block mb-1">Endorse 2</span>
                            <input type="date" id="edit_endorse_2_date" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-2 py-1.5 text-xs text-gray-900 dark:text-white mono cursor-pointer" onclick="this.showPicker()">
                        </div>
                        <div>
                            <span class="text-[10px] text-gray-500 block mb-1">Endorse 3</span>
                            <input type="date" id="edit_endorse_3_date" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-2 py-1.5 text-xs text-gray-900 dark:text-white mono cursor-pointer" onclick="this.showPicker()">
                        </div>
                        <div>
                            <span class="text-[10px] text-gray-500 block mb-1">Endorse 4</span>
                            <input type="date" id="edit_endorse_4_date" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-2 py-1.5 text-xs text-gray-900 dark:text-white mono cursor-pointer" onclick="this.showPicker()">
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-gray-200 dark:border-gray-800">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium rounded-lg transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg shadow transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Renew -->
    <div id="renewModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden overflow-y-auto py-10">
        <div class="bg-white dark:bg-gray-900 rounded-xl w-[87.5%] max-w-lg mx-4 shadow-2xl border border-gray-200 dark:border-gray-800 overflow-hidden my-auto p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-800 pb-3">
                <h3 id="renewModalTitle" class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Renew Sertifikat</h3>
                <button onclick="closeRenewModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">&times;</button>
            </div>
            <form id="renewForm" onsubmit="submitRenew(event)" class="space-y-3">
                <input type="hidden" id="renew_id">
                <div class="space-y-1">
                    <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Nomor Sertifikat Baru</label>
                    <input type="text" id="renew_cert_number" required placeholder="No. Dokumen Baru" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Tanggal Terbit Baru</label>
                        <input type="date" id="renew_issue_date" required class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono cursor-pointer" onclick="this.showPicker()">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Tanggal Expired Baru</label>
                        <input type="date" id="renew_expiry_date" required class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono cursor-pointer" onclick="this.showPicker()">
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">Instansi Penerbit</label>
                    <input type="text" id="renew_issuing_authority" required class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-900 dark:text-white mono">
                </div>
                <div class="space-y-1 pt-1">
                    <label class="text-[11px] font-medium text-gray-700 dark:text-gray-300 uppercase">File Dokumen Baru (PDF/Scan)</label>
                    <input type="file" id="renew_file" accept=".pdf,.jpg,.png" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-1.5 text-xs text-gray-900 dark:text-white file:mr-4 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-gray-200 dark:border-gray-800">
                    <button type="button" onclick="closeRenewModal()" class="px-4 py-2 bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium rounded-lg transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg shadow transition">Proses Renew & Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal View Document -->
    <div id="viewModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="gf-panel w-full max-w-4xl h-[85vh] flex flex-col shadow-2xl overflow-hidden">
            <div class="flex justify-between items-center px-6 py-4 border-b border-[#2f3542]">
                <h3 id="viewTitle" class="text-sm font-bold text-slate-100">Pratinjau Dokumen Sertifikat</h3>
                <button onclick="closeViewModal()" class="text-slate-400 hover:text-slate-100 text-lg">&times;</button>
            </div>
            <div class="flex-grow bg-[#15181e] flex items-center justify-center p-2 overflow-auto">
                <iframe id="docFrame" src="" class="w-full h-full rounded border border-[#2f3542] bg-white"></iframe>
            </div>
        </div>
    </div>

    <!-- Modal History -->
    <div id="historyModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="gf-panel p-6 w-full max-w-2xl space-y-4 shadow-2xl">
            <div class="flex justify-between items-center border-b border-[#2f3542] pb-3">
                <h3 id="historyTitle" class="text-sm font-bold text-slate-100">Riwayat Renew Sertifikat</h3>
                <button onclick="closeHistoryModal()" class="text-slate-400 hover:text-slate-100">&times;</button>
            </div>
            <div class="overflow-x-auto max-h-96">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#15181e] text-slate-400 text-[11px] uppercase tracking-wider border-b border-[#2f3542]">
                            <th class="py-2 px-3">Tanggal Renew</th>
                            <th class="py-2 px-3">No. Dokumen Lama</th>
                            <th class="py-2 px-3">Masa Berlaku Lama</th>
                            <th class="py-2 px-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="historyTableBody" class="divide-y divide-[#2f3542] text-xs text-slate-300">
                        <tr><td colspan="4" class="text-center py-4 text-slate-500">Tidak ada riwayat.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        let certData = @json($certificates);

        function toggleEndorseFields() {
            let tEl = document.getElementById('cert_type');
            if (tEl) {
                let t = tEl.value;
                let c = document.getElementById('endorseContainer');
                let expGroup = document.getElementById('expiryGroup');
                let expiryInput = document.getElementById('expiry_date');
                if (c && expGroup && expiryInput) {
                    if (t === 'INTERIM') {
                        c.classList.add('hidden');
                        expGroup.classList.remove('hidden');
                        expiryInput.required = true;
                    } else if (t === 'PERMANENT') {
                        c.classList.add('hidden');
                        expGroup.classList.add('hidden');
                        expiryInput.required = false;
                        expiryInput.value = '';
                    } else {
                        c.classList.remove('hidden');
                        expGroup.classList.remove('hidden');
                        expiryInput.required = true;
                    }
                }
            }

            let editTEl = document.getElementById('edit_cert_type');
            if (editTEl) {
                let editT = editTEl.value;
                let editC = document.getElementById('endorseContainer');
                let editExpGroup = document.getElementById('editExpiryGroup');
                let editExpiryInput = document.getElementById('edit_expiry_date');
                if (editC && editExpGroup && editExpiryInput) {
                    if (editT === 'INTERIM') {
                        editC.classList.add('hidden');
                        editExpGroup.classList.remove('hidden');
                        editExpiryInput.required = true;
                    } else if (editT === 'PERMANENT') {
                        editC.classList.add('hidden');
                        editExpGroup.classList.add('hidden');
                        editExpiryInput.required = false;
                        editExpiryInput.value = '';
                    } else {
                        editC.classList.remove('hidden');
                        editExpGroup.classList.remove('hidden');
                        editExpiryInput.required = true;
                    }
                }
            }
        }

        async function loadCertificates() {
            try {
                let res = await fetch('/api/certificates');
                let json = await res.json();
                if (json.success) {
                    certData = json.data;
                    renderTable(certData);
                    updateStats(certData);
                }
            } catch (err) {
                console.error(err);
            }
        }

        function fmtDate(d) {
            if (!d) return '-';
            return d.replace(/\//g, '-');
        }

        function renderTable(data) {
            let tbody = document.getElementById('certTableBody');
            if (data.length === 0) {
                tbody.innerHTML = `<tr><td colspan="7" class="text-center py-6 text-slate-500">Belum ada arsip sertifikat tersimpan.</td></tr>`;
                return;
            }
            tbody.innerHTML = data.map(c => {
                let badgeColor = 'bg-emerald-950 text-emerald-400 border-emerald-800';
                if (c.status === 'EXPIRED') badgeColor = 'bg-rose-950 text-rose-400 border-rose-800';
                else if (c.status === 'EXPIRING SOON') badgeColor = 'bg-amber-950 text-amber-400 border-amber-800';
                else if (c.status === 'PERMANENT') badgeColor = 'bg-purple-950 text-purple-400 border-purple-800';

                let typeBadge = '<span class="px-1.5 py-0.5 rounded bg-blue-950 text-blue-400 border border-blue-800 text-[9px] font-bold">FULL TERM</span>';
                if (c.cert_type === 'INTERIM') typeBadge = '<span class="px-1.5 py-0.5 rounded bg-cyan-950 text-cyan-400 border border-cyan-800 text-[9px] font-bold">INTERIM</span>';
                else if (c.cert_type === 'PERMANENT') typeBadge = '<span class="px-1.5 py-0.5 rounded bg-purple-950 text-purple-400 border border-purple-800 text-[9px] font-bold">PERMANENT</span>';

                let endorseInfo = '-';
                if (c.cert_type === 'FULL') {
                    let e1 = c.endorse_1_date ? `E1:${fmtDate(c.endorse_1_date)}` : 'E1:-';
                    let e2 = c.endorse_2_date ? `E2:${fmtDate(c.endorse_2_date)}` : 'E2:-';
                    let e3 = c.endorse_3_date ? `E3:${fmtDate(c.endorse_3_date)}` : 'E3:-';
                    let e4 = c.endorse_4_date ? `E4:${fmtDate(c.endorse_4_date)}` : 'E4:-';
                    endorseInfo = `<div class="text-xs font-bold text-amber-400 mono leading-relaxed">${e1} | ${e2} | ${e3} | ${e4}</div>`;
                }

                let fileLink = c.document_path ? `<button onclick="viewDoc('${c.document_path}', '${c.cert_name}')" class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 hover:bg-blue-100 rounded-lg text-xs font-medium transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg> Lihat</button>` : '<span class="text-gray-400 dark:text-gray-600">-</span>';

                // Tampilkan tombol Renew HANYA jika status EXPIRED atau EXPIRING SOON
                let renewBtn = '';
                if (c.status === 'EXPIRED' || c.status === 'EXPIRING SOON') {
                    renewBtn = `<button onclick="openRenewModal(${c.id}, '${c.cert_name}')" class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 hover:bg-amber-100 rounded-lg text-xs font-medium transition" title="Perbarui sertifikat"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Renew</button>`;
                }

                let historyBtn = '';
                if (c.history && c.history.length > 0) {
                    historyBtn = `<button onclick='openHistoryModal(${JSON.stringify(c.history)}, "${c.cert_name}")' class="inline-flex items-center gap-1 text-xs text-indigo-600 dark:text-indigo-400 hover:underline mt-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> History (${c.history.length})</button>`;
                }

                return `
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-900 dark:text-white">${c.cert_name}</div>
                            <div class="text-[11px] text-gray-500 dark:text-gray-400 mono">No: ${c.cert_number} (${c.issuing_authority})</div>
                        </td>
                        <td class="px-4 py-4">${typeBadge}</td>
                        <td class="px-5 py-4 mono text-xs whitespace-nowrap">
                            <div class="font-medium text-gray-900 dark:text-white">Terbit: ${fmtDate(c.issue_date)}</div>
                            <div class="text-gray-500 dark:text-gray-400 mt-0.5">Exp: ${fmtDate(c.expiry_date)}</div>
                        </td>
                        <td class="px-4 py-4">${endorseInfo}</td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold ${badgeColor}">${c.status}</span>
                            ${historyBtn}
                        </td>
                        <td class="px-4 py-4 text-center">${fileLink}</td>
                        <td class="px-4 py-4 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 justify-center">
                                ${renewBtn}
                                <button onclick="editCert(${c.id})" class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 rounded-lg text-xs font-medium transition"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit</button>
                                <button onclick="deleteCert(${c.id})" class="inline-flex items-center gap-1 px-2.5 py-1 bg-red-50 dark:bg-red-950/40 text-red-600 dark:text-red-400 hover:bg-red-100 rounded-lg text-xs font-medium transition"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg> Hapus</button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function updateStats(data) {
            document.getElementById('statTotal').innerText = data.length;
            document.getElementById('statActive').innerText = data.filter(c => c.status === 'ACTIVE' || c.status === 'PERMANENT').length;
            document.getElementById('statSoon').innerText = data.filter(c => c.status === 'EXPIRING SOON').length;
            document.getElementById('statExpired').innerText = data.filter(c => c.status === 'EXPIRED').length;
        }

        function openModal() {
            const modal = document.getElementById('uploadModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
            const form = document.getElementById('certForm');
            if (form) form.reset();
            if (typeof toggleEndorseFields === 'function') toggleEndorseFields();
        }

        function closeModal() {
            const modal = document.getElementById('uploadModal');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }

        function viewDoc(path, name) {
            document.getElementById('viewTitle').innerText = "Pratinjau Dokumen: " + name;
            document.getElementById('docFrame').src = path;
            document.getElementById('viewModal').classList.remove('hidden');
            document.getElementById('viewModal').classList.add('flex');
        }

        function closeViewModal() {
            document.getElementById('viewModal').classList.remove('flex');
            document.getElementById('viewModal').classList.add('hidden');
            document.getElementById('docFrame').src = "";
        }

        function openRenewModal(id, name) {
            document.getElementById('renewModalTitle').innerText = "Renew Sertifikat: " + name;
            document.getElementById('renew_id').value = id;
            document.getElementById('renewForm').reset();
            document.getElementById('renewModal').classList.remove('hidden');
            document.getElementById('renewModal').classList.add('flex');
        }

        function closeRenewModal() {
            document.getElementById('renewModal').classList.remove('flex');
            document.getElementById('renewModal').classList.add('hidden');
        }

        function openHistoryModal(historyList, name) {
            document.getElementById('historyTitle').innerText = "Riwayat Renew: " + name;
            let tbody = document.getElementById('historyTableBody');
            if (!historyList || historyList.length === 0) {
                tbody.innerHTML = `<tr><td colspan="4" class="text-center py-4 text-slate-500">Tidak ada riwayat.</td></tr>`;
            } else {
                tbody.innerHTML = historyList.map(h => `
                    <tr class="border-b border-[#2f3542]">
                        <td class="py-2.5 px-3 mono text-slate-300">${h.renewed_at}</td>
                        <td class="py-2.5 px-3 mono text-slate-200">${h.cert_number}</td>
                        <td class="py-2.5 px-3 mono text-slate-400">Exp: ${h.expiry_date}</td>
                        <td class="py-2.5 px-3 text-slate-400">Diperbarui / Renew</td>
                    </tr>
                `).join('');
            }
            document.getElementById('historyModal').classList.remove('hidden');
            document.getElementById('historyModal').classList.add('flex');
        }

        function closeHistoryModal() {
            document.getElementById('historyModal').classList.remove('flex');
            document.getElementById('historyModal').classList.add('hidden');
        }

        function editCert(id) {
            let c = certData.find(item => item.id === id);
            if (!c) return;

            document.getElementById('edit_id').value = c.id;
            document.getElementById('edit_ship_name').value = c.ship_name;
            document.getElementById('edit_cert_type').value = c.cert_type;
            document.getElementById('edit_cert_name').value = c.cert_name;
            document.getElementById('edit_cert_number').value = c.cert_number;
            document.getElementById('edit_issuing_authority').value = c.issuing_authority;
            document.getElementById('edit_issue_date').value = c.issue_date;
            document.getElementById('edit_expiry_date').value = c.expiry_date === '-' ? '' : c.expiry_date;

            document.getElementById('edit_endorse_1_date').value = c.endorse_1_date;
            document.getElementById('edit_endorse_2_date').value = c.endorse_2_date;
            document.getElementById('edit_endorse_3_date').value = c.endorse_3_date;
            document.getElementById('edit_endorse_4_date').value = c.endorse_4_date;

            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('flex');
            document.getElementById('editModal').classList.add('hidden');
        }

        async function submitCert(e) {
            e.preventDefault();
            let formData = new FormData(document.getElementById('certForm'));
            try {
                let res = await fetch('/api/certificates', { method: 'POST', body: formData });
                let json = await res.json();
                if (json.success) {
                    closeModal();
                    window.location.reload();
                } else {
                    alert('Gagal menyimpan: ' + (json.error || 'Unknown error'));
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan jaringan.');
            }
        }

        async function submitEdit(e) {
            e.preventDefault();
            let id = document.getElementById('edit_id').value;
            let formData = new FormData();
            formData.append('ship_name', document.getElementById('edit_ship_name').value);
            formData.append('cert_type', document.getElementById('edit_cert_type').value);
            formData.append('cert_name', document.getElementById('edit_cert_name').value);
            formData.append('cert_number', document.getElementById('edit_cert_number').value);
            formData.append('issuing_authority', document.getElementById('edit_issuing_authority').value);
            formData.append('issue_date', document.getElementById('edit_issue_date').value);
            formData.append('expiry_date', document.getElementById('edit_expiry_date').value);
            formData.append('endorse_1_date', document.getElementById('edit_endorse_1_date').value);
            formData.append('endorse_2_date', document.getElementById('edit_endorse_2_date').value);
            formData.append('endorse_3_date', document.getElementById('edit_endorse_3_date').value);
            formData.append('endorse_4_date', document.getElementById('edit_endorse_4_date').value);

            try {
                let res = await fetch(`/api/certificates/${id}`, { method: 'PUT', body: formData });
                let json = await res.json();
                if (json.success) {
                    closeEditModal();
                    window.location.reload();
                } else {
                    alert('Gagal memperbarui: ' + (json.error || 'Unknown error'));
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan jaringan.');
            }
        }

        async function submitRenew(e) {
            e.preventDefault();
            let id = document.getElementById('renew_id').value;
            let formData = new FormData(document.getElementById('renewForm'));
            try {
                let res = await fetch(`/api/certificates/${id}/renew`, { method: 'POST', body: formData });
                let json = await res.json();
                if (json.success) {
                    closeRenewModal();
                    window.location.reload();
                } else {
                    alert('Gagal renew: ' + (json.error || 'Unknown error'));
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan jaringan.');
            }
        }

        async function deleteCert(id) {
            if (!confirm('Yakin ingin menghapus arsip sertifikat ini?')) return;
            try {
                let res = await fetch(`/api/certificates/${id}`, { method: 'DELETE' });
                let json = await res.json();
                if (json.success) {
                    window.location.reload();
                } else {
                    alert('Gagal menghapus: ' + (json.error || 'Unknown error'));
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan jaringan.');
            }
        }

        function filterTable() {
            let q = document.getElementById('searchInput').value.toLowerCase();
            let filtered = certData.filter(c => c.cert_name.toLowerCase().includes(q) || c.ship_name.toLowerCase().includes(q) || c.cert_number.toLowerCase().includes(q));
            renderTable(filtered);
        }

        loadCertificates();

        function updateInputsTheme(isLight) {
            document.querySelectorAll('input, select, textarea').forEach(el => {
                if (el.type === 'file') return;
                if (isLight) {
                    el.style.backgroundColor = '#ffffff';
                    el.style.color = '#0f172a';
                    el.style.borderColor = '#93c5fd';
                } else {
                    el.style.backgroundColor = '#15181e';
                    el.style.color = '#e2e8f0';
                    el.style.borderColor = '#2f3542';
                }
            });
        }

        function toggleTheme() {
            document.body.classList.toggle('light-mode');
            const isLight = document.body.classList.contains('light-mode');
            localStorage.setItem('cert_theme', isLight ? 'light' : 'dark');
            const btn = document.getElementById('theme-btn');
            if(btn) btn.innerText = isLight ? '🌙 Mode Gelap' : '☀️ Mode Terang';
            updateInputsTheme(isLight);
        }

        if(localStorage.getItem('cert_theme') === 'light') {
            document.body.classList.add('light-mode');
            window.addEventListener('DOMContentLoaded', () => {
                const btn = document.getElementById('theme-btn');
                if(btn) btn.innerText = '🌙 Mode Gelap';
                updateInputsTheme(true);
            });
        }
    </script>

    <script>
        function updateFileName(input) {
            const display = document.getElementById('fileNameDisplay');
            if (input.files && input.files[0]) {
                display.textContent = "File dipilih: " + input.files[0].name;
                display.className = "text-[10px] text-emerald-600 dark:text-emerald-400 font-semibold mt-0.5 mono";
            } else {
                display.textContent = "PDF, JPG, PNG (Maks. 10MB)";
                display.className = "text-[10px] text-gray-400 dark:text-gray-500 mt-0.5 mono";
            }
        }

        function updateInputsTheme(isLight) {
            document.querySelectorAll('input, select, textarea').forEach(el => {
                if (el.type === 'file') return;
                if (isLight) {
                    el.style.backgroundColor = '#ffffff';
                    el.style.color = '#0f172a';
                    el.style.borderColor = '#93c5fd';
                } else {
                    el.style.backgroundColor = '#15181e';
                    el.style.color = '#e2e8f0';
                    el.style.borderColor = '#2f3542';
                }
            });
        }
    </script>

@endsection
