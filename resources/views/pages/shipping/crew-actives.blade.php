@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header (Exact SPPB standard style) -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Crew List & Seafarer Management</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">MV. Srikandi Indonesia 19 — Kelola identitas pelaut, dokumen perjalanan, sertifikat, dan rekening bank.</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('shipping.crew-export-pdf') }}" target="_blank" class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-700 text-slate-200 px-4 py-2.5 rounded-xl text-sm font-medium border border-slate-700 transition">
                <span>🖨️ Export PDF (Clean)</span>
            </a>
            <a href="{{ route('shipping.crew-histories') }}" class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-700 text-slate-200 px-4 py-2.5 rounded-xl text-sm font-medium border border-slate-700 transition">
                <span>📜 Riwayat Crew</span>
            </a>
            <button onclick="openAddCrewModal()" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-emerald-900/40 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                + Tambah Awak Kapal
            </button>
        </div>
    </div>

    <!-- Status Filter Tabs & Counter -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-200 dark:border-slate-800 pb-4">
        <div class="flex items-center gap-2">
            <a href="{{ route('shipping.crew-actives', ['status' => 'On Board']) }}" class="px-4 py-2 rounded-xl text-sm font-medium transition {{ $currentStatus === 'On Board' ? 'bg-sky-600 text-white shadow-lg shadow-sky-900/40' : 'bg-white dark:bg-slate-900 text-gray-700 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white border border-gray-200 dark:border-slate-800' }}">
                On Board
            </a>
            <a href="{{ route('shipping.crew-actives', ['status' => 'Signed Off']) }}" class="px-4 py-2 rounded-xl text-sm font-medium transition {{ $currentStatus === 'Signed Off' ? 'bg-sky-600 text-white shadow-lg shadow-sky-900/40' : 'bg-white dark:bg-slate-900 text-gray-700 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white border border-gray-200 dark:border-slate-800' }}">
                Signed Off
            </a>
            <a href="{{ route('shipping.crew-actives', ['status' => 'ALL']) }}" class="px-4 py-2 rounded-xl text-sm font-medium transition {{ $currentStatus === 'ALL' ? 'bg-sky-600 text-white shadow-lg shadow-sky-900/40' : 'bg-white dark:bg-slate-900 text-gray-700 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white border border-gray-200 dark:border-slate-800' }}">
                Semua Crew
            </a>
        </div>
        <div class="text-xs text-gray-500 dark:text-slate-400 font-mono">Total Crew: <span id="total-crew" class="font-bold text-sky-600 dark:text-sky-400">{{ count($crewMembers) }}</span></div>
    </div>

    <!-- Crew Table Card -->
    <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50 dark:bg-slate-800/60 text-gray-600 dark:text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-gray-200 dark:border-slate-800">
                        <th class="p-3">No</th>
                        <th class="p-3">Nama Lengkap</th>
                        <th class="p-3">Sign On</th>
                        <th class="p-3">NIK / Passport</th>
                        <th class="p-3 min-w-[130px]">SEAMAN BOOK</th>
                        <th class="p-3">Sertifikat</th>
                        <th class="p-3">Rekening Bank</th>
                        <th class="p-3 min-w-[110px]">Status</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
                    @forelse($crewMembers as $index => $c)
                    @php
                        // Document expiry check
                        $expBadge = '-';
                        if (!empty($c->date_expired)) {
                            $expDate = \Carbon\Carbon::parse($c->date_expired);
                            $diffDays = now()->diffInDays($expDate, false);
                            if ($diffDays < 0) {
                                $expBadge = '<br><span class="bg-rose-950 text-rose-400 border border-rose-800 px-1.5 py-0.5 rounded text-[9px] font-bold">EXPIRED ('.abs(intval($diffDays)).'d ago)</span>';
                            } elseif ($diffDays <= 30) {
                                $expBadge = '<br><span class="bg-amber-950 text-amber-400 border border-amber-800 px-1.5 py-0.5 rounded text-[9px] font-bold">EXP SOON ('.intval($diffDays).'d left)</span>';
                            } else {
                                $expBadge = '<br><span class="text-[10px] text-slate-500">Exp: '.$c->date_expired.'</span>';
                            }
                        }

                        $certExpBadge = '-';
                        if (!empty($c->cert_date_expired)) {
                            $cExpDate = \Carbon\Carbon::parse($c->cert_date_expired);
                            $cDiffDays = now()->diffInDays($cExpDate, false);
                            if ($cDiffDays < 0) {
                                $certExpBadge = '<br><span class="bg-rose-950 text-rose-400 border border-rose-800 px-1.5 py-0.5 rounded text-[9px] font-bold">EXPIRED</span>';
                            } elseif ($cDiffDays <= 30) {
                                $certExpBadge = '<br><span class="bg-amber-950 text-amber-400 border border-amber-800 px-1.5 py-0.5 rounded text-[9px] font-bold">EXP SOON</span>';
                            } else {
                                $certExpBadge = '<br><span class="text-[10px] text-slate-500">Exp: '.$c->cert_date_expired.'</span>';
                            }
                        }
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/40 transition text-xs">
                        <td class="py-2.5 px-3 font-mono text-gray-400 dark:text-slate-500">{{ $index + 1 }}</td>
                        <td class="py-2.5 px-3">
                            <div class="font-bold text-gray-900 dark:text-white text-sm">{{ $c->name }}</div>
                            <div class="text-xs font-semibold text-indigo-600 dark:text-sky-400">{{ $c->duties_on_board ?: '-' }}</div>
                            <div class="text-[10px] text-gray-500 dark:text-slate-400">{{ $c->sex ?? '' }} | DOB: {{ $c->date_of_birth ?? '-' }} ({{ $c->division ?? '-' }})</div>
                        </td>
                        <td class="py-2.5 px-3 text-gray-700 dark:text-slate-300">
                            <div class="font-mono font-semibold">{{ $c->date_sign_on ?: '-' }}</div>
                            <div class="text-[10px] text-gray-500 dark:text-slate-400">PKL: {{ $c->pkl_no ?: '-' }}</div>
                        </td>
                        <td class="py-2.5 px-3 font-mono text-gray-700 dark:text-slate-300 font-medium">{{ $c->nik_passport ?: '-' }}</td>
                        <td class="py-2.5 px-3 font-mono text-gray-700 dark:text-slate-300">{{ $c->seaman_book ?: '-' }}{!! $expBadge !!}</td>
                        <td class="py-2.5 px-3 text-gray-700 dark:text-slate-300">{{ $c->certificate ?: '-' }}<br><span class="text-[10px] font-mono text-gray-500 dark:text-slate-500">No: {{ $c->cert_no ?: '-' }}</span>{!! $certExpBadge !!}</td>
                        <td class="py-2.5 px-3 text-gray-700 dark:text-slate-300">{{ $c->bank_name ?: '-' }} <span class="font-mono text-indigo-600 dark:text-cyan-300">({{ $c->bank_account_no ?: '-' }})</span><br><span class="text-[10px] text-gray-500 dark:text-slate-500">{{ $c->bank_account_holder ?: '-' }}</span></td>
                        <td class="py-2.5 px-3">
                            @if($c->status === 'On Board')
                            <span class="bg-emerald-50 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 px-2 py-0.5 rounded text-[10px] font-semibold">On Board</span>
                            @else
                            <span class="bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-400 border border-gray-200 dark:border-slate-700 px-2 py-0.5 rounded text-[10px] font-semibold">{{ $c->status }}</span>
                            @endif
                        </td>
                        <td class="py-2.5 px-3 text-center space-x-2 whitespace-nowrap">
                            <button onclick="signOffCrew({{ json_script_safe($c) }})" class="text-amber-600 dark:text-amber-400 hover:underline font-medium cursor-pointer" title="Sign Off & Ganti Crew">⚓ Sign Off</button>
                            <button onclick="editCrew({{ json_script_safe($c) }})" class="text-indigo-600 dark:text-sky-400 hover:underline font-medium cursor-pointer" title="Edit Data Crew">✏️ Edit</button>
                            <button onclick="deleteCrew({{ $c->id }})" class="text-rose-600 dark:text-rose-400 hover:underline font-medium cursor-pointer" title="Hapus Data Crew">🗑️ Hapus</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="p-8 text-center text-slate-500">Belum ada data crew yang terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form Add/Edit Crew (3 Kelompok Identik dengan crewlist.html) -->
