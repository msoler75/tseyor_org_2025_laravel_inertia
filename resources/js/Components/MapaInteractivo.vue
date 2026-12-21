<template>
    <!--
      Teleport: en modo interactivo el frame pasa a position:fixed.
      Como las secciones suelen llevar seccion-diferida (content-visibility)
      → contain:paint, la sección actuaría de bloque contenedor del fixed y
      el "pantalla completa" se anclaría a la caja (colapsada) de la sección
      en vez del viewport. Al abrir, sacamos el frame del árbol contenido y
      lo fijamos al body.
    -->
    <Teleport to="body" :disabled="!mpOpen">
        <!-- Fondo difuminado del modal de escritorio (detrás del panel centrado) -->
        <div v-if="mpOpen && mpDesktop" class="mp-backdrop" @click="mpClose" data-mp-ui></div>
        <div ref="frameEl"
            class="relative rounded-2xl overflow-hidden bg-base-200 lens-frame cursor-zoom-in"
            :class="[heightClass, frameClass, { 'lens-zoom': lensZoom, 'mp-open': mpOpen, 'mp-enabled': mpEnabled, 'mp-anim': mpAnim, 'mp-full': mpOpen && !mpDesktop, 'mp-modal': mpOpen && mpDesktop, 'md-dragging': mpDragging }]"
            @mousemove="lensMove" @mouseleave="lensLeave"
            @pointerdown="mpPointerDown" @pointermove="mpPointerMove"
            @pointerup="mpPointerUp" @pointercancel="mpPointerCancel"
            @lostpointercapture="mpPointerCancel"
            @wheel.prevent="mpWheel" @dblclick="mdDbl"
            @click.capture="mpClickCapture" @contextmenu="mpCtx">
            <Image :src="src" :alt="alt" :src-width="imgW" :src-height="imgH"
                :sharpen="sharpen" :quality="quality" :request-scale="requestScale"
                class="absolute inset-0 w-full h-full lens-img lens-layer"
                :class="mpOpen ? 'object-contain' : 'object-cover'"
                loading="lazy" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
            <div class="lens-layer absolute inset-0">
                <svg class="w-full h-full" :viewBox="'0 0 ' + viewW + ' ' + viewH"
                    :preserveAspectRatio="mpOpen ? 'xMidYMid meet' : 'xMidYMid slice'"
                    role="img" :aria-label="svgLabel">
                    <a v-for="(h, i) in mapa" :key="i" :href="h.href" :title="h.title"
                        @click.prevent="irA(h.href)">
                        <polygon v-if="!mpHasCurve(h)" class="hotspot"
                            :class="{ 'hotspot-center': mpOpen && mpHint && !mpDesktop && mpCenterIdx.includes(i), 'hotspot-selected': mpOpen && mpSelected && mpSelected.i === i }"
                            :points="h.points" />
                        <path v-else class="hotspot"
                            :class="{ 'hotspot-center': mpOpen && mpHint && !mpDesktop && mpCenterIdx.includes(i), 'hotspot-selected': mpOpen && mpSelected && mpSelected.i === i }"
                            :d="mpPathD(h)" />
                    </a>
                </svg>
            </div>

            <!-- Botón de entrada al modo expandido: táctil abre a pantalla completa,
                 escritorio abre el modal centrado (max 1024x800) con fondo difuminado -->
            <button v-if="!mpOpen" type="button" data-mp-ui @click="mpEnabled ? mpEnter() : mdEnter()"
                class="mp-btn mp-entry bg-primary text-primary-content shadow-lg border border-white/25"
                :aria-label="entryLabel" :title="entryLabel">
                <Maximize2 class="w-5 h-5" />
            </button>

            <!-- UI del modo expandido (pantalla completa en táctil, modal centrado en escritorio) -->
            <div v-if="mpOpen" class="mp-ui" data-mp-ui>
                <div v-if="mpHint" class="mp-hint">{{ activeHint }}</div>
                <div v-if="!mpDesktop && mpCenterTitle && !mpSelected && mpHint" class="mp-caption" aria-live="polite">{{ mpCenterTitle }}</div>
                <button type="button" class="mp-btn mp-close bg-black/60 text-white border border-white/30" data-mp-ui
                    aria-label="Cerrar vista interactiva" @click="mpClose">
                    <X class="w-4 h-4" />
                    <span>Cerrar</span>
                </button>
                <div v-if="mpSelected" class="mp-bar" data-mp-ui>
                    <span class="mp-bar-title">{{ mpSelected.title }}</span>
                    <button type="button" class="mp-bar-btn bg-primary text-primary-content" data-mp-ui
                        @click="mpGoSelected">
                        Abrir enlace
                        <ArrowRight class="w-3.5 h-3.5" />
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
/* ==========================================================================
   MapaInteractivo: imagen con mapa de polígonos clicables + modo táctil a
   pantalla completa (pan / zoom / selección explícita). Reutilizable por
   cualquier sección o página:

       <MapaInteractivo
           src="/almacen/medios/portada/guias_2027_preview.jpg"
           alt="Guías Estelares"
           :mapa="mapaGuias"          <!-- [{ href, title, points: 'x,y x,y ...' }] -->
           :view-w="1000" :view-h="702"  <!-- viewBox del svg = espacio de coords del mapa -->
           :img-w="1920" :img-h="1348"   <!-- tamaño natural (srcset del <Image>) -->
           svg-label="Mapa interactivo de los Guías Estelares"
           entry-label="Explorar el mapa de los Guías Estelares" />

   - Inactivo por defecto (imagen normal, hotspots "muertos"). Un botón
     (Maximize2) o tocar la imagen entra al modo interactivo — solo en
     dispositivos táctiles (pointer: coarse / ontouchstart).
   - Modo interactivo: imagen a pantalla completa y COMPLETA (contain/meet,
     con letterbox) para que el pan llegue a todos los extremos, zoom suave
     x1.5, doble toque ajusta/quita zoom, el polígono más cercano al centro
     iluminado (solo en este modo) y ✕ arriba a la derecha para cerrar.
   - Tocar un elemento lo ILUMINA y muestra una barra inferior con su título
     y "Abrir enlace": navegar es un acto explícito, nunca un toque accidental.
   - Los polígonos se dibujan con public/herramienta-mapa.html.
   El transform se aplica con vars CSS sobre .lens-layer (scale + translate,
   origen centro): mantener centrada la fracción (cx, cy) del elemento.
   ========================================================================== */
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { router } from '@inertiajs/vue3'
import { Maximize2, X, ArrowRight } from 'lucide-vue-next'
import { parsePoints, hasCurve, pathD } from '@/mapPolygons'

