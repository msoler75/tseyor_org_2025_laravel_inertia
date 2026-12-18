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
- Commits: `b5ba20fa` (markdown), `58d86921` (PWA), `78e4c7dd` (fuentes) + docs.
- Medición: baseline `lh-0-baseline.json`; etapas `lh-1..4*.json` en /tmp/opencode/.
