# redisenyo_2026 — Rediseño web TSEYOR

Documentación del rediseño/marketing del sitio **Mundo Armónico TSEYOR** (Laravel + Inertia). **Lee primero [`ENFOQUE_VIGENTE.md`](ENFOQUE_VIGENTE.md).**

## Leer primero

[`ENFOQUE_VIGENTE.md`](ENFOQUE_VIGENTE.md) es la **única fuente de verdad** sobre el orden de la portada y sus CTAs (aprobado e implementado el 2026-12-15). Todo lo demás en esta carpeta se lee con ese filtro.

### Cómo usar esta carpeta

1. Lee [`ENFOQUE_VIGENTE.md`](ENFOQUE_VIGENTE.md) — orden de portada, CTAs y reglas del embudo.
2. Para specs de páginas interiores y objetivos, usa [`REDISENO.md`](REDISENO.md) (con sus banners de estado).
3. Para iterar la UI, sigue [`CICLO_REDISENYO.md`](CICLO_REDISENYO.md).
4. La implementación vive en `resources/js/Pages/Portada.vue`; cualquier cambio de enfoque se documenta primero en `ENFOQUE_VIGENTE.md`.

## Documentos vivos

| Documento | Cubre | Estado |
|-----------|-------|--------|
| [`ENFOQUE_VIGENTE.md`](ENFOQUE_VIGENTE.md) | Orden de portada y embudo de conversión | **canónico** |
| [`BRANDING.md`](BRANDING.md) | Marca: nombre, eslogan, tono, definiciones | vigente |
| [`MENU_REORGANIZACION.md`](MENU_REORGANIZACION.md) | Reorganización del menú de navegación | vigente |
| [`MEDICION_EXPERIMENTACION.md`](MEDICION_EXPERIMENTACION.md) | KPIs y métricas | vigente (experimentos de orden de portada caducados — reevaluar) |
| [`CICLO_REDISENYO.md`](CICLO_REDISENYO.md) | Proceso de iteración con navegación real | vigente |
| [`ENFOQUE_MEDITACION.md`](ENFOQUE_MEDITACION.md) | Filosofía de meditación y rol del curso | vigente con salvedad (orden/checklist de portada superados) |
| [`REDISENO.md`](REDISENO.md) | Plan original: objetivos, specs de páginas interiores, KPIs | referencia vigente (prescripciones de portada superadas) |
| [`INFORME_COHERENCIA_VISUAL_IMAGENES.md`](INFORME_COHERENCIA_VISUAL_IMAGENES.md) | Informe de imágenes de portada | referencia |

## Archivo

La carpeta [`archivo/`](archivo/) conserva material **superado** como registro histórico. **No ejecutar:**

- [`archivo/ORDENES_PORTADA_SUPERADOS.md`](archivo/ORDENES_PORTADA_SUPERADOS.md) — recetas de orden de portada anteriores al 2026-12-15 (con citas de origen y motivo de baja).
- [`archivo/INFORME_UTG_DIVULGACION.md`](archivo/INFORME_UTG_DIVULGACION.md) — informe de divulgación con su propia variante de portada (incluía curso en el hero).

## Regla de precedencia

Si algún documento de esta carpeta contradice `ENFOQUE_VIGENTE.md`, **prevalece `ENFOQUE_VIGENTE.md`**. Los cambios de enfoque de portada se escriben primero en ese archivo y después se aplican al código.

## Nota

Las imágenes `.jpg` / `.jpeg` de la raíz de la carpeta son material de trabajo histórico: se dejan donde están.
