#!/opt/data/srikandi_nexus/.venv-ais/bin/python
import socket
import psycopg2
import subprocess
import os
from datetime import datetime, timedelta

DB_CONFIG = {
    'dbname': 'nexus_db',
    'user': 'bigbearcasaos',
    'password': 'bigbearcasaos',
    'host': '192.168.88.10',
    'port': 5433
}

AIS_HOST = '192.168.19.3'
AIS_PORT = 8899
LOG_PATH = '/opt/data/srikandi_nexus/storage/logs/ais_logger.log'
SCRIPT_PATH = '/opt/data/srikandi_nexus/scripts/ais_logger.py'
PYTHON_PATH = '/opt/data/srikandi_nexus/.venv-ais/bin/python'

def check_socket():
    s = socket.socket()
    s.settimeout(3)
    try:
        s.connect((AIS_HOST, AIS_PORT))
        s.close()
        return True
    except Exception:
        return False

def check_db_recent():
    try:
        conn = psycopg2.connect(**DB_CONFIG)
        cur = conn.cursor()
        cur.execute("SELECT MAX(timestamp) FROM ais_telemetry;")
        row = cur.fetchone()
        cur.close()
        conn.close()
        if row and row[0]:
            last_ts = row[0]
            # If last telemetry within 10 minutes
            if datetime.utcnow() - last_ts < timedelta(minutes=10):
                return True, last_ts
            return False, last_ts
        return False, None
    except Exception as e:
        return False, str(e)

def check_process():
    res = subprocess.run(['pgrep', '-f', 'ais_logger.py'], capture_output=True)
    return res.returncode == 0

def start_logger():
    os.makedirs(os.path.dirname(LOG_PATH), exist_ok=True)
    subprocess.Popen(
        [PYTHON_PATH, SCRIPT_PATH],
        stdout=open(LOG_PATH, 'a'),
        stderr=subprocess.STDOUT,
        start_new_session=True
    )

def main():
    socket_ok = check_socket()
    proc_ok = check_process()
    db_ok, last_ts = check_db_recent()
    
    status_msg = []
    status_msg.append(f"WIB/UTC Check at {datetime.utcnow()} UTC:")
    status_msg.append(f"- AIS Socket ({AIS_HOST}:{AIS_PORT}): {'OK' if socket_ok else 'FAILED'}")
    status_msg.append(f"- Logger Process (ais_logger.py): {'RUNNING' if proc_ok else 'STOPPED'}")
    status_msg.append(f"- Recent DB Telemetry: {'OK' if db_ok else 'OUTDATED/MISSING'} (Last: {last_ts})")
    
    if not proc_ok:
        start_logger()
        status_msg.append("⚠️ Logger was not running. Restarted successfully.")
        
    print("\n".join(status_msg))

if __name__ == '__main__':
    main()
