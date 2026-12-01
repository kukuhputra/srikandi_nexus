<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NocDevicesSeeder extends Seeder
{
    public function run()
    {
        DB::table('noc_devices')->delete();

        $devices = [
            // Routers
            ["name" => "Ruijie EG105G-V3 (Kapal)", "ip_address" => "192.168.19.1", "site_group" => "Kapal"],
            ["name" => "Ruijie EG209GS (Office)", "ip_address" => "192.168.88.1", "site_group" => "Office"],
            ["name" => "Ruijie EG210G-P-V3 (Sterina)", "ip_address" => "192.168.15.1", "site_group" => "Sterina"],

            // Kapal
            ["name" => "NVR Dahua (Kapal)", "ip_address" => "192.168.19.2", "site_group" => "Kapal"],
            ["name" => "AIS System", "ip_address" => "192.168.19.3", "site_group" => "Kapal"],
            ["name" => "ECDIS", "ip_address" => "192.168.19.5", "site_group" => "Kapal"],
            ["name" => "AP Anjungan (RAP52-OD)", "ip_address" => "192.168.19.250", "site_group" => "Kapal"],
            ["name" => "AP Anjungan (EW1300G)", "ip_address" => "192.168.19.254", "site_group" => "Kapal"],
            ["name" => "AP K.Mesin (RAP52-OD)", "ip_address" => "192.168.19.252", "site_group" => "Kapal"],
            ["name" => "AP Deck (RAP2200F)", "ip_address" => "192.168.19.253", "site_group" => "Kapal"],
            ["name" => "AP R.Server (EW1300G)", "ip_address" => "192.168.19.251", "site_group" => "Kapal"],
            ["name" => "CCTV Atas", "ip_address" => "192.168.19.51", "site_group" => "Kapal"],
            ["name" => "CCTV Anjungan", "ip_address" => "192.168.19.53", "site_group" => "Kapal"],
            ["name" => "CCTV Deck Kanan", "ip_address" => "192.168.19.66", "site_group" => "Kapal"],
            ["name" => "CCTV Deck Kiri", "ip_address" => "192.168.19.67", "site_group" => "Kapal"],
            ["name" => "CCTV Buritan", "ip_address" => "192.168.19.68", "site_group" => "Kapal"],
            ["name" => "CCTV Kamar Mesin", "ip_address" => "192.168.19.61", "site_group" => "Kapal"],
            ["name" => "CCTV Control Room", "ip_address" => "192.168.19.62", "site_group" => "Kapal"],
            ["name" => "CCTV Generator", "ip_address" => "192.168.19.56", "site_group" => "Kapal"],
            ["name" => "CCTV Genset Portable", "ip_address" => "192.168.19.52", "site_group" => "Kapal"],

            // Office
            ["name" => "Proxmox Office", "ip_address" => "192.168.88.100", "site_group" => "Office"],
            ["name" => "Proxmox Home", "ip_address" => "192.168.20.100", "site_group" => "Office"],
            ["name" => "NAS Synology", "ip_address" => "192.168.88.200", "site_group" => "Office"],
            ["name" => "SQL Server 2022", "ip_address" => "192.168.88.10", "site_group" => "Office"],
            ["name" => "NVR Office (X5S)", "ip_address" => "10.20.30.2", "site_group" => "Office"],
            ["name" => "Switch RG-ES209GC", "ip_address" => "192.168.88.5", "site_group" => "Office"],
            ["name" => "AP Lt1 (EW1300G)", "ip_address" => "192.168.88.251", "site_group" => "Office"],
            ["name" => "AP Lt2 Direktur (RAP62)", "ip_address" => "192.168.88.253", "site_group" => "Office"],
            ["name" => "AP Lt2 Lobby (RAP2260G)", "ip_address" => "192.168.88.249", "site_group" => "Office"],
            ["name" => "AP Lt2 Office (EW1300G)", "ip_address" => "192.168.88.252", "site_group" => "Office"],
            ["name" => "AP Lt3 Mess (EW1300G)", "ip_address" => "192.168.88.250", "site_group" => "Office"],

            // Sterina
            ["name" => "Proxmox Sterina", "ip_address" => "192.168.15.100", "site_group" => "Sterina"],
            ["name" => "NVR Dahua (Sterina)", "ip_address" => "192.168.15.2", "site_group" => "Sterina"],
            ["name" => "AP Wharehouse (RAP52-OD)", "ip_address" => "192.168.15.251", "site_group" => "Sterina"],
            ["name" => "AP Chiller (RAP52-OD)", "ip_address" => "192.168.15.250", "site_group" => "Sterina"],
            ["name" => "AP Lobby (cAP)", "ip_address" => "192.168.15.252", "site_group" => "Sterina"],
            ["name" => "AP Meeting (cAP)", "ip_address" => "192.168.15.253", "site_group" => "Sterina"],
            ["name" => "AP Mushola (cAP)", "ip_address" => "192.168.15.254", "site_group" => "Sterina"],
            ["name" => "CCTV Mushola", "ip_address" => "192.168.15.5", "site_group" => "Sterina"],
            ["name" => "CCTV R. Kerja", "ip_address" => "192.168.15.6", "site_group" => "Sterina"],
            ["name" => "CCTV Belakang", "ip_address" => "192.168.15.10", "site_group" => "Sterina"],
            ["name" => "CCTV P. Barat", "ip_address" => "192.168.15.11", "site_group" => "Sterina"],
            ["name" => "CCTV P. Timur", "ip_address" => "192.168.15.12", "site_group" => "Sterina"],
            ["name" => "CCTV Monitor", "ip_address" => "192.168.15.13", "site_group" => "Sterina"],
            ["name" => "CCTV Warehouse", "ip_address" => "192.168.15.14", "site_group" => "Sterina"],
            ["name" => "CCTV Depan", "ip_address" => "192.168.15.15", "site_group" => "Sterina"],
        ];

        foreach ($devices as $d) {
            DB::table('noc_devices')->insert([
                'name' => $d['name'],
                'ip_address' => $d['ip_address'],
                'site_group' => $d['site_group'],
                'is_online' => true,
                'latency_ms' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
