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

  // Tamaño real deseado: número (px), "48px", "3rem", "2em"
  fontSize: { type: [Number, String], default: 112 },
  // 'fixed' => respeta fontSize en pantalla | 'fit' => llena el contenedor
  sizeMode: { type: String, default: 'fixed' },

  // Aire interno del viewBox en proporción a DESIGN_SIZE (0 = pegado)
  paddingRatio: { type: Number, default: 0.04 },

  // Colores: hex, rgb/oklch, 'var(--...)' o tokens de daisyUI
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
const svgRef = ref(null)
const measureTextRef = ref(null)

const themeTick = ref(0)
const envTick = ref(0)

function parseFontSizeToPx(value) {
  void envTick.value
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
    return Math.max(0, num)
  }
  return DESIGN_SIZE
}

const targetFontSizePx = computed(() => parseFontSizeToPx(props.fontSize))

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

let colorProbeEl = null

function ensureColorProbe() {
  if (typeof document === 'undefined') return null
  if (colorProbeEl && colorProbeEl.isConnected) return colorProbeEl
  const el = document.createElement('span')
  el.style.position = 'fixed'
  el.style.pointerEvents = 'none'
  el.style.opacity = '0'
  el.style.visibility = 'hidden'
  ;(rootRef.value || document.body).appendChild(el)
  colorProbeEl = el
  return el
}

function readCssVar(name) {
  if (typeof document === 'undefined') return ''
  const targets = [rootRef.value, document.documentElement].filter(Boolean)
  for (const target of targets) {
    const val = getComputedStyle(target).getPropertyValue(name).trim()
    if (val) return val
  }
  return ''
}

function resolveColor(input) {
  void themeTick.value
  if (!input || typeof input !== 'string') return '#eab308'
  const raw = input.trim()

  const candidates = DAISY_VAR_MAP[raw]
  if (candidates) {
    for (const varName of candidates) {
      const val = readCssVar(varName)
      if (val) {
        const normalized =
          val.includes(' ') && !val.includes('(') ? `oklch(${val})` : val
        return normalizeForSvg(normalized) || normalized
      }
    }
  }

  if (raw.startsWith('var(')) {
    const match = raw.match(/var\(\s*(--[^,\s)]+)/)
    if (match) {
      const val = readCssVar(match[1])
      if (val) return normalizeForSvg(val) || raw
    }
  }

  return normalizeForSvg(raw) || raw
}

function normalizeForSvg(colorStr) {
  const probe = ensureColorProbe()
  if (!probe) return colorStr
  probe.style.color = ''
  probe.style.color = colorStr
  const computed = getComputedStyle(probe).color
  return computed && computed !== '' ? computed : colorStr
}

const resolvedStops = computed(() => [
  resolveColor(props.gradientStops?.[0] ?? '#fde047'),
  resolveColor(props.gradientStops?.[1] ?? '#eab308'),
  resolveColor(props.gradientStops?.[2] ?? 'secondary'),
])
const resolvedBevelColor = computed(() => resolveColor(props.bevelColor))
const resolvedSheenColor = computed(() => resolveColor(props.sheenColor))
const resolvedShadowColor = computed(() => resolveColor(props.shadowColor))

// Geometría en espacio fijo DESIGN_SIZE (evita que el bevel se rompa al escalar)
const contentWidth = ref(900)
const paddingX = computed(() => DESIGN_SIZE * Math.max(0, props.paddingRatio))
const viewBoxWidth = computed(() =>
  Math.max(1, Math.ceil(contentWidth.value + paddingX.value * 2)),
)
const viewBoxHeight = computed(() => Math.ceil(DESIGN_SIZE * 1.24))
const baselineY = computed(() => Math.round(DESIGN_SIZE * 0.98))
const centerX = computed(() => viewBoxWidth.value / 2)
const sheenHeight = computed(() => Math.round(viewBoxHeight.value * 0.46))

// Bisel estable en DESIGN_SIZE; si se renderiza muy chico (< 10px), atenuamos suave sin romper filtro
const bevelRadius = computed(() => {
  const raw = DESIGN_SIZE * props.bevelRatio
  return +Math.min(6, Math.max(0.4, raw)).toFixed(2)
})
const bevelShift = computed(() => +(bevelRadius.value * 0.5).toFixed(2))
const bevelBlur = computed(() =>
  +(bevelRadius.value * 0.375 * props.bevelBlurFactor).toFixed(2),
)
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

  // En tamaños diminutos (< 8px), suavizamos la opacidad en vez de colapsar el filtro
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
        dx: Math.round(DESIGN_SIZE * (s.dxRatio ?? (s.dx ? s.dx / DESIGN_SIZE : 0))),
        dy: Math.round(DESIGN_SIZE * (s.dyRatio ?? 0.05)),
        stdDeviation: blur,
        opacity: +(s.opacity * tinyScale).toFixed(3),
        color: resolveColor(s.color ?? props.shadowColor),
      }
    })
})