const props = defineProps({
    // Imagen del mapa (p. ej. /almacen/medios/portada/Biblioteca_Tseyor_2027.jpg)
    src: {
        type: String,
        required: true,
    },
    alt: {
        type: String,
        default: '',
    },
    // Áreas clicables: [{ href, title, points: 'x,y x,y ...' }] en coordenadas del viewBox
    mapa: {
        type: Array,
        default: () => [],
    },
    // viewBox del <svg>: espacio de coordenadas en el que se expresan los polígonos
    viewW: {
        type: Number,
        default: 1000,
    },
    viewH: {
        type: Number,
        default: 750,
    },
    // Tamaño natural de la imagen (para el srcset del <Image>)
    imgW: {
        type: Number,
        default: null,
    },
    imgH: {
        type: Number,
        default: null,
    },
    // Ajustes del derivado de imagen (se pasan al <Image>)
    sharpen: {
        type: Number,
        default: null,
    },
    quality: {
        type: Number,
        default: null,
    },
    requestScale: {
        type: Number,
        default: 1,
    },
    // Accesibilidad / textos
    svgLabel: {
        type: String,
        default: 'Mapa interactivo',
    },
    entryLabel: {
        type: String,
        default: 'Explorar el mapa',
    },
    hint: {
        type: String,
        default: 'Desliza para explorar · toca un elemento para seleccionarlo · pellizca con dos dedos para hacer zoom · doble toque para ajustar',
    },
    // Lupa al pasar el ratón (solo escritorio; la usa biblioteca)
    lens: {
        type: Boolean,
        default: false,
    },
    // Clases extra del marco (orden en la grid, alturas mínimas...)
    heightClass: {
        type: String,
        default: 'min-h-[300px] lg:min-h-[400px]',
    },
    frameClass: {
        type: String,
        default: '',
    },
})

const irA = (url) => router.visit(url)

/* ================= Lupa de escritorio (opcional, props.lens) ================= */
const lensZoom = ref(false)
let lensRect = null

const lensMove = (e) => {
    if (!props.lens || mpOpen.value) return
    const el = e.currentTarget
    if (!lensRect) lensRect = el.getBoundingClientRect()
    const px = Math.max(0, Math.min(1, (e.clientX - lensRect.left) / lensRect.width))
    const py = Math.max(0, Math.min(1, (e.clientY - lensRect.top) / lensRect.height))
    el.style.setProperty('--lens-px', px.toFixed(4))
    el.style.setProperty('--lens-py', py.toFixed(4))
    lensZoom.value = true
}

const lensLeave = () => {
    lensZoom.value = false
    lensRect = null
}

/* ==========================================================================
   Móvil / táctil: modo interactivo a pantalla completa.
   - Inactivo por defecto: imagen normal, SIN zoom y con los hotspots
     "muertos" (no clicables). Un botón (Maximize2) o tocar la imagen entra
     al modo interactivo.
   - Modo interactivo: imagen a pantalla completa y COMPLETA (contain/meet,
     con letterbox) para que el pan llegue a todos los extremos, zoom suave
     x1.5, doble toque ajusta/quita zoom, el polígono más cercano al centro
     iluminado (solo en este modo) y ✕ arriba a la derecha para cerrar.
   - Tocar un elemento lo ILUMINA y muestra una barra inferior con su título
     y "Abrir enlace": navegar es un acto explícito, nunca un toque accidental.
   - La "invitación" (chip + pulsos de los polígonos centrales) solo se ve
     hasta la primera interacción; después solo brilla lo que el usuario elige.
   El transform se aplica con vars CSS sobre .lens-layer (scale + translate,
   origen centro): mantener centrada la fracción (cx, cy) del elemento.
   ========================================================================== */
