# Informe de performance — Portada

> Auditoría de solo lectura. Fecha: 2026-12-18. Objetivo: velocidad ultrasónica
> de la portada. Producción: `https://164.68.107.151.sslip.io`.

## 1. Mediciones de referencia (producción)

| Métrica | Valor | Nota |
|---|---|---|
| TTFB HTML (frío) | **4.43 s** | primera visita tras inactividad |
| TTFB HTML (cálido) | **0.37 – 0.79 s** | mediciones repetidas |
| TTFB asset estático (CSS) | **0.028 s** | red/server estáticos sanos |
| HTML total | 44.5 KB (11.2 KB gz) | gzip de nginx activo ✓ |
| Shell renderizado | **vacío** | solo JSON Inertia, cero HTML SSR |
| JS crítico portada | **1.58 MB (530 KB gz)** | 22 archivos, verificado en manifest |
| CSS crítico | 395 KB (62 KB gz) | incluye 64 KB de md-editor |

Métricas Lighthouse (score, FCP, LCP, TBT, CLS, peso): ver §7 (baseline local).

## 2. Cuellos de botella (ordenados por impacto)

### 2.1 SSR activado sin servicio — la palanca más grande (HIGH)
- `config/inertia.php:24` → `enabled => true`; cada request hace
  `POST http://127.0.0.1:13714/render` (`Ssr/HttpGateway.php`).
- Puerto **13714 no escucha** (verificado `ss -tlnp`); la excepción se traga →
  shell vacío → el FCP espera los 1.58 MB de JS.
- Producción también sirve shell vacío (HTML medido: `id="app"` solo con JSON).
- El bundle SSR (`bootstrap/ssr/ssr.js`) pesa **2.88 MB** (jsdom) → si se
  levanta el servicio, cobra TTFB por render.

### 2.2 `vendor-markdown` en el camino crítico (HIGH)
- `manifest.json`: `app.js → imports: [..., "_vendor-markdown-CS30gfXs.js"]`.
- Chunk de **825 KB + 64 KB CSS** (md-editor-v3, CodeMirror, lezer, showdown)
  en una página que nunca abre un editor.
- Causa raíz: `vite/preload-helper` cayó dentro del chunk por `manualChunks`
  (`vite.config.js:76-79`); el entry lo importa estáticamente → se arrastra todo.
- `TipTapEditor.vue:130` ya usa `import('md-editor-v3')` dinámico ✓.
- Costo: **~294 KB gz** en el primer viaje.

### 2.3 Precache PWA de 4.6 MB en la primera visita (HIGH)
- `tseyor-sw.js`: `precacheAndRoute` con **~359 archivos / ~4.6 MB**
  (`globPatterns` sin exclusiones, `vite.config.js:297`).
- Incluye CSS de admin, tiptap, md-editor… en paralelo con hero + imágenes.

### 2.4 Fuentes render-blocking de terceros (MEDIUM)
- `app.blade.php:57,59`: Google Fonts **y** Bunny Fonts en `<head>`,
  ~20-30 archivos de dos CDNs, sin `preload`, sin auto-hospedaje.

### 2.5 Iconify en runtime (MEDIUM)
- Solo `@iconify/vue` (sin `@iconify-json/*`): ~12 iconos del layout se piden
  a `api.iconify.design` en cada carga (NavBar, GlobalSearch con 3 colecciones).

### 2.6 Pipeline de imágenes con fugas (MEDIUM)
- `Image.vue` renderiza fragment sin `$attrs` → el `loading="lazy"` de
  `Portada.vue:72,156` **se descarta**.
- `rootMargin: 3000px` → casi eager; doble request (placeholder + real);
  variantes por PHP/GD en cache miss (`ImagenesController`).
- `Biblioteca_Tseyor_2027.jpg`: 1.08 MB de origen con `quality=90, scale=1.8`.

### 2.7 Sin `.gz` precomprimidos para `public/build` (MEDIUM)
- `vite.config.js:524`: el filtro solo cubre `bootstrap/ssr/` → 0 `.gz` en
  build. HTML sí llega gzipeado (medido) — verificar assets.

### 2.8 Payload de props inflado (LOW-MEDIUM)
- 24 entradas (usa 6), 20 audios (usa ~1), 75 paths de imágenes (usa 6).
- `DiskUtil.php:116-127`: escaneo de directorio + `mimeType()`×75 **por request**.

### 2.9 Ruido de arranque (LOW)
- GA inyectado al arrancar JS (`app.js:144`); **56 `console.log` en prod**
  (`drop_console` inerte: `terserOptions` con `minify: esbuild`, `vite.config.js:46`);
  `__VUE_PROD_HYDRATION_MISMATCH_DETAILS__: true` (`:531`).