<div id="crewModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm hidden overflow-y-auto p-4">
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 w-full max-w-3xl rounded-2xl shadow-2xl overflow-hidden my-8 flex flex-col max-h-[90vh]">
        <div class="flex items-center justify-between p-6 border-b border-slate-800">
            <h3 id="modalTitle" class="text-base font-bold text-white">Tambah Awak Kapal</h3>
            <button onclick="closeCrewModal()" class="text-slate-400 hover:text-white text-lg">&times;</button>
        </div>
        <form id="crewForm" onsubmit="saveCrew(event)" class="p-6 overflow-y-auto space-y-4 flex-1 text-xs">
            <input type="hidden" id="crewId" name="id">

            <!-- Kelompok 1: Informasi Utama & Penugasan -->
            <div class="bg-slate-800/50 p-3 rounded-xl border border-slate-800 space-y-2.5">
                <div class="flex items-center space-x-2 border-b border-slate-800 pb-1.5">
                    <span class="text-sky-400 font-bold">👤</span>
                    <h4 class="text-sky-400 font-bold uppercase tracking-wider text-[11px]">1. Informasi Utama & Penugasan</h4>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">PKL No</label>
                        <input type="text" id="pkl_no" name="pkl_no" placeholder="No. PKL" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-sky-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Date Sign On</label>
                        <input type="date" id="date_sign_on" name="date_sign_on" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-sky-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Divisi</label>
                        <select id="division" name="division" onchange="updateDuties()" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-sky-500">
                            <option value="DECK">DECK</option>
                            <option value="ENGINE">ENGINE</option>
                            <option value="UMUM">UMUM</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Jabatan</label>
                        <select id="duties_on_board" name="duties_on_board" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-sky-500">
                            <!-- Populated dynamically -->
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <div class="sm:col-span-2">
                        <label class="block text-slate-400 mb-0.5 font-medium">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" id="name" name="name" required placeholder="Nama sesuai paspor" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-sky-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Status</label>
                        <select id="status" name="status" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-sky-500">
                            <option value="On Board">On Board</option>
                            <option value="Signed Off">Signed Off</option>
                            <option value="On Leave">On Leave</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Sex</label>
                        <select id="sex" name="sex" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-sky-500">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">DOB (Tgl Lahir)</label>
                        <input type="date" id="date_of_birth" name="date_of_birth" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-sky-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">NIK / Passport</label>
                        <input type="text" id="nik_passport" name="nik_passport" placeholder="No NIK / Paspor" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-sky-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Nationality</label>
                        <input type="text" id="nationality" name="nationality" value="Indonesia" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-sky-500">
                    </div>
                </div>
            </div>

            <!-- Kelompok 2: Dokumen & Sertifikasi -->
            <div class="bg-slate-800/50 p-3 rounded-xl border border-slate-800 space-y-2.5">
                <div class="flex items-center space-x-2 border-b border-slate-800 pb-1.5">
                    <span class="text-indigo-400 font-bold">🛂</span>
                    <h4 class="text-indigo-400 font-bold uppercase tracking-wider text-[11px]">2. Dokumen & Sertifikasi</h4>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Seaman Book</label>
                        <input type="text" id="seaman_book" name="seaman_book" placeholder="No. Buku Pelaut" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Date Expired (Seaman Book)</label>
                        <input type="date" id="date_expired" name="date_expired" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-indigo-500">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Certificate</label>
                        <input type="text" id="certificate" name="certificate" placeholder="COC / COP / BST" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Cert No</label>
                        <input type="text" id="cert_no" name="cert_no" placeholder="No. Sertifikat" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Cert Exp</label>
                        <input type="date" id="cert_date_expired" name="cert_date_expired" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-indigo-500">
                    </div>
                </div>
            </div>

            <!-- Kelompok 3: Data Keuangan & Rekening Bank -->
            <div class="bg-slate-800/50 p-3 rounded-xl border border-emerald-900/40 space-y-2.5">
                <div class="flex items-center space-x-2 border-b border-emerald-900/30 pb-1.5">
                    <span class="text-emerald-400 font-bold">💳</span>
                    <h4 class="text-emerald-400 font-bold uppercase tracking-wider text-[11px]">3. Data Keuangan & Rekening Bank</h4>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Bank</label>
                        <input type="text" id="bank_name" name="bank_name" placeholder="BCA / Mandiri" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Cabang</label>
                        <input type="text" id="bank_branch" name="bank_branch" placeholder="Kota / Cabang" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Rek No</label>
                        <input type="text" id="bank_account_no" name="bank_account_no" placeholder="Nomor Rekening" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-0.5 font-medium">Penerima</label>
                        <input type="text" id="bank_account_holder" name="bank_account_holder" placeholder="Nama Pemilik" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-slate-200 focus:outline-none focus:border-emerald-500">
                    </div>
                </div>
            </div>

            <!-- Modal Actions -->
            <div class="flex justify-end space-x-2 pt-2 border-t border-slate-800">
                <button type="button" onclick="closeCrewModal()" class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-3.5 py-1.5 rounded-lg font-medium transition">Batal</button>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-1.5 rounded-lg font-semibold shadow transition">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