const frameEl = ref(null)
const mpEnabled = ref(false) // dispositivo táctil (admite el modo interactivo)
const mpOpen = ref(false) // modo expandido activo (imagen en overlay)
const mpDesktop = ref(false) // true => modal centrado de escritorio (max 1024x800); false => pantalla completa táctil
const mpAnim = ref(false)
const mpCenterIdx = ref([])
const mpCenterTitle = ref('')
const mpHint = ref(true)
const mpSelected = ref(null) // { i, href, title }: elemento seleccionado en modo interactivo
const mpDragging = ref(false) // arrastrando con el ratón dentro del modal de escritorio

// Pista de uso del modal de escritorio (distinta de la táctil)
const MD_HINT = 'Arrastra para mover · rueda del ratón para hacer zoom · doble clic para ajustar'
const activeHint = computed(() => (mpDesktop.value ? MD_HINT : props.hint))

// Límites del zoom táctil (mode interactivo): 1 = la imagen completa ajustada
// a pantalla (no permitimos encoger por debajo del ajuste completo), y hasta 4x.
// Limites del zoom tactil (modo interactivo): 1 = imagen completa ajustada
// a pantalla (no permitimos encoger por debajo del ajuste completo) y hasta 4x.
const MP_MIN_S = 1
const MP_MAX_S = 4

const MP = {
    s: 1, cx: 0.5, cy: 0.5, // transform actual (s=1 => imagen completa ajustada)
    tracking: false, pid: null,
    // Multitactil (solo dentro del modo interactivo)
    pointers: {},      // punteros activos: pid -> { x, y }
    gesture: 'idle',   // 'idle' | 'single' (pan/tap, 1 dedo) | 'pinch' (2 dedos)
    downCount: 0,      // dedos bajados en la sesion de toque actual
    // Estado base del pinch (se captura al poner el 2 dedo)
    pinchScale0: 1, pinchCx0: 0.5, pinchCy0: 0.5, pinchDist0: 1,
    midFx: 0.5, midFy: 0.5, // punto de anclaje (media de los dedos) al iniciar el pinch
    //
    sx: 0, sy: 0, lx: 0, ly: 0,
    moved: false, t0: 0,
    lastTap: 0, ltx: 0, lty: 0,
    animTimer: 0,
    suppressClick: false,
}

// Estado del arrastre con el ratón dentro del modal de escritorio.
const MD = {
    tracking: false,
    pid: -1,
    sx: 0, sy: 0, lx: 0, ly: 0,
    moved: false,
}

const mpClampC = (v, s) => Math.max(0.5 / s, Math.min(1 - 0.5 / s, v))

let mpMediaQ = null
function mpInit() {
    const q = window.matchMedia && window.matchMedia('(pointer: coarse)')
    const upd = () => {
        mpEnabled.value = !!(q && q.matches) || 'ontouchstart' in window
        if (!mpEnabled.value && mpOpen.value && !mpDesktop.value) mpClose()
    }
    if (q && q.addEventListener) q.addEventListener('change', upd)
    mpMediaQ = q
    upd()
    // Red de seguridad: si se pierde un pointerup (p. ej. interrupción del SO),
    // no queda el estado "tracking" bloqueado.
    window.addEventListener('pointerup', mpSafety)
    window.addEventListener('pointercancel', mpSafety)
    // Cerrar el overlay (modal de escritorio o pantalla completa táctil) con Escape.
    window.addEventListener('keydown', mpKey)
}
function mpSafety() { MP.tracking = false }
function mpKey(e) { if (e.key === 'Escape' && mpOpen.value) mpClose() }

function mpEnter(hit) {
    if (!mpEnabled.value || mpOpen.value) return
    mpDesktop.value = false
    MP.s = 1.5
    MP.cx = 0.5
    MP.cy = 0.5
    MP.pointers = {}
    MP.downCount = 0
    MP.gesture = 'idle'
    MP.tracking = false
    mpHint.value = !hit // invitación (chip + pulsos centrales): solo si entra "en frío" con el botón
    mpSelected.value = hit || null // si el toque de entrada cayó sobre un elemento, queda preseleccionado
    mpOpen.value = true
    document.body.style.overflow = 'hidden'
    mpApply()
}

// Entrada al modal centrado de escritorio (max 1024x800, fondo difuminado).
function mdEnter() {
    if (mpOpen.value) return
    mpDesktop.value = true
    MP.s = 1.5
    MP.cx = 0.5
    MP.cy = 0.5
    MP.pointers = {}
    MP.downCount = 0
    MP.gesture = 'idle'
    MP.tracking = false
    MP.suppressClick = false
    MD.tracking = false
    mpHint.value = true
    mpSelected.value = null
    mpOpen.value = true
    document.body.style.overflow = 'hidden'
    mpApply()
}

