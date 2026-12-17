# QuienesSomos — pase de copy según ideario (redisenyo_2026)

## Objetivo
Eliminar redundancias, reforzar CTAs y añadir la sección de testimonios en
`resources/js/Pages/QuienesSomos/Index.vue`, siguiendo `redisenyo_2026/BRANDING.md`
y el spec `/quienes-somos` de `REDISENO.md` (líneas 477-760).

## Contexto
- Propuestas entregadas y aprobadas por el usuario (2026-12-16).
- Directiva: **B1 (ONG sin ánimo de lucro) debe ir en un texto principal, no solo chip.**
- Testimonios: el usuario confirmó que los de su base de datos son reales → se incluyen.
- Fuente de testimonios: hardcodeados en `CursosController::testimonios()` (15 items).

## Checklist
- [x] T1 — Extraer testimonios a `app/Services/Testimonios.php` compartido
       (CursosController + closure `/quienes-somos`)
- [x] T2 — A: redundancias (A1 FAQ1 sin triple cola, A2 h3 blog "Últimas entradas",
       A3 caja final 2→1 párrafo sin cliché)
- [x] T3 — B: propuesta de valor (B1 ONG en párrafo hero + chip, B2 caja hero
       origen estelar, B3 chips nuevos, B4 CTAs hero, B5 +40 años Chac-Mool,
       B6 nota membresía + botón biblioteca)
- [x] T4 — Sección Testimonios (3 tarjetas) entre donde-estamos y preguntas,
       con transiciones reencadenadas y entrada en nav `claves`
- [x] T5 — Verificación: `php -l`, `npm test` (47/47), `npm run build`
- [x] T6 — Commit convencional en español + push + RDD assess

## Criterios de aceptación
- Sin duplicidad de "sin líderes/jerarquías/dogmas" en el hero.
- ONG sin ánimo de lucro en el párrafo principal del hero.
- Testimonios reales renderizados desde fuente única.
- 47/47 tests + build OK.

## Progreso
- Creado: 2026-12-16 (antes de la primera escritura de código).
- T1-T6 completados: 2026-12-16.
- Verificación: `php -l` (3 archivos) OK; `npm test` 47/47; `npm run build` ✓ (28.9s).
- RDD assess: `medium` / `under_budget` / `review_due: false` (sin ceremonia de review).
- Commit: `19a648e9` — `feat(quienes-somos): pase de copy segun ideario — ONG en texto principal, CTAs y testimonios reales` (push `86a97a87..19a648e9`).
