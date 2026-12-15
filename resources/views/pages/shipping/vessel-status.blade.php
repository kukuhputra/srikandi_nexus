@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Vessel AIS Monitoring</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 font-mono mt-0.5">
                    Kapal: <strong class="text-gray-800 dark:text-gray-200">{{ $vesselInfo->ship_name ?? '-' }}</strong> &nbsp;|&nbsp; 
                    IMO: <strong class="text-gray-800 dark:text-gray-200">{{ $vesselInfo->imo ?? '-' }}</strong> &nbsp;|&nbsp; 
                    Call Sign: <strong class="text-gray-800 dark:text-gray-200">{{ $vesselInfo->callsign ?? '-' }}</strong> &nbsp;|&nbsp; 
                    MMSI: <strong class="text-gray-800 dark:text-gray-200">{{ $selectedMmsi }}</strong>
                </p>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-emerald-950/80 border border-emerald-500/30 text-emerald-300 px-4 py-3 rounded-2xl text-xs backdrop-blur-sm">
        {{ session('success') }}
    </div>
    @endif

    <!-- Main Split Layout: Left (Map), Right (Modern 3-Column Grid for Metrics & Controls) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        
        <!-- LEFT COLUMN: Track History Map (Modern Rounded & Glow) - Reduced width to lg:col-span-4 -->
        <div class="lg:col-span-4 bg-white dark:bg-white dark:bg-slate-900 p-4 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-xl flex flex-col h-full min-h-[500px]">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-700 dark:text-slate-300 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span> Track History Map ({{ $timeframe }})
                </h2>
                <span class="text-[10px] font-mono text-slate-400 bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded-lg">Leaflet</span>
            </div>
            <div id="vessel-map" class="w-full flex-1 rounded-2xl z-0 min-h-[440px] shadow-inner"></div>
        </div>

        <!-- RIGHT COLUMN: Expanded width to lg:col-span-8 -->
        <div class="lg:col-span-8 space-y-4">
            
            <!-- Controls Card: Vessel Selector, Timeframe & Reset Buttons -->
            <div class="bg-white dark:bg-slate-900 p-3 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-md">
                <form method="GET" action="{{ route('shipping.vessel-status') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2 items-end">
                    <div>
                        <label class="block text-[9px] font-extrabold uppercase tracking-wider text-slate-400 mb-1">🚢 PILIH KAPAL</label>
                        <select name="mmsi" onchange="this.form.submit()" class="w-full text-xs font-semibold bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white rounded-xl p-2 focus:ring-2 focus:ring-indigo-500 transition">
                            @foreach($vessels as $v)
                                <option value="{{ $v->mmsi }}" {{ $selectedMmsi == $v->mmsi ? 'selected' : '' }}>
                                    {{ $v->ship_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[9px] font-extrabold uppercase tracking-wider text-slate-400 mb-1">⏳ RENTANG WAKTU (TIMEFRAME)</label>
                        <select name="timeframe" onchange="this.form.submit()" class="w-full text-xs font-semibold bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white rounded-xl p-2 focus:ring-2 focus:ring-indigo-500 transition">
                            @foreach(['1 Jam Terakhir', '6 Jam Terakhir', '24 Jam Terakhir', 'Semua Data Riwayat'] as $tf)
                                <option value="{{ $tf }}" {{ $timeframe == $tf ? 'selected' : '' }}>{{ $tf }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button type="button" onclick="triggerReset('distance')" class="w-full text-xs font-bold bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white p-2 rounded-xl shadow transition transform active:scale-95">
                            🔄 Reset Dist
                        </button>
                    </div>
                    <div>
                        <button type="button" onclick="triggerReset('speed')" class="w-full text-xs font-bold bg-gradient-to-r from-rose-500 to-pink-600 hover:from-rose-600 hover:to-pink-700 text-white p-2 rounded-xl shadow transition transform active:scale-95">
                            🔄 Reset Speed
                        </button>
                    </div>
                </form>
            </div>

            @php
                $currentSpeed = $latest->speed ?? 0;
                $navStatus = $currentSpeed < 3 ? 'STOP' : 'FULL AWAY';
                $navColor = $currentSpeed < 3 ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-700 dark:text-emerald-300';
                $navDot = $currentSpeed < 3 ? 'bg-rose-500 animate-ping' : 'bg-emerald-500 animate-pulse';

                $lon = $latest->longitude ?? 118.0;
                if ($lon < 118) {
                    $tzName = 'Asia/Jakarta';
                    $tzLabel = 'WIB (UTC+7)';
                    $tzOffset = 7;
                } elseif ($lon < 125) {
                    $tzName = 'Asia/Makassar';
                    $tzLabel = 'WITA (UTC+8)';
                    $tzOffset = 8;
                } else {
                    $tzName = 'Asia/Jayapura';
                    $tzLabel = 'WIT (UTC+9)';
                    $tzOffset = 9;
                }
                $localTimeStr = \Carbon\Carbon::now($tzName)->format('d/m/Y H:i:s');
            @endphp
            <!-- Primary Metric Cards (3 Columns Grid - Balanced, Elegant Soft-Vibrant Theme) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <!-- 1. Nav Status (Soft Emerald/Rose) -->
                <div class="group bg-gradient-to-br from-emerald-500/10 via-emerald-500/5 to-transparent dark:from-emerald-950/40 dark:via-emerald-900/20 dark:to-slate-900 backdrop-blur-xl p-4 rounded-2xl border border-emerald-500/30 dark:border-emerald-500/40 shadow-lg shadow-emerald-500/5 flex flex-col justify-between h-[100px] hover:border-emerald-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div>
                        <div class="text-[10px] font-extrabold text-emerald-600 dark:text-emerald-400 uppercase tracking-widest flex items-center justify-between">
                            <span>Nav Status</span>
                            <span id="card-dot" class="w-2 h-2 rounded-full {{ $navDot }}"></span>
                        </div>
                        <div id="card-status" class="text-sm font-black {{ $navColor }} mt-1 truncate">{{ $navStatus }}</div>
                    </div>
                    <div class="text-[10px] text-emerald-600/80 dark:text-emerald-400/80 font-medium border-t border-emerald-500/20 pt-1.5 flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span> <span>AIS Connected</span>
                    </div>
                </div>

                <!-- 2. Speed (SOG) (Soft Sky Blue) -->
                <div class="group bg-gradient-to-br from-sky-500/10 via-sky-500/5 to-transparent dark:from-sky-950/40 dark:via-sky-900/20 dark:to-slate-900 backdrop-blur-xl p-4 rounded-2xl border border-sky-500/30 dark:border-sky-500/40 shadow-lg shadow-sky-500/5 flex flex-col justify-between h-[100px] hover:border-sky-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div>
                        <div class="text-[10px] font-extrabold text-sky-600 dark:text-sky-400 uppercase tracking-widest flex items-center justify-between">
                            <span>Speed (SOG)</span>
                            <span class="text-sky-600 dark:text-sky-400 font-mono text-[9px] bg-sky-500/10 px-1.5 py-0.5 rounded font-bold">Live</span>
                        </div>
                        <div id="card-speed" class="text-base font-black font-mono text-sky-700 dark:text-sky-300 mt-0.5 group-hover:scale-[1.02] origin-left transition-transform">
                            {{ number_format($latest->speed ?? 0, 2) }} <span class="text-xs text-sky-600/70 dark:text-sky-400/70 font-normal">kn</span>
                        </div>
                    </div>
                    <div class="text-[10px] text-sky-600/80 dark:text-sky-400/80 font-medium border-t border-sky-500/20 pt-1.5 flex items-center gap-1">
                        <span>⚡ Ground Speed</span>
                    </div>
                </div>

                <!-- 3. Course (COG) (Soft Violet) -->
                <div class="group bg-gradient-to-br from-violet-500/10 via-violet-500/5 to-transparent dark:from-violet-950/40 dark:via-violet-900/20 dark:to-slate-900 backdrop-blur-xl p-4 rounded-2xl border border-violet-500/30 dark:border-violet-500/40 shadow-lg shadow-violet-500/5 flex flex-col justify-between h-[100px] hover:border-violet-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div>
                        <div class="text-[10px] font-extrabold text-violet-600 dark:text-violet-400 uppercase tracking-widest flex items-center justify-between">
                            <span>Course (COG)</span>
                            <span class="text-violet-600 dark:text-violet-400 font-mono text-[9px] bg-violet-500/10 px-1.5 py-0.5 rounded font-bold">COG</span>
                        </div>
                        <div id="card-course" class="text-base font-black font-mono text-violet-700 dark:text-violet-300 mt-0.5 group-hover:scale-[1.02] origin-left transition-transform">
                            {{ number_format($latest->course ?? 0, 1) }}°
                        </div>
                    </div>
                    <div class="text-[10px] text-violet-600/80 dark:text-violet-400/80 font-medium border-t border-violet-500/20 pt-1.5">🧭 True Course</div>
                </div>

                <!-- 4. Position (Soft Blue & Cyan) -->
                <div class="group bg-gradient-to-br from-blue-500/10 via-blue-500/5 to-transparent dark:from-blue-950/40 dark:via-blue-900/20 dark:to-slate-900 backdrop-blur-xl p-4 rounded-2xl border border-blue-500/30 dark:border-blue-500/40 shadow-lg shadow-blue-500/5 flex flex-col justify-between h-[100px] hover:border-blue-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div>
                        <div class="text-[10px] font-extrabold text-blue-600 dark:text-blue-400 uppercase tracking-widest flex items-center justify-between">
                            <span>Position</span>
                            <span class="text-blue-600 dark:text-blue-400 font-mono text-[9px] bg-blue-500/10 px-1.5 py-0.5 rounded font-bold">GPS</span>
                        </div>
                        <div id="card-position" class="text-xs font-black font-mono text-slate-800 dark:text-slate-200 mt-1 truncate">
                            {{ number_format($latest->latitude ?? 0, 4) }}, {{ number_format($latest->longitude ?? 0, 4) }}
                        </div>
                    </div>
                    <div id="card-location" class="text-[10px] text-blue-600 dark:text-blue-400 font-bold border-t border-blue-500/20 pt-1.5 truncate">
                        📍 {{ $locationName }}
                    </div>
                </div>

                <!-- 5. Local Time (Soft Amber) -->
                <div class="group bg-gradient-to-br from-amber-500/10 via-amber-500/5 to-transparent dark:from-amber-950/40 dark:via-amber-900/20 dark:to-slate-900 backdrop-blur-xl p-4 rounded-2xl border border-amber-500/30 dark:border-amber-500/40 shadow-lg shadow-amber-500/5 flex flex-col justify-between h-[100px] hover:border-amber-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div>
                        <div class="text-[10px] font-extrabold text-amber-600 dark:text-amber-400 uppercase tracking-widest flex items-center justify-between">
                            <span>Local Time</span>
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                        </div>
                        <div id="live-clock" class="text-xs font-black font-mono text-amber-700 dark:text-amber-300 mt-1">
                            {{ $localTimeStr }}
                        </div>
                    </div>
                    <div id="card-tz-label" class="text-[10px] text-amber-600/80 dark:text-amber-400/80 font-medium border-t border-amber-500/20 pt-1.5">🕒 {{ $tzLabel }}</div>
                </div>

                <!-- 6. Status Sinyal AIS (Soft Teal) -->
                <div class="group bg-gradient-to-br from-teal-500/10 via-teal-500/5 to-transparent dark:from-teal-950/40 dark:via-teal-900/20 dark:to-slate-900 backdrop-blur-xl p-4 rounded-2xl border border-teal-500/30 dark:border-teal-500/40 shadow-lg shadow-teal-500/5 flex flex-col justify-between h-[100px] hover:border-teal-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div>
                        <div class="text-[10px] font-extrabold text-teal-600 dark:text-teal-400 uppercase tracking-widest flex items-center justify-between">
                            <span>Status Sinyal AIS</span>
                            <span class="text-teal-600 dark:text-teal-400 font-mono text-[9px] bg-teal-500/10 px-1.5 py-0.5 rounded font-bold">RTI</span>
                        </div>
                        <div id="card-signal-status" class="text-xs font-black text-teal-700 dark:text-teal-300 mt-1 truncate">{{ $signalBadge }}</div>
                    </div>
                    <div class="text-[10px] text-teal-600/80 dark:text-teal-400/80 font-medium border-t border-teal-500/20 pt-1.5">📡 Live Feed</div>
                </div>

                <!-- 7. Status Trip (Soft Fuchsia) -->
                <div class="group bg-gradient-to-br from-fuchsia-500/10 via-fuchsia-500/5 to-transparent dark:from-fuchsia-950/40 dark:via-fuchsia-900/20 dark:to-slate-900 backdrop-blur-xl p-4 rounded-2xl border border-fuchsia-500/30 dark:border-fuchsia-500/40 shadow-lg shadow-fuchsia-500/5 flex flex-col justify-between h-[100px] hover:border-fuchsia-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div>
                        <div class="text-[10px] font-extrabold text-fuchsia-600 dark:text-fuchsia-400 uppercase tracking-widest flex items-center justify-between">
                            <span>Status Trip</span>
                            <span class="text-fuchsia-600 dark:text-fuchsia-400 font-mono text-[9px] bg-fuchsia-500/10 px-1.5 py-0.5 rounded font-bold">Voyage</span>
                        </div>
                        <div class="text-xs font-black text-fuchsia-700 dark:text-fuchsia-300 mt-1 truncate">Continuous Voyage</div>
                    </div>
                    <div class="text-[10px] text-fuchsia-600/80 dark:text-fuchsia-400/80 font-medium border-t border-fuchsia-500/20 pt-1.5">⏱️ Active Trip</div>
                </div>

                <!-- 8. Heading (Soft Rose) -->
                <div class="group bg-gradient-to-br from-rose-500/10 via-rose-500/5 to-transparent dark:from-rose-950/40 dark:via-rose-900/20 dark:to-slate-900 backdrop-blur-xl p-4 rounded-2xl border border-rose-500/30 dark:border-rose-500/40 shadow-lg shadow-rose-500/5 flex flex-col justify-between h-[100px] hover:border-rose-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div>
                        <div class="text-[10px] font-extrabold text-rose-600 dark:text-rose-400 uppercase tracking-widest flex items-center justify-between">
                            <span>Heading (HDG)</span>
                            <span class="text-rose-600 dark:text-rose-400 font-mono text-[9px] bg-rose-500/10 px-1.5 py-0.5 rounded font-bold">HDG</span>
                        </div>
                        <div id="card-heading" class="text-base font-black font-mono text-rose-700 dark:text-rose-300 mt-0.5 group-hover:scale-[1.02] origin-left transition-transform">{{ number_format($latest->heading ?? 0, 1) }}°</div>
                    </div>
                    <div class="text-[10px] text-rose-600/80 dark:text-rose-400/80 font-medium border-t border-rose-500/20 pt-1.5">🧭 Compass</div>
                </div>

                <!-- 9. Max Speed (Soft Indigo) -->
                <div class="group bg-gradient-to-br from-indigo-500/10 via-indigo-500/5 to-transparent dark:from-indigo-950/40 dark:via-indigo-900/20 dark:to-slate-900 backdrop-blur-xl p-4 rounded-2xl border border-indigo-500/30 dark:border-indigo-500/40 shadow-lg shadow-indigo-500/5 flex flex-col justify-between h-[100px] hover:border-indigo-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div>
                        <div class="text-[10px] font-extrabold text-indigo-600 dark:text-indigo-400 uppercase tracking-widest flex items-center justify-between">
                            <span>Max Speed</span>
                            <span class="text-indigo-600 dark:text-indigo-400 font-mono text-[9px] bg-indigo-500/10 px-1.5 py-0.5 rounded font-bold">Peak</span>
                        </div>
                        <div id="card-max-speed" class="text-base font-black font-mono text-indigo-700 dark:text-indigo-300 mt-0.5 group-hover:scale-[1.02] origin-left transition-transform">{{ number_format($maxSpeed, 2) }} <span class="text-xs font-normal">kn</span></div>
                    </div>
                    <div class="text-[10px] text-indigo-600/80 dark:text-indigo-400/80 font-medium border-t border-indigo-500/20 pt-1.5">⚡ Peak Speed</div>
                </div>

                <!-- 10. Total Distance (Soft Lime) -->
                <div class="group bg-gradient-to-br from-lime-500/10 via-lime-500/5 to-transparent dark:from-lime-950/40 dark:via-lime-900/20 dark:to-slate-900 backdrop-blur-xl p-4 rounded-2xl border border-lime-500/30 dark:border-lime-500/40 shadow-lg shadow-lime-500/5 flex flex-col justify-between h-[100px] hover:border-lime-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div>
                        <div class="text-[10px] font-extrabold text-lime-700 dark:text-lime-400 uppercase tracking-widest flex items-center justify-between">
                            <span>Total Distance</span>
                            <span class="text-lime-700 dark:text-lime-400 font-mono text-[9px] bg-lime-500/10 px-1.5 py-0.5 rounded font-bold">NM</span>
                        </div>
                        <div class="text-base font-black font-mono text-lime-800 dark:text-lime-300 mt-0.5 group-hover:scale-[1.02] origin-left transition-transform">{{ number_format($totalDistance, 1) }} <span class="text-xs font-normal">NM</span></div>
                    </div>
                    <div class="text-[10px] text-lime-700/80 dark:text-lime-400/80 font-medium border-t border-lime-500/20 pt-1.5">📏 Tracked</div>
                </div>

                <!-- 11. Air Temp (Soft Orange) -->
                <div class="group bg-gradient-to-br from-orange-500/10 via-orange-500/5 to-transparent dark:from-orange-950/40 dark:via-orange-900/20 dark:to-slate-900 backdrop-blur-xl p-4 rounded-2xl border border-orange-500/30 dark:border-orange-500/40 shadow-lg shadow-orange-500/5 flex flex-col justify-between h-[100px] hover:border-orange-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div>
                        <div class="text-[10px] font-extrabold text-orange-600 dark:text-orange-400 uppercase tracking-widest flex items-center justify-between">
                            <span>Air Temp</span>
                            <span class="text-orange-600 dark:text-orange-400 font-mono text-[9px] bg-orange-500/10 px-1.5 py-0.5 rounded font-bold">°C</span>
                        </div>
                        <div class="text-base font-black font-mono text-orange-700 dark:text-orange-300 mt-0.5 group-hover:scale-[1.02] origin-left transition-transform">28.0 °C</div>
                    </div>
                    <div class="text-[10px] text-orange-600/80 dark:text-orange-400/80 font-medium border-t border-orange-500/20 pt-1.5">🌡️ Updated (3h)</div>
                </div>

                <!-- 12. Wind Speed (Soft Cyan) -->
                <div class="group bg-gradient-to-br from-cyan-500/10 via-cyan-500/5 to-transparent dark:from-cyan-950/40 dark:via-cyan-900/20 dark:to-slate-900 backdrop-blur-xl p-4 rounded-2xl border border-cyan-500/30 dark:border-cyan-400/40 shadow-lg shadow-cyan-500/5 flex flex-col justify-between h-[100px] hover:border-cyan-500/60 hover:-translate-y-0.5 transition-all duration-300">
                    <div>
                        <div class="text-[10px] font-extrabold text-cyan-600 dark:text-cyan-400 uppercase tracking-widest flex items-center justify-between">
                            <span>Wind Speed</span>
                            <span class="text-cyan-600 dark:text-cyan-400 font-mono text-[9px] bg-cyan-500/10 px-1.5 py-0.5 rounded font-bold">Knots</span>
                        </div>
                        <div id="card-wind-speed" class="text-base font-black font-mono text-cyan-700 dark:text-cyan-300 mt-0.5 group-hover:scale-[1.02] origin-left transition-transform">5.0 <span class="text-xs font-normal">kn</span></div>
                    </div>
                    <div class="text-[10px] text-cyan-600/80 dark:text-cyan-400/80 font-medium border-t border-cyan-500/20 pt-1.5">💨 Updated (3h)</div>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- Hidden form for Reset action -->
<form id="reset-form" method="POST" action="{{ route('shipping.reset-metric') }}" class="hidden">
    @csrf
    <input type="hidden" name="mmsi" value="{{ $selectedMmsi }}">
    <input type="hidden" id="reset-metric-input" name="metric" value="">
</form>

<!-- Leaflet CSS & JS CDN for Map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    function triggerReset(metric) {
        if (confirm('Yakin ingin reset ' + metric + '?')) {
            document.getElementById('reset-metric-input').value = metric;
            document.getElementById('reset-form').submit();
        }
    }

    let currentLon = {{ $latest->longitude ?? 118.0 }};

    // Live Clock per second with dynamic Timezone based on vessel longitude
    setInterval(() => {
        let tzOffset = 8;
        let tzLabel = 'WITA (UTC+8)';
        if (currentLon < 118) {
            tzOffset = 7;
            tzLabel = 'WIB (UTC+7)';
        } else if (currentLon >= 125) {
            tzOffset = 9;
            tzLabel = 'WIT (UTC+9)';
        }
        let tzEl = document.getElementById('card-tz-label');
        if (tzEl) tzEl.innerText = '🕒 ' + tzLabel;

        const now = new Date();
        const localTime = new Date(now.getTime() + (tzOffset * 60 + now.getTimezoneOffset()) * 60000);
        const day = String(localTime.getDate()).padStart(2, '0');
        const month = String(localTime.getMonth() + 1).padStart(2, '0');
        const year = localTime.getFullYear();
        const hours = String(localTime.getHours()).padStart(2, '0');
        const mins = String(localTime.getMinutes()).padStart(2, '0');
        const secs = String(localTime.getSeconds()).padStart(2, '0');
        let clockEl = document.getElementById('live-clock');
        if (clockEl) clockEl.innerText = `${day}/${month}/${year} ${hours}:${mins}:${secs}`;
    }, 1000);

    let vesselMap, vesselMarker, vesselPolyline;

    // Leaflet Map Initialization
    document.addEventListener("DOMContentLoaded", function() {
        let lat = {{ $latest->latitude ?? -2.5 }};
        let lon = {{ $latest->longitude ?? 118.0 }};
        vesselMap = L.map('vessel-map').setView([lat, lon], 9);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(vesselMap);

        vesselMarker = L.marker([lat, lon]).addTo(vesselMap)
            .bindPopup("<b>{{ $vesselInfo->ship_name ?? 'Vessel' }}</b><br>Speed: {{ $latest->speed ?? 0 }} kn")
            .openPopup();

        @if(count($telemetry) > 0)
            let routeCoords = [
                @foreach($telemetry as $t)
                    [{{ $t->latitude }}, {{ $t->longitude }}],
                @endforeach
            ];
            vesselPolyline = L.polyline(routeCoords, {color: '#f43f5e', weight: 3}).addTo(vesselMap);
        @endif
    });

    // Live AJAX Polling per second for seamless updating of map, polyline trail, speed, location, max_speed, etc.
    setInterval(() => {
        fetch('{{ route("shipping.api-latest") }}?mmsi={{ $selectedMmsi }}')
            .then(res => res.json())
            .then(data => {
                if (data.success && data.latest) {
                    let lat = parseFloat(data.latest.latitude);
                    let lon = parseFloat(data.latest.longitude);
                    let sogVal = parseFloat(data.latest.speed || 0);
                    let sog = sogVal.toFixed(2);
                    let cog = parseFloat(data.latest.course || 0).toFixed(1);
                    let hdg = parseFloat(data.latest.heading || 0).toFixed(1);

                    currentLon = lon;
                    let navStatus = sogVal < 3 ? 'STOP' : 'FULL AWAY';
                    let statusEl = document.getElementById('card-status');
                    let dotEl = document.getElementById('card-dot');
                    statusEl.innerText = navStatus;
                    if (sogVal < 3) {
                        statusEl.className = "text-sm font-black text-rose-600 dark:text-rose-400 mt-1 truncate";
                        if (dotEl) dotEl.className = "w-2 h-2 rounded-full bg-rose-500 animate-ping";
                    } else {
                        statusEl.className = "text-sm font-black text-emerald-700 dark:text-emerald-300 mt-1 truncate";
                        if (dotEl) dotEl.className = "w-2 h-2 rounded-full bg-emerald-500 animate-pulse";
                    }

                    document.getElementById('card-speed').innerHTML = `${sog} <span class="text-xs text-slate-400 font-normal">kn</span>`;
                    document.getElementById('card-course').innerText = cog + '°';
                    document.getElementById('card-heading').innerText = hdg + '°';
                    document.getElementById('card-position').innerText = `${lat.toFixed(4)}, ${lon.toFixed(4)}`;
                    document.getElementById('card-max-speed').innerText = parseFloat(data.max_speed || 0).toFixed(2) + ' kn';
                    document.getElementById('card-location').innerText = '📍 ' + (lat >= -4.0 && lat <= -2.0 && lon >= 115.5 && lon <= 118.0 ? 'Kalimantan Selatan' : 'Perairan Terbuka');

                    let sec = parseFloat(data.sec_ago).toFixed(2);
                    let badge = sec < 3600 ? `🟢 Signal Active (${sec}s)` : (sec < 86400 ? `🟡 Signal Delayed (${sec}s)` : `🔴 Signal Lost (${sec}s)`);
                    document.getElementById('card-signal-status').innerText = badge;

                    if (vesselMarker && vesselMap) {
                        let newLatLng = [lat, lon];
                        vesselMarker.setLatLng(newLatLng);
                        vesselMap.panTo(newLatLng, {animate: true});

                        if (vesselPolyline) {
                            let latlngs = vesselPolyline.getLatLngs();
                            latlngs.push(newLatLng);
                            vesselPolyline.setLatLngs(latlngs);
                        }
                    }
                }
            }).catch(err => console.error(err));
    }, 1000);
</script>
@endsection
