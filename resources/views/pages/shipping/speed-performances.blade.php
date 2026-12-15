@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Speed & Performance Analytics</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Analisis metrik kecepatan operasional dan telemetri historis kapal</p>
            </div>
        </div>
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <button onclick="resetAllZooms()" class="text-xs bg-gray-800 hover:bg-gray-700 text-gray-200 px-3 py-2 rounded-lg border border-gray-700 transition font-medium flex items-center gap-1.5 shadow-sm">
                <span>🔄 Reset Zoom</span>
            </button>
            <form method="GET" action="{{ route('shipping.speed-performances') }}" class="flex items-center gap-2">
                <select name="mmsi" onchange="this.form.submit()" class="text-xs font-mono bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 text-gray-900 dark:text-white rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                    @foreach($vessels as $v)
                        <option value="{{ $v->mmsi }}" {{ $selectedMmsi == $v->mmsi ? 'selected' : '' }}>
                            {{ $v->ship_name }} (MMSI: {{ $v->mmsi }})
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-gray-200 dark:border-slate-800 shadow-xl flex items-center justify-between">
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-slate-400 mb-1">Average Speed</div>
                <div class="text-xl font-bold font-mono text-emerald-600 dark:text-emerald-400">{{ number_format($avgSpeed, 2) }} <span class="text-xs font-normal">kn</span></div>
            </div>
            <div class="p-3 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-lg">⛵</div>
        </div>
        <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-gray-200 dark:border-slate-800 shadow-xl flex items-center justify-between">
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-slate-400 mb-1">Peak Speed (Max)</div>
                <div class="text-xl font-bold font-mono text-indigo-600 dark:text-indigo-400">{{ number_format($maxSpeed, 2) }} <span class="text-xs font-normal">kn</span></div>
            </div>
            <div class="p-3 rounded-xl bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 text-lg">🚀</div>
        </div>
        <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-gray-200 dark:border-slate-800 shadow-xl flex items-center justify-between">
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-slate-400 mb-1">Min Speed</div>
                <div class="text-xl font-bold font-mono text-cyan-600 dark:text-cyan-400">{{ number_format($minSpeed, 2) }} <span class="text-xs font-normal">kn</span></div>
            </div>
            <div class="p-3 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 text-lg">⚓</div>
        </div>
        <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-gray-200 dark:border-slate-800 shadow-xl flex items-center justify-between">
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-slate-400 mb-1">Telemetry Logs</div>
                <div class="text-xl font-bold font-mono text-amber-600 dark:text-amber-400">{{ number_format($telemetryCount) }} <span class="text-xs font-normal">Logs</span></div>
            </div>
            <div class="p-3 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 text-lg">📊</div>
        </div>
    </div>

    <!-- Charts Section with Zoom & Pan Enabled -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Chart 1: Kecepatan Kapal (Speed / SOG) -->
        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-200 dark:border-slate-800 shadow-xl flex flex-col justify-between">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-slate-300 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span> Kecepatan Kapal (Speed / SOG)
                </h2>
                <span class="text-[10px] font-mono text-gray-500 dark:text-slate-400 bg-gray-100 dark:bg-slate-800 px-2.5 py-1 rounded-lg">Realtime Telemetry</span>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="speedChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Haluan Kapal (Course / COG) -->
        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-200 dark:border-slate-800 shadow-xl flex flex-col justify-between">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-slate-300 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-purple-500"></span> Haluan Kapal (Course / COG)
                </h2>
                <span class="text-[10px] font-mono text-gray-500 dark:text-slate-400 bg-gray-100 dark:bg-slate-800 px-2.5 py-1 rounded-lg">Realtime Telemetry</span>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="courseChart"></canvas>
            </div>
        </div>

        <!-- Chart 3: Distribusi Kecepatan (Speed Histogram) -->
        <div class="lg:col-span-2 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-200 dark:border-slate-800 shadow-xl flex flex-col justify-between">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-slate-300 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Distribusi Kecepatan Telemetry (Speed Histogram)
                </h2>
                <span class="text-[10px] font-mono text-gray-500 dark:text-slate-400 bg-gray-100 dark:bg-slate-800 px-2.5 py-1 rounded-lg">Realtime Telemetry</span>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="speedHistogramChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js & Zoom Plugin CDNs -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-plugin-zoom/2.0.1/chartjs-plugin-zoom.min.js"></script>