// Dimensiones reales en pantalla para sizeMode === 'fixed'
const aspectRatio = computed(() => viewBoxWidth.value / viewBoxHeight.value)
const svgStyle = computed(() => {
  if (props.sizeMode === 'fit') {
    return { width: '100%', height: 'auto' }
  }
  const heightPx = Math.max(1, +(targetFontSizePx.value * 1.24).toFixed(2))
  const widthPx = Math.max(1, +(heightPx * aspectRatio.value).toFixed(2))
  return {
    width: `${widthPx}px`,
    height: `${heightPx}px`,
    maxWidth: '100%',
  }
})

let resizeObserver = null
let themeObserver = null

async function measure() {
  if (typeof document !== 'undefined' && 'fonts' in document) {
    try {
      await document.fonts.ready
    } catch {
      // Ignorar si falla en algún entorno
    }
  }
  await nextTick()
  const el = measureTextRef.value
  if (!el) return
  const bbox = el.getBBox()
  if (bbox.width > 0) {
    contentWidth.value = Math.ceil(bbox.width)
  }
}

onMounted(() => {
  themeTick.value++
  envTick.value++
  measure()

  if (rootRef.value && typeof ResizeObserver !== 'undefined') {
    resizeObserver = new ResizeObserver(() => {
      envTick.value++
      measure()
    })
    resizeObserver.observe(rootRef.value)
  }

  if (typeof MutationObserver !== 'undefined' && typeof document !== 'undefined') {
    themeObserver = new MutationObserver(() => {
      themeTick.value++
    })
    themeObserver.observe(document.documentElement, {
      attributes: true,
      attributeFilter: ['data-theme', 'class', 'style'],
    })
  }
})

onBeforeUnmount(() => {
  resizeObserver?.disconnect()
  themeObserver?.disconnect()
  colorProbeEl?.remove()
  colorProbeEl = null
})

watch(
  () => [props.text, props.fontFamily, props.fontWeight],
  () => measure(),
)
</script>

<template>
  <div ref="rootRef" class="inline-block" :class="maxWidthClass">
    <component :is="as" class="sr-only">{{ text }}</component>

    <svg
      ref="svgRef"
      :viewBox="`0 0 ${viewBoxWidth} ${viewBoxHeight}`"
      :style="svgStyle"
      class="block overflow-visible select-none"
      role="img"
      :aria-label="text"
    >
      <defs>
        <linearGradient :id="gradId" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" :stop-color="resolvedStops[0]" />
          <stop offset="50%" :stop-color="resolvedStops[1]" />
          <stop offset="100%" :stop-color="resolvedStops[2]" />
        </linearGradient>

        <linearGradient :id="sheenId" x1="0" y1="0" x2="0" y2="1">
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
          :id="shadowId"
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
          :id="bevelId"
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

        <mask :id="maskId">
          <rect :width="viewBoxWidth" :height="viewBoxHeight" fill="black" />
          <text
            ref="measureTextRef"
            :x="centerX"
            :y="baselineY"
            text-anchor="middle"
            fill="white"
            :font-family="fontFamily"
            :font-weight="fontWeight"
            :font-size="DESIGN_SIZE"
          >
            {{ text }}
          </text>
        </mask>
      </defs>

      <g :filter="resolvedShadows.length ? `url(#${shadowId})` : null">
        <text
          :x="centerX"
          :y="baselineY"
          text-anchor="middle"
          :fill="`url(#${gradId})`"
          :filter="`url(#${bevelId})`"
          :font-family="fontFamily"
          :font-weight="fontWeight"
          :font-size="DESIGN_SIZE"
        >
          {{ text }}
        </text>

        <rect
          x="0"
          y="0"
          :width="viewBoxWidth"
          :height="sheenHeight"
          :fill="`url(#${sheenId})`"
          :mask="`url(#${maskId})`"
          pointer-events="none"
        />
      </g>
    </svg>
  </div>
</template>