function mpClose() {
    if (!mpOpen.value) return
    mpOpen.value = false
    mpDesktop.value = false
    mdCleanup()
    MD.tracking = false
    mpDragging.value = false
    MP.s = 1
    MP.cx = 0.5
    MP.cy = 0.5
    MP.pointers = {}
    MP.downCount = 0
    MP.gesture = 'idle'
    MP.tracking = false
    mpCenterIdx.value = []
    mpCenterTitle.value = ''
    mpSelected.value = null
    document.body.style.overflow = ''
    const el = frameEl.value
    if (el) {
        el.style.removeProperty('--mp-s')
        el.style.removeProperty('--mp-cx')
        el.style.removeProperty('--mp-cy')
    }
}

function mpGoSelected() {
    if (mpSelected.value) irA(mpSelected.value.href)
}

function mpApply() {
    const el = frameEl.value
    if (!el) return
    el.style.setProperty('--mp-s', String(MP.s))
    el.style.setProperty('--mp-cx', MP.cx.toFixed(4))
    el.style.setProperty('--mp-cy', MP.cy.toFixed(4))
    mpScheduleCenter()
}

function mpAnimOn() {
    mpAnim.value = true
    clearTimeout(MP.animTimer)
    MP.animTimer = setTimeout(() => { mpAnim.value = false }, 480)
}

function mpToggleZoom() {
    if (MP.s === 1) {
        MP.s = 1.5
    } else {
        MP.s = 1
        MP.cx = 0.5
        MP.cy = 0.5
    }
    MP.cx = mpClampC(MP.cx, MP.s)
    MP.cy = mpClampC(MP.cy, MP.s)
    mpAnimOn()
    mpApply()
}

/* Recorte del SVG: embebido = cover/slice (como el <img>); en modo interactivo
   la imagen se ve COMPLETA (contain/meet) para que el pan alcance los extremos. */
function mpSlice() {
    const r = frameEl.value.getBoundingClientRect()
    const sc = mpOpen.value
        ? Math.min(r.width / props.viewW, r.height / props.viewH)
        : Math.max(r.width / props.viewW, r.height / props.viewH)
    return { r, sc, ox: (r.width - props.viewW * sc) / 2, oy: (r.height - props.viewH * sc) / 2 }
}

/* Fracción del marco (0..1) -> coordenadas del viewBox,
   deshaciendo el pan/zoom y el recorte del SVG. */
function mpFrameToVb(fx, fy) {
    const { r, sc, ox, oy } = mpSlice()
    const ex = MP.cx + (fx - 0.5) / MP.s
    const ey = MP.cy + (fy - 0.5) / MP.s
    return [(ex * r.width - ox) / sc, (ey * r.height - oy) / sc]
}

function mpPoly(h) {
    // parsePoints ignora el sufijo ~cx,cy de los vértices con curva
    return parsePoints(h.points)
}

function mpHasCurve(h) {
    return hasCurve(h.points)
}

function mpPathD(h) {
    return pathD(parsePoints(h.points), true)
}

function mpPtInPoly(x, y, poly) {
    let inside = false
    for (let i = 0, j = poly.length - 1; i < poly.length; j = i++) {
        const xi = poly[i][0], yi = poly[i][1]
        const xj = poly[j][0], yj = poly[j][1]
        if (yi > y !== yj > y && x < ((xj - xi) * (y - yi)) / (yj - yi) + xi) inside = !inside
    }
    return inside
}

function mpSegDist(px, py, ax, ay, bx, by) {
    const dx = bx - ax, dy = by - ay
    const l2 = dx * dx + dy * dy
    let t = l2 ? ((px - ax) * dx + (py - ay) * dy) / l2 : 0
    t = Math.max(0, Math.min(1, t))
    const qx = ax + t * dx, qy = ay + t * dy
    return Math.hypot(px - qx, py - qy)
}

function mpPolyDist(x, y, poly) {
    let d = Infinity
    for (let i = 0, j = poly.length - 1; i < poly.length; j = i++) {
        d = Math.min(d, mpSegDist(x, y, poly[j][0], poly[j][1], poly[i][0], poly[i][1]))
    }
    return d
}

/* Hit-test tolerante (interior + margen de borde) para dedos gordos. */
function mpHitTest(fx, fy) {
    const [x, y] = mpFrameToVb(fx, fy)
    const { sc } = mpSlice()
    const tol = 20 / (sc * MP.s) // ~20 px de pantalla, en unidades viewBox
    let best = null, bestD = Infinity
    props.mapa.forEach((h, i) => {
        const poly = mpPoly(h)
        const d = mpPtInPoly(x, y, poly) ? 0 : mpPolyDist(x, y, poly)
        /* '<=' (no '<'): ante empate (polígonos solapados o bordes compartidos
           entre lomos adyacentes) gana el ÚLTIMO del array, es decir el pintado
           ENCIMA en el SVG (orden de documento = pila z). Así el tap elige
           siempre el polígono visualmente superior. Un interior (d=0) sigue
           ganando a cualquier proximidad de borde, sin importar el orden. */
        if (d <= bestD) { bestD = d; best = { href: h.href, title: h.title, i } }
    })
    return bestD <= tol ? best : null
}

