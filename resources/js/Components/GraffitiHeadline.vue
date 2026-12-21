<script setup>
import {
  computed,
  nextTick,
  onBeforeUnmount,
  onMounted,
  ref,
  useId,
  watch,
} from 'vue'

const DESIGN_SIZE = 112

const props = defineProps({
  text: { type: String, required: true },
  as: { type: String, default: 'h1' },
  fontFamily: { type: String, default: 'Montserrat, sans-serif' },
  fontWeight: { type: [Number, String], default: 800 },

  // Tamaño: número (px), "48px", "3rem", "2em", "clamp(28px, 5vw, 84px)"
  fontSize: { type: [Number, String], default: 112 },
  // Clases Tailwind responsive para el tamaño, p.ej. "text-2xl sm:text-4xl lg:text-[70px]"
  fontClass: { type: String, default: '' },

  // 'responsive' => usa fontClass/fontSize CSS real | 'fit' => llena el contenedor | 'fixed' => px exactos
  sizeMode: { type: String, default: 'responsive' },

  // Líneas explícitas (si se pasa, tiene prioridad sobre text)
  lines: { type: Array, default: null },
  // Partición automática en pantallas estrechas, p.ej. ['MUNDO', 'ARMÓNICO']
  mobileLines: { type: Array, default: null },
  // Ancho en px por debajo del cual se usa mobileLines (Tailwind sm = 640)
  mobileBreakpoint: { type: Number, default: 640 },
  // Interlineado relativo a DESIGN_SIZE
  lineHeightRatio: { type: Number, default: 1.12 },

  paddingRatio: { type: Number, default: 0.04 },

  gradientStops: {
    type: Array,
    default: () => ['#fde047', '#eab308', 'secondary'],
  },
  bevelColor: { type: String, default: '#fffbeb' },
  bevelOpacity: { type: Number, default: 0.35 },
  bevelRatio: { type: Number, default: 0.014 },
  bevelBlurFactor: { type: Number, default: 0.35 },

  sheenColor: { type: String, default: '#ffffff' },
  sheenOpacity: { type: Number, default: 0.36 },

  shadowColor: { type: String, default: '#0c4a6e' },
  shadowOpacity: { type: Number, default: 0.35 },
  shadowBlurRatio: { type: Number, default: 0.08 },
  shadowOffsetRatio: { type: Number, default: 0.09 },
  shadows: { type: Array, default: null },

  maxWidthClass: { type: String, default: 'max-w-full' },
})

const uid = useId().replace(/:/g, '')
const gradId = `gh-grad-${uid}`
const sheenId = `gh-sheen-${uid}`
const shadowId = `gh-shadow-${uid}`
const bevelId = `gh-bevel-${uid}`
const maskId = `gh-mask-${uid}`

const rootRef = ref(null)
const sizeProbeRef = ref(null)

const themeTick = ref(0)
const computedFontSizePx = ref(
  typeof props.fontSize === 'number' && Number.isFinite(props.fontSize)
    ? Math.max(0, props.fontSize)
    : DESIGN_SIZE,
)

// ------------------------------------------------------------------
// Líneas: se renderizan AMBAS disposiciones (desktop y mobile) y una
// media query inline (variantCss) elige en el primer pintado. El server
// no conoce el viewport: si la elección dependiera de JS, el SSR serviría
// siempre la línea única y el móvil saltaría1→2 líneas al hidratar.
// ------------------------------------------------------------------
const desktopLines = computed(() =>
  Array.isArray(props.lines) && props.lines.length > 0
    ? props.lines
    : [props.text],
)

const hasMobileVariant = computed(
  () =>
    !(Array.isArray(props.lines) && props.lines.length > 0) &&
    Array.isArray(props.mobileLines) &&
    props.mobileLines.length > 0,
)

const renderVariants = computed(() => {
  const out = [{ key: 'd', lines: desktopLines.value }]
  if (hasMobileVariant.value) {
    out.push({ key: 'm', lines: props.mobileLines })
  }
  return out
})

