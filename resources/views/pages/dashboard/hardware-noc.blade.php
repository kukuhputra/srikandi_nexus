@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- PAGE HEADER & TABS -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-5 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">🖥️ Hardware NOC & Enterprise Infrastructure</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Real-time multi-site telemetry monitoring (Kapal, Office, Sterina).</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button onclick="switchTab('dashboard')" id="btn-tab-dashboard" class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-brand-500 text-white shadow-sm transition">🖥️ Dashboard</button>
            <button onclick="switchTab('topology')" id="btn-tab-topology" class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition">🗺️ SD-WAN Topologi</button>
            <button onclick="switchTab('sla')" id="btn-tab-sla" class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition">📊 SLA & Latensi</button>
            <button onclick="switchTab('audit')" id="btn-tab-audit" class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition">📜 Audit Trail</button>
            
            <div class="flex items-center space-x-1.5 bg-gray-100 dark:bg-gray-800 px-3 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700 text-xs">
                <span class="text-gray-500 dark:text-gray-400">Sync:</span>
                <select id="refreshRateSelector" onchange="changeRefreshRate()" class="bg-transparent text-gray-800 dark:text-white font-medium focus:outline-none cursor-pointer">
                    <option value="2000" class="dark:bg-gray-900">Fast (2s)</option>
                    <option value="5000" selected class="dark:bg-gray-900">Normal (5s)</option>
                    <option value="10000" class="dark:bg-gray-900">Relax (10s)</option>
                    <option value="0" class="dark:bg-gray-900">Pause</option>
                </select>
            </div>
        </div>
    </div>

    <!-- TAB 1: LIVE DASHBOARD -->
    <div id="content-dashboard" class="space-y-6">
        <!-- TUNNEL STATUS BAR -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-4 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 uppercase font-medium">Health Score (24h)</div>
                    <div id="kpi-health" class="text-xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1">100.0%</div>
                </div>
                <div class="h-10 w-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 flex items-center justify-center text-emerald-600 dark:text-emerald-400 font-bold">💚</div>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-4 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 uppercase font-medium">Total Perangkat</div>
                    <div id="kpi-total" class="text-xl font-extrabold text-gray-800 dark:text-white mt-1">0</div>
                </div>
                <div class="h-10 w-10 rounded-xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-300 font-bold">📊</div>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-4 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 uppercase font-medium">Online Active</div>
                    <div id="kpi-online" class="text-xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1">0</div>
                </div>
                <div class="h-10 w-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 flex items-center justify-center text-emerald-600 dark:text-emerald-400 font-bold">🟢</div>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-4 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 uppercase font-medium">Offline / Down</div>
                    <div id="kpi-offline" class="text-xl font-extrabold text-rose-600 dark:text-rose-400 mt-1">0</div>
                </div>
                <div class="h-10 w-10 rounded-xl bg-rose-50 dark:bg-rose-950/50 flex items-center justify-center text-rose-600 dark:text-rose-400 font-bold">🔴</div>
            </div>
        </div>

        <!-- 3 SITE COLUMNS -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- KAPAL -->
            <div class="space-y-4">
                <div class="rounded-2xl border border-cyan-200 bg-cyan-50/50 dark:border-cyan-900/50 dark:bg-cyan-950/20 p-5 shadow-sm space-y-3">
                    <div class="flex justify-between items-center">
                        <h2 class="text-sm font-bold text-cyan-800 dark:text-cyan-300 uppercase tracking-wide cursor-pointer" onclick="window.open('http://192.168.19.1', '_blank')">⚓ KAPAL (GATEWAY)</h2>
                        <div class="flex items-center space-x-2">
                            <span id="r-note-Kapal" class="text-xs italic text-gray-500 dark:text-gray-400"></span>
                            <span id="r-dot-Kapal" class="h-3 w-3 rounded-full bg-rose-500 inline-block"></span>
                        </div>
                    </div>
                    <div class="flex justify-between text-xs text-gray-600 dark:text-gray-300 border-t border-cyan-200/50 dark:border-cyan-900/40 pt-2 font-mono">
                        <span>Ruijie EG105G-V3 &bull; 192.168.19.1</span>
                        <span>Uptime: <b id="r-uptime-Kapal" class="text-amber-600 dark:text-amber-400">-</b></span>
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 font-mono">SD-WAN Tunnel: <span id="head-tunnel-Kapal" class="font-bold">-</span></div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-4 shadow-sm space-y-3">
                    <h3 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">🖥️ Core Hardware & Servers</h3>
                    <div class="grid grid-cols-1 gap-2.5" id="hw-Kapal"></div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-4 shadow-sm space-y-3">
                    <h3 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">📶 Access Points</h3>
                    <div class="grid grid-cols-1 gap-2.5" id="ap-Kapal"></div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-4 shadow-sm space-y-3">
                    <h3 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">📹 CCTV Cameras</h3>
                    <div class="grid grid-cols-1 gap-2.5" id="cctv-Kapal"></div>
                </div>
            </div>

            <!-- OFFICE -->
            <div class="space-y-4">
                <div class="rounded-2xl border border-blue-200 bg-blue-50/50 dark:border-blue-900/50 dark:bg-blue-950/20 p-5 shadow-sm space-y-3">
                    <div class="flex justify-between items-center">
                        <h2 class="text-sm font-bold text-blue-800 dark:text-blue-300 uppercase tracking-wide cursor-pointer" onclick="window.open('http://192.168.88.1', '_blank')">🏢 OFFICE (GATEWAY)</h2>
                        <div class="flex items-center space-x-2">
                            <span id="r-note-Office" class="text-xs italic text-gray-500 dark:text-gray-400"></span>
                            <span id="r-dot-Office" class="h-3 w-3 rounded-full bg-rose-500 inline-block"></span>
                        </div>
                    </div>
                    <div class="flex justify-between text-xs text-gray-600 dark:text-gray-300 border-t border-blue-200/50 dark:border-blue-900/40 pt-2 font-mono">
                        <span>Ruijie EG209GS &bull; 192.168.88.1</span>
                        <span>Uptime: <b id="r-uptime-Office" class="text-amber-600 dark:text-amber-400">-</b></span>
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 font-mono">SD-WAN Tunnel: <span id="head-tunnel-Office" class="font-bold">-</span></div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-4 shadow-sm space-y-3">
                    <h3 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">🖥️ Core Hardware & Servers</h3>
                    <div class="grid grid-cols-1 gap-2.5" id="hw-Office"></div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-4 shadow-sm space-y-3">
                    <h3 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">📶 Access Points</h3>
                    <div class="grid grid-cols-1 gap-2.5" id="ap-Office"></div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-4 shadow-sm space-y-3">
                    <h3 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">📹 CCTV Cameras</h3>
                    <div class="grid grid-cols-1 gap-2.5" id="cctv-Office"></div>
                </div>
            </div>

            <!-- STERINA -->
            <div class="space-y-4">
                <div class="rounded-2xl border border-amber-200 bg-amber-50/50 dark:border-amber-900/50 dark:bg-amber-950/20 p-5 shadow-sm space-y-3">
                    <div class="flex justify-between items-center">
                        <h2 class="text-sm font-bold text-amber-800 dark:text-amber-300 uppercase tracking-wide cursor-pointer" onclick="window.open('http://192.168.15.1', '_blank')">🏭 STERINA (GATEWAY)</h2>
                        <div class="flex items-center space-x-2">
                            <span id="r-note-Sterina" class="text-xs italic text-gray-500 dark:text-gray-400"></span>
                            <span id="r-dot-Sterina" class="h-3 w-3 rounded-full bg-rose-500 inline-block"></span>
                        </div>
                    </div>
                    <div class="flex justify-between text-xs text-gray-600 dark:text-gray-300 border-t border-amber-200/50 dark:border-amber-900/40 pt-2 font-mono">
                        <span>Ruijie EG210G &bull; 192.168.15.1</span>
                        <span>Uptime: <b id="r-uptime-Sterina" class="text-amber-600 dark:text-amber-400">-</b></span>
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 font-mono">SD-WAN Tunnel: <span id="head-tunnel-Sterina" class="font-bold">-</span></div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-4 shadow-sm space-y-3">
                    <h3 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">🖥️ Core Hardware & Servers</h3>
                    <div class="grid grid-cols-1 gap-2.5" id="hw-Sterina"></div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-4 shadow-sm space-y-3">
                    <h3 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">📶 Access Points</h3>
                    <div class="grid grid-cols-1 gap-2.5" id="ap-Sterina"></div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-4 shadow-sm space-y-3">
                    <h3 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">📹 CCTV Cameras</h3>
                    <div class="grid grid-cols-1 gap-2.5" id="cctv-Sterina"></div>
                </div>
            </div>
        </div>

        <!-- LIVE INCIDENT TIMELINE -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-5 shadow-sm space-y-3">
            <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-800 pb-3">
                <h3 class="text-xs font-bold text-gray-800 dark:text-white uppercase tracking-wider">📋 Live Incident Timeline & Log Riwayat Gangguan</h3>
                <span class="text-xs text-emerald-600 dark:text-emerald-400 font-mono flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span> Auto-sync Active</span>
            </div>
            <div id="incident-log-container" class="space-y-2 h-40 overflow-y-auto text-xs font-mono">
                <div class="text-gray-400 italic">Memuat log insiden...</div>
            </div>
        </div>
    </div>

    <!-- TAB 2: TOPOLOGI SD-WAN -->
    <div id="content-topology" class="space-y-6 hidden">
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-6 shadow-sm space-y-6">
            <div class="border-b border-gray-100 dark:border-gray-800 pb-4">
                <h2 class="text-base font-bold text-gray-800 dark:text-white uppercase">🗺️ Peta Topologi Interaktif SD-WAN Antar Site</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Status koneksi gateway dan terowongan VPN lintas lokasi secara real-time.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="rounded-2xl border border-cyan-200 bg-cyan-50/40 dark:border-cyan-900/40 dark:bg-cyan-950/10 p-5 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-cyan-700 dark:text-cyan-300 uppercase">⚓ Site Kapal</span>
                        <span id="topo-dot-Kapal" class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>
                    </div>
                    <div class="text-xs font-mono space-y-1 text-gray-600 dark:text-gray-300">
                        <div>Gateway: <b>192.168.19.1</b></div>
                        <div>Uptime: <b id="topo-uptime-Kapal" class="text-amber-600 dark:text-amber-400">-</b></div>
                        <div>VPN Tunnel: <span id="topo-tunnel-Kapal" class="font-bold">-</span></div>
                    </div>
                </div>

                <div class="rounded-2xl border border-blue-200 bg-blue-50/40 dark:border-blue-900/40 dark:bg-blue-950/10 p-5 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-blue-700 dark:text-blue-300 uppercase">🏢 Site Office (Hub)</span>
                        <span id="topo-dot-Office" class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>
                    </div>
                    <div class="text-xs font-mono space-y-1 text-gray-600 dark:text-gray-300">
                        <div>Gateway: <b>192.168.88.1</b></div>
                        <div>Uptime: <b id="topo-uptime-Office" class="text-amber-600 dark:text-amber-400">-</b></div>
                        <div>VPN Hub Central: <span class="text-emerald-600 dark:text-emerald-400 font-bold">ONLINE</span></div>
                    </div>
                </div>

                <div class="rounded-2xl border border-amber-200 bg-amber-50/40 dark:border-amber-900/40 dark:bg-amber-950/10 p-5 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-amber-700 dark:text-amber-300 uppercase">🏭 Site Sterina</span>
                        <span id="topo-dot-Sterina" class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>
                    </div>
                    <div class="text-xs font-mono space-y-1 text-gray-600 dark:text-gray-300">
                        <div>Gateway: <b>192.168.15.1</b></div>
                        <div>Uptime: <b id="topo-uptime-Sterina" class="text-amber-600 dark:text-amber-400">-</b></div>
                        <div>VPN Tunnel: <span id="topo-tunnel-Sterina" class="font-bold">-</span></div>
                    </div>
                </div>
            </div>

            <div class="rounded-xl bg-gray-50 dark:bg-gray-800/50 p-4 border border-gray-200 dark:border-gray-800 space-y-2 font-mono text-xs">
                <div class="font-bold text-gray-700 dark:text-gray-300 uppercase">🌐 Cross-Site Latency Heatmap Matrix</div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 pt-2">
                    <div class="bg-white dark:bg-gray-900 p-3 rounded-lg border border-gray-200 dark:border-gray-800">Kapal &rarr; Office: <span id="m-k-o" class="text-emerald-600 dark:text-emerald-400 font-bold">-</span></div>
                    <div class="bg-white dark:bg-gray-900 p-3 rounded-lg border border-gray-200 dark:border-gray-800">Office &rarr; Sterina: <span id="m-o-r" class="text-emerald-600 dark:text-emerald-400 font-bold">-</span></div>
                    <div class="bg-white dark:bg-gray-900 p-3 rounded-lg border border-gray-200 dark:border-gray-800">Kapal &rarr; Sterina: <span id="m-k-r" class="text-emerald-600 dark:text-emerald-400 font-bold">-</span></div>
                    <div class="bg-white dark:bg-gray-900 p-3 rounded-lg border border-gray-200 dark:border-gray-800">Starlink Link: <span id="m-sat" class="text-cyan-600 dark:text-cyan-400 font-bold">-</span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 3: SLA & LATENCY -->
    <div id="content-sla" class="space-y-6 hidden">
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-6 shadow-sm space-y-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-gray-100 dark:border-gray-800 pb-4 gap-3">
                <div>
                    <h2 class="text-base font-bold text-gray-800 dark:text-white uppercase">📊 Analisis SLA, Latensi & Throughput Jaringan</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Rekapitulasi gangguan outage, tren latensi, serta kapasitas bandwidth perangkat.</p>
                </div>
                
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <a href="/api/export-sla-csv" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition flex items-center space-x-1 shadow-sm">
                        <span>📥 Export CSV</span>
                    </a>

                    <div class="flex items-center space-x-1 bg-gray-100 dark:bg-gray-800 px-3 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Site:</span>
                        <select id="filterSite" onchange="onSiteFilterChange()" class="bg-transparent text-gray-800 dark:text-white font-medium focus:outline-none cursor-pointer">
                            <option value="ALL" class="dark:bg-gray-900">Semua Site</option>
                            <option value="Kapal" class="dark:bg-gray-900">⚓ Kapal</option>
                            <option value="Office" class="dark:bg-gray-900">🏢 Office</option>
                            <option value="Sterina" class="dark:bg-gray-900">🏭 Sterina</option>
                        </select>
                    </div>
                    <div class="flex items-center space-x-1 bg-gray-100 dark:bg-gray-800 px-3 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Device:</span>
                        <select id="filterDevice" onchange="onDeviceSelectChange()" class="bg-transparent text-gray-800 dark:text-white font-medium focus:outline-none cursor-pointer">
                            <option value="ALL" class="dark:bg-gray-900">Semua Perangkat</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="rounded-xl bg-gray-50 dark:bg-gray-800/40 p-4 border border-gray-200 dark:border-gray-800 space-y-2">
                    <div class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Frekuensi Outage</div>
                    <div class="relative h-60 w-full"><canvas id="slaBarChart"></canvas></div>
                </div>
                <div class="rounded-xl bg-gray-50 dark:bg-gray-800/40 p-4 border border-gray-200 dark:border-gray-800 space-y-2">
                    <div class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase truncate" id="latencyChartTitle">Tren Latensi</div>
                    <div class="relative h-60 w-full"><canvas id="slaLatencyChart"></canvas></div>
                </div>
                <div class="rounded-xl bg-gray-50 dark:bg-gray-800/40 p-4 border border-gray-200 dark:border-gray-800 space-y-2">
                    <div class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase truncate" id="throughputChartTitle">Throughput (Mbps)</div>
                    <div class="relative h-60 w-full"><canvas id="slaThroughputChart"></canvas></div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden">
                <div class="bg-gray-50 dark:bg-gray-800 px-4 py-3 border-b border-gray-200 dark:border-gray-800 flex justify-between items-center text-xs">
                    <span class="font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">📋 Rekapitulasi Log Outage & SLA Otomatis (%)</span>
                </div>
                <div class="max-h-[240px] overflow-y-auto">
                    <table class="w-full text-left text-xs font-mono">
                        <thead class="bg-gray-100 dark:bg-gray-800/80 text-gray-500 dark:text-gray-400 uppercase sticky top-0">
                            <tr>
                                <th class="p-3">Nama Perangkat</th>
                                <th class="p-3">Site Group</th>
                                <th class="p-3">Total Outage</th>
                                <th class="p-3">SLA Score</th>
                                <th class="p-3">Gangguan Terakhir</th>
                            </tr>
                        </thead>
                        <tbody id="slaTableBody" class="divide-y divide-gray-200 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                            <tr><td colspan="5" class="p-4 text-center italic text-gray-400">Memuat rekap SLA...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 4: AUDIT TRAIL -->
    <div id="content-audit" class="space-y-6 hidden">
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-6 shadow-sm space-y-4">
            <div class="border-b border-gray-100 dark:border-gray-800 pb-4 flex justify-between items-center">
                <div>
                    <h2 class="text-base font-bold text-gray-800 dark:text-white uppercase">📜 Audit Trail & Log Aktivitas Administratif</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Catatan keamanan dan histori tindakan administrator.</p>
                </div>
                <button onclick="loadAuditLogs()" class="px-3.5 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-xs font-semibold rounded-lg text-gray-700 dark:text-gray-300 transition">🔄 Refresh</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs font-mono">
                    <thead class="bg-gray-50 dark:bg-gray-800 text-gray-500 dark:text-gray-400 uppercase">
                        <tr>
                            <th class="p-3">Timestamp</th>
                            <th class="p-3">User</th>
                            <th class="p-3">Aksi</th>
                            <th class="p-3">Detail Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="auditTableBody" class="divide-y divide-gray-200 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                        <tr><td colspan="4" class="p-4 text-center italic text-gray-400">Memuat audit log...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODALS -->
