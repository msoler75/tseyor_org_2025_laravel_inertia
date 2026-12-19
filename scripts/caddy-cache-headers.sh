#!/usr/bin/env bash
# TTLs de caché para assets estáticos de producción.
#
# Uso (requiere sudo):
#   sudo scripts/caddy-cache-headers.sh
#
# Reglas:
#   /build/*   → public, max-age=31536000, immutable (nombres con hash ✓)
#   /fonts/*   → public, max-age=31536000, immutable (los woff2 llevan hash
#                de contenido desde scripts/self-host-fonts.py)
#   /almacen/* → public, max-age=7776000 (90 días; el flujo del proyecto
#                renombra la imagen al reemplazarla — portada_2027, etc.)
#
# Idempotente: si ya está con los valores nuevos, sale sin hacer nada.
# Si encuentra la versión vieja (1d), la actualiza en su sitio.
set -euo pipefail

CONF=/etc/caddy/Caddyfile
STAMP=$(date +%Y%m%d-%H%M%S)
BACKUP="$CONF.bak.$STAMP"

if [ "$(id -u)" -ne 0 ]; then
    echo "Requiere sudo: sudo $0" >&2
    exit 1
fi

# ¿Ya con los TTLs nuevos?
if grep -q 'header /fonts/\* Cache-Control "public, max-age=31536000' "$CONF" \
   && grep -q 'header /almacen/\* Cache-Control "public, max-age=7776000"' "$CONF"; then
    echo "Ya aplicado — nada que hacer."
    exit 0
fi

cp "$CONF" "$BACKUP"
echo "Backup creado: $BACKUP"

if grep -q 'header /fonts/\* Cache-Control' "$CONF"; then
    # Upgrade desde la versión1d
    sed -i \
        -e 's|header /fonts/\* Cache-Control "public, max-age=86400"|header /fonts/* Cache-Control "public, max-age=31536000, immutable"|' \
        -e 's|header /almacen/\* Cache-Control "public, max-age=86400"|header /almacen/* Cache-Control "public, max-age=7776000"|' \
        "$CONF"
    echo "TTLs actualizados: fonts1y immutable, almacen90d."
else
    # Instalación fresca
    SITE='164.68.107.151.sslip.io {'
    awk -v site="$SITE" '
        $0 == site {
            print
            print "    # caddy-cache-headers (scripts/caddy-cache-headers.sh, " strftime("%Y-%m-%d") ")"
            print "    header /build/* Cache-Control \"public, max-age=31536000, immutable\""
            print "    header /fonts/* Cache-Control \"public, max-age=31536000, immutable\""
            print "    header /almacen/* Cache-Control \"public, max-age=7776000\""
            next
        }
        { print }
    ' "$BACKUP" > "$CONF"
    echo "Reglas insertadas."
fi

if ! caddy validate --config "$CONF" --adapter caddyfile > /tmp/caddy-validate.log 2>&1; then
    echo "VALIDACIÓN FALLIDA — restaurando backup:" >&2
    cat /tmp/caddy-validate.log >&2
    cp "$BACKUP" "$CONF"
    exit 1
fi

caddy reload --config "$CONF" --adapter caddyfile
echo "OK — Caddy recargado."
echo "Verificar:"
echo "  curl -sI https://164.68.107.151.sslip.io/fonts/google-JTUSjIg1_i6t8kCHKm459Wlhyw.woff2 | grep -i cache-control"
echo "  curl -sI 'https://164.68.107.151.sslip.io/almacen/medios/portada/portada_2027_small.jpeg?w=1600' | grep -i cache-control"