/* Iluminar los polígonos más cercanos al centro del marco. */
let mpCenterRaf = 0
function mpScheduleCenter() {
    if (mpCenterRaf) return
    mpCenterRaf = requestAnimationFrame(() => {
        mpCenterRaf = 0
        const el = frameEl.value
        if (!el || !mpOpen.value) return
        const { r, sc, ox, oy } = mpSlice()
        const x = (MP.cx * r.width - ox) / sc
        const y = (MP.cy * r.height - oy) / sc
        const tol = 60 // unidades viewBox: zona "cerca del centro"
        const scored = props.mapa.map((h, i) => {
            const poly = mpPoly(h)
            return { i, h, d: mpPtInPoly(x, y, poly) ? 0 : mpPolyDist(x, y, poly) }
        }).sort((a, b) => a.d - b.d)
        // Solo el MÁS cercano al centro (uno, no varios): contiene el centro,
        // está dentro de la zona tolerante, o es el vecino más próximo.
        let lit = []
        if (scored.length && scored[0].d <= Math.max(tol, 170)) lit = [scored[0].i]
        mpCenterIdx.value = lit
        mpCenterTitle.value = lit.length ? scored[0].h.title : ''
    })
}


/* ====== Interacción del modal centrado de escritorio (desplazar con el ratón) ====== */
function mdPointerDown(e) {
    if (e.pointerType !== 'mouse') return
    if (e.button !== 0) return
    if (e.target.closest && e.target.closest('[data-mp-ui]')) return
    MD.tracking = true
    MD.pid = e.pointerId
    MD.sx = MD.lx = e.clientX
    MD.sy = MD.ly = e.clientY
    MD.moved = false
    mpDragging.value = true
    // Sin pointer capture sobre el frame: no queremos secuestrar el clic sobre
    // un hotspot (en el modal navegan directamente). Escuchamos en window.
    window.addEventListener('pointermove', mdWinMove)
    window.addEventListener('pointerup', mdWinUp)
    window.addEventListener('pointercancel', mdWinUp)
}
function mdWinMove(e) {
    if (!MD.tracking || e.pointerId !== MD.pid) return
    const dx = e.clientX - MD.lx
    const dy = e.clientY - MD.ly
    MD.lx = e.clientX
    MD.ly = e.clientY
    if (!MD.moved && Math.hypot(dx, dy) > 4) MD.moved = true
    if (!MD.moved) return
    const r = frameEl.value.getBoundingClientRect()
    if (r.width > 0) MP.cx = mpClampC(MP.cx - dx / r.width / MP.s, MP.s)
    if (r.height > 0) MP.cy = mpClampC(MP.cy - dy / r.height / MP.s, MP.s)
    mpApply()
}
function mdWinUp(e) {
    mdCleanup()
    if (!MD.tracking || e.pointerId !== MD.pid) return
    MD.tracking = false
    mpDragging.value = false
}
function mdCleanup() {
    window.removeEventListener('pointermove', mdWinMove)
    window.removeEventListener('pointerup', mdWinUp)
    window.removeEventListener('pointercancel', mdWinUp)
}
/* Zoom con la rueda del ratón en el modal, anclado al punto bajo el cursor. */
function mpWheel(e) {
    if (!mpOpen.value || !mpDesktop.value) return
    const r = e.currentTarget.getBoundingClientRect()
    const fx = (e.clientX - r.left) / r.width
    const fy = (e.clientY - r.top) / r.height
    const factor = e.deltaY < 0 ? 1.18 : 1 / 1.18
    let ns = Math.max(MP_MIN_S, Math.min(MP_MAX_S, MP.s * factor))
    if (ns === MP.s) return
    MP.cx = mpClampC(MP.cx + (fx - 0.5) * (1 / MP.s - 1 / ns), ns)
    MP.cy = mpClampC(MP.cy + (fy - 0.5) * (1 / MP.s - 1 / ns), ns)
    MP.s = ns
    mpApply()
}
/* Doble clic en el modal: ajustar / quitar zoom. */
function mdDbl() {
    if (!mpOpen.value || !mpDesktop.value) return
    mpToggleZoom()
}

