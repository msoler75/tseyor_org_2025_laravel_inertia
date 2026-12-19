// Genera colecciones de iconos LOCALES separadas por área de uso:
//
//   resources/js/icon-collection.js          → core (entry: layout/nav/portada)
//   resources/js/icon-collection-archivos.js → explorador de /archivos
//   resources/js/icon-collection-editor.js   → barras TipTap (chunks de editor)
//   resources/js/icon-collection-resto.js    → páginas concretas (idle)
//
// Por qué separadas: cada área solo paga sus iconos. El core va en el entry
// (primera pintura); archivos/editor se importan con SU chunk; resto se carga
// en idle. Si algo falta en runtime, @iconify hace fallback a la API.
//
// ACTUALIZACIÓN AUTOMÁTICA: el plugin `iconos-locales` de vite.config.js
// llama a generateIconCollections() en buildStart — es decir, en CADA
// `vite build` y al arrancar el dev server. Si creás una página nueva o
// cambiás un icono, el próximo build regenera los packs solo. También se
// puede correr a mano: node scripts/build-icon-collection.mjs
//
// Si la API no está disponible, se conserva el archivo anterior (el build
// no se rompe); los archivos generados van en el repo.
import { readFileSync, writeFileSync, existsSync, readdirSync, statSync } from 'node:fs';
import { join, extname } from 'node:path';
import { pathToFileURL } from 'node:url';

