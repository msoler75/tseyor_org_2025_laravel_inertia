# Órdenes de portada superados

Estas recetas de portada fueron **superadas el 2026-12-15**, cuando se aprobó e implementó el enfoque vigente en `resources/js/Pages/Portada.vue`. Se conservan como registro histórico. **No ejecutar.**

El enfoque actual está en [`../ENFOQUE_VIGENTE.md`](../ENFOQUE_VIGENTE.md).

---

## 1. «Orden optimizado» de 9 pasos (cierra con el boletín)

**Origen:** `REDISENO.md`, líneas ~147-159.

> Orden optimizado:
>
> 1. Hero con promesa clara y diferencial estelar: filosofía de las estrellas, Guías Estelares y Confederación.
> 2. Los Guías Estelares: Confederación, ciencia, espiritualidad y experimentación personal.
> 3. Conocimiento libre, ONG y comunidad.
> 4. Por dónde empezar: curso, biblioteca, temas clave, blog y eventos si existen.
> 5. Curso Holístico y Biblioteca TSEYOR como vías principales de conversión y exploración.
> 6. Temas clave de TSEYOR: páginas destacadas de `Descubre` con imagen, título y descripción.
> 7. Comentarios de nuestros miembros como prueba social.
> 8. Blog como vida visible de la comunidad.
> 9. Novedades y boletín como retorno.
>
> Este orden corrige el problema de una portada muy contemplativa y demasiado larga: primero orienta, luego ofrece caminos claros, y después deja la exploración, la prueba social y la retención para la segunda mitad.

**Motivo de baja:** el orden vigente son 11 bloques con escalera narrativa distinta (Guías fijo en 3, Medita en 7) y cierre manifiesto, no boletín.

## 2. El boletín como cierre de la home

**Origen:** `REDISENO.md`, líneas ~461-462 (sección Novedades y boletín).

> - Novedades y boletín son retención, no explicación principal de TSEYOR.
> - Debe ser el cierre de la home.

**Motivo de baja:** el cierre de la home es ahora el manifiesto («No nos creáis, comprobadlo.» + CTA a `/cursos`); el boletín queda como retención en la posición 10.

## 3. CTA de curso en el hero

**Origen:** `REDISENO.md`, línea ~1404.

> - Home: reemplazar el CTA principal `Quiénes somos` por `Comenzar el Curso Holístico`.

**Motivo de baja:** el debate quedó resuelto en práctica: el hero no contiene CTA de curso. Orienta la banda intermedia; pide la decisión el manifiesto final.

## 4. Guías Estelares después de identidad/comunidad

**Origen:** `REDISENO.md`, línea 556 (sección Los Guías Estelares).

> - Esta sección puede generar escepticismo en visitantes nuevos; conviene presentarla después de identidad/comunidad y antes de comunicados, no en el primer impacto.

**Motivo de baja:** contradice la regla de posición 3 fija: el origen extraterrestre debe conocerse ANTES de proponer cualquier práctica; presentarlo después recontextualiza lo ya vivido y se siente como cebo.

## 5. Checklist de portada de `ENFOQUE_MEDITACION.md`

**Origen:** `ENFOQUE_MEDITACION.md`, líneas 250-257 (subsección «Home (Portada2.vue)»).

> #### Home (Portada2.vue)
> - [ ] Reordenar secciones: Hero → Stats → Guías → Medita → Comunidad → Filosofía → (resto)
> - [ ] Reformular sección Comunidad/ONG con nuevo copy y enfoque
> - [ ] Añadir audio funcional a la tarjeta "Medita ahora"
> - [ ] Verificar que todos los CTAs convergen hacia el Curso Holístico como puerta de integración
> - [ ] El CTA final debe reforzar "Inscríbete al curso gratuito" como destino unificador

**Motivo de baja:** el orden real es Hero → Stats → Guías → Filosofía → Biblioteca → Comunidad → Medita → Banda → FAQ → Newsletter → Manifiesto (Medita en 7, no en 4) y el CTA final es el manifiesto con «Conocer el curso», no «Inscríbete al curso gratuito».

## 6. «El viaje del visitante en portada»

**Origen:** `ENFOQUE_MEDITACION.md`, líneas ~42-56.

> ## El viaje del visitante en portada
>
> Cada sección responde a una pregunta que la anterior deja abierta:
>
> ```
> ─────────────────────────────────────────────────────────────
> │ Sección          │ Pregunta que responde                  │
> │──────────────────┼────────────────────────────────────────│
> │ Hero             │ "¿De qué va todo esto?"               │
> │ Guías Estelares  │ "¿Y esto de dónde viene?"             │
> │ Medita ahora     │ "¿Qué hago AHORA para empezar?"       │
> │ Comunidad/ONG    │ "¿Y quién más está en esto?"          │
> │ Filosofía        │ "¿Cuál es el marco completo?"         │
> ─────────────────────────────────────────────────────────────
> ```

**Motivo de baja:** coloca Medita ahora en la posición 3, antes de que el visitante entienda qué es TSEYOR y de dónde viene el material (posición 7 en el enfoque vigente).

## 7. Variante de portada del informe UTG

**Origen:** `archivo/INFORME_UTG_DIVULGACION.md` (originalmente en la raíz de la carpeta), líneas 44-72.

> ```
> PORTADA (rediseñada)
>
> 1. HERO — "Hacia una nueva consciencia"
>    → TSEYOR es una ONG dedicada al despertar de la consciencia
>    → Nuestros Guías Estelares nos tutelan
>    → Botones: [Comenzar el Curso Holístico] [Explorar la Biblioteca]
>    → (Eventos próximos si los hay)
>
> 2. LOS GUÍAS ESTELARES
>    → La filosofía proviene de la Confederación de Mundos Habitados
>    → "Conocer a los Guías" / "Leer comunicados"
>
> 3. CONOCIMIENTO LIBRE, ONG Y COMUNIDAD
>    → Sellos: ONG sin ánimo de lucro, contenidos gratuitos, sin dogmas
>
> 4. POR DÓNDE EMPEZAR
>    → Curso · Biblioteca · Blog · (Eventos si los hay)
>
> 5. CURSO HOLÍSTICO Y BIBLIOTECA (a fondo)
>
> 6. TEMAS CLAVE DE TSEYOR
>
> 7. TESTIMONIOS DE MIEMBROS
>
> 8. BLOG — VIDA DE LA COMUNIDAD
>
> 9. NOVEDADES Y BOLETÍN
> ```

**Motivo de baja:** pone `[Comenzar el Curso Holístico]` en el hero (rechazado: el hero no tiene CTA de curso) y usa un orden de 9 pasos sin Medita ni manifiesto final. El informe completo está archivado en [`INFORME_UTG_DIVULGACION.md`](INFORME_UTG_DIVULGACION.md).

## 8. Test A/B de orden de la primera pantalla

**Origen:** `MEDICION_EXPERIMENTACION.md`, líneas ~447-449 (archivo **no modificado**).

> - Orden de primera pantalla:
>   - A: Hero -> sellos -> origen estelar -> caminos.
>   - B: Hero -> origen estelar -> sellos -> caminos.

**No ejecutar sin reevaluar** respecto al enfoque vigente; `MEDICION_EXPERIMENTACION.md` no se modificó. Este experimento predice la decisión del 2026-12-15 y debe reevaluarse antes de lanzarse.