function mpPointerDown(e) {
    if (mpOpen.value && mpDesktop.value) return mdPointerDown(e)
    if (!mpEnabled.value || e.pointerType === 'mouse') return
    if (e.target.closest && e.target.closest('[data-mp-ui]')) return
    if (!mpOpen.value) {
        // Imagen embebida (todavia sin pantalla completa): gesto de un dedo para abrir.
        if (MP.tracking) return
        MP.tracking = true
        MP.pid = e.pointerId
        MP.sx = MP.lx = e.clientX
        MP.sy = MP.ly = e.clientY
        MP.moved = false
        MP.t0 = Date.now()
        MP.suppressClick = false
        return
    }
    // Modo interactivo: multitactil. Registra el dedo (pan de 1 dedo o pinch de 2).
    MP.pointers[e.pointerId] = { x: e.clientX, y: e.clientY }
    try { frameEl.value.setPointerCapture(e.pointerId) } catch (_) {}
    MP.downCount++
    if (MP.downCount === 1) {
        MP.tracking = true
        MP.pid = e.pointerId
        MP.gesture = 'single'
        MP.sx = MP.lx = e.clientX
        MP.sy = MP.ly = e.clientY
        MP.moved = false
        MP.t0 = Date.now()
        MP.suppressClick = false
        mpAnim.value = false
    } else if (MP.downCount === 2) {
        // Segundo dedo: comienza el pinch (queda anulado el doble toque).
        MP.gesture = 'pinch'
        MP.moved = true
        mpHint.value = false
        MP.suppressClick = false
        MP.pinchScale0 = MP.s
        MP.pinchCx0 = MP.cx
        MP.pinchCy0 = MP.cy
        const ids = Object.keys(MP.pointers)
        const a = MP.pointers[ids[0]]
        const b = MP.pointers[ids[1]]
        const r = frameEl.value.getBoundingClientRect()
        MP.midFx = ((a.x + b.x) / 2 - r.left) / r.width
        MP.midFy = ((a.y + b.y) / 2 - r.top) / r.height
        MP.pinchDist0 = Math.hypot(a.x - b.x, a.y - b.y) || 1
    }
}

function mpPointerMove(e) {
    if (!MP.tracking) return
    if (!mpOpen.value) {
        // Embebido: solo distingue toque de barrido.
        if (e.pointerId !== MP.pid) return
        MP.lx = e.clientX
        MP.ly = e.clientY
        if (!MP.moved && Math.hypot(e.clientX - MP.sx, e.clientY - MP.sy) > 8) MP.moved = true
        return
    }
    if (e.pointerId in MP.pointers) MP.pointers[e.pointerId] = { x: e.clientX, y: e.clientY }
    if (MP.gesture === 'pinch' && MP.downCount >= 2) {
        const ids = Object.keys(MP.pointers)
        if (ids.length >= 2) {
            const a = MP.pointers[ids[0]]
            const b = MP.pointers[ids[1]]
            const dist = Math.hypot(a.x - b.x, a.y - b.y) || MP.pinchDist0
            let ns = MP.pinchScale0 * (dist / MP.pinchDist0)
            ns = Math.max(MP_MIN_S, Math.min(MP_MAX_S, ns))
            const r = frameEl.value.getBoundingClientRect()
            // Sujeta el punto bajo la media de los dedos mientras se hace zoom:
            // el punto del mapa que estaba bajo los dedos no se mueve.
            MP.cx = MP.pinchCx0 + (MP.midFx - 0.5) * (1 / MP.pinchScale0 - 1 / ns)
            MP.cy = MP.pinchCy0 + (MP.midFy - 0.5) * (1 / MP.pinchScale0 - 1 / ns)
            MP.s = ns
            MP.cx = mpClampC(MP.cx, MP.s)
            MP.cy = mpClampC(MP.cy, MP.s)
            mpApply()
        }
        return
    }
    // Un solo dedo: pan (o deteccion de toque si no se ha movido).
    if (e.pointerId !== MP.pid) return
    const dx = e.clientX - MP.lx
    const dy = e.clientY - MP.ly
    MP.lx = e.clientX
    MP.ly = e.clientY
    if (!MP.moved && Math.hypot(e.clientX - MP.sx, e.clientY - MP.sy) > 8) {
        MP.moved = true
        mpHint.value = false
    }
    if (!MP.moved) return
    const r = frameEl.value.getBoundingClientRect()
    if (r.width > 0) MP.cx = mpClampC(MP.cx - dx / r.width / MP.s, MP.s)
    if (r.height > 0) MP.cy = mpClampC(MP.cy - dy / r.height / MP.s, MP.s)
    mpApply()
}

function mpRelease(e, isCancel) {
    if (e.pointerId in MP.pointers) delete MP.pointers[e.pointerId]
    if (MP.downCount > 0) MP.downCount--
    if (!mpOpen.value) {
        if (e.pointerId !== undefined && e.pointerId !== MP.pid) return
        MP.tracking = false
        if (isCancel || MP.downCount > 0) return
        const dt = Date.now() - MP.t0
        if (MP.moved || dt >= 600) return
        // Toque sobre la imagen embebida: abre el modo interactivo.
        MP.suppressClick = true
        const r = frameEl.value.getBoundingClientRect()
        const fx = (e.clientX - r.left) / r.width
        const fy = (e.clientY - r.top) / r.height
        const hit = mpHitTest(fx, fy)
        mpEnter(hit ? { i: hit.i, href: hit.href, title: hit.title } : null)
        return
    }
    if (MP.gesture === 'pinch') {
        // Soltar el pinch dejando un dedo -> sigue como pan, nunca como toque.
        if (MP.downCount >= 1) {
            MP.gesture = 'single'
            const ids = Object.keys(MP.pointers)
            const remain = MP.pointers[ids[0]]
            MP.pid = Number(ids[0])
            MP.sx = MP.lx = remain.x
            MP.sy = MP.ly = remain.y
            MP.moved = true
            MP.t0 = Date.now()
            return
        }
        MP.gesture = 'idle'
        MP.tracking = false
        return
    }
    if (e.pointerId !== MP.pid) return
    const dt = Date.now() - MP.t0
    const wasTap = !MP.moved && MP.downCount === 0 && dt < 600
    MP.tracking = false
    MP.gesture = 'idle'
    if (isCancel || !wasTap) return
    // Toque: lo gestionamos nosotros (se suprime el click sintetico).
    MP.suppressClick = true
    mpHint.value = false
    const r = frameEl.value.getBoundingClientRect()
    const fx = (e.clientX - r.left) / r.width
    const fy = (e.clientY - r.top) / r.height
    const hit = mpHitTest(fx, fy)
    const now = Date.now()
    const dbl = now - MP.lastTap < 320 && Math.hypot(e.clientX - MP.ltx, e.clientY - MP.lty) < 48
    MP.lastTap = now
    MP.ltx = e.clientX
    MP.lty = e.clientY
    if (dbl) {
        MP.lastTap = 0
        mpToggleZoom()
        return
    }
    if (hit) {
        mpSelected.value = { i: hit.i, href: hit.href, title: hit.title }
    } else {
        mpSelected.value = null
    }
}

