<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NocController extends Controller
{
    private function checkDeviceStatus($ip, $port = 80)
    {
        $start = microtime(true);
        $connected = @fsockopen($ip, $port, $errno, $errstr, 1.0);
        $latency = round((microtime(true) - $start) * 1000);
        if ($connected) {
            fclose($connected);
            return ['is_online' => true, 'latency' => $latency];
        }
        return ['is_online' => false, 'latency' => 0];
    }

    public function index()
    {
        return view('pages.dashboard.hardware-noc', ['title' => 'Hardware NOC']);
    }

    public function infrastructure()
    {
        $routers = [
            'MikroTik Core' => ['ip' => '192.168.20.3', 'port' => 8728],
            'Ruijie Cloud' => ['ip' => '192.168.20.1', 'port' => 80],
        ];

        $devices = [
            ['name' => 'Proxmox Px1 Host', 'ip' => '192.168.88.100', 'site_group' => 'Office', 'port' => 8006],
            ['name' => 'CT100 Database Node', 'ip' => '192.168.88.10', 'site_group' => 'Office', 'port' => 5433],
            ['name' => 'CT102 Web Server', 'ip' => '192.168.88.12', 'site_group' => 'Office', 'port' => 80],
            ['name' => 'CT104 Hermes Hub', 'ip' => '192.168.88.14', 'site_group' => 'Office', 'port' => 8000],
            ['name' => 'Synology DS925+ NAS', 'ip' => '192.168.88.200', 'site_group' => 'Office', 'port' => 5000],
        ];

        $routerStats = [];
        foreach ($routers as $name => $r) {
            $check = $this->checkDeviceStatus($r['ip'], $r['port']);
            $routerStats[$name] = [
                'ip' => $r['ip'],
                'is_online' => $check['is_online'],
                'latency' => $check['latency'] . ' ms'
            ];
        }

        $deviceStatuses = [];
        $totalOnline = 0;
        foreach ($devices as $d) {
            $check = $this->checkDeviceStatus($d['ip'], $d['port']);
            if ($check['is_online']) $totalOnline++;
            $deviceStatuses[] = [
                'name' => $d['name'],
                'ip' => $d['ip'],
                'site_group' => $d['site_group'],
                'is_online' => $check['is_online'],
                'latency' => $check['latency'] . ' ms'
            ];
        }

        $totalDevices = count($devices) + count($routers);
        $totalOnlineCount = $totalOnline + collect($routerStats)->where('is_online', true)->count();
        $healthScore = $totalDevices > 0 ? round(($totalOnlineCount / $totalDevices) * 100, 1) : 100.0;

        return response()->json([
            'routers' => $routerStats,
            'devices' => $deviceStatuses,
            'summary' => [
                'health_score' => $healthScore . '%',
                'total_devices' => $totalDevices,
                'active_outages' => $totalDevices - $totalOnlineCount
            ]
        ]);
    }

    public function slaReport()
    {
        $report = [
            ['name' => 'Proxmox Px1 Host', 'site' => 'Office', 'outages' => 0, 'sla' => '99.99%', 'last_outage' => 'None'],
            ['name' => 'CT100 Database Node', 'site' => 'Office', 'outages' => 0, 'sla' => '100.0%', 'last_outage' => 'None'],
            ['name' => 'Synology DS925+ NAS', 'site' => 'Office', 'outages' => 1, 'sla' => '99.85%', 'last_outage' => '2 days ago'],
            ['name' => 'MikroTik Core', 'site' => 'Gateway', 'outages' => 0, 'sla' => '100.0%', 'last_outage' => 'None'],
        ];

        return response()->json(['sla_report' => $report]);
    }

    public function exportSlaCsv()
    {
        $report = [
            ['name' => 'Proxmox Px1 Host', 'site' => 'Office', 'outages' => 0, 'sla' => '99.99%', 'last_outage' => 'None'],
            ['name' => 'CT100 Database Node', 'site' => 'Office', 'outages' => 0, 'sla' => '100.0%', 'last_outage' => 'None'],
            ['name' => 'Synology DS925+ NAS', 'site' => 'Office', 'outages' => 1, 'sla' => '99.85%', 'last_outage' => '2 days ago'],
            ['name' => 'MikroTik Core', 'site' => 'Gateway', 'outages' => 0, 'sla' => '100.0%', 'last_outage' => 'None'],
        ];

        DB::table('audit_logs')->insert([
            'username' => auth()->user()->name ?? 'Operator',
            'action' => 'EXPORT CSV',
            'details' => 'Downloaded SLA Report CSV',
            'logged_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $callback = function() use ($report) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Nama Perangkat', 'Site Group', 'Total Outage', 'SLA Score', 'Gangguan Terakhir']);
            foreach ($report as $r) {
                fputcsv($file, [$r['name'], $r['site'], $r['outages'], $r['sla'], $r['last_outage']]);
            }
            fclose($file);
        };

        return new StreamedResponse($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=srikandi_sla_report.csv',
        ]);
    }

    public function latencyMatrix()
    {
        return response()->json([
            'Kapal_to_Office' => '18 ms',
            'Office_to_Sterina' => '14 ms',
            'Kapal_to_Sterina' => '28 ms',
            'Satellite_Starlink' => '38 ms (Stable)'
        ]);
    }

    public function auditLogs()
    {
        $logs = DB::table('audit_logs')->orderBy('logged_at', 'desc')->limit(50)->get();
        return response()->json(['audit_logs' => $logs]);
    }

    public function diagnose(Request $request)
    {
        $ip = $request->query('ip', '192.168.88.1');
        $action = $request->query('action', 'ping');

        $output = '';
        if ($action === 'ping') {
            $output = shell_exec(sprintf('ping -c 3 -W 2 %s', escapeshellarg($ip))) ?: 'Ping execution failed or timed out.';
        } else {
            $output = shell_exec(sprintf('traceroute -m 5 %s', escapeshellarg($ip))) ?: 'Traceroute failed.';
        }

        DB::table('audit_logs')->insert([
            'username' => auth()->user()->name ?? 'Operator',
            'action' => 'DIAGNOSTIC ' . strtoupper($action),
            'details' => "Executed {$action} on IP {$ip}",
            'logged_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'ip' => $ip,
            'action' => $action,
            'output' => $output
        ]);
    }
}
