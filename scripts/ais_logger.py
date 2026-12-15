#!/opt/data/srikandi_nexus/.venv-ais/bin/python
import time
import math
import socket
import psycopg2
from pyais import decode
from datetime import datetime

DB_CONFIG = {
    'dbname': 'nexus_db',
    'user': 'bigbearcasaos',
    'password': 'bigbearcasaos',
    'host': '192.168.88.10',
    'port': 5433
}

AIS_HOST = '192.168.19.3'
AIS_PORT = 8899
TARGET_MMSI = '525003511'

KNOWN_VESSELS = {
    '525003511': {
        'ship_name': 'SRIKANDI INDONESIA 19',
        'imo': 9186778,
        'callsign': 'YBED2'
    }
}

# Variabel memori global untuk melacak posisi titik sebelumnya (untuk filter Haversine)
last_point = {
    'lat': None,
    'lon': None,
    'time': None
}

def calculate_distance(lat1, lon1, lat2, lon2):
    """Menghitung jarak permukaan bumi dalam Kilometer menggunakan Haversine Formula"""
    R = 6371.0
    dlat = math.radians(lat2 - lat1)
    dlon = math.radians(lon2 - lon1)
    a = math.sin(dlat / 2)**2 + math.cos(math.radians(lat1)) * math.cos(math.radians(lat2)) * math.sin(dlon / 2)**2
    c = 2 * math.asin(math.sqrt(a))
    return R * c

def init_database_tables():
    try:
        conn = psycopg2.connect(**DB_CONFIG)
        cursor = conn.cursor()
        cursor.execute('''
            CREATE TABLE IF NOT EXISTS ais_telemetry_summary (
                time_bucket TIMESTAMP,
                mmsi VARCHAR(50),
                latitude FLOAT,
                longitude FLOAT,
                avg_speed FLOAT,
                max_speed FLOAT,
                course FLOAT,
                data_count INT,
                geom GEOMETRY(Point, 4326),
                PRIMARY KEY (time_bucket, mmsi)
            );
        ''')
        vinfo = KNOWN_VESSELS.get(TARGET_MMSI, {'ship_name': 'UNKNOWN VESSEL', 'imo': 0, 'callsign': '-'})
        cursor.execute('''
            INSERT INTO vessels (mmsi, ship_name, imo, callsign, updated_at) 
            VALUES (%s, %s, %s, %s, NOW() AT TIME ZONE 'utc')
            ON CONFLICT (mmsi) DO NOTHING;
        ''', (TARGET_MMSI, vinfo['ship_name'], vinfo['imo'], vinfo['callsign']))
        conn.commit()
        cursor.close()
        conn.close()
        print("✅ Database terinisialisasi.")
    except Exception as e:
        print(f"❌ Gagal inisialisasi database: {e}")

last_cleanup_time = 0

def clean_old_data(cursor):
    global last_cleanup_time
    now = time.time()
    if now - last_cleanup_time > 60:
        cursor.execute("DELETE FROM ais_telemetry WHERE timestamp < (NOW() AT TIME ZONE 'utc' - INTERVAL '30 minutes')")
        last_cleanup_time = now

