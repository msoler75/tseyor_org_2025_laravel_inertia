# Performance — Portada (auditoría y optimización por etapas)

## Objetivo
Velocidad ultrasónica de carga de la portada. Auditoría de solo lectura + fixes
por ROI (1→4) con medición tipo Lighthouse antes/después de cada punto.

## Contexto
- Auditoría pedida por el usuario (2026-12-18): factores además de la imagen hero.
- Producción: https://164.68.107.151.sslip.io (solo lectura, sin SSH).
- Medición A/B local: Caddy en https://localhost (mismo box, deltas válidos).
- Restricción: sin credenciales/SSH; producción intocable.

## Checklist
- [x] T0 — Informe completo en `redisenyo_2026/informe-performance-portada.md`
- [x] T1 — Harness Lighthouse (Chrome for Testing + npx lighthouse) + baseline (score 28, FCP 5,370 ms)
- [x] T2 — Fix SSR: servicio LEVANTADO en :13714 + crontab @reboot (opción "levantar" > "deshabilitar")
       + medir → FCP 3,920 ms
- [x] T3 — Fix vendor-markdown: preload-helper → components-pack (chunk existente; los nombres
       nuevos para ids virtuales se ignoran en vite 8/rolldown) + medir → FCP 3,375 ms
- [x] T4 — Fix precache PWA: globIgnores (admin/editor/tiptap/codemirror) 4.63→2.55 MB + medir → FCP 2,534 ms
- [x] T5 — Fix fuentes: scripts/self-host-fonts.py + fonts.css + preload ×4, se quitan Google/Bunny
       del head + medir → FCP 1,985 ms, score 41
- [x] T6 — Verificación: npm test 47/47 en cada etapa + build ✓ + informe actualizado

## Criterios de aceptación
- Cada fix en su propio commit work-unit, verificado (test+build). ✓
- Métricas Lighthouse comparativas (baseline vs cada etapa) en el informe. ✓
- Sin regresiones funcionales (47/47). ✓

## Resultado final
- **FCP 5,370 → 1,985 ms (−63%) · Score 28 → 41 · SI −40%** (serie completa en informe §7).
- LCP queda dominado por la imagen hero de 3.2 MB (conocido, fuera de alcance) — siguiente salto.

## Progreso
- Creado: 2026-12-18 (antes de la primera escritura).
- Commits: `dd1581db` (markdown), `ce6645b9` (PWA), `597020ca` (fuentes) + docs.
- Medición: baseline `lh-0-baseline.json`; etapas `lh-1..4*.json` en /tmp/opencode/.

## Segunda ronda — priorización de la primera pantalla (2026-12-18)
- [x] T7 — Image.vue: rootMargin por defecto3000px →200px: las imágenes
       below-fold solo se piden al acercarse (biblioteca369KB etc. dejan de
       competir con el hero). Verificado: sin scroll, solo se pide la guía
       (que está en pantalla); verificación de que `loading="lazy"` y clases
       SÍ se aplican en runtime (Vue3.5) — el reporte original de attrs
       perdidos no se cumple, no hizo falta tocar $attrs.
- [x] T8 — `content-visibility:auto` + `contain-intrinsic-size:auto 700px`
       en las9 secciones below-fold (.seccion-diferida): el navegador salta
       su render fuera de pantalla (SI) sin sacarlas del HTML (SEO).
       Verificado con scroll real: todo se renderiza (imgs12/12…), capturas
       full-page en blanco = artefacto de captura, no del usuario.
- [x] T9 — Service Worker diferido a `load`: el precache (~2.5MB) no compite
       en la primera visita. Verificado: "✅ Service Worker registrado" tras
       load + registro directo OK (el fetch del sw no aparece en CDP — los
       probes por requests son ciegos a SW; usar getRegistrations/consola).
- Verificación: npm test47/47, build-all (cliente+SSR sincronizados —
  OJO: editar Portada.vue exige build-all, no solo build, o hay mismatch),
  CLS0, sin errores de consola.
- Lighthouse local (throttled, caja cargada): SI3.889→3.009; LCP ruidoso
  (varía ±1s entre corridas) — la validación final es el Lighthouse del
  usuario sin throttling.

## T10 — Revert rootMargin + sweep loading=lazy (2026-02-19)
- Usuario cuestionó el pase3000→200 (investigación pedida). Conclusión:
  con loading=lazy nativo activo, el browser gatesa bytes con umbral por
  CONEXIÓN (más ventaja en lentas) — un margin fijo de200 pisaba esa
  política y hacía llegar imágenes tarde en móvil. La competencia inicial
  ya la resuelven cv:auto + preload hero + SW tras load.
- Revert a "3000px 0px 3000px 0px" + sweep: loading="lazy" en los28 usos
  de <Image> que lo tenían sin (22 archivos;30/30 total ahora ✓).
- Probe final: src seteado en reposo (prefetch preparado), cv:auto activo,
  demora de imagen al llegar0ms, CLS0, iconify0, sin errores.
- build-all + SSR restart (los templates cambiaron) +47/47.

## T11 — rootMargin: A/B datos-driven3000 vs200 vs1000 (2026-02-19)
- El revert a3000+a1dab3f3 bajó el score del usuario97→92 (y local59→44):
  con src seteado en la primera carga, las imágenes below-fold entran en el
  umbral de lazy del browser (~viewport+1250) y COMPITEN con el hero
  (duración de descarga del hero:3.010ms en su corrida; probe: biblioteca
  pedida a los1ms del load). SI2.5 = peor de su histórico (1.6-1.8).
- Solución intermedia: rootMargin=1000px (~1 pantalla de lead). A/B local
  mismo harness:200=(59, FCP1874, SI3009) |3000=(44, FCP2161, SI3762) |
  **1000=(60, FCP1840, SI2609)** — mejor en todas.
- Probe1000: biblioteca pedida a2.9s (fuera de la ventana crítica) con
  demora0ms al llegar ✓, CLS0, iconify0,47/47.
- Sweep de loading=lazy conservado (inerte con margins≤1000 — el src-set
  gobierna — e higiene correcta por si se toca el margen de nuevo).

## T12 — TTLs de caché largos (2026-02-19)
- Audit del usuario: "tiempos de caché eficientes — ahorro120KiB" (todo a1d).
  Lighthouse NO usa umbral fijo: calcula probabilidad de re-visita dentro
  del TTL (deciles UMA:168h=7d,8760h=1y) — más largo = mejor score.
- Cambios: (1) self-host-fonts.py nombra los woff2 de bunny con hash de
  CONTENIDO (bunny-…-6f0c09ba.woff2) → seguros con immutable; (2) script
  caddy actualizado: /fonts→1y immutable, /almacen→90d (flujo del proyecto
  renombra al reemplazar: portada_2027, Biblioteca_Tseyor_2027), con ruta
  de upgrade sed1d→nuevos + validate antes de reload (probado en copia:
  Valid configuration); (3) reservas métricas restauradas (corrí una vez con
  python sin fontTools y se perdieron — re-corrido con venv ✓30+8).
- Pendiente: usuario ejecuta `sudo scripts/caddy-cache-headers.sh` y re-mide.
