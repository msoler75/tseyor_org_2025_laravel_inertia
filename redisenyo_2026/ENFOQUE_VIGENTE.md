# Enfoque vigente — Portada y embudo de conversión

Enfoque aprobado el **2026-12-15** en sesión de trabajo e implementado en `resources/js/Pages/Portada.vue` (build validado). **Este documento es la única fuente de verdad sobre el orden de la portada y sus CTAs.** Tiene precedencia sobre cualquier prescripción contradictoria de la carpeta `redisenyo_2026/`; todo cambio de enfoque se escribe aquí primero y después se aplica al código.

## Reglas de oro (quick path)

1. **Embudo de nicho, no captación máxima:** no se maximizan leads; el recorrido filtra por resonancia. El curso tiene coste por inscrito: la meta es inscripción cualificada.
2. **KPI primario:** clic de inscripción al curso (`inscripcion_click`) → Curso Holístico.
3. **Orientar antes que pedir:** nunca se pide inscripción sin contexto. Orientar a mitad de página sí; pedir la decisión al final.
4. **El hero no tiene CTA de curso:** la banda intermedia orienta («el curso existe»), el manifiesto final pide la decisión.
5. **Eventos primero en el hero:** el tráfico social busca eventos → **Eventos** es el CTA primario del hero. Si `hayProximosEventos=false`, **Biblioteca** toma el estilo primario.
6. **Guías Estelares fijo en posición 3, sí o sí:** el origen extraterrestre se conoce ANTES de proponer cualquier práctica.
7. **Meditación solo tras el contexto completo (posición 7):** ninguna propuesta de acción antes de entender qué es TSEYOR y de dónde viene el material.

## Principios del embudo

| Principio | Decisión |
|-----------|----------|
| Embudo de nicho | No maximizar leads. El recorrido filtra por resonancia; la inscripción cualificada al curso es la meta (coste por inscrito del curso tutelado). |
| KPI primario | `inscripcion_click` → Curso Holístico. Todo lo demás es soporte de ese clic o retención. |
| Orientar vs. pedir | Orientar en secciones intermedias («el curso existe»); pedir solo al final. Nunca pedir inscripción antes de que exista contexto. |
| Hero sin CTA de curso | Debate abierto resuelto en práctica: el hero no contiene CTA de curso. El manifiesto final es el lugar de la decisión. |
| Guías en posición 3 | Regla fija: el diferencial extraterrestre debe conocerse ANTES de cualquier práctica. Si se descubre después, recontextualiza lo ya vivido y genera sensación de cebo/engano. Sustituye la nota de `REDISENO.md:556` («presentar Guías después de identidad/comunidad»). |
| Meditación tras contexto | Sin propuestas de acción antes de que el visitante entienda qué es TSEYOR y de dónde viene el material. Por eso Medita está en la posición 7. |
| Escalera narrativa | Cada sección cierra la duda que la anterior abrió: Origen → Método → Institución/Personas → Práctica → Recursos → Caminos → Objeciones → Retención → Decisión. |

## Orden vigente de la portada

Orden actual de `resources/js/Pages/Portada.vue` (11 bloques):

