# Srikandi Nexus — Hardware NOC & Telemetry Architecture

## Overview
Srikandi Nexus includes a real-time Hardware NOC (Network Operations Center) module monitoring 46+ infrastructure devices across multiple sites (Kapal, Office, Sterina) via SD-WAN mesh.

## Key Components
1. **Database Master Inventory (`noc_devices`)**:
   - Stores device names, IP addresses, site groups (`Kapal`, `Office`, `Sterina`), and real-time status.
2. **Background Cron Polling (`php8.5 artisan noc:poll`)**:
   - Runs automatically every 1 minute via system crontab.
   - Pings devices, updates `noc_devices` table, and records latency/uptime in `device_history`.
3. **SLA & Outage Analytics (`device_history`)**:
   - Calculates real SLA scores from historical checks.
   - Re-caps outages (`outages > 0`) ordered by highest frequency (`order by terbanyak`).
4. **Dynamic Device Type Grouping**:
   - Automatically categorizes devices into `Hardware` (Servers, NVR, Switches, NAS), `AP` (Access Points), and `CCTV`.

## Installation & Setup Guide
1. **Clone repository**:
   ```bash
   git clone https://github.com/kukuhputra/srikandi_nexus.git
   cd srikandi_nexus
   ```
2. **Install Dependencies**:
   ```bash
   composer install --no-interaction --prefer-dist
   npm install && npm run build
   ```
3. **Database Setup (.env)**:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=192.168.88.10
   DB_PORT=5433
   DB_DATABASE=nexus_db
   DB_USERNAME=bigbearcasaos
   DB_PASSWORD=***
   ```
4. **Run Migrations & Seeders**:
   ```bash
   php8.5 artisan migrate
   php8.5 artisan db:seed --class=Database\\Seeders\\NocDevicesSeeder
   ```
5. **Configure Background Cron (1 minute polling)**:
   ```bash
   crontab -e
   # Add:
   * * * * * cd /opt/data/srikandi_nexus && php8.5 artisan noc:poll >/dev/null 2>&1
   ```
