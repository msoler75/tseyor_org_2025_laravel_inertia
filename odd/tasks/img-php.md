# img.php — resize de imágenes sin Laravel (Fase1 producción)

## Objetivo
Sacar Laravel (framework + sesión + cookies + Inertia +1 query MySQL) del
camino de las imágenes con parámetros (?w=…), que son la mayoría de requests
(vía Image.vue). Script liviano + bypass estático en .htaccess.

## Contexto
- Producción: tseyor.org en DreamHost (Apache). Este box = espejo (Caddy).
- Hallazgo: cada imagen con ?w= paga Laravel completo + emite2 cookies que el
  navegador devuelve en la siguiente imagen (ciclo sesión-por-imagen).
- Aprobado por el usuario: img.php con núcleo compartido; subdominio
  cookieless queda para después; .htaccess de acceso directo también.

## Decisiones de diseño
1. **Núcleo compartido** `app/Support/ImagenResize.php` (sin dependencias de
   Laravel salvo Intervention vía composer): lo usan img.php (standalone) y
   ImagenesController (ruta Laravel, queda para compatibilidad). MISMA
   transformación → mismas variantes byte-a-byte.
2. **`public/img.php`**: valida `__ruta` (whitelist /almacen/ + extensión +
   realpath confinado), normaliza parámetros (w/h/mw/mh≤4096, q1-100,
   sharp0-100, fmt whitelist, cover/crop/contain) — además corta el vector de
   cache-busting con parámetros basura (hoy md5 incluye parámetros crudos).
   Headers: max-age90d + If-Modified-Since/304 + nosniff, NUNCA Set-Cookie.
3. **Enrutado**:
   - Caddy (espejo): rewrite imagen+query → /img.php?__ruta={path}&{query}
     (script elegido por terminar en .php → php_fastcgi lo ejecuta; la ruta
     original viaja en __ruta porque rewrite cambia REQUEST_URI).
   - Apache (DreamHost): misma idea con %{REQUEST_URI} + QSA en public/.htaccess.
   - Sin query → sirve Apache/Caddy estático (0 PHP). /imagen/* y /ic/*
     quedan como antes (compatibilidad).
4. **Cache**: mismo directorio storage/framework/image_cache y MISMA clave
   (md5(abs+serialize(params-normalizados))) → las variantes conocidas
   reutilizan lo ya generado.

## Riesgos controlados
- Byte-a-byte comparado contra la ruta Laravel vieja (golden capture previo).
- Comportamiento nuevo: solo-parámetros-desconocidos (?v=1) sirve el original
  en vez de generar webp q70 innecesario (mejor, documentado).
- /ic/* con query: servido estático (antes iba a Laravel y probablemente404).

## Checklist
- [ ] Golden capture (sha256 de6 URLs vía ruta Laravel actual)
- [ ] Núcleo ImagenResize + refactor ImagenesController
- [ ] public/img.php + public/.htaccess
- [ ] Comparación byte-a-byte + headers + timing miss/hit
- [ ] CLI test + npm test + commit
- [ ] scripts/caddy-img-route.sh (sudo) para el espejo
- [ ] Verificación end-to-end con el usuario en tseyor.org tras deploy

## Progreso
- Creado: 2026-12-19 (antes de la primera escritura).
- Commits: pendientes.

## Resultados (2026-12-19)
- Paridad byte-a-byte: variante regenerada por img.php = sha256 idéntico
  al de la ruta Laravel (1ecf2b6f… en w=584&h=450).
- Timing (generación): img.php219ms vs Laravel608ms → **2.8× más rápido**;
  cache-hit22ms.
- Headers: max-age7776000 + nosniff, **cero Set-Cookie** (cookieless ✓).
- Seguridad: traversal /almacen/../.env →404, /etc/passwd →404,
  parámetro basura (?zzz=1) → sirve el original (documentado: la ruta Laravel
  vieja generaba webp q70 innecesario para eso).
- Comportamiento nuevo documentado: solo-parámetros-desconocidos sirve el
  original; /ic/* con query pasa a servirse estático (antes iba a Laravel).
- Tests: CLI + HTTP + npm47/47 + lint ✓.
- Cache: se limpia la clave vieja (parámetros crudos) — regeneración única.
- Pendiente usuario: `sudo scripts/caddy-img-route.sh` en el espejo y deploy
  a DreamHost (public/img.php + public/.htaccess + app/Support + controller).

## Commits
- pendiente