const dutyOptions = {
    'DECK': [
        'Master / Captain', 'Chief Officer', '2nd Officer', '3rd Officer', 
        'Boatswain', 'A. B. (Able Seaman)', 'Kelasi', 'Cadet'
    ],
    'ENGINE': [
        'Chief Engineer', '1st Engineer', '2nd Engineer', '3rd Engineer', 
        'Foreman', 'Oiler', 'Wiper', 'Cadet'
    ],
    'UMUM': [
        'Fitter', 'Electrician', 'Cook', 'Mess Boy'
    ]
};

function updateDuties(selectedDuty = null) {
    const div = document.getElementById('division').value;
    const dutySelect = document.getElementById('duties_on_board');
    const currentDuty = selectedDuty || dutySelect.value;
    dutySelect.innerHTML = '';
    const list = dutyOptions[div] || dutyOptions['DECK'];
    list.forEach(d => {
        const opt = document.createElement('option');
        opt.value = d;
        opt.innerText = d;
        if(d === currentDuty) opt.selected = true;
        dutySelect.appendChild(opt);
    });
}

function openAddCrewModal() {
    document.getElementById('modalTitle').innerText = 'Tambah Awak Kapal';
    document.getElementById('crewForm').reset();
    document.getElementById('crewId').value = '';
    document.getElementById('division').value = 'DECK';
    updateDuties();
    document.getElementById('crewModal').classList.remove('hidden');
}

