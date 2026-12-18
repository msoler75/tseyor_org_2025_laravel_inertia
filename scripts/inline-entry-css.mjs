// Fusiona en el CSS principal los CSS pequeños (<2 KB) del grafo estático de
// la portada, para que el <head> sirva UNA sola hoja de estilos en vez de 6
// peticiones bloqueantes (Lighthouse: ~130 ms de ahorro en red con latencia).
//
// Se ejecuta tras `vite build` (ver "build" en package.json):
//   node scripts/inline-entry-css.mjs
//
// Qué hace:
//   1. Cierra el grafo de imports estáticos de resources/js/app.js +
//      resources/js/Pages/Portada.vue desde public/build/manifest.json.
//   2. De ese grafo, fusiona al CSS principal los archivos .css < 2048 bytes.
//   3. Renombra el principal (hash nuevo — inmutable no sirva contenido viejo),
//      limpia las referencias en el manifest y en los .js (deps de preload).
//   4. Borra los archivos fusionados.
import { createHash } from 'node:crypto';
import { readFileSync, writeFileSync, readdirSync, unlinkSync, existsSync } from 'node:fs';
import { join } from 'node:path';

const BUILD = 'public/build';
const MANIFEST = join(BUILD, 'manifest.json');
const ENTRIES = ['resources/js/app.js', 'resources/js/Pages/Portada.vue'];
const MAX_MERGE_BYTES = 5120;

const manifest = JSON.parse(readFileSync(MANIFEST, 'utf8'));

// --- grafo de imports estáticos de las entradas -----------------------------
function staticClosure(entries) {
  const seen = new Set();
  const stack = [...entries];
  while (stack.length) {
    const key = stack.pop();
    if (seen.has(key) || !(key in manifest)) continue;
    seen.add(key);
    for (const imp of manifest[key].imports ?? []) stack.push(imp);
  }
  return [...seen];
}

const closure = staticClosure(ENTRIES);

// --- CSS del grafo: fusionables (<2 KB) y objetivo (el mayor) ---------------
const cssOfGraph = new Map(); // ruta relativa "assets/x.css" -> tamaño
for (const key of closure) {
  for (const css of manifest[key].css ?? []) {
    const path = join(BUILD, css);
    if (existsSync(path)) cssOfGraph.set(css, readFileSync(path).byteLength);
  }
}
if (cssOfGraph.size < 2) {
  console.log('[inline-css] nada que fusionar');
  process.exit(0);
}
const sorted = [...cssOfGraph.entries()].sort((a, b) => b[1] - a[1]);
const [targetRel, targetSize] = sorted[0];
const mergeables = sorted.slice(1).filter(([, size]) => size < MAX_MERGE_BYTES);
if (mergeables.length === 0) {
  console.log('[inline-css] sin CSS pequeños que fusionar');
  process.exit(0);
}

// --- fusionar contenido + renombrar principal con hash nuevo ----------------
let targetContent = readFileSync(join(BUILD, targetRel), 'utf8');
for (const [rel] of mergeables) {
  targetContent += `\n/* fusionado: ${rel} (inline-entry-css) */\n`;
  targetContent += readFileSync(join(BUILD, rel), 'utf8');
}
const baseName = targetRel.replace(/^assets\//, '').replace(/-[A-Za-z0-9_]{8}\.css$/, '');
const newHash = createHash('md5').update(targetContent).digest('hex').slice(0, 8);
const targetNewRel = `assets/${baseName}-${newHash}.css`;

writeFileSync(join(BUILD, targetNewRel), targetContent);
const oldTargetName = targetRel.replace(/^assets\//, '');
const newTargetName = targetNewRel.replace(/^assets\//, '');

// --- manifest: renombrar principal + purgar referencias fusionadas ----------
let manifestText = readFileSync(MANIFEST, 'utf8');
manifestText = manifestText.split(oldTargetName).join(newTargetName);
for (const [rel] of mergeables) {
  const name = rel.replace(/^assets\//, '');
  manifestText = manifestText.split(`"${name}", `).join('');
  manifestText = manifestText.split(`, "${name}"`).join('');
  manifestText = manifestText.split(`"${name}"`).join('""');
}
const manifest2 = JSON.parse(manifestText);
// borrar claves de módulo cuyo file sea un CSS fusionado (ya sin referencias)
for (const [rel] of mergeables) {
  for (const [key, value] of Object.entries(manifest2)) {
    if (value?.file === rel) delete manifest2[key];
  }
}
// arrays css con "" residuales → limpiar
for (const value of Object.values(manifest2)) {
  if (Array.isArray(value?.css)) {
    value.css = value.css.filter((c) => c && cssExists(value, c));
  }
}
function cssExists(_v, c) {
  return c !== '' && !mergeables.some(([rel]) => rel === c);
}
writeFileSync(MANIFEST, JSON.stringify(manifest2, null, 2));

// --- .js: referencias embebidas (deps de preload dinámico) ------------------
let jsFixed = 0;
for (const file of readdirSync(join(BUILD, 'assets'))) {
  if (!file.endsWith('.js')) continue;
  const path = join(BUILD, 'assets', file);
  let js = readFileSync(path, 'utf8');
  let changed = false;
  for (const [rel] of mergeables) {
    const name = rel.replace(/^assets\//, '');
    if (js.includes(name)) {
      js = js.split(name).join(newTargetName);
      changed = true;
    }
  }
  if (changed) {
    writeFileSync(path, js);
    jsFixed++;
  }
}

// --- borrar fusionados + viejo principal ------------------------------------
for (const [rel] of mergeables) unlinkSync(join(BUILD, rel));
unlinkSync(join(BUILD, targetRel));

console.log(
  `[inline-css] ${mergeables.length} CSS fusionados en ${targetNewRel} ` +
  `(+${((targetContent.length - targetSize) / 1024).toFixed(1)} KB) — ` +
  `${jsFixed} .js actualizados`
);
