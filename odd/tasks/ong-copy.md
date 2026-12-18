# Ong — pase de copy según ideario (redisenyo_2026)

## Objetivo
Endurecer `/ong` (quitar blandura, no vender ayuda no prestada), eliminar
redundancias e incoherencias en `resources/js/Pages/Ong/Index.vue`.

## Contexto
- Revisión pedida por el usuario (2026-12-16): principios, redundancias, incoherencias.
- Directiva: NO reclamar en presente servicios de ayuda material no prestada
  (alimentos, recursos, presencia) — enmarcarlos como FINES con verbos de propósito
  (patrón BRANDING: "promueve... la ayuda humanitaria"; spec §10 "vertiente material y espiritual").
- `/donar` SÍ existe (ruta fallback `{ruta}` → PaginasController@show) — botón se mantiene.
- La caja de estatutos ya dice "estos fines": el marco de fines existía, lo que
  contradicían eran los verbos de las tarjetas.

## Checklist
- [x] T1 — Hero: "ONG sin ánimo de lucro" + "miembros" en P1 (principio REDISENO:1234/42);
       P2 sin el dup "Todos aportamos…" (queda el tagline del voluntariado)
- [x] T2 — Intro misión sin "atender necesidades concretas" → verbos de propósito
- [x] T3 — Ámbitos → fines en infinitivo/promoción (tarjeta 1: "Promover la ayuda…")
- [x] T4 — Proyectos → "Lo que hacemos hoy" con 4 tarjetas reales
       (biblioteca libre descarga, centros/encuentros, cursos, comisiones);
       nav `claves` renombrado (antes decía "Proyectos activos" sin proyectos)
- [x] T5 — CTA final: "Quiero colaborar" → `route('contactos')`
       (antes iba a inscripción al curso); Donar se mantiene (ruta existe)
- [x] T6 — Verificación: npm test 47/47, npm run build

## Criterios de aceptación
- Cero claims de entrega de ayuda material en presente.
- Sin duplicidad ámbitos/proyectos ni "Todos aportamos"×2.
- 47/47 tests + build OK.

## Progreso
- Creado: 2026-12-16 (antes de la primera escritura).
- T1-T6 completados: 2026-12-16.
- Verificación: `npm test` 47/47; `npm run build` ✓ (29.7s);
  greps: 0 "alimentos/Apoyamos/atender", 0 "Proyectos activos/Distintas formas",
  "Quiero colaborar" ×2 ambos a `route('contactos')`.
- Corrección al revisor: `/donar` SÍ existe (ruta fallback `{ruta}` →
  PaginasController@show, final de routes/web.php) — el botón se mantuvo.

## Resultado de revisión (RDD)
- Assess inicial falló (`unassessable`, transitorio) → tratado como due.
- Preflight STATUS (base `70428e44`, 2 archivos, 95 líneas) → consentimiento v3.
- **Outcome: declined** por el usuario (opción 2, `declined_this_candidate`,
  lineage `review-27a075181261d9e4` cancelado, sin registro). Solo este candidato;
  revisiones futuras siguen activas. Entrega: política ordinaria del repo.
- Commit: `27064cff` (rebase sobre `70428e44` que traía "imagenes en filosofia").
