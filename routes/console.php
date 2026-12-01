<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('noc:poll', function () {
    $devices = DB::table('noc_devices')->get();
    $count = 0;
    foreach ($devices as $d) {
        $ip = $d->ip_address;
        $start = microtime(true);
        $output = [];
        $status = 0;
        @exec(sprintf("ping -c 1 -W 0.5 %s", escapeshellarg($ip)), $output, $status);
        $latency = round((microtime(true) - $start) * 1000);
        $isOnline = ($status === 0);
        
        if (!$isOnline) {
            $connected = @fsockopen($ip, 80, $errno, $errstr, 0.1);
            if ($connected) {
                $isOnline = true;
                $latency = round((microtime(true) - $start) * 1000);
                fclose($connected);
            }
        }

        DB::table('noc_devices')
            ->where('id', $d->id)
            ->update([
                'is_online' => $isOnline,
                'latency_ms' => $isOnline ? max(1, $latency) : 0,
                'updated_at' => now(),
            ]);

        DB::table('device_history')->insert([
            'device_name' => $d->name,
            'latency_ms' => $isOnline ? max(1, $latency) : 0,
            'is_online' => $isOnline,
            'checked_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $count++;
    }
    $this->info("NOC Polled {$count} devices successfully.");
})->purpose('Poll all NOC devices and record ping history in background');