| # | Sección | Función | Por qué aquí |
|---|---------|---------|--------------|
| 1 | **Hero** — banner panorámico con texto superpuesto (sin tarjeta): «MUNDO ARMÓNICO / TSEYOR» + «Comunicación con los Guías Estelares, autoconocimiento y Sociedades Armónicas.»; CTAs: **Eventos** (primario, solo si hay próximos) + **Biblioteca** (secundario; primario si no hay eventos) | Identidad en 5 s + primer clic | El tráfico social llega buscando eventos; el menú es demasiada fricción. Sin «Sigue explorando» (navegación, no conversión) y **sin CTA de curso**. |
| 2 | **Barra de datos** (+40 años, miembros, libros, comunicados, audios) | Prueba social inmediata | Refuerza la promesa del hero antes de profundizar. |
| 3 | **Guías Estelares** (CTAs a `/guias` y `/comunicados`) | El diferencial ET | Explica la afirmación del hero y mitiga escepticismo («sin dogmas», «más de 40 años»). Posición fija: origen ANTES de cualquier práctica. |
| 4 | **Filosofía** («Las enseñanzas que nos transmiten») | Método de verificación | Tarjetas aligeradas (imagen h-40 + título + «Saber más»). Botón «Ver nuestra filosofía» → `/filosofia`. |
| 5 | **Biblioteca Tseyor** (pill «Descarga libre») | Contenido = investiga por tu cuenta | Renombrada y movida aquí (antes ocupaba el sitio de la ONG). El pill no es H2 para evitar tartamudeo. |
| 6 | **Comunidad** («Un camino que se recorre acompañado») | Confianza humana | Fotos reales de personas = contenido de mayor valor de confianza. |
| 7 | **Medita ahora** (reproductor en página; chips «Más meditaciones» + «Radio TSEYOR 24h») | Primera práctica | Solo tras contexto completo. Sin chip «Biblioteca de audios» (duplicaba la sección 5). |
| 8 | **Banda** — pill «Dos caminos» + H2 **«Por dónde empezar»**: **Curso Holístico** (pill «Recomendado», borde primario) + **Biblioteca** (pill «A tu ritmo») | Orientación: menú de caminos | Va a `/cursos` (informativo), no es petición de inscripción. A 2 secciones de la Biblioteca funciona como recordatorio, no duplicado. Sin subcopy: la gratuidad ya la dicen las tarjetas («Gratuito y tutelado», «descarga libre»). |
| 9 | **FAQ** | Manejo de objeciones | ¿Cómo se comunican? ¿Existe contacto extraterrestre? ¿Es religión? ¿Hay que pagar? ¿Cómo empezar? |
| 10 | **Newsletter** | Retención | Para quien aún no está listo. Ya no es el cierre. |
| 11 | **CTA final = MANIFIESTO** — titular: «No nos creáis,<br/>comprobadlo.» (blanco, segunda línea a `text-white/80`); CTAs: **[Conocer el curso] → `/cursos`** (primario, blanco) + **[Leer comunicados] → `/comunicados`** (secundario) | Identidad de marca + decisión | La banda es el menú práctico; el final es identidad + decisión. *Peak-end* mantiene el KPI al final sin duplicar la banda. Subcopy: «Lo importante es la experimentación personal. Ahora puedes iniciar tu viaje de exploración: el curso gratuito es el mejor paso.» |

## Decisiones por sección

| Decisión | Detalle |
|----------|---------|
| **CTAs del hero** | Primario: **Eventos** (`/eventos`) solo si `hayProximosEventos=true`. Secundario: **Biblioteca** (`/biblioteca`), que adopta el estilo primario cuando no hay eventos. Fallback explícito en el template. |
| **Hero sin curso** | Ningún CTA de curso en el hero. El debate quedó resuelto en la práctica implementada. |
| **«Sigue explorando» eliminado** | Era navegación, no conversión; se retiró del hero. |
| **Filosofía aligerada** | Tarjetas: imagen (`h-40`) + título + «Saber más». Las descripciones se quitaron para reducir carga cognitiva. |
| **Cita «No nos creáis, comprobadlo.»** | Se quitó de Filosofía y vive ahora como titular del CTA final (manifiesto). |
| **Botón de Filosofía** | «Ver nuestra filosofía» → `/filosofia`. |
| **Biblioteca renombrada y movida** | Antes: «Contenido libre y gratuito para tu camino» en el sitio de la ONG. Ahora: «Biblioteca Tseyor» en posición 5, con pill «Descarga libre». |
| **Chips de Medita** | «Más meditaciones» + «Radio TSEYOR 24h». Se eliminó «Biblioteca de audios» por duplicar la sección 5. |
| **Banda «Por dónde empezar»** (pill «Dos caminos») | 2 tarjetas: Curso Holístico (pill «Recomendado», borde primario) y Biblioteca (pill «A tu ritmo»). Es ORIENTACIÓN (menú de caminos), no petición de inscripción. Sin subcopy (la gratuidad ya está en las tarjetas). Ubicada entre Medita y FAQ. |
| **Cierre = manifiesto** | Reemplazó a «El primer paso es decidir explorar» (duplicaba la banda). Ver fila 11 de la tabla de orden. |
| **Jerarquía de CTAs** | Estilo primario (fondo `primary` / blanco sobre fondo `primary`) reservado a rutas de conversión: hero Eventos, sección Guías, tarjeta de curso de la banda, CTA final. CTAs de identidad («Conoce quiénes somos», «Conoce la ONG») usan estilo neutro. Sin botones ocultos. |
| **Sección ONG («La filosofía en acción») eliminada** | Quitada del template el 2026-12-15: débil sin fotografías reales (Comunidad ya tiene las fotos reales). **Condición de restauración:** cuando exista material fotográfico real. La información ONG sigue cubierta por la FAQ y la barra de datos. |