<div id="chartModal" class="fixed inset-0 bg-black/60 backdrop-blur-xs hidden items-center justify-center z-50 p-4">
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl max-w-2xl w-full p-6 space-y-4 shadow-2xl">
        <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-800 pb-3">
            <h3 id="modalTitle" class="text-sm font-bold text-gray-800 dark:text-white uppercase">Riwayat Metrik</h3>
            <button onclick="closeModal('chartModal')" class="text-gray-400 hover:text-gray-600 dark:hover:text-white text-xs font-bold px-2.5 py-1 bg-gray-100 dark:bg-gray-800 rounded-lg">✕</button>
        </div>
        <div class="relative h-64 w-full"><canvas id="deviceChart"></canvas></div>
    </div>
</div>

<div id="diagModal" class="fixed inset-0 bg-black/60 backdrop-blur-xs hidden items-center justify-center z-50 p-4">
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl max-w-2xl w-full p-6 space-y-4 shadow-2xl">
        <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-800 pb-3">
            <h3 id="diagTitle" class="text-sm font-bold text-gray-800 dark:text-white uppercase">Diagnostik Jaringan</h3>
            <button onclick="closeModal('diagModal')" class="text-gray-400 hover:text-gray-600 dark:hover:text-white text-xs font-bold px-2.5 py-1 bg-gray-100 dark:bg-gray-800 rounded-lg">✕</button>
        </div>
        <pre id="diagOutput" class="bg-gray-900 text-emerald-400 p-4 rounded-xl text-xs font-mono h-48 overflow-y-auto border border-gray-800">Menjalankan tes...</pre>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let myChart = null, slaBarChartInstance = null, slaLatencyChartInstance = null, slaThroughputChartInstance = null;
    let globalSlaData = [], allRegisteredDevices = [], refreshInterval = 5000, timerId = null;

    function switchTab(tabName) {
        ['dashboard', 'topology', 'sla', 'audit'].forEach(t => {
            let content = document.getElementById(`content-${t}`);
            let btn = document.getElementById(`btn-tab-${t}`);
            if (content) content.classList.add('hidden');
            if (btn) {
                btn.className = "px-3.5 py-2 text-xs font-semibold rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition";
            }
        });
        let activeContent = document.getElementById(`content-${tabName}`);
        let activeBtn = document.getElementById(`btn-tab-${tabName}`);
        if (activeContent) activeContent.classList.remove('hidden');
        if (activeBtn) {
            activeBtn.className = "px-3.5 py-2 text-xs font-semibold rounded-lg bg-brand-500 text-white shadow-sm transition";
        }
        if (tabName === 'sla') loadSlaReport();
        if (tabName === 'audit') loadAuditLogs();
    }

    function changeRefreshRate() {
        let val = parseInt(document.getElementById('refreshRateSelector').value);
        refreshInterval = val;
        if (timerId) clearInterval(timerId);
        if (val !== 0) {
            timerId = setInterval(fetchInfrastructure, refreshInterval);
        }
    }

    async function fetchInfrastructure() {
        try {
            let res = await fetch('/api/infrastructure');
            if (res.status === 401 || res.redirected) { window.location.href = '/login'; return; }
            let data = await res.json();
            allRegisteredDevices = data.devices;
            if (data.summary) document.getElementById('kpi-health').innerText = data.summary.health_score;

            let totalDevices = data.devices.length;
            let onlineDevices = data.devices.filter(d => d.is_online).length;
            let offlineDevices = totalDevices - onlineDevices;
            let routerList = Object.values(data.routers);
            let onlineRouters = routerList.filter(r => r.is_online).length;

            document.getElementById('kpi-total').innerText = totalDevices + routerList.length;
            document.getElementById('kpi-online').innerText = onlineDevices + onlineRouters;
            document.getElementById('kpi-offline').innerText = offlineDevices + (routerList.length - onlineRouters);

            for (let [site, r] of Object.entries(data.routers)) {
                let dot = document.getElementById(`r-dot-${site}`);
                if (dot) dot.className = `h-3 w-3 rounded-full ${r.is_online ? 'bg-emerald-500' : 'bg-rose-500'} inline-block`;
                let note = document.getElementById(`r-note-${site}`);
                if (note) {
                    note.innerText = r.snmp_note;
                    note.className = `text-xs italic ${r.snmp_ok ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'}`;
                }
                let uptime = document.getElementById(`r-uptime-${site}`);
                if (uptime) uptime.innerText = r.uptime;
                let tunnel = document.getElementById(`head-tunnel-${site}`);
                if (tunnel) {
                    tunnel.innerText = r.tunnel_active ? "CONNECTED" : "DISCONNECTED";
                    tunnel.className = `font-bold ${r.tunnel_active ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'}`;
                }

                let topoDot = document.getElementById(`topo-dot-${site}`);
                if (topoDot) topoDot.className = `w-3 h-3 rounded-full ${r.is_online ? 'bg-emerald-500' : 'bg-rose-500'} inline-block`;
                let topoUptime = document.getElementById(`topo-uptime-${site}`);
                if (topoUptime) topoUptime.innerText = r.uptime;
                let topoTunnel = document.getElementById(`topo-tunnel-${site}`);
                if (topoTunnel) {
                    topoTunnel.innerText = r.tunnel_active ? "CONNECTED" : "DISCONNECTED";
                    topoTunnel.className = `font-bold ${r.tunnel_active ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'}`;
                }
            }

            fetch('/api/latency-matrix').then(r => r.json()).then(m => {
                document.getElementById('m-k-o').innerText = m.Kapal_to_Office;
                document.getElementById('m-o-r').innerText = m.Office_to_Sterina;
                document.getElementById('m-k-r').innerText = m.Kapal_to_Sterina;
                document.getElementById('m-sat').innerText = m.Satellite_Starlink;
            }).catch(e => {});

            function renderGroup(site, typeFilter, containerId, isHardware = false) {
                let container = document.getElementById(containerId);
                if (!container) return;
                let filtered = isHardware ? data.devices.filter(d => d.site_group === site && d.type !== 'AP' && d.type !== 'CCTV') : data.devices.filter(d => d.site_group === site && d.type === typeFilter);
                if (filtered.length === 0) { container.innerHTML = '<span class="text-xs text-gray-400 italic">None registered</span>'; return; }

                let top5 = filtered.slice(0, 5);
                let rest = filtered.slice(5);

                let html = top5.map(d => `
                    <div class="rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/40 p-2.5 flex justify-between items-center text-xs mb-1.5">
                        <div class="truncate pr-2 cursor-pointer flex-grow" onclick="window.open('${d.web_url}', '_blank')">
                            <div class="font-semibold text-gray-800 dark:text-gray-200 truncate hover:text-brand-500 underline decoration-dotted">${d.name}</div>
                            <div class="flex items-center space-x-1.5 flex-wrap font-mono mt-0.5">
                                <span class="text-[10px] text-gray-500 dark:text-gray-400">${d.ip}</span>
                                ${d.storage ? `<span class="text-[9px] text-cyan-600 dark:text-cyan-400 bg-cyan-50 dark:bg-cyan-950/60 px-1 rounded font-mono">${d.storage}</span>` : ''}
                            </div>
                        </div>
                        <div class="text-right shrink-0 flex items-center space-x-1">
                            <button onclick="runDiag('${d.ip}', '${d.name}')" class="text-[10px] bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 px-1.5 py-0.5 rounded border border-gray-200 dark:border-gray-700 cursor-pointer" title="Ping Test">🔍</button>
                            <button onclick="openDeviceHistory('${d.name}')" class="text-[10px] bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 px-1.5 py-0.5 rounded border border-gray-200 dark:border-gray-700 cursor-pointer" title="Riwayat">📈</button>
                            <div class="pl-1 text-right font-mono">
                                <div class="flex items-center justify-end space-x-1">
                                    <span class="text-[9px] text-gray-500">${d.packet_loss}</span>
                                    <span class="h-2 w-2 rounded-full ${d.is_online ? 'bg-emerald-500' : 'bg-rose-500'} inline-block"></span>
                                </div>
                                <div class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5">${d.latency}</div>
                            </div>
                        </div>
                    </div>
                `).join('');

                if (rest.length > 0) {
                    html += `
                        <div class="mt-2">
                            <select onchange="if(this.value) { openDeviceHistory(this.value); this.value=''; }" class="w-full text-xs bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700 rounded-lg p-1.5 focus:outline-none cursor-pointer">
                                <option value="">📁 Perangkat Lainnya (${rest.length})...</option>
                                ${rest.map(d => `<option value="${d.name}">${d.name} (${d.ip}) [${d.is_online ? 'ONLINE' : 'OFFLINE'}]</option>`).join('')}
                            </select>
                        </div>
                    `;
                }

                container.innerHTML = html;
            }

            ['Kapal', 'Office', 'Sterina'].forEach(site => {
                renderGroup(site, '', `hw-${site}`, true);
                renderGroup(site, 'AP', `ap-${site}`, false);
                renderGroup(site, 'CCTV', `cctv-${site}`, false);
            });

            let logContainer = document.getElementById('incident-log-container');
            if (data.incidents && data.incidents.length > 0) {
                logContainer.innerHTML = data.incidents.map(log => `
                    <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-800/50 p-2 rounded-lg border border-gray-100 dark:border-gray-800">
                        <div class="flex items-center space-x-2 truncate">
                            <span class="text-gray-400">[${log.time}]</span>
                            <span class="font-bold text-gray-700 dark:text-gray-300">[${log.site}] ${log.name}</span>
                            <span class="text-gray-500 dark:text-gray-400">${log.detail}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold ${log.status.includes('ONLINE') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800' : 'bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800'}">${log.status}</span>
                    </div>
                `).join('');
            }
        } catch (e) { console.error(e); }
    }

    async function loadSlaReport() {
        let res = await fetch('/api/sla-report');
        let json = await res.json();
        globalSlaData = json.sla_report;
        updateDeviceDropdown();
        filterSlaData();
    }

    function updateDeviceDropdown() {
        let selectedSite = document.getElementById('filterSite').value;
        let deviceSelect = document.getElementById('filterDevice');
        let availableDevices = selectedSite === 'ALL' ? allRegisteredDevices : allRegisteredDevices.filter(d => d.site_group === selectedSite);
        deviceSelect.innerHTML = '<option value="ALL">Semua Perangkat</option>' + availableDevices.map(d => `<option value="${d.name}">${d.name}</option>`).join('');
    }

    function onSiteFilterChange() { updateDeviceDropdown(); filterSlaData(); }

    async function filterSlaData() {
        let selectedSite = document.getElementById('filterSite').value;
        let selectedDevice = document.getElementById('filterDevice').value;
        let tbody = document.getElementById('slaTableBody');
        let filtered = globalSlaData.filter(item => (selectedSite === 'ALL' || item.site === selectedSite) && (selectedDevice === 'ALL' || item.name === selectedDevice));

        if (filtered.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="p-4 text-center italic text-gray-400">Tidak ada catatan outage.</td></tr>';
        } else {
            tbody.innerHTML = filtered.map(r => `
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                    <td class="p-3 font-bold text-gray-800 dark:text-white">${r.name}</td>
                    <td class="p-3 text-brand-600 dark:text-brand-400">${r.site}</td>
                    <td class="p-3 text-rose-600 dark:text-rose-400 font-bold">${r.outages} kali</td>
                    <td class="p-3 text-emerald-600 dark:text-emerald-400 font-bold">${r.sla}</td>
                    <td class="p-3 text-gray-500">${r.last_outage}</td>
                </tr>
            `).join('');
        }

        let ctxBar = document.getElementById('slaBarChart').getContext('2d');
        if (slaBarChartInstance) slaBarChartInstance.destroy();
        slaBarChartInstance = new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: filtered.length > 0 ? filtered.map(i => i.name) : ['Stabil'],
                datasets: [{ data: filtered.length > 0 ? filtered.map(i => i.outages) : [0], backgroundColor: 'rgba(244, 63, 94, 0.7)', borderWidth: 1 }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });

        let targetDev = selectedDevice !== 'ALL' ? selectedDevice : (filtered.length > 0 ? filtered[0].name : (allRegisteredDevices[0]?.name || 'System'));
        loadDeviceMetricsCharts(targetDev);
    }

    function onDeviceSelectChange() { filterSlaData(); }

    async function loadDeviceMetricsCharts(deviceName) {
        document.getElementById('latencyChartTitle').innerText = `Tren Latensi: ${deviceName}`;
        document.getElementById('throughputChartTitle').innerText = `Throughput: ${deviceName}`;
        try {
            let res = await fetch(`/api/device-history?name=${encodeURIComponent(deviceName)}`);
            let json = await res.json();
            
            let ctxLine = document.getElementById('slaLatencyChart').getContext('2d');
            if (slaLatencyChartInstance) slaLatencyChartInstance.destroy();
            slaLatencyChartInstance = new Chart(ctxLine, {
                type: 'line',
                data: {
                    labels: json.history.map(i => i.time),
                    datasets: [{ data: json.history.map(i => i.latency), borderColor: '#3b82f6', backgroundColor: 'rgba(59, 130, 246, 0.1)', borderWidth: 2, fill: true }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });

            let ctxSpeed = document.getElementById('slaThroughputChart').getContext('2d');
            if (slaThroughputChartInstance) slaThroughputChartInstance.destroy();
            slaThroughputChartInstance = new Chart(ctxSpeed, {
                type: 'line',
                data: {
                    labels: json.history.map(i => i.time),
                    datasets: [{ data: json.history.map(i => i.speed_mbps), borderColor: '#10b981', backgroundColor: 'rgba(16, 185, 129, 0.1)', borderWidth: 2, fill: true }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });
        } catch(e) { console.error(e); }
    }

    async function loadAuditLogs() {
        let res = await fetch('/api/audit-logs');
        let json = await res.json();
        let tbody = document.getElementById('auditTableBody');
        if (!json.audit_logs || json.audit_logs.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="p-4 text-center italic text-gray-400">Tidak ada log audit.</td></tr>';
            return;
        }
        tbody.innerHTML = json.audit_logs.map(l => `
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                <td class="p-3 text-gray-500">${l.timestamp}</td>
                <td class="p-3 text-brand-600 dark:text-brand-400 font-bold">${l.username}</td>
                <td class="p-3 text-amber-600 dark:text-amber-400 font-bold">${l.action}</td>
                <td class="p-3 text-gray-700 dark:text-gray-300">${l.details}</td>
            </tr>
        `).join('');
    }

    async function openDeviceHistory(deviceName) {
        document.getElementById('modalTitle').innerText = `Riwayat Latensi: ${deviceName}`;
        document.getElementById('chartModal').classList.remove('hidden');
        document.getElementById('chartModal').classList.add('flex');
        let res = await fetch(`/api/device-history?name=${encodeURIComponent(deviceName)}`);
        let json = await res.json();
        let ctx = document.getElementById('deviceChart').getContext('2d');
        if (myChart) myChart.destroy();
        myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: json.history.map(i => i.time),
                datasets: [{ label: 'Latensi (ms)', data: json.history.map(i => i.latency), borderColor: '#3b82f6', borderWidth: 2, fill: true }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }

    async function runDiag(ip, name) {
        document.getElementById('diagTitle').innerText = `Diagnostik Ping: ${name} (${ip})`;
        document.getElementById('diagOutput').innerText = "Menjalankan perintah ping...";
        document.getElementById('diagModal').classList.remove('hidden');
        document.getElementById('diagModal').classList.add('flex');
        let res = await fetch(`/api/diagnose?ip=${ip}&action=ping`);
        let json = await res.json();
        document.getElementById('diagOutput').innerText = `--- PING TEST ---\n${json.output}`;
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('flex');
        document.getElementById(modalId).classList.add('hidden');
    }

    timerId = setInterval(fetchInfrastructure, refreshInterval);
    fetchInfrastructure();
</script>
@endsection