function mpPointerUp(e) {
    mpRelease(e, false)
}

function mpPointerCancel(e) {
    mpRelease(e, true)
}
function mpClickCapture(e) {
    // En el modal de escritorio los hotspots navegan directamente (el ratón es
    // una acción intencional, igual que en la imagen embebida). En el modo
    // táctil a pantalla completa, en cambio, los <a> nunca navegan por clic:
    // se seleccionan y se navega de forma explícita desde la barra inferior.
    if (mpDesktop.value) return
    const onLink = mpOpen.value && e.target.closest && e.target.closest('a')
    if (!MP.suppressClick && !onLink) return
    MP.suppressClick = false
    e.preventDefault()
    e.stopPropagation()
}

function mpCtx(e) {
    if (mpEnabled.value) e.preventDefault()
}

onMounted(() => {
    mpInit()
})

onBeforeUnmount(() => {
    document.body.style.overflow = ''
    if (mpMediaQ && mpMediaQ.removeEventListener) mpMediaQ.removeEventListener('change', mpInit)
    window.removeEventListener('pointerup', mpSafety)
    window.removeEventListener('pointercancel', mpSafety)
    window.removeEventListener('keydown', mpKey)
    clearTimeout(MP.animTimer)
})
</script>

<style scoped>
.lens-frame {
    --lens-s: 0;
    --lens-px: 0.5;
    --lens-py: 0.5;
    --lens-zoom: 1.8;
    transition: --lens-s 0.55s cubic-bezier(0.22, 1, 0.36, 1),
        --lens-px 0.15s ease-out,
        --lens-py 0.15s ease-out;
}

.lens-frame.lens-zoom {
    --lens-s: 1;
}

.lens-frame :deep(.lens-layer) {
    scale: calc(1 + var(--lens-s) * (var(--lens-zoom) - 1));
    translate: calc((0.5 - var(--lens-px)) * (var(--lens-zoom) - 1) * var(--lens-s) * 100%)
        calc((0.5 - var(--lens-py)) * (var(--lens-zoom) - 1) * var(--lens-s) * 100%);
}

