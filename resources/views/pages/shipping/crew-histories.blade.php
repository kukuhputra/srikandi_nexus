@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header (Exact SPPB standard style) -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Crew History Log</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">MV. Srikandi Indonesia 19 — Rekam jejak aktivitas awak kapal (Sign On, Sign Off, Mutasi, dan Penghapusan).</p>
            </div>
        </div>
        <div>
            <button onclick="location.reload()" class="inline-flex items-center gap-2 bg-gray-900 dark:bg-slate-800 hover:bg-gray-800 dark:hover:bg-slate-700 text-white px-4 py-2.5 rounded-xl text-sm font-medium border border-gray-300 dark:border-slate-700 shadow-lg transition">
                🔄 Refresh Log
            </button>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-slate-800/60 text-gray-600 dark:text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-gray-200 dark:border-slate-800">
                        <th class="p-4">No</th>
                        <th class="p-4">Waktu</th>
                        <th class="p-4">Nama Crew</th>
                        <th class="p-4">Jabatan</th>
                        <th class="p-4">Tipe Aksi</th>
                        <th class="p-4">Catatan / Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-slate-800 text-gray-700 dark:text-slate-300 text-xs">
                    @forelse($history as $index => $h)
                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/40 transition">
                        <td class="p-4 text-gray-400 dark:text-slate-400">{{ $index + 1 }}</td>
                        <td class="p-4 text-gray-600 dark:text-slate-300 font-mono text-xs">{{ $h->action_date ?: $h->created_at }}</td>
                        <td class="p-4 font-semibold text-gray-900 dark:text-white">
                            {{ $h->name }}
                            <div class="text-xs text-gray-500 dark:text-slate-400 font-mono">{{ $h->seafarer_code }}</div>
                        </td>
                        <td class="p-4">
                            <span class="bg-indigo-50 dark:bg-slate-800 text-indigo-700 dark:text-sky-400 border border-indigo-200 dark:border-slate-700 px-2.5 py-1 rounded-lg text-xs font-medium">{{ $h->duties_on_board }}</span>
                        </td>
                        <td class="p-4">
                            @if(str_contains(strtoupper($h->action_type), 'SIGN ON'))
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">SIGN ON</span>
                            @elseif(str_contains(strtoupper($h->action_type), 'SIGN OFF'))
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">SIGN OFF</span>
                            @else
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-500/10 text-sky-600 dark:text-sky-400 border border-sky-500/20">{{ $h->action_type }}</span>
                            @endif
                        </td>
                        <td class="p-4 text-gray-500 dark:text-slate-400 text-xs">{{ $h->notes ?: '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-gray-500 dark:text-slate-500">Belum ada riwayat aktivitas crew tercatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
