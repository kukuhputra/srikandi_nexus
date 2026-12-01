@extends('layouts.app')

@section('content')
  <div class="space-y-6">
    <!-- Header Banner -->
    <div class="rounded-2xl bg-gradient-to-r from-slate-900 via-blue-950 to-indigo-950 p-6 border border-cyan-500/20 shadow-xl relative overflow-hidden">
      <div class="absolute inset-0 bg-[linear-gradient(to_right,#0284c710_1px,transparent_1px),linear-gradient(to_bottom,#0284c710_1px,transparent_1px)] bg-[size:2.5rem_2.5rem]"></div>
      <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 mb-2">
            <span class="h-2.5 w-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
            <span class="text-xs font-mono tracking-widest text-cyan-400 uppercase">NOC Operations Center — Live Telemetry</span>
          </div>
          <h1 class="text-2xl font-bold text-white tracking-tight">Hardware NOC & Cluster Architecture</h1>
          <p class="text-sm text-slate-300 mt-1">Real-time monitoring of Proxmox nodes, container services, network gateways, and storage arrays.</p>
        </div>
        <div class="flex items-center gap-3">
          <div class="px-4 py-2 rounded-xl bg-slate-900/80 border border-cyan-500/30 text-xs font-mono text-cyan-300 flex items-center gap-2">
            <span>MESH VPN: ZEROTIER ACTIVE</span>
          </div>
          <button onclick="window.location.reload()" class="px-4 py-2 rounded-xl bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-medium transition shadow-lg flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            Refresh Telemetry
          </button>
        </div>
      </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900 shadow-sm">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Cluster Nodes</span>
          <span class="p-2 rounded-xl bg-blue-500/10 text-blue-500 dark:text-blue-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>
          </span>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <h3 class="text-2xl font-bold text-gray-800 dark:text-white">6 / 6</h3>
          <span class="text-xs font-medium text-emerald-500 flex items-center gap-1">Online & Stable</span>
        </div>
      </div>

      <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900 shadow-sm">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Database Instances</span>
          <span class="p-2 rounded-xl bg-emerald-500/10 text-emerald-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
          </span>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <h3 class="text-2xl font-bold text-gray-800 dark:text-white">PostgreSQL 17</h3>
          <span class="text-xs font-medium text-emerald-500">Port 5433 Active</span>
        </div>
      </div>

      <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900 shadow-sm">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Storage Pool (NAS)</span>
          <span class="p-2 rounded-xl bg-purple-500/10 text-purple-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h10a4 4 0 004-4M3 9a4 4 0 014-4h10a4 4 0 014 4M3 9h18M3 15h18"/></svg>
          </span>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Synology DS925+</h3>
          <span class="text-xs font-medium text-blue-500">NFS / SMB Mounted</span>
        </div>
      </div>

      <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900 shadow-sm">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Network Latency</span>
          <span class="p-2 rounded-xl bg-amber-500/10 text-amber-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
          </span>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <h3 class="text-2xl font-bold text-gray-800 dark:text-white">&lt; 2.4 ms</h3>
          <span class="text-xs font-medium text-emerald-500">Zero Packet Loss</span>
        </div>
      </div>
    </div>

    <!-- Infrastructure Nodes Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Node Card 1 -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900 shadow-sm flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-4">
            <span class="px-3 py-1 rounded-full text-xs font-mono font-semibold bg-emerald-500/10 text-emerald-500 border border-emerald-500/20">ONLINE</span>
            <span class="text-xs font-mono text-gray-400">192.168.88.100</span>
          </div>
          <h3 class="text-lg font-bold text-gray-800 dark:text-white">Proxmox Px1 Host</h3>
          <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Enterprise virtualization hypervisor managing LXC containers & Docker engine.</p>
          
          <div class="mt-6 space-y-3">
            <div>
              <div class="flex justify-between text-xs mb-1 text-gray-600 dark:text-gray-300">
                <span>CPU Load (Intel Xeon)</span>
                <span class="font-mono">18.4%</span>
              </div>
              <div class="w-full bg-gray-200 dark:bg-gray-800 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full" style="width: 18.4%"></div>
              </div>
            </div>
            <div>
              <div class="flex justify-between text-xs mb-1 text-gray-600 dark:text-gray-300">
                <span>Memory Utilization</span>
                <span class="font-mono">32.2 GB / 64 GB</span>
              </div>
              <div class="w-full bg-gray-200 dark:bg-gray-800 rounded-full h-2">
                <div class="bg-indigo-600 h-2 rounded-full" style="width: 50.3%"></div>
              </div>
            </div>
          </div>
        </div>
        <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between text-xs font-mono text-gray-400">
          <span>Uptime: 42 Days</span>
          <span class="text-cyan-500">PVE 6.8.12-39</span>
        </div>
      </div>

      <!-- Node Card 2 -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900 shadow-sm flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-4">
            <span class="px-3 py-1 rounded-full text-xs font-mono font-semibold bg-emerald-500/10 text-emerald-500 border border-emerald-500/20">ONLINE</span>
            <span class="text-xs font-mono text-gray-400">192.168.88.10</span>
          </div>
          <h3 class="text-lg font-bold text-gray-800 dark:text-white">CT100 Database Node</h3>
          <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Dedicated PostgreSQL 17 engine (`nexus_db`, `noc_db`) & RAG data store.</p>
          
          <div class="mt-6 space-y-3">
            <div>
              <div class="flex justify-between text-xs mb-1 text-gray-600 dark:text-gray-300">
                <span>Database Connections</span>
                <span class="font-mono">24 / 200 Active</span>
              </div>
              <div class="w-full bg-gray-200 dark:bg-gray-800 rounded-full h-2">
                <div class="bg-emerald-500 h-2 rounded-full" style="width: 12%"></div>
              </div>
            </div>
            <div>
              <div class="flex justify-between text-xs mb-1 text-gray-600 dark:text-gray-300">
                <span>Storage Buffer Pool</span>
                <span class="font-mono">14.8 GB / 32 GB</span>
              </div>
              <div class="w-full bg-gray-200 dark:bg-gray-800 rounded-full h-2">
                <div class="bg-blue-500 h-2 rounded-full" style="width: 46%"></div>
              </div>
            </div>
          </div>
        </div>
        <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between text-xs font-mono text-gray-400">
          <span>Port: 5433</span>
          <span class="text-emerald-400">PG 17.2</span>
        </div>
      </div>

      <!-- Node Card 3 -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900 shadow-sm flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-4">
            <span class="px-3 py-1 rounded-full text-xs font-mono font-semibold bg-emerald-500/10 text-emerald-500 border border-emerald-500/20">ONLINE</span>
            <span class="text-xs font-mono text-gray-400">192.168.88.14</span>
          </div>
          <h3 class="text-lg font-bold text-gray-800 dark:text-white">CT104 Hermes & VIKI Hub</h3>
          <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Application server hosting Srikandi Nexus, Hermes agent runtime, and n8n webhooks.</p>
          
          <div class="mt-6 space-y-3">
            <div>
              <div class="flex justify-between text-xs mb-1 text-gray-600 dark:text-gray-300">
                <span>Laravel Worker CPU</span>
                <span class="font-mono">8.2%</span>
              </div>
              <div class="w-full bg-gray-200 dark:bg-gray-800 rounded-full h-2">
                <div class="bg-cyan-500 h-2 rounded-full" style="width: 8.2%"></div>
              </div>
            </div>
            <div>
              <div class="flex justify-between text-xs mb-1 text-gray-600 dark:text-gray-300">
                <span>RAM Usage</span>
                <span class="font-mono">6.4 GB / 16 GB</span>
              </div>
              <div class="w-full bg-gray-200 dark:bg-gray-800 rounded-full h-2">
                <div class="bg-indigo-500 h-2 rounded-full" style="width: 40%"></div>
              </div>
            </div>
          </div>
        </div>
        <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between text-xs font-mono text-gray-400">
          <span>PHP 8.5 / Vite</span>
          <span class="text-cyan-400">Active Node</span>
        </div>
      </div>
    </div>

    <!-- Network Routing & Synology NAS Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900 shadow-sm">
        <h3 class="text-base font-semibold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
          <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
          Network Gateways & Routers
        </h3>
        <div class="space-y-4">
          <div class="flex items-center justify-between p-3.5 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-100 dark:border-gray-800">
            <div class="flex items-center gap-3">
              <span class="h-3 w-3 rounded-full bg-emerald-400"></span>
              <div>
                <p class="text-sm font-medium text-gray-800 dark:text-white">MikroTik Router Core</p>
                <span class="text-xs text-gray-500 dark:text-gray-400 font-mono">192.168.20.3 — WAN / Firewall Gateway</span>
              </div>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-500 text-xs font-mono">Connected</span>
          </div>

          <div class="flex items-center justify-between p-3.5 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-100 dark:border-gray-800">
            <div class="flex items-center gap-3">
              <span class="h-3 w-3 rounded-full bg-emerald-400"></span>
              <div>
                <p class="text-sm font-medium text-gray-800 dark:text-white">Ruijie Cloud Switch & AP</p>
                <span class="text-xs text-gray-500 dark:text-gray-400 font-mono">192.168.20.1 — VLAN & Switching</span>
              </div>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-500 text-xs font-mono">Operational</span>
          </div>

          <div class="flex items-center justify-between p-3.5 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-100 dark:border-gray-800">
            <div class="flex items-center gap-3">
              <span class="h-3 w-3 rounded-full bg-cyan-400"></span>
              <div>
                <p class="text-sm font-medium text-gray-800 dark:text-white">ZeroTier Site-to-Site VPN</p>
                <span class="text-xs text-gray-500 dark:text-gray-400 font-mono">192.168.20.0/24 &lt;-&gt; 192.168.88.0/24</span>
              </div>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-cyan-500/10 text-cyan-400 text-xs font-mono">Secure Mesh</span>
          </div>
        </div>
      </div>

      <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900 shadow-sm">
        <h3 class="text-base font-semibold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
          <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
          Storage & Backup NAS (Synology DS925+)
        </h3>
        <div class="space-y-4">
          <div class="flex items-center justify-between p-3.5 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-100 dark:border-gray-800">
            <div>
              <p class="text-sm font-medium text-gray-800 dark:text-white">NFS / SMB Shared Volumes</p>
              <span class="text-xs text-gray-500 dark:text-gray-400 font-mono">192.168.88.200:/volume1/srikandi_storage</span>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-purple-500/10 text-purple-400 text-xs font-mono">Mounted</span>
          </div>

          <div class="flex items-center justify-between p-3.5 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-100 dark:border-gray-800">
            <div>
              <p class="text-sm font-medium text-gray-800 dark:text-white">Automated Database Backups</p>
              <span class="text-xs text-gray-500 dark:text-gray-400 font-mono">Daily pg_dump cron to Synology NAS</span>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-500 text-xs font-mono">Verified OK</span>
          </div>

          <div class="flex items-center justify-between p-3.5 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-100 dark:border-gray-800">
            <div>
              <p class="text-sm font-medium text-gray-800 dark:text-white">Obsidian & Agent Vault Sync</p>
              <span class="text-xs text-gray-500 dark:text-gray-400 font-mono">/opt/data/obsidian_vault</span>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-blue-500/10 text-blue-400 text-xs font-mono">Synced</span>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
