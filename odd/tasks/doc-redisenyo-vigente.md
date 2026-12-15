# Tarea: Documentación vigente redisenyo_2026

**Estado**: completado (2026-12-15)
**Ruta**: delegada (writer) — 4+ archivos no triviales → delegated direct.
**Commits**: `9713baf4` feat(portada) · `b646f7c9` docs(redisenyo) — rama `feat/portada-redisenyo-vigente`

## Objetivo

Eliminar divergencias en `redisenyo_2026/`: un documento canónico con el enfoque de portada decidido en esta sesión, archivo de las ideas superadas (no borrado), e índice de la carpeta.

## Contexto de decisión (sesión 2026-12-15)

Se decidió el enfoque de portada tras analizar `resources/js/Pages/Portada.vue` vs el plan (que contenía 2-3 órdenes prescritos en conflicto: REDISENO.md "Orden optimizado", ENFOQUE_MEDITACION.md checklist, INFORME_UTG portada). Implementado en código y validado con build.

## Checklist

- [x] T1 Crear `ENFOQUE_VIGENTE.md` (canónico, precedencia sobre el resto)
- [x] T2 Crear `archivo/ORDENES_PORTADA_SUPERADOS.md` (ideas extraídas + motivo de baja)
- [x] T3 Banner superior + callout inline en `REDISENO.md` y `ENFOQUE_MEDITACION.md`
- [x] T4 Mover `INFORME_UTG_DIVULGACION.md` → `archivo/`
- [x] T5 Crear `README.md` índice de la carpeta (vigente / referencia / archivo)
- [x] T6 Verificación: sin prescripciones activas sin puntero; sin links rotos

## Criterios de aceptación

- Una sola fuente de verdad para orden/CTAs de portada: `ENFOQUE_VIGENTE.md`.
- Ideas superadas archivadas, nunca borradas.
- Documentos vivos intactos salvo banner/callout.
- `grep` de prescripciones de orden en vivo → solo con puntero a ENFOQUE_VIGENTE.

## Evidencia

- T1: `ENFOQUE_VIGENTE.md` (152 líneas); precedencia declarada en línea 3; copy real del código verificado en spot-check padre (pill «A tu ritmo», subcopy manifiesto verbatim).
- T2: `archivo/ORDENES_PORTADA_SUPERADOS.md` (8 ideas con citas y motivo de baja).
- T3: grep: `ENFOQUE_VIGENTE` → REDISENO.md:2, ENFOQUE_MEDITACION.md:2.
- T4: `test ! -e redisenyo_2026/INFORME_UTG_DIVULGACION.md` → OK; git detectó rename 100% en `b646f7c9`.
- T5: `README.md` (42 líneas: vivos / archivo / precedencia).
- T6: verificación writer 1-7 OK + spot-check padre (head leído, grep counts, `ls archivo/`).
- Build portada: `npm run build` → `✓ built in 36.02s` (incluido en `9713baf4`).
- RDD: `assess --base-ref fce39fd7 --committed-only` → risk **medium** (`executable_change`), 8 paths / 901 líneas, `review_due=true` (`slice_budget_reached`) → transición STATUS prescrita ejecutada; review nativo no corre en este runtime (`immutable_review_transport_unsupported`, transport unavailable — sin reintento, `retry_safe: false`).
- Verificación estructural docs (readback padre) ✓; sin cambios PHP → normalizadores N/A.
