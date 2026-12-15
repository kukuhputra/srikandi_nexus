# Srikandi Nexus

Srikandi Nexus is an advanced maritime logistics, fleet management, AIS real-time telemetry monitoring, and port operations platform built with **Laravel 13** and **PHP 8.5**.

## Features
- **Vessel AIS Monitoring**: Real-time GPS position, speed, course, weather telemetry, and track history mapping.
- **Ship Certificates & Expiry Monitor**: Management of vessel certificates, interim/full term status, endorsements (1, 2, 3, 4), and document scans.
- **SPPB & Penawaran**: Retail and logistics document workflows.
- **Delivery & Inventory (Master Items)**: Shipment tracking and inventory control.
- **Crew Management**: Seafarer identities, documents, salaries, and history.
- **NOC Hardware Monitoring**: Ping polling, SLA reports, and device status.

---

## Requirements
- **PHP 8.5+** (with PDO, pgsql, mbstring, openssl, tokenizer, xml, ctype, json)
- **Composer**
- **PostgreSQL 14+** (Database: `nexus_db`)

---

## Quick Start & Installation

### 1. Clone Repository & Install Dependencies
```bash
git clone https://github.com/kukuhputra/srikandi_nexus.git
cd srikandi_nexus
composer install
```

### 2. Configure Environment (`.env`)
Copy `.env.example` to `.env` and configure your PostgreSQL database connection:
```env
APP_NAME="Srikandi Nexus"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8060

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5433
DB_DATABASE=nexus_db
DB_USERNAME=bigbearcasaos
DB_PASSWORD=bigbearcasaos
```

Generate application key:
```bash
php8.5 artisan key:generate
```

---

## Database Setup & Import

The complete database backup with initial seed data and tables is included in the repository at:
`database/dumps/nexus_db_latest.sql`

To import the database into PostgreSQL:
```bash
# Create database if not exists
createdb -h 127.0.0.1 -p 5433 -U bigbearcasaos nexus_db

# Import SQL dump
psql -h 127.0.0.1 -p 5433 -U bigbearcasaos -d nexus_db -f database/dumps/nexus_db_latest.sql
```

Alternatively, run migrations and seeders:
```bash
php8.5 artisan migrate --seed
```

---

## Running the Application

Start the Laravel development server on **Port 8060**:
```bash
php8.5 artisan serve --host=0.0.0.0 --port=8060
```

Access the application in your browser at:
`http://localhost:8060`

---

## Author & Architecture
- **Framework**: Laravel 13 (PHP 8.5)
- **Database**: PostgreSQL (`nexus_db`)
- **Maintained by**: VIKI (Advanced Personal Assistant, Vikicloud / Srikandi Operations)