.lens-frame :deep(.lens-img) {
    transition: opacity 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.hotspot {
    fill: rgba(255, 255, 255, 0);
    stroke: rgba(255, 255, 255, 0);
    stroke-width: 2;
    transition: all 0.25s ease;
    cursor: pointer;
}

/* :hover solo en dispositivos con hover real (ratón): en táctiles el hover
   se queda "pegado" tras tocar y dejaría libros iluminados sin querer */
@media (hover: hover) {
    .hotspot:hover {
        fill: rgba(56, 189, 248, 0.22);
        stroke: rgba(255, 255, 255, 0.85);
        filter: drop-shadow(0 0 6px rgba(56, 189, 248, 0.6));
    }
}

/* --- Overlay expandido: pantalla completa táctil (.mp-full) o modal centrado
       de escritorio (.mp-modal, máx 1024x800, con fondo difuminado) --- */
.lens-frame.mp-open {
    z-index: 90;
    background: #0b0b10; /* letterbox del contain */
    touch-action: none;
    user-select: none;
    -webkit-user-select: none;
    -webkit-touch-callout: none;
    -webkit-tap-highlight-color: transparent;
    cursor: default;
    animation: mp-in 0.22s ease;
}

/* Pantalla completa táctil (comportamiento original) */
.lens-frame.mp-open.mp-full {
    position: fixed;
    inset: 0;
    min-height: 0;
    border-radius: 0;
}

/* Modal centrado de escritorio: NO a pantalla completa */
.lens-frame.mp-open.mp-modal {
    position: fixed;
    inset: 0;
    margin: auto;
    width: min(1024px, calc(100vw - 2.5rem));
    height: min(800px, calc(100vh - 2.5rem));
    min-height: 0;
    border-radius: 18px;
    box-shadow: 0 30px 90px rgba(0, 0, 0, 0.55);
    cursor: grab;
}
.lens-frame.mp-open.mp-modal.md-dragging {
    cursor: grabbing;
}

/* Fondo difuminado del modal de escritorio (detrás del panel centrado) */
.mp-backdrop {
    position: fixed;
    inset: 0;
    z-index: 89;
    background: rgba(0, 0, 0, 0.55);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
}

@keyframes mp-in {
    from {
        opacity: 0.4;
        scale: 0.985;
    }
}

/* Transform del modo interactivo (sobrescribe al lens de escritorio gracias
   a la mayor especificidad). translate en % del propio elemento; origen = centro. */
.lens-frame.mp-open :deep(.lens-layer) {
    scale: var(--mp-s, 1);
    translate: calc((0.5 - var(--mp-cx)) * var(--mp-s) * 100%)
        calc((0.5 - var(--mp-cy)) * var(--mp-s) * 100%);
    will-change: transform;
}

.lens-frame.mp-open.mp-anim :deep(.lens-layer) {
    transition: scale 0.4s cubic-bezier(0.22, 1, 0.36, 1),
        translate 0.4s cubic-bezier(0.22, 1, 0.36, 1);
}

/* En modo inactivo (táctil) los hotspots están "muertos": ni clicables ni
   navegables, para que un toque accidental no abra una página por error */
.lens-frame.mp-enabled:not(.mp-open) .hotspot {
    pointer-events: none;
}

/* Elemento SELECCIONADO (toque en modo interactivo): sólido y sin pulso,
   distinto del pulso de "cerca del centro" */
.hotspot-selected {
    fill: rgba(56, 189, 248, 0.45);
    stroke: #fff;
    stroke-width: 3;
    filter: drop-shadow(0 0 10px rgba(56, 189, 248, 1));
    animation: none;
}

/* Polígono(s) cercanos al centro: pulso luminoso como invitación a pulsar */
.hotspot-center {
    fill: rgba(56, 189, 248, 0.2);
    stroke: rgba(255, 255, 255, 0.9);
    filter: drop-shadow(0 0 8px rgba(56, 189, 248, 0.85));
    animation: hotspot-pulse 1.5s ease-in-out infinite;
}

@keyframes hotspot-pulse {
    0%, 100% {
        fill: rgba(56, 189, 248, 0.1);
        stroke: rgba(255, 255, 255, 0.45);
    }
    50% {
        fill: rgba(56, 189, 248, 0.32);
        stroke: rgba(255, 255, 255, 0.95);
    }
}

.mp-ui {
    position: absolute;
    inset: 0;
    z-index: 20;
    pointer-events: none;
}

.mp-hint {
    position: absolute;
    top: 10px;
    left: 50%;
    transform: translateX(-50%);
    max-width: 92%;
    background: rgba(0, 0, 0, 0.55);
    color: #fff;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.02em;
    text-align: center;
    padding: 6px 12px;
    border-radius: 999px;
    backdrop-filter: blur(4px);
    opacity: 0.9;
    transition: opacity 0.6s ease;
}

.mp-caption {
    position: absolute;
    bottom: max(10px, env(safe-area-inset-bottom));
    left: 50%;
    transform: translateX(-50%);
    max-width: 88%;
    background: rgba(0, 0, 0, 0.6);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(4px);
    text-align: center;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Botones compartidos del modo táctil */
.mp-btn {
    pointer-events: auto;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    backdrop-filter: blur(4px);
    transition: transform 0.15s ease, opacity 0.3s ease;
}

.mp-btn:active {
    transform: scale(0.92);
}

/* Botón de entrada (imagen embebida, abajo a la derecha) */
.mp-entry {
    position: absolute;
    bottom: 12px;
    right: 12px;
    z-index: 20;
    width: 46px;
    height: 46px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
}

/* Botón de cerrar (modo interactivo, arriba a la derecha) */
.mp-close {
    position: absolute;
    top: max(12px, env(safe-area-inset-top));
    right: max(12px, env(safe-area-inset-right));
    height: 40px;
    padding: 0 14px;
    gap: 6px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.02em;
}

/* Barra inferior del elemento seleccionado (modo interactivo) */
.mp-bar {
    position: absolute;
    left: 12px;
    right: 12px;
    bottom: max(12px, env(safe-area-inset-bottom));
    z-index: 25;
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(0, 0, 0, 0.72);
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 14px;
    padding: 10px 12px;
    color: #fff;
    backdrop-filter: blur(6px);
    pointer-events: auto;
}

.mp-bar-title {
    flex: 1;
    min-width: 0;
    font-size: 13px;
    font-weight: 600;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.mp-bar-btn {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding: 8px 14px;
    border-radius: 999px;
    cursor: pointer;
}

@media (prefers-reduced-motion: reduce) {
    .lens-frame {
        transition: none;
    }
    .lens-frame.mp-open.mp-anim :deep(.lens-layer) {
        transition: none;
    }
    .lens-frame.mp-open {
        animation: none;
    }
    .hotspot-center {
        animation: none;
    }
}
</style>

<style>
@property --lens-s {
    syntax: '<number>';
    inherits: true;
    initial-value: 0;
}
</style>