### Detalle de decisiones menores

| Elemento | Decisión |
|----------|----------|
| Barra de datos | Franja inmediata bajo el hero: +40 años de comunicación con los Guías, miembros, libros, comunicados, audios (números reales, no inventados). |
| Pill de Biblioteca | «Descarga libre» como pill/eyebrow, **no** como H2, para no tartamudear con el título de la sección. |
| Título de Filosofía | «Las enseñanzas que nos transmiten»; tarjetas aligeradas a imagen `h-40` + título + «Saber más». |
| Chips de Medita | «Más meditaciones» y «Radio TSEYOR 24h». Sin «Biblioteca de audios» (duplicaba la sección 5). |
| Tarjeta Biblioteca de la banda | Título «Biblioteca Tseyor», copy «Descarga libre: libros, audios y comunicados. Investiga por tu cuenta antes de decidir», enlace «Explorar contenidos» → `/biblioteca`. |
| Tarjeta Curso de la banda | Título «Curso Holístico», copy «Gratuito y tutelado: la filosofía, las herramientas de trabajo interior y el camino para integrarte en la comunidad», enlace «Conocer el curso» → `/cursos`. |
| Enlaces del manifiesto | Primario blanco → `/cursos`; secundario semitransparente → `/comunicados`. |
| «Sigue explorando» | Eliminado del hero: era navegación, no conversión. |

## Mapa de CTAs y rutas

| CTA | Ruta | Estilo | Dónde vive |
|-----|------|--------|-----------|
| Eventos | `/eventos` | primario (solo si hay próximos) | Hero (1) |
| Biblioteca | `/biblioteca` | secundario → primario sin eventos | Hero (1) |
| Conocer a los Guías Estelares | `/guias` | primario | Guías (3) |
| Ver comunicados | `/comunicados` | secundario | Guías (3) y manifiesto (11) |
| Ver nuestra filosofía | `/filosofia` | primario | Filosofía (4) |
| Más meditaciones | biblioteca de audios | chip | Medita (7) |
| Radio TSEYOR 24h | radio | chip | Medita (7) |
| Conocer el curso | `/cursos` | primario (blanco) | Banda (8) y manifiesto (11) |
| Explorar contenidos | `/biblioteca` | secundario | Banda (8) |
| Suscribirme | acción del formulario | — | Newsletter (10) |
| Ver todas las preguntas | `/preguntas-frecuentes` | enlace de texto | FAQ (9) |

## Sección FAQ — dudas que cierra (posición 9)

La FAQ maneja las objeciones que la escalera narrativa deja abiertas antes de la retención y la decisión:

- [ ] ¿Cómo se comunican los Guías Estelares?
- [ ] ¿De verdad existe contacto extraterrestre?
- [ ] ¿Es Tseyor una religión?
- [ ] ¿Hay que pagar algo? ¿Hay compromiso?
- [ ] ¿Cómo puedo empezar? (opción recomendada: curso holístico; alternativas: biblioteca y meditaciones)

Enlace de cierre: «Ver todas las preguntas» → `/preguntas-frecuentes`.

## Fuera de alcance de este documento

Este archivo prescribe **portada y embudo**. No prescribe:

- Menú de navegación → `MENU_REORGANIZACION.md`.
- Marca, tono y copy de marca → `BRANDING.md`.
- Métricas y experimentos → `MEDICION_EXPERIMENTACION.md` (los experimentos de orden de portada están caducados; reevaluar).
- Filosofía de meditación y rol del curso → `ENFOQUE_MEDITACION.md` (parte vigente).
- Specs de páginas interiores (`/quienes-somos`, `/cursos`, `/filosofia`) → `REDISENO.md`.

## Ideas superadas

Todas están archivadas — no ejecutar:

| Idea superada | Origen | Motivo | Archivo |
|---------------|--------|--------|---------|
| «Orden optimizado» de 9 pasos que cierra con el boletín | `REDISENO.md` (~147-159) | El orden vigente tiene 11 bloques y cierra con el manifiesto. | `archivo/ORDENES_PORTADA_SUPERADOS.md` |
| «Debe ser el cierre de la home» (boletín como cierre) | `REDISENO.md` (~461-462) | El cierre es ahora el manifiesto; el boletín es retención en posición 10. | `archivo/ORDENES_PORTADA_SUPERADOS.md` |
| Cambiar el CTA de la home a «Comenzar el Curso Holístico» (curso en/near hero) | `REDISENO.md` (~1404) | El hero no tiene CTA de curso; pide la decisión el manifiesto final. | `archivo/ORDENES_PORTADA_SUPERADOS.md` |
| Presentar Guías después de identidad/comunidad | `REDISENO.md` (:556) | Contradice la posición 3 fija (origen antes de cualquier práctica). | `archivo/ORDENES_PORTADA_SUPERADOS.md` |
| Checklist «Reordenar secciones: Hero → Stats → Guías → Medita → Comunidad → Filosofía → (resto)» y «CTA final debe reforzar Inscríbete al curso» | `ENFOQUE_MEDITACION.md` (:250-257) | El orden real es distinto (Medita en 7) y el final es manifiesto, no «Inscríbete». | `archivo/ORDENES_PORTADA_SUPERADOS.md` |
| «El viaje del visitante»: Hero → Guías → Medita → Comunidad → Filosofía | `ENFOQUE_MEDITACION.md` (~42-56) | Pone Medita antes del contexto completo (posición 7). | `archivo/ORDENES_PORTADA_SUPERADOS.md` |
| Variante propia de estructura de portada con `[Comenzar el Curso Holístico]` en el hero | `INFORME_UTG_DIVULGACION.md` (44-72) | Rechazada: curso en el hero; archivo completo movido a `archivo/`. | `archivo/INFORME_UTG_DIVULGACION.md` |
| Test A/B de orden de la primera pantalla (variantes A/B) | `MEDICION_EXPERIMENTACION.md` (~447-449) | **Reevaluar antes de ejecutar**: predice la decisión del 2026-12-15. El archivo NO se modificó. | *(sin archivar; archivo intacto)* |

## Documentos de la carpeta

| Documento | Qué cubre | Estado |
|-----------|----------|--------|
| `README.md` | Índice de la carpeta | vigente |
| `ENFOQUE_VIGENTE.md` | Orden de portada y embudo de conversión | **canónico** |
| `BRANDING.md` | Marca: nombre, eslogan, tono, definiciones | vigente |
| `MENU_REORGANIZACION.md` | Reorganización del menú de navegación | vigente |
| `MEDICION_EXPERIMENTACION.md` | KPIs y métricas | vigente *(experimentos de orden de portada caducados — reevaluar)* |
| `CICLO_REDISENYO.md` | Proceso de iteración con navegación real | vigente |
| `ENFOQUE_MEDITACION.md` | Filosofía de meditación y rol del curso | vigente con salvedad *(orden/checklist de portada superados)* |
| `REDISENO.md` | Plan original: objetivos, specs de páginas interiores, KPIs | referencia vigente *(prescripciones de portada superadas)* |
| `INFORME_COHERENCIA_VISUAL_IMAGENES.md` | Informe de imágenes de portada | referencia |
| `archivo/` | Ideas superadas (órdenes de portada, informe UTG) | archivo — no ejecutar |

## Regla de actualización

Cualquier cambio futuro del enfoque de portada se escribe **aquí primero** y después se aplica al código. Ningún otro documento de esta carpeta prescribe el orden de la portada; si alguno lo hace, prevalece este archivo.

## Checklist de verificación

- [ ] El orden de `resources/js/Pages/Portada.vue` coincide con la tabla «Orden vigente de la portada».
- [ ] Ningún documento vivo de la carpeta prescribe el orden de la portada sin apuntar aquí.
- [ ] Las ideas superadas existen en `archivo/ORDENES_PORTADA_SUPERADOS.md` (nada borrado).
- [ ] Los banners de `REDISENO.md` y `ENFOQUE_MEDITACION.md` apuntan a este archivo.