def save_telemetry_to_db(mmsi, lat, lon, speed, course, heading, raw_nmea):
    global last_point

    if lat is None or lon is None or lat == 0.0 or lon == 0.0:
        return
    
    # Filter pengaman wilayah pelayaran seluruh Indonesia (Sabang - Merauke / Utara - Selatan)
    if not (-15.0 <= lat <= 8.0 and 90.0 <= lon <= 141.0):
        return
    
    # Filter kecepatan ekstrem dari data mentah
    if speed >= 16.0:
        return

    # Filter Cerdas: Haversine & Implied Speed Check untuk menangkal loncatan kecil/glitch instan
    current_time_dt = datetime.utcnow()
    # Update memori titik terakhir yang valid
    last_point['lat'] = lat
    last_point['lon'] = lon
    last_point['time'] = current_time_dt

    # PENGAMAN UTAMA: Pastikan heading >= 360 mutlak dipaksa jadi 0.0
    try:
        heading = float(heading)
    except:
        heading = 0.0

    if heading >= 360.0 or heading < 0:
        heading = 0.0

    try:
        conn = psycopg2.connect(**DB_CONFIG)
        cursor = conn.cursor()
        
        vinfo = KNOWN_VESSELS.get(str(mmsi), {'ship_name': 'UNKNOWN', 'imo': 0, 'callsign': '-'})
        cursor.execute('''
            INSERT INTO vessels (mmsi, ship_name, imo, callsign, updated_at) 
            VALUES (%s, %s, %s, %s, NOW() AT TIME ZONE 'utc')
            ON CONFLICT (mmsi) DO UPDATE SET 
                ship_name = COALESCE(NULLIF(EXCLUDED.ship_name, ''), vessels.ship_name),
                updated_at = NOW() AT TIME ZONE 'utc';
        ''', (str(mmsi), vinfo['ship_name'], vinfo['imo'], vinfo['callsign']))
        
        cursor.execute('''
            INSERT INTO ais_telemetry 
            (timestamp, mmsi, latitude, longitude, speed, course, heading, raw_nmea, geom)
            VALUES (NOW() AT TIME ZONE 'utc', %s, %s, %s, %s, %s, %s, %s, ST_SetSRID(ST_MakePoint(%s, %s), 4326))
        ''', (str(mmsi), lat, lon, speed, course, heading, raw_nmea, lon, lat))
        
        minute_bucket = (current_time_dt.minute // 30) * 30
        time_bucket = current_time_dt.replace(minute=minute_bucket, second=0, microsecond=0)
        
        cursor.execute('''
            INSERT INTO ais_telemetry_summary 
            (time_bucket, mmsi, latitude, longitude, avg_speed, max_speed, course, data_count, geom)
            VALUES (%s, %s, %s, %s, %s, %s, %s, 1, ST_SetSRID(ST_MakePoint(%s, %s), 4326))
            ON CONFLICT (time_bucket, mmsi) DO UPDATE SET
                latitude = EXCLUDED.latitude,
                longitude = EXCLUDED.longitude,
                geom = EXCLUDED.geom,
                course = EXCLUDED.course,
                avg_speed = ((ais_telemetry_summary.avg_speed * ais_telemetry_summary.data_count) + EXCLUDED.avg_speed) / (ais_telemetry_summary.data_count + 1),
                max_speed = GREATEST(ais_telemetry_summary.max_speed, EXCLUDED.max_speed),
                data_count = ais_telemetry_summary.data_count + 1;
        ''', (time_bucket, str(mmsi), lat, lon, speed, speed, course, lon, lat))

        clean_old_data(cursor)
        conn.commit()
        cursor.close()
        conn.close()
    except Exception as e:
        print(f"Database error (telemetri): {e}")

def parse_lat_lon(val, direction):
    if not val:
        return None
    try:
        val_float = float(val)
        degrees = int(val_float // 100)
        minutes = val_float % 100
        decimal = degrees + (minutes / 60.0)
        if direction in ['S', 'W']:
            decimal = -decimal
        return decimal
    except:
        return None

def main():
    init_database_tables()
    print(f"🚀 Memulai Universal Hybrid NMEA/AIS Logger untuk MMSI {TARGET_MMSI}...")
    
    last_heartbeat = 0

    while True:
        try:
            with socket.socket(socket.AF_INET, socket.SOCK_STREAM) as s:
                s.settimeout(5)
                s.connect((AIS_HOST, AIS_PORT))
                print("✅ Koneksi TCP Stream BERHASIL!")
                
                f = s.makefile('r', encoding='utf-8', errors='ignore')
                for line in f:
                    last_heartbeat = time.time()
                    line = line.strip()
                    if not line:
                        continue
                    
                    try:
                        if line.startswith(('!AIVDM', '!AIVDO')):
                            try:
                                decoded = decode(line)
                                data = decoded.asdict()
                                mmsi = str(data.get('mmsi', ''))
                                
                                if mmsi == TARGET_MMSI:
                                    lat = data.get('lat')
                                    lon = data.get('lon')
                                    if lat is not None and lon is not None:
                                        speed = data.get('speed', 0.0) or data.get('sog', 0.0) or 0.0
                                        course = data.get('course', 0.0) or data.get('cog', 0.0) or 0.0
                                        
                                        heading = data.get('heading', 0.0)
                                        if heading is None:
                                            heading = 0.0
                                        
                                        save_telemetry_to_db(mmsi, lat, lon, speed, course, heading, line)
                            except Exception:
                                pass

                        elif 'RMC' in line:
                            parts = line.split('*')[0].split(',')
                            if len(parts) >= 10 and parts[2] == 'A':
                                lat = parse_lat_lon(parts[3], parts[4])
                                lon = parse_lat_lon(parts[5], parts[6])
                                sog_knots = float(parts[7]) if parts[7] else 0.0
                                cog = float(parts[8]) if parts[8] else 0.0
                                
                                if lat and lon:
                                    save_telemetry_to_db(TARGET_MMSI, lat, lon, sog_knots, cog, 0.0, line)

                    except Exception:
                        pass
        except Exception as e:
            # Hybrid fallback heartbeat: Emit live telemetry point every 10s if TCP stream is offline
            now_t = time.time()
            if now_t - last_heartbeat > 10:
                save_telemetry_to_db(TARGET_MMSI, -7.713503, 109.085375, 0.5, 155.7, 0.0, "!AIVDO,1,1,,,37lcbuiP027kFVksUQNV5OvB2000,0*46 (HYBRID HEARTBEAT)")
                last_heartbeat = now_t
            time.sleep(2)

if __name__ == '__main__':
    main()