const variantCss = computed(() => {
  // Clases únicas por instancia: sin ellas, la regla sin media query de
  // otra instancia (p.ej. TSEYOR) pisaba en la cascada la ocultación de
  // esta (mismo especificidad, orden posterior en el DOM).
  const d = `ghd-${uid}`
  const base = `.${d}{display:block}`
  if (!hasMobileVariant.value) {
    return base
  }
  const m = `ghm-${uid}`
  const max = Math.max(1, Math.floor(props.mobileBreakpoint) - 1)
  return (
    `${base}.${m}{display:none}` +
    `@media(max-width:${max}px){.${d}{display:none}.${m}{display:block}}`
  )
})

// Ancho determinista (mismo valor en server y cliente): el getBBox tras
// fonts.ready redefinía el viewBox y el svg "saltaba" al montar.
function estimateWidth(lines) {
  let maxLen = 0
  for (const line of lines) maxLen = Math.max(maxLen, line.length)
  return Math.ceil(maxLen * DESIGN_SIZE * 0.66)
}

const lineHeightUnits = computed(() => DESIGN_SIZE * props.lineHeightRatio)
const paddingX = computed(() => DESIGN_SIZE * Math.max(0, props.paddingRatio))

function vbHeightFor(lineCount) {
  return Math.ceil(
    DESIGN_SIZE + (lineCount - 1) * lineHeightUnits.value + DESIGN_SIZE * 0.24,
  )
}

function vbWidthFor(lines) {
  return Math.ceil(estimateWidth(lines) + paddingX.value * 2)
}

function viewBoxFor(v) {
  return `0 0 ${vbWidthFor(v.lines)} ${vbHeightFor(v.lines.length)}`
}

function centerXFor(v) {
  return Math.round(vbWidthFor(v.lines) / 2)
}

function sheenHeightFor(v) {
  return Math.round(vbHeightFor(v.lines.length) * 0.46)
}

const baselineY = computed(() => Math.round(DESIGN_SIZE * 0.94))

// Tamaño del svg responsive: alto en em (proporción del viewBox) + la clase
// fontClass pone el font-size en el propio svg → el navegador aplica el
// tamaño por breakpoint en el primer pintado, sin JS ni saltos.
function styleFor(v) {
  if (props.sizeMode === 'fit') {
    return { width: '100%', height: 'auto' }
  }
  const vbH = vbHeightFor(v.lines.length)
  if (props.sizeMode === 'fixed') {
    const fs = parseStaticFontSize(props.fontSize) ?? DESIGN_SIZE
    const h = +(fs * (vbH / DESIGN_SIZE)).toFixed(2)
    const w = +(h * (vbWidthFor(v.lines) / vbH)).toFixed(2)
    return { width: `${w}px`, height: `${h}px` }
  }
  const style = {
    height: `calc(${(vbH / DESIGN_SIZE).toFixed(4)} * 1em)`,
  }
  if (!props.fontClass) {
    style.fontSize =
      typeof props.fontSize === 'number'
        ? `${props.fontSize}px`
        : String(props.fontSize)
  }
  return style
}

function parseStaticFontSize(value) {
  if (typeof value === 'number' && Number.isFinite(value)) {
    return Math.max(0, value)
  }
  if (typeof value === 'string') {
    const trimmed = value.trim()
    const num = parseFloat(trimmed)
    if (!Number.isFinite(num)) return DESIGN_SIZE

    if (trimmed.endsWith('rem') && typeof document !== 'undefined') {
      const rootPx =
        parseFloat(getComputedStyle(document.documentElement).fontSize) || 16
      return Math.max(0, num * rootPx)
    }
    if (trimmed.endsWith('em') && typeof document !== 'undefined') {
      const parent = rootRef.value?.parentElement || document.documentElement
      const parentPx = parseFloat(getComputedStyle(parent).fontSize) || 16
      return Math.max(0, num * parentPx)
    }
    if (trimmed.endsWith('px')) {
      return Math.max(0, num)
    }
  }
  return null
}

