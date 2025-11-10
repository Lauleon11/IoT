#!/usr/bin/env python3
import argparse
import json
import sys
import time
from datetime import datetime

try:
    import requests
except ImportError:
    print("Instala requests: pip install requests", file=sys.stderr)
    sys.exit(1)

def send_telemetry(base_url: str, api_key: str, device_id: int, metric_key: str, value, recorded_at: str = None, payload: dict = None):
    url = base_url.rstrip('/') + '/api/telemetria'
    headers = {'Content-Type': 'application/json'}
    if api_key:
        headers['X-API-KEY'] = api_key
    body = {
        'deviceId': device_id,
        'metric_key': metric_key,
        'value': value,
        'recorded_at': recorded_at or datetime.utcnow().isoformat() + 'Z',
        'payload': payload or {},
    }
    resp = requests.post(url, data=json.dumps(body), headers=headers, timeout=10)
    if resp.status_code >= 400:
        raise RuntimeError(f"Error {resp.status_code}: {resp.text}")
    return resp.json()

if __name__ == '__main__':
    parser = argparse.ArgumentParser(description='IoT Python SDK: enviar telemetrías al IoT Central')
    parser.add_argument('--base-url', default='http://127.0.0.1:8000', help='Base URL del IoT Central')
    parser.add_argument('--api-key', default='', help='API key (X-API-KEY)')
    parser.add_argument('--device-id', type=int, required=True, help='ID del dispositivo')
    parser.add_argument('--metric', required=True, help='Clave de la telemetría (metric_key)')
    parser.add_argument('--value', required=True, help='Valor (string, número, JSON)')
    parser.add_argument('--payload', default='', help='JSON adicional opcional')
    parser.add_argument('--interval', type=float, default=0, help='Intervalo en segundos para enviar en bucle (0 = una vez)')
    args = parser.parse_args()

    # Parse value/payload as JSON if possible
    val = None
    try:
        val = json.loads(args.value)
    except Exception:
        val = args.value
    extra = None
    try:
        extra = json.loads(args.payload) if args.payload else None
    except Exception:
        print('Payload no es JSON válido, se omitirá', file=sys.stderr)
        extra = None

    def once():
        res = send_telemetry(args.base_url, args.api_key, args.device_id, args.metric, val, payload=extra)
        print(json.dumps(res, ensure_ascii=False))

    if args.interval and args.interval > 0:
        while True:
            once()
            time.sleep(args.interval)
    else:
        once()