function editCrew(crew) {
    document.getElementById('modalTitle').innerText = 'Edit Crew: ' + crew.name;
    document.getElementById('crewId').value = crew.id;
    document.getElementById('name').value = crew.name || '';
    document.getElementById('pkl_no').value = crew.pkl_no || '';
    document.getElementById('date_sign_on').value = crew.date_sign_on || '';
    document.getElementById('division').value = crew.division || 'DECK';
    updateDuties(crew.duties_on_board);
    document.getElementById('status').value = crew.status || 'On Board';
    document.getElementById('sex').value = crew.sex || 'Male';
    document.getElementById('date_of_birth').value = crew.date_of_birth || '';
    document.getElementById('nik_passport').value = crew.nik_passport || '';
    document.getElementById('nationality').value = crew.nationality || 'Indonesia';
    document.getElementById('seaman_book').value = crew.seaman_book || '';
    document.getElementById('date_expired').value = crew.date_expired || '';
    document.getElementById('certificate').value = crew.certificate || '';
    document.getElementById('cert_no').value = crew.cert_no || '';
    document.getElementById('cert_date_expired').value = crew.cert_date_expired || '';
    document.getElementById('bank_name').value = crew.bank_name || '';
    document.getElementById('bank_branch').value = crew.bank_branch || '';
    document.getElementById('bank_account_no').value = crew.bank_account_no || '';
    document.getElementById('bank_account_holder').value = crew.bank_account_holder || '';
    document.getElementById('crewModal').classList.remove('hidden');
}

async function signOffCrew(crew) {
    if(!confirm(`Sign Off "${crew.name}" (${crew.duties_on_board}) dari kapal?\n\nSetelah Sign Off, form penambahan awak kapal akan langsung terbuka untuk menginput pengganti dengan posisi jabatan yang sama.`)) return;

    const payload = {...crew, status: 'Signed Off'};
    const res = await fetch('/shipping/api/crew', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(payload)
    });
    const data = await res.json();
    if(data.success) {
        openAddCrewModal();
        document.getElementById('division').value = crew.division || 'DECK';
        updateDuties();
        document.getElementById('duties_on_board').value = crew.duties_on_board || '';
        location.reload();
    } else {
        alert('Gagal melakukan sign off');
    }
}

function closeCrewModal() {
    document.getElementById('crewModal').classList.add('hidden');
}

async function saveCrew(e) {
    e.preventDefault();
    const formData = new FormData(document.getElementById('crewForm'));
    const data = Object.fromEntries(formData.entries());

    const res = await fetch('/shipping/api/crew', {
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
        alert('Gagal menyimpan crew');
    }
}

async function deleteCrew(id) {
    if (!confirm('Yakin ingin menghapus crew ini?')) return;
    const res = await fetch('/shipping/api/crew/' + id, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    });
    const result = await res.json();
    if (result.success) {
        location.reload();
    } else {
        alert('Gagal menghapus crew');
    }
}
</script>
@endsection

@php
function json_script_safe($data) {
    return htmlspecialchars(json_encode($data), ENT_QUOTES, 'UTF-8');
}
@endphp