const SRC = 'resources/js';
const OUT_CORE = 'resources/js/icon-collection.js';
const OUT_ARCHIVOS = 'resources/js/icon-collection-archivos.js';
const OUT_EDITOR = 'resources/js/icon-collection-editor.js';
const OUT_RESTO = 'resources/js/icon-collection-resto.js';
const SKIP = /icon-collection|\.test\./;
const LITERAL = /['"`]([a-z][a-z0-9-]*):([a-z][a-z0-9-]*)['"`]/g;
// Falsos positivos: clases Tailwind, estados CSS y módulos internos con forma "aa:bb"
const DENY_PREFIX = new Set([
  'md', 'sm', 'lg', 'xl', 'xs', 'hover', 'focus', 'active', 'disabled',
  'cursor', 'display', 'update', 'virtual', 'inertia', 'files', 'boletin',
  'font-variant-ligatures', 'archivos',
]);

function walk(dir, files = []) {
  for (const name of readdirSync(dir)) {
    const p = join(dir, name);
    if (statSync(p).isDirectory()) walk(p, files);
    else if (['.vue', '.js', '.mjs'].includes(extname(p)) && !SKIP.test(p)) files.push(p);
  }
  return files;
}

function areaOf(file) {
  const f = file.replace(/\\/g, '/');
  // Excepciones ANTES del genérico "Components/ → core": nada de área
  // específica puede colarse en el entry.
  if (f.includes('FolderExplorer') || /Pages\/Archivos/.test(f) || f.includes('FileManager.vue'))
    return 'archivos';
  if (/TipTap(Full|Simple)MenuBar/.test(f) || f.includes('TipTapEditor.vue'))
    return 'editor';
  if (f.includes('Components/Backpack/') || f.includes('js/backpack/'))
    return 'resto';
  if (['ImagesViewer', 'PWANotifications', 'ProcesarImagen', 'Uploader', 'ModalDropZone']
      .some((n) => f.includes(n)))
    return 'resto';
  if (f.includes('/Layouts/') || f.includes('/Stores/') || f.includes('/composables/') ||
      f.includes('/Components/') || f.endsWith('Pages/Portada.vue'))
    return 'core';
  // Datos compartidos del shell en la raíz (navigation.js, footer.js…):
  // se pintan en la primera carga — sus iconos van en el entry.
  if (/^resources\/js\/[^/]+\.js$/.test(f)) return 'core';
  return 'resto'; // resto de páginas
}

async function fetchPrefix(prefix, names) {
  const list = [...names];
  const icons = {};
  let width, height;
  for (let i = 0; i < list.length; i += 40) {
    const batch = list.slice(i, i + 40).join(',');
    const url = `https://api.iconify.design/${prefix}.json?icons=${encodeURIComponent(batch)}`;
    const res = await fetch(url, { headers: { Accept: 'application/json' } });
    if (!res.ok) throw new Error(`${prefix}: HTTP ${res.status}`);
    const data = await res.json();
    if (data.error) throw new Error(`${prefix}: ${data.error}`);
    Object.assign(icons, data.icons ?? {});
    if (data.width) width = data.width;
    if (data.height) height = data.height;
  }
  const missing = list.filter((n) => !icons[n]);
  return { collection: { prefix, icons, ...(width && { width }), ...(height && { height }) }, missing };
}

async function buildArea(areas, area, outPath) {
  const wanted = areas[area];
  const collections = [];
  const warnings = [];
  for (const [prefix, names] of [...wanted.entries()].sort()) {
    if (names.size === 0) continue;
    try {
      const { collection, missing } = await fetchPrefix(prefix, names);
      if (missing.length) warnings.push(`${area}/${prefix}: sin datos → ${missing.join(', ')}`);
      if (Object.keys(collection.icons).length) collections.push(collection);
    } catch (err) {
      warnings.push(`NO DESCARGADA ${area}/${prefix} (${err.message})`);
    }
  }
  if (collections.length === 0) {
    if (existsSync(outPath)) {
      warnings.push(`${area}: API no disponible — se conserva ${outPath}`);
      return { total: 0, warnings, kept: true };
    }
    return { total: 0, warnings, failed: true };
  }
  const total = collections.reduce((n, c) => n + Object.keys(c.icons).length, 0);
  const banner =
    `// Generado por scripts/build-icon-collection.mjs — no editar a mano.\n` +
    `// Área "${area}" — colecciones locales de Iconify (sin pedidos a la API en runtime).\n`;
  writeFileSync(outPath, `${banner}export default ${JSON.stringify(collections)};\n`);
  const kb = (readFileSync(outPath).byteLength / 1024).toFixed(1);
  console.log(`[iconos:${area}] ${total} iconos → ${outPath} (${kb} KB)`);
  return { total, warnings };
}

export async function generateIconCollections() {
  // 1) Escaneo: literal 'coleccion:icono' → conjunto de iconos POR ÁREA
  const areas = { core: new Map(), archivos: new Map(), editor: new Map(), resto: new Map() };
  for (const file of walk(SRC)) {
    const area = areaOf(file);
    const text = readFileSync(file, 'utf8');
    for (const m of text.matchAll(LITERAL)) {
      const [, prefix, name] = m;
      if (DENY_PREFIX.has(prefix)) continue;
      if (!areas[area].has(prefix)) areas[area].set(prefix, new Set());
      areas[area].get(prefix).add(name);
    }
  }

  // El core siempre gana: las demás áreas no repiten lo que ya lleva el entry
  const coreKeys = new Set();
  for (const [prefix, names] of areas.core) for (const n of names) coreKeys.add(`${prefix}:${n}`);
  for (const area of ['resto', 'archivos', 'editor']) {
    for (const [prefix, names] of areas[area]) {
      for (const n of [...names]) if (coreKeys.has(`${prefix}:${n}`)) names.delete(n);
    }
  }

  // 2) Descarga por colección y área → archivos generados
  const results = {};
  for (const [area, out] of [
    ['core', OUT_CORE],
    ['archivos', OUT_ARCHIVOS],
    ['editor', OUT_EDITOR],
    ['resto', OUT_RESTO],
  ]) {
    results[area] = await buildArea(areas, area, out);
  }

  const allWarnings = Object.values(results).flatMap((r) => r.warnings ?? []);
  if (allWarnings.length) console.warn(allWarnings.map((w) => `AVISO: ${w}`).join('\n'));

  const coreTotal = results.core?.total ?? 0;
  if (coreTotal === 0 && !results.core?.kept) {
    throw new Error('[iconos] sin colección core y sin archivo previo (se necesita una corrida con red).');
  }
  console.log(
    `[iconos] listo — core: ${coreTotal}, archivos: ${results.archivos?.total ?? 0}, ` +
    `editor: ${results.editor?.total ?? 0}, resto: ${results.resto?.total ?? 0}`
  );
  return results;
}

// Ejecución directa: node scripts/build-icon-collection.mjs
const invokedDirectly =
  process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href;
if (invokedDirectly) {
  generateIconCollections().catch((err) => {
    console.error(err.message || err);
    process.exit(1);
  });
}