<script>
    let speedChartInstance, courseChartInstance, histChartInstance;

    document.addEventListener('DOMContentLoaded', function() {
        const chartData = @json($chartTelemetry);
        
        const labels = chartData.map(item => {
            const dt = new Date(item.timestamp);
            return isNaN(dt) ? item.timestamp : dt.toLocaleString('id-ID', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
        });
        const speeds = chartData.map(item => parseFloat(item.speed));
        const courses = chartData.map(item => parseFloat(item.course));

        Chart.defaults.color = '#94a3b8';
        Chart.defaults.borderColor = 'rgba(148, 163, 184, 0.1)';

        const zoomPanOptions = {
            zoom: {
                wheel: { enabled: true },
                pinch: { enabled: true },
                mode: 'x',
            },
            pan: {
                enabled: true,
                mode: 'x',
            }
        };

        // Initial view: show last 200 points (~4 days) out of total records up to 3000
        const initialMin = Math.max(0, labels.length - 200);
        const initialMax = labels.length - 1;

        // 1. Speed Line Chart
        const ctxSpeed = document.getElementById('speedChart').getContext('2d');
        const speedGradient = ctxSpeed.createLinearGradient(0, 0, 0, 250);
        speedGradient.addColorStop(0, 'rgba(14, 165, 233, 0.4)');
        speedGradient.addColorStop(1, 'rgba(14, 165, 233, 0.0)');

        speedChartInstance = new Chart(ctxSpeed, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Speed (Knots)',
                    data: speeds,
                    borderColor: '#0ea5e9',
                    backgroundColor: speedGradient,
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointRadius: 1,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#0ea5e9'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: { 
                    legend: { display: false },
                    tooltip: { backgroundColor: '#1e293b', titleColor: '#f8fafc', bodyColor: '#38bdf8', borderColor: '#334155', borderWidth: 1 },
                    zoom: zoomPanOptions
                },
                scales: {
                    x: { 
                        ticks: { font: { size: 10 }, maxTicksLimit: 12 }, 
                        grid: { display: false },
                        min: initialMin,
                        max: initialMax
                    },
                    y: { ticks: { font: { size: 10 } }, grid: { color: 'rgba(148, 163, 184, 0.08)' }, min: 0 }
                }
            }
        });

        // 2. Course Line Chart
        const ctxCourse = document.getElementById('courseChart').getContext('2d');
        const courseGradient = ctxCourse.createLinearGradient(0, 0, 0, 250);
        courseGradient.addColorStop(0, 'rgba(168, 85, 247, 0.4)');
        courseGradient.addColorStop(1, 'rgba(168, 85, 247, 0.0)');

        courseChartInstance = new Chart(ctxCourse, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Course (deg)',
                    data: courses,
                    borderColor: '#a855f7',
                    backgroundColor: courseGradient,
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointRadius: 1,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#a855f7'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: { 
                    legend: { display: false },
                    tooltip: { backgroundColor: '#1e293b', titleColor: '#f8fafc', bodyColor: '#c084fc', borderColor: '#334155', borderWidth: 1 },
                    zoom: zoomPanOptions
                },
                scales: {
                    x: { 
                        ticks: { font: { size: 10 }, maxTicksLimit: 12 }, 
                        grid: { display: false },
                        min: initialMin,
                        max: initialMax
                    },
                    y: { ticks: { font: { size: 10 } }, grid: { color: 'rgba(148, 163, 184, 0.08)' }, min: 0, max: 360 }
                }
            }
        });

        // 3. Speed Histogram
        const ctxHist = document.getElementById('speedHistogramChart').getContext('2d');
        histChartInstance = new Chart(ctxHist, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Speed Distribution (kn)',
                    data: speeds,
                    backgroundColor: '#10b981',
                    borderRadius: 2,
                    barPercentage: 0.9
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: { backgroundColor: '#1e293b', titleColor: '#f8fafc', bodyColor: '#34d399', borderColor: '#334155', borderWidth: 1 },
                    zoom: zoomPanOptions
                },
                scales: {
                    x: { 
                        ticks: { font: { size: 10 }, maxTicksLimit: 12 }, 
                        grid: { display: false },
                        min: initialMin,
                        max: initialMax
                    },
                    y: { ticks: { font: { size: 10 } }, grid: { color: 'rgba(148, 163, 184, 0.08)' }, min: 0, max: 12 }
                }
            }
        });
    });

    function resetAllZooms() {
        if (speedChartInstance) {
            speedChartInstance.options.scales.x.min = Math.max(0, speedChartInstance.data.labels.length - 200);
            speedChartInstance.options.scales.x.max = speedChartInstance.data.labels.length - 1;
            speedChartInstance.resetZoom();
        }
        if (courseChartInstance) {
            courseChartInstance.options.scales.x.min = Math.max(0, courseChartInstance.data.labels.length - 200);
            courseChartInstance.options.scales.x.max = courseChartInstance.data.labels.length - 1;
            courseChartInstance.resetZoom();
        }
        if (histChartInstance) {
            histChartInstance.options.scales.x.min = Math.max(0, histChartInstance.data.labels.length - 200);
            histChartInstance.options.scales.x.max = histChartInstance.data.labels.length - 1;
            histChartInstance.resetZoom();
        }
    }
</script>
@endsection