// Genera resources/js/icon-collection.js con SOLO los iconos usados en el código.
//
// Por qué: @iconify/vue pide los iconos a api.iconify.design en runtime
// (~4 requests externos en la portada, iconos con pop-in tarde, dependencia
// de un tercero). Con esta colección local, addCollection() llena el store
// ANTES del montaje → cero pedidos a la API, iconos con la página.
//
// Las colecciones completas pesan MB (ph =4.5MB) — por eso se extrae solo
// lo usado (~189 iconos ≈ decenas de KB). Si el script no puede consultar la
// API, conserva el archivo anterior y sale con aviso (el build no se rompe);
// si falta algún icono en runtime, @iconify hace fallback a la API solo para
// ese (graceful).
//
// Uso: node scripts/build-icon-collection.mjs   (también corre solo en `npm run build`)
import { readFileSync, writeFileSync, existsSync, readdirSync, statSync } from 'node:fs';
import { join, extname } from 'node:path';

const SRC = 'resources/js';
const OUT = 'resources/js/icon-collection.js';
const SKIP = /\.test\./;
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

// 1) Escaneo de literales 'coleccion:icono'
const byPrefix = new Map();
for (const file of walk(SRC)) {
  const text = readFileSync(file, 'utf8');
  for (const m of text.matchAll(LITERAL)) {
    const [, prefix, name] = m;
    if (DENY_PREFIX.has(prefix)) continue;
    if (!byPrefix.has(prefix)) byPrefix.set(prefix, new Set());
    byPrefix.get(prefix).add(name);
  }
}

// 2) Descarga por colección (batches para no pasar el límite de URL)
async function fetchPrefix(prefix, names) {
  const list = [...names];
  const icons = {};
  for (let i = 0; i < list.length; i += 40) {
    const batch = list.slice(i, i + 40).join(',');
    const url = `https://api.iconify.design/${prefix}.json?icons=${encodeURIComponent(batch)}`;
    const res = await fetch(url, { headers: { Accept: 'application/json' } });
    if (!res.ok) throw new Error(`${prefix}: HTTP ${res.status}`);
    const data = await res.json();
    if (data.error) throw new Error(`${prefix}: ${data.error}`);
    Object.assign(icons, data.icons ?? {});
    if (data.width) var width = data.width;
    if (data.height) var height = data.height;
  }
  const missing = list.filter((n) => !icons[n]);
  return { collection: { prefix, icons, ...(width && { width }), ...(height && { height }) }, missing };
}

const collections = [];
const warnings = [];
for (const [prefix, names] of [...byPrefix.entries()].sort()) {
  try {
    const { collection, missing } = await fetchPrefix(prefix, names);
    if (missing.length) warnings.push(`${prefix}: sin datos → ${missing.join(', ')}`);
    if (Object.keys(collection.icons).length) collections.push(collection);
    console.log(`  ${prefix}: ${Object.keys(collection.icons).length}/${names.size} iconos`);
  } catch (err) {
    warnings.push(`NO DESCARGADA ${prefix} (${err.message})`);
  }
}

if (collections.length === 0) {
  if (existsSync(OUT)) {
    console.warn('[iconos] API no disponible — se conserva la colección anterior.');
    console.warn(warnings.join('\n'));
    process.exit(0);
  }
  console.error('[iconos] sin colección generada y sin archivo previo.');
  process.exit(1);
}

// 3) Salida como módulo JS (addCollection itera el array en app.js)
const total = collections.reduce((n, c) => n + Object.keys(c.icons).length, 0);
const banner =
  '// Generado por scripts/build-icon-collection.mjs — no editar a mano.\n' +
  '// Colecciones locales de Iconify: evita pedidos a api.iconify.design en runtime.\n';
writeFileSync(OUT, `${banner}export default ${JSON.stringify(collections)};\n`);

const kb = (readFileSync(OUT).byteLength / 1024).toFixed(1);
console.log(`[iconos] ${total} iconos, ${collections.length} colecciones → ${OUT} (${kb} KB)`);
if (warnings.length) console.warn(warnings.map((w) => `AVISO: ${w}`).join('\n'));
