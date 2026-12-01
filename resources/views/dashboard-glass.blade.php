@extends('layouts.app')

@section('content')
<div class="relative min-h-screen -m-4 p-6 md:-m-6 md:p-8 bg-slate-950 bg-[radial-gradient(ellipse_80%_80%_at_50%_-20%,rgba(56,189,248,0.15),rgba(255,255,255,0))] text-slate-100">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Clean Glassmorphism Dashboard</h1>
            <p class="text-sm text-slate-400">SRIKANDI NEXUS — Unified Enterprise & Telemetry Platform (NEXUS UI + Unslop Glass)</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-medium text-emerald-400 border border-emerald-500/20">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                SECURE SSL ONLINE
            </span>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-6">
        <!-- Main Content / Metrics -->
        <div class="col-span-12 space-y-6 xl:col-span-7">
            <!-- Glass Card: Metrics -->
            <div class="rounded-2xl bg-slate-900/60 backdrop-blur-xl border border-white/10 p-6 shadow-2xl shadow-[inset_0_1px_0_rgba(255,255,255,0.1)]">
                <h3 class="text-lg font-semibold text-white mb-4">Enterprise Telemetry Metrics</h3>
                @includeif('components.main.dashboard.ecommerce.metrics')
            </div>

            <!-- Glass Card: Monthly Sales -->
            <div class="rounded-2xl bg-slate-900/60 backdrop-blur-xl border border-white/10 p-6 shadow-2xl shadow-[inset_0_1px_0_rgba(255,255,255,0.1)]">
                @includeif('components.main.dashboard.ecommerce.monthly-sales-chart')
            </div>
        </div>

        <!-- Right Column: Targets -->
        <div class="col-span-12 xl:col-span-5 space-y-6">
            <div class="rounded-2xl bg-slate-900/60 backdrop-blur-xl border border-white/10 p-6 shadow-2xl shadow-[inset_0_1px_0_rgba(255,255,255,0.1)]">
                @includeif('components.main.dashboard.ecommerce.monthly-target')
            </div>
        </div>

        <!-- Statistics Chart -->
        <div class="col-span-12">
            <div class="rounded-2xl bg-slate-900/60 backdrop-blur-xl border border-white/10 p-6 shadow-2xl shadow-[inset_0_1px_0_rgba(255,255,255,0.1)]">
                @includeif('components.main.dashboard.ecommerce.statistics-chart')
            </div>
        </div>

        <!-- Demographic & Recent Orders (High contrast semi-solid tables for readability) -->
        <div class="col-span-12 xl:col-span-5">
            <div class="rounded-2xl bg-slate-900/80 backdrop-blur-xl border border-white/10 p-6 shadow-2xl">
                @includeif('components.main.dashboard.ecommerce.demographic-card')
            </div>
        </div>

        <div class="col-span-12 xl:col-span-7">
            <div class="rounded-2xl bg-slate-900/80 backdrop-blur-xl border border-white/10 p-6 shadow-2xl">
                @includeif('components.main.dashboard.ecommerce.recent-orders')
            </div>
        </div>
    </div>
</div>
@endsection
