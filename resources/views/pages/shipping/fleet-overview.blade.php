@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Enterprise Fleet Overview</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Ringkasan telemetri armada kapal dan riwayat Voyage Logbook</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-xs font-mono font-bold shadow-sm">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Live Telemetry Active
            </span>
        </div>
    </div>

    <!-- Panel 1: Enterprise Fleet Summary Overview -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-gray-200 dark:border-slate-800 shadow-xl overflow-hidden transition-all duration-300">
        <div class="p-4 overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-gray-50 dark:bg-slate-800/60 text-gray-600 dark:text-slate-400 text-xs uppercase tracking-wider font-bold border-b border-gray-200 dark:border-slate-800">
                    <tr>
                        <th class="py-3 px-4 w-12 text-center">#</th>
                        <th class="py-3 px-4">MMSI</th>
                        <th class="py-3 px-4">Ship Name</th>
                        <th class="py-3 px-4 text-right">Speed (kn)</th>
                        <th class="py-3 px-4 text-right">Course (°)</th>
                        <th class="py-3 px-4 text-right">Latitude</th>
                        <th class="py-3 px-4 text-right">Longitude</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Last Update (UTC)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-slate-800 font-mono text-gray-700 dark:text-slate-300 text-xs">
                    @forelse($fleet as $f)
                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/40 transition-colors {{ $selectedMmsi == $f->mmsi ? 'bg-indigo-50/80 dark:bg-indigo-950/50 font-semibold' : '' }}">
                        <td class="py-3.5 px-4 text-center text-gray-400 dark:text-slate-500 font-semibold">{{ $loop->index + 1 }}</td>
                        <td class="py-3.5 px-4 font-bold text-indigo-600 dark:text-indigo-400">
                            <a href="{{ route('shipping.fleet-overview', ['mmsi' => $f->mmsi]) }}" class="hover:underline flex items-center gap-1">
                                <span>⚓</span> {{ $f->mmsi }}
                            </a>
                        </td>
                        <td class="py-3.5 px-4 font-sans font-bold text-gray-900 dark:text-white">
                            <a href="{{ route('shipping.fleet-overview', ['mmsi' => $f->mmsi]) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full {{ $selectedMmsi == $f->mmsi ? 'bg-indigo-600 animate-ping' : 'bg-emerald-500' }} shadow"></span>
                                {{ $f->ship_name ?? 'UNKNOWN VESSEL' }}
                            </a>
                        </td>
                        <td class="py-3.5 px-4 text-right font-bold text-emerald-600 dark:text-emerald-400">
                            <span class="px-2.5 py-0.5 rounded-lg bg-emerald-500/10 border border-emerald-500/20">{{ number_format((float)$f->speed, 1) }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-right font-semibold">{{ $f->course }}</td>
                        <td class="py-3.5 px-4 text-right font-semibold">{{ $f->latitude }}</td>
                        <td class="py-3.5 px-4 text-right font-semibold">{{ $f->longitude }}</td>
                        <td class="py-3.5 px-4 text-right text-gray-500 dark:text-slate-400 whitespace-nowrap font-medium">{{ $f->timestamp }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-10 text-center text-gray-500 dark:text-slate-500 italic">No active fleet data available.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Panel 2: Voyage Logbook -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-gray-200 dark:border-slate-800 shadow-xl overflow-hidden transition-all duration-300">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-slate-800 flex items-center justify-between bg-gray-50 dark:bg-slate-800/40">
            <div>
                <h3 class="text-sm font-bold text-gray-900 dark:text-white tracking-tight flex items-center gap-2">
                    <span>Voyage Logbook</span>
                    <span class="text-xs font-mono px-2 py-0.5 rounded-lg bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800">
                        Target: {{ $vesselInfo->ship_name ?? $selectedMmsi }} (MMSI: {{ $selectedMmsi }})
                    </span>
                </h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Riwayat telemetri (interval 30 menit, speed ≥ 1.5 kn, arsip 15 hari terakhir)</p>
            </div>
        </div>

        <div class="p-4">
            <div class="overflow-x-auto max-h-[350px] overflow-y-auto rounded-xl border border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-950">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-gray-50 dark:bg-slate-800/60 text-gray-600 dark:text-slate-400 text-xs uppercase tracking-wider sticky top-0 z-20 font-bold border-b border-gray-200 dark:border-slate-800">
                        <tr>
                            <th class="py-3 px-4 w-12 text-center">#</th>
                            <th class="py-3 px-4 whitespace-nowrap">Timestamp</th>
                            <th class="py-3 px-4">MMSI</th>
                            <th class="py-3 px-4 text-right">Latitude</th>
                            <th class="py-3 px-4 text-right">Longitude</th>
                            <th class="py-3 px-4 text-right">Speed (kn)</th>
                            <th class="py-3 px-4 text-right">Course (°)</th>
                            <th class="py-3 px-4 text-right">Heading (°)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-slate-800 font-mono text-gray-700 dark:text-slate-300 text-xs">
                        @forelse($telemetry as $t)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-4 text-center text-gray-400 dark:text-slate-500 font-semibold">{{ $loop->index + 1 }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-gray-600 dark:text-slate-300 font-medium">{{ $t->timestamp }}</td>
                            <td class="py-3.5 px-4 font-bold text-indigo-600 dark:text-indigo-400">{{ $t->mmsi }}</td>
                            <td class="py-3.5 px-4 text-right font-semibold">{{ $t->latitude }}</td>
                            <td class="py-3.5 px-4 text-right font-semibold">{{ $t->longitude }}</td>
                            <td class="py-3.5 px-4 text-right font-bold text-emerald-600 dark:text-emerald-400">
                                <span class="px-2.5 py-0.5 rounded-lg bg-emerald-500/10 border border-emerald-500/20">{{ number_format((float)$t->speed, 1) }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-right font-semibold">{{ $t->course }}</td>
                            <td class="py-3.5 px-4 text-right text-gray-500 dark:text-slate-400 font-semibold">{{ $t->heading ?? 0 }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-gray-500 dark:text-slate-500 italic">No telemetry records found for this vessel.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($telemetry->hasPages())
                <div class="p-4 border-t border-gray-200 dark:border-slate-800">
                    {{ $telemetry->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
