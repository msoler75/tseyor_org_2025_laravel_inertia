#!/usr/bin/env bash
# Agrega cabeceras Cache-Control al sitio principal de producción y recarga Caddy.
#
# Uso (requiere sudo):
#   sudo scripts/caddy-cache-headers.sh
#
# Qué hace:
#   1. Backup de /etc/caddy/Caddyfile con marca de fecha.
#   2. Inserta en el bloque del sitio (164.68.107.151.sslip.io):
#        /build/*   → public, max-age=31536000, immutable  (nombres con hash ✓)
#        /fonts/*   → public, max-age=86400                (1 día)
#        /almacen/* → public, max-age=86400                (1 día; puede regenerarse)
#   3. `caddy validate` — aborta sin tocar nada si la config queda inválida.
#   4. `caddy reload` (admin API en localhost:2019).
#
# Idempotente: si las cabeceras ya están, sale sin hacer nada.
set -euo pipefail

CONF=/etc/caddy/Caddyfile
SITE='164.68.107.151.sslip.io {'
STAMP=$(date +%Y%m%d-%H%M%S)
BACKUP="$CONF.bak.$STAMP"

if [ "$(id -u)" -ne 0 ]; then
    echo "Requiere sudo: sudo $0" >&2
    exit 1
fi

if grep -q 'header /build/\* Cache-Control' "$CONF"; then
    echo "Ya aplicado — nada que hacer."
    exit 0
fi

cp "$CONF" "$BACKUP"
echo "Backup creado: $BACKUP"

awk -v site="$SITE" '
    $0 == site {
        print
        print "    # caddy-cache-headers (scripts/caddy-cache-headers.sh, " strftime("%Y-%m-%d") ")"
        print "    header /build/* Cache-Control \"public, max-age=31536000, immutable\""
        print "    header /fonts/* Cache-Control \"public, max-age=86400\""
        print "    header /almacen/* Cache-Control \"public, max-age=86400\""
        next
    }
    { print }
' "$BACKUP" > "$CONF"

if ! caddy validate --config "$CONF" --adapter caddyfile > /tmp/caddy-validate.log 2>&1; then
    echo "VALIDACIÓN FALLIDA — restaurando backup:" >&2
    cat /tmp/caddy-validate.log >&2
    cp "$BACKUP" "$CONF"
    exit 1
fi

caddy reload --config "$CONF" --adapter caddyfile
echo "OK — Caddy recargado con Cache-Control."
echo "Verificar con:"
echo "  curl -sI https://164.68.107.151.sslip.io/build/assets/app-DtHOYtcf.css | grep -i cache-control"
