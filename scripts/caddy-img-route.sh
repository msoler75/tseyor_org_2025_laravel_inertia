#!/usr/bin/env bash
# Reenvía las imágenes CON parámetros a img.php (sin Laravel, sin cookies).
#
# Uso (requiere sudo):
#   sudo scripts/caddy-img-route.sh
#
# Equivalente a la regla de public/.htaccess para Apache/DreamHost.
# Caddy no lee .htaccess, por eso la regla se replica aquí.
#
# Idempotente: si la regla ya está, sale sin hacer nada.
set -euo pipefail

CONF=/etc/caddy/Caddyfile
STAMP=$(date +%Y%m%d-%H%M%S)
BACKUP="$CONF.bak.$STAMP"

if [ "$(id -u)" -ne 0 ]; then
    echo "Requiere sudo: sudo $0" >&2
    exit 1
fi

if grep -q 'img.php?__ruta' "$CONF"; then
    echo "Ya aplicado — nada que hacer."
    exit 0
fi

cp "$CONF" "$BACKUP"
echo "Backup creado: $BACKUP"

python3 - "$CONF" "$BACKUP" <<'EOF'
import sys

conf, backup = sys.argv[1], sys.argv[2]
old = '''\t\t@imagenes {
\t\t\tpath *.jpg *.jpeg *.png *.webp /ic/*
\t\t\tnot path /imagen/*
\t\t\texpression {query} != ""
\t\t}
\t\trewrite @imagenes /imagen{http.request.uri.path}{query}'''
new = '''\t\t# caddy-img-route.sh: variantes con query → img.php (sin Laravel, sin cookies)
\t\t@imagenes {
\t\t\tpath *.jpg *.jpeg *.png *.webp
\t\t\tnot path /imagen/* /ic/*
\t\t\texpression {query} != ""
\t\t}
\t\trewrite @imagenes /img.php?__ruta={http.request.uri.path}&{query}'''

text = open(backup).read()
if old not in text:
    print("BLOQUE NO ENCONTRADO — revisar Caddyfile a mano.", file=sys.stderr)
    sys.exit(2)
open(conf, "w").write(text.replace(old, new, 1))
print("Regla reemplazada: imágenes con query → img.php")
EOF

if ! caddy validate --config "$CONF" --adapter caddyfile > /tmp/caddy-validate.log 2>&1; then
    echo "VALIDACIÓN FALLIDA — restaurando backup:" >&2
    cat /tmp/caddy-validate.log >&2
    cp "$BACKUP" "$CONF"
    exit 1
fi

caddy reload --config "$CONF" --adapter caddyfile
echo "OK — Caddy recargado."
echo "Verificar:"
echo "  curl -sI 'https://164.68.107.151.sslip.io/almacen/medios/paginas/todos-los-guias.jpg?w=700' | grep -i cache-control"
echo "  (debe salir 'public, max-age=7776000' y NO set-cookie)"