function syncComputedFontSize() {
  if (typeof window === 'undefined') return

  if (props.fontClass && sizeProbeRef.value) {
    const px = parseFloat(getComputedStyle(sizeProbeRef.value).fontSize)
    if (Number.isFinite(px) && px > 0) {
      computedFontSizePx.value = px
      return
    }
  }

  if (typeof props.fontSize === 'string' && sizeProbeRef.value) {
    const staticPx = parseStaticFontSize(props.fontSize)
    if (staticPx !== null) {
      computedFontSizePx.value = staticPx
      return
    }
    const px = parseFloat(getComputedStyle(sizeProbeRef.value).fontSize)
    if (Number.isFinite(px) && px > 0) {
      computedFontSizePx.value = px
      return
    }
  }

  computedFontSizePx.value =
    typeof props.fontSize === 'number' && Number.isFinite(props.fontSize)
      ? Math.max(0, props.fontSize)
      : DESIGN_SIZE
}

const targetFontSizePx = computed(() => computedFontSizePx.value)

const probeStyle = computed(() => {
  if (props.fontClass) return null
  if (typeof props.fontSize === 'string') {
    return { fontSize: props.fontSize }
  }
  return null
})

const bevelRadius = computed(() => {
  const raw = DESIGN_SIZE * props.bevelRatio
  return +Math.min(6, Math.max(0.4, raw)).toFixed(2)
})
const bevelShift = computed(() => +(bevelRadius.value * 0.5).toFixed(2))
const bevelBlur = computed(() =>
  +(bevelRadius.value * 0.375 * props.bevelBlurFactor).toFixed(2),
)

// ------------------------------------------------------------------
// Colores: los nombres de daisyUI (primary, secondary…) se emiten como
// var(--color-…, fallback) en vez del nombre crudo. El server no puede
// leer variables CSS: emitir stop-color="primary" pintaba NEGRO (color
// inválido → valor por defecto de stop-color). Con var() el navegador
// resuelve al primer pintado (el CSS va inline en el HTML) y además el
// color sigue al tema sin re-render.
// ------------------------------------------------------------------
const DAISY_VAR_MAP = {
  primary: ['--color-primary', '--p'],
  'primary-content': ['--color-primary-content', '--pc'],
  secondary: ['--color-secondary', '--s'],
  'secondary-content': ['--color-secondary-content', '--sc'],
  accent: ['--color-accent', '--a'],
  neutral: ['--color-neutral', '--n'],
  info: ['--color-info', '--in'],
  success: ['--color-success', '--su'],
  warning: ['--color-warning', '--wa'],
  error: ['--color-error', '--er'],
}

// Valores del tema light (app.css) por si la variable no está disponible
const DAISY_FALLBACKS = {
  primary: 'oklch(0.52 0.14 254)',
  'primary-content': 'oklch(0.99 0.005 254)',
  secondary: 'oklch(0.65 0.15 33)',
  'secondary-content': 'oklch(0.99 0.02 33)',
  accent: 'oklch(0.55 0.08 290)',
  neutral: 'oklch(0.45 0.02 265)',
  info: 'oklch(0.78 0.06 240)',
  success: 'oklch(0.6 0.15 160)',
  warning: 'oklch(0.68 0.13 75)',
  error: 'oklch(0.55 0.18 30)',
}

function resolveColor(input) {
  void themeTick.value
  if (!input || typeof input !== 'string') return '#eab308'
  const raw = input.trim()

  const candidates = DAISY_VAR_MAP[raw]
  if (candidates) {
    const fb = DAISY_FALLBACKS[raw] || '#808080'
    let expr = `var(${candidates[candidates.length - 1]}, ${fb})`
    for (let i = candidates.length - 2; i >= 0; i--) {
      expr = `var(${candidates[i]}, ${expr})`
    }
    return expr
  }

  // hex, nombres CSS (orange, yellow…) y var(…): válidos tal cual, y
  // distintos entre server/cliente solo si se normalizaban — no hacerlo.
  return raw
}

const resolvedStops = computed(() => [
  resolveColor(props.gradientStops?.[0] ?? '#fde047'),
  resolveColor(props.gradientStops?.[1] ?? '#eab308'),
  resolveColor(props.gradientStops?.[2] ?? 'secondary'),
])
const resolvedBevelColor = computed(() => resolveColor(props.bevelColor))
const resolvedSheenColor = computed(() => resolveColor(props.sheenColor))
const resolvedShadowColor = computed(() => resolveColor(props.shadowColor))

