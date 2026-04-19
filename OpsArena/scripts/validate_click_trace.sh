#!/usr/bin/env bash

set -euo pipefail

cd "$(dirname "$0")/.."

COOKIE_FILE="/tmp/opsarena-trace-cookies.txt"
rm -f "$COOKIE_FILE"

html="$(curl -s -c "$COOKIE_FILE" http://127.0.0.1:8001/login)"
csrf="$(printf '%s' "$html" | sed -n 's/.*csrf-token" content="\([^"]*\)".*/\1/p' | head -n 1)"

curl -s \
  -b "$COOKIE_FILE" \
  -c "$COOKIE_FILE" \
  -X POST http://127.0.0.1:8001/activity/click \
  -H "Content-Type: application/json" \
  -H "X-CSRF-TOKEN: $csrf" \
  -H "Accept: application/json" \
  --data '{"event_type":"click","tag":"BUTTON","text":"Teste local válido","path":"/login"}'

echo
tail -n 5 storage/logs/application-trace.txt