## 3. Lo que NO es problema
- ~5 queries SQL (3 con cache 24h); componente Portada (36 KB); carousels
  fuera del grafo de la portada; HTML ligero y gzipeado; assets estáticos (28 ms).

## 4. Plan de fixes por ROI (etapas, con medición) — EJECUTADO

| Etapa | Fix aplicado | Commit |
|---|---|---|
| 1 | **SSR levantado de verdad** (no deshabilitado): `php artisan inertia:start-ssr` corriendo en :13714 + `@reboot` en crontab para sobrevivir reinicios | (operativo, sin código) |
| 2 | `preload-helper` → chunk `components-pack` en `manualChunks` (`vite.config.js`) — vendor-markdown (825 KB) fuera del critical path | `dd1581db` |
| 3 | Precache PWA con `globIgnores` (editor/admin) — 4.63 MB → 2.55 MB | `ce6645b9` |
| 4 | Fuentes auto-hospedadas (`scripts/self-host-fonts.py` → `public/fonts/` + `resources/css/fonts.css`) + preload de 4 críticas; se eliminan las 2 hojas render-blocking de Google/Bunny del `<head>` | `597020ca` |

## 5. Metodología de medición
- **Lighthouse CLI** (Chrome for Testing vía puppeteer) contra `https://164.68.107.151.sslip.io`
  (este box ES el server: Caddy sirve `/home/dev_901/tseyor/public` — A/B real sobre lo desplegado).
- Métricas: Performance score, FCP, LCP, TBT, CLS, SI, byte weight. Throttling simulado por defecto.
- Corridas: baseline ×1, etapas 1-3 ×1, etapa 4 ×3 (mediana; el TBT varía ±400 ms por
  carga de la máquina — opencode + qdrant + RAG corren en este box).

## 6. Estado de despliegue
- Sin CI/workflows: el árbol local ES producción (Caddy → PHP-FPM sobre este working tree).
  Cada build quedó visible inmediatamente.

## 7. Registro de métricas Lighthouse

| Etapa | Score | FCP | LCP | TBT | SI | Peso |
|---|---|---|---|---|---|---|
| Baseline | 28 | 5,370 ms | 8,912 ms | 2,925 ms | 8,741 ms | 1,246 KB |
| Fix 1 (SSR) | 34 | 3,920 ms | 15,205* | 1,651 ms | 7,292 ms | 4,266 KB* |
| Fix 2 (markdown) | 35 | 3,375 ms | 13,813* | 2,080 ms | 6,505 ms | 3,958 KB* |
| Fix 3 (PWA) | 38 | 2,534 ms | 13,879* | 2,245 ms | 6,126 ms | 3,961 KB* |
| Fix 4 (fuentes) | **41** | **1,985 ms** | 13,113* | 2,015 ms | **5,224 ms** | 3,965 KB* |

**Acumulado: FCP 5,370 → 1,985 ms (−63%) · Score 28 → 41 (+46%) · SI 8,741 → 5,224 ms (−40%).**

\* El LCP y el peso total suben tras el Fix 1 porque con SSR renderizado la **imagen hero de 3.2 MB
empieza a descargar desde el HTML** y domina el LCP bajo throttling (antes el shell vacío pintaba
texto primero). Es el cuello de botella que el usuario ya conocía — queda fuera de este alcance,
pero ahora es **el** techo de LCP: comprimirla (webp/avif, responsive) es el siguiente salto.

### Lecciones del camino
- **SSR exige `npm run build-all` (cliente + SSR) y reiniciar el servicio** (`inertia:stop-ssr` +
  `inertia:start-ssr`): `npm run build` solo reconstruye el cliente. Un bundle SSR stale pinta
  markup viejo → `Hydration completed but contains mismatches` → las imágenes `absolute inset-0`
  de las tarjetas escapan de su contenedor y tapan la página (bug reportado y resuelto el
  18-dic: reconstruir `bootstrap/ssr/ssr.js` + reiniciar :13714).
- `manualChunks` en vite 8/rolldown: el nombre nuevo para un id virtual (`\0vite/preload-helper.js`)
  se **ignora**; asignarlo a un chunk **existente** (`components-pack`) sí funciona.
- `modulePreload: false` NO elimina el wrapper `__vitePreload`.
- Google css2 con UA moderno sirve fuentes variables: un woff2 por subset cubre todos los pesos
  (mismo URL para 300/700 es comportamiento oficial, no bug).
- El TBT de Lighthouse en esta caja es ruido (carga de opencode/qdrant/RAG); usar FCP/SI como
  señales primarias y repetir corridas sospechosas.