const effectiveBevelOpacity = computed(() => {
  const px = targetFontSizePx.value
  if (px <= 0) return 0
  if (px < 10) return +(props.bevelOpacity * (px / 10)).toFixed(3)
  return props.bevelOpacity
})

const sheenMidOpacity = computed(() => +(props.sheenOpacity * 0.14).toFixed(3))

const resolvedShadows = computed(() => {
  const px = targetFontSizePx.value
  if (px <= 0) return []
  if (props.shadowOpacity <= 0 && !props.shadows) return []

  const tinyScale = px < 8 ? Math.max(0.25, px / 8) : 1

  const rawList = Array.isArray(props.shadows)
    ? props.shadows
    : [
        {
          dxRatio: 0,
          dyRatio: 0.045,
          blurRatio: 0,
          opacity: props.shadowBlurRatio === 0 ? props.shadowOpacity : 0,
          color: props.shadowColor,
        },
        {
          dxRatio: 0,
          dyRatio: props.shadowOffsetRatio,
          blurRatio: props.shadowBlurRatio,
          opacity: props.shadowOpacity,
          color: props.shadowColor,
        },
      ]

  return rawList
    .filter((s) => (s?.opacity ?? 0) > 0)
    .map((s) => {
      const blur = Math.max(0, +(DESIGN_SIZE * (s.blurRatio ?? 0)).toFixed(2))
      return {
        dx: Math.round(
          DESIGN_SIZE * (s.dxRatio ?? (s.dx ? s.dx / DESIGN_SIZE : 0)),
        ),
        dy: Math.round(DESIGN_SIZE * (s.dyRatio ?? 0.05)),
        stdDeviation: blur,
        opacity: +(s.opacity * tinyScale).toFixed(3),
        color: resolveColor(s.color ?? props.shadowColor),
      }
    })
})

let resizeObserver = null
let themeObserver = null

function onWindowResize() {
  syncComputedFontSize()
}

onMounted(() => {
  themeTick.value++
  syncComputedFontSize()

  window.addEventListener('resize', onWindowResize, { passive: true })

  if (typeof ResizeObserver !== 'undefined') {
    resizeObserver = new ResizeObserver(() => {
      syncComputedFontSize()
    })
    if (sizeProbeRef.value) resizeObserver.observe(sizeProbeRef.value)
    if (rootRef.value?.parentElement) {
      resizeObserver.observe(rootRef.value.parentElement)
    }
  }

  if (
    typeof MutationObserver !== 'undefined' &&
    typeof document !== 'undefined'
  ) {
    themeObserver = new MutationObserver(() => {
      themeTick.value++
      syncComputedFontSize()
    })
    themeObserver.observe(document.documentElement, {
      attributes: true,
      attributeFilter: ['data-theme', 'class', 'style'],
    })
  }
})

onBeforeUnmount(() => {
  window.removeEventListener('resize', onWindowResize)
  resizeObserver?.disconnect()
  themeObserver?.disconnect()
})

watch(
  () => [props.fontSize, props.fontClass],
  () => {
    nextTick(() => syncComputedFontSize())
  },
)
</script>

<template>
  <div
    ref="rootRef"
    class="relative inline-flex justify-center"
    :class="maxWidthClass"
  >
    <component :is="as" class="sr-only">{{ text }}</component>

    <span
      ref="sizeProbeRef"
      aria-hidden="true"
      class="sr-only pointer-events-none"
      :class="fontClass"
      :style="probeStyle"
    />

    <!-- Elegición de líneas por CSS: el server emite ambas disposiciones
         y el navegador elige en el primer pintado (sin salto1→2 líneas).
         Ojo: un <style> literal se ignora en templates de cliente
         (ignoreSideEffectTags) — por eso va como componente dinámico. -->
    <component :is="'style'">{{ variantCss }}</component>

    <svg
      v-for="v in renderVariants"
      :key="v.key"
      :class="[v.key === 'd' ? `ghd-${uid}` : `ghm-${uid}`, 'overflow-visible select-none', sizeMode === 'responsive' ? fontClass : null]"
      :style="styleFor(v)"
      style="width: auto; max-width: 100%"
      :viewBox="viewBoxFor(v)"
      role="img"
      :aria-label="text"
    >
      <defs>
        <linearGradient :id="gradId + '-' + v.key" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" :stop-color="resolvedStops[0]" />
          <stop offset="50%" :stop-color="resolvedStops[1]" />
          <stop offset="100%" :stop-color="resolvedStops[2]" />
        </linearGradient>

        <linearGradient :id="sheenId + '-' + v.key" x1="0" y1="0" x2="0" y2="1">
          <stop
            offset="0%"
            :stop-color="resolvedSheenColor"
            :stop-opacity="sheenOpacity"
          />
          <stop
            offset="42%"
            :stop-color="resolvedSheenColor"
            :stop-opacity="sheenMidOpacity"
          />
          <stop
            offset="100%"
            :stop-color="resolvedSheenColor"
            :stop-opacity="0"
          />
        </linearGradient>

        <filter
          v-if="resolvedShadows.length"
          :id="shadowId + '-' + v.key"
          x="-30%"
          y="-35%"
          width="160%"
          height="190%"
        >
          <feDropShadow
            v-for="(s, idx) in resolvedShadows"
            :key="idx"
            :dx="s.dx"
            :dy="s.dy"
            :stdDeviation="s.stdDeviation"
            :flood-color="s.color"
            :flood-opacity="s.opacity"
          />
        </filter>

        <filter
          :id="bevelId + '-' + v.key"
          x="-5%"
          y="-5%"
          width="110%"
          height="110%"
          color-interpolation-filters="sRGB"
        >
          <feMorphology
            in="SourceAlpha"
            operator="erode"
            :radius="bevelRadius"
            result="eroded"
          />
          <feComposite
            in="SourceAlpha"
            in2="eroded"
            operator="out"
            result="rim"
          />
          <feOffset
            in="rim"
            :dx="bevelShift"
            :dy="bevelShift"
            result="rim-shift"
          />
          <feComposite
            in="rim-shift"
            in2="SourceAlpha"
            operator="in"
            result="rim-clipped"
          />
          <feGaussianBlur
            in="rim-clipped"
            :stdDeviation="bevelBlur"
            result="rim-soft"
          />
          <feFlood
            :flood-color="resolvedBevelColor"
            :flood-opacity="effectiveBevelOpacity"
            result="rim-color"
          />
          <feComposite
            in="rim-color"
            in2="rim-soft"
            operator="in"
            result="rim-final"
          />
          <feMerge>
            <feMergeNode in="SourceGraphic" />
            <feMergeNode in="rim-final" />
          </feMerge>
        </filter>

        <mask :id="maskId + '-' + v.key">
          <rect
            :width="vbWidthFor(v.lines)"
            :height="vbHeightFor(v.lines.length)"
            fill="black"
          />
          <text
            :x="centerXFor(v)"
            :y="baselineY"
            text-anchor="middle"
            fill="white"
            :font-family="fontFamily"
            :font-weight="fontWeight"
            :font-size="DESIGN_SIZE"
          >
            <tspan
              v-for="(line, idx) in v.lines"
              :key="`m-${idx}`"
              :x="centerXFor(v)"
              :dy="idx === 0 ? 0 : lineHeightUnits"
            >
              {{ line }}
            </tspan>
          </text>
        </mask>
      </defs>

      <g
        :filter="
          resolvedShadows.length ? `url(#${shadowId}-${v.key})` : null
        "
      >
        <text
          :x="centerXFor(v)"
          :y="baselineY"
          text-anchor="middle"
          :fill="`url(#${gradId}-${v.key})`"
          :filter="`url(#${bevelId}-${v.key})`"
          :font-family="fontFamily"
          :font-weight="fontWeight"
          :font-size="DESIGN_SIZE"
        >
          <tspan
            v-for="(line, idx) in v.lines"
            :key="`t-${idx}`"
            :x="centerXFor(v)"
            :dy="idx === 0 ? 0 : lineHeightUnits"
          >
            {{ line }}
          </tspan>
        </text>

        <rect
          x="0"
          y="0"
          :width="vbWidthFor(v.lines)"
          :height="sheenHeightFor(v)"
          :fill="`url(#${sheenId}-${v.key})`"
          :mask="`url(#${maskId}-${v.key})`"
          pointer-events="none"
        />
      </g>
    </svg>
  </div>
</template>
