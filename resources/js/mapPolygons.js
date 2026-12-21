/* Matemática de polígonos con curvas — fuente única para
   MapaInteractivo.vue. La herramienta standalone
   (public/herramienta-mapa.html) lleva una copia espejo de estas
   funciones (no puede importar módulos del proyecto).

   Formato de `points` (compatible hacia atrás):
     'x,y x,y ...'               → todos los vértices en recta
     'x,y~ax,ay,bx,by x,y ...'   → el vértice (x,y) tiene DOS controles:
         (ax,ay) = control del segmento que LLEGA desde el punto anterior
         (bx,by) = control del segmento que SALE hacia el punto siguiente
     'x,y~cx,cy' (legado)        → un solo control → se duplica a los dos lados

   Modelo: el segmento i→i+1 se dibuja como cúbica:
     C A B p_{i+1}   con A = cout de i (o p_i si es recto)
                      y B = cin de i+1 (o p_{i+1} si es recto)
   Un vértice con curva dobla AMBOS segmentos adyacentes, cada uno con
   su propio control (los dos lados se editan por separado). Sin
   controles → M/L/Z (recto, idéntico al formato original). */

export function parsePoints(str) {
    return String(str || '')
        .trim()
        .split(/\s+/)
        .filter(Boolean)
        .map((tok) => {
            const [head, ctrl] = tok.split('~');
            const [x, y] = head.split(',');
            const pt = [Number(x), Number(y)];
            if (ctrl) {
                const nums = ctrl.split(',').map(Number);
                if (nums.length >= 4 && nums.every((n) => Number.isFinite(n))) {
                    pt.push(nums[0], nums[1], nums[2], nums[3]);
                } else if (nums.length >= 2 && Number.isFinite(nums[0]) && Number.isFinite(nums[1])) {
                    // legado de una sola pareja: mismo control en los dos lados
                    pt.push(nums[0], nums[1], nums[0], nums[1]);
                }
            }
            return pt;
        });
}

export function hasCurve(poly) {
    const pts = typeof poly === 'string' ? parsePoints(poly) : poly.points || poly;
    return Array.isArray(pts) && pts.some((pt) => pt.length > 2);
}

/* Devuelve [A, B] para el segmento i→i+1: A = control de salida de i,
   B = control de entrada de i+1 (o los propios vértices si son rectos). */
function segmentControls(pts, i) {
    const a = pts[i];
    const b = pts[(i + 1) % pts.length];
    const out = (p) => (p.length >= 6 ? [p[4], p[5]] : p.length > 2 ? [p[2], p[3]] : [p[0], p[1]]);
    const inn = (p) => (p.length >= 6 ? [p[2], p[3]] : p.length > 2 ? [p[2], p[3]] : [p[0], p[1]]);
    return [out(a), inn(b)];
}

const f = (v) => Math.round(v * 100) / 100;

export function pathD(points, closed = true) {
    const n = points.length;
    if (!n) return '';
    let d = 'M' + f(points[0][0]) + ' ' + f(points[0][1]);
    const segs = closed ? n : n - 1;
    for (let i = 0; i < segs; i++) {
        const j = (i + 1) % n;
        const a = points[i];
        const b = points[j];
        if (a.length > 2 || b.length > 2) {
            const [A, B] = segmentControls(points, i);
            d +=
                'C' +
                f(A[0]) + ' ' + f(A[1]) + ' ' +
                f(B[0]) + ' ' + f(B[1]) + ' ' +
                f(b[0]) + ' ' + f(b[1]);
        } else {
            d += 'L' + f(b[0]) + ' ' + f(b[1]);
        }
    }
    if (closed) d += 'Z';
    return d;
}

/* Controles por defecto de un vértice curvado: [cin, cout].
   Cada lado avanza hacia su vecino (media arista · t) con empuje hacia
   el bisector interior (0.35 · arista · t) — así DOBLA los dos segmentos
   adyacentes, no solo el saliente. */
export function defaultControls(points, i, t) {
    const n = points.length;
    if (n < 3) return null;
    const prev = points[(i - 1 + n) % n];
    const cur = points[i];
    const next = points[(i + 1) % n];
    let area = 0;
    for (let k = 0; k < n; k++) {
        const a = points[k];
        const b = points[(k + 1) % n];
        area += a[0] * b[1] - b[0] * a[1];
    }
    const sign = area >= 0 ? 1 : -1;
    const u = [cur[0] - prev[0], cur[1] - prev[1]];
    const v = [next[0] - cur[0], next[1] - cur[1]];
    const lu = Math.hypot(u[0], u[1]) || 1;
    const lv = Math.hypot(v[0], v[1]) || 1;
    const nu = [(-u[1] / lu) * sign, (u[0] / lu) * sign];
    const nv = [(-v[1] / lv) * sign, (v[0] / lv) * sign];
    let bx = nu[0] + nv[0];
    let by = nu[1] + nv[1];
    const lb = Math.hypot(bx, by) || 1;
    bx /= lb;
    by /= lb;
    const s = Math.max(0, Math.min(t, 0.9));
    const cout = [
        cur[0] + v[0] * s * 0.5 + bx * s * lv * 0.35,
        cur[1] + v[1] * s * 0.5 + by * s * lv * 0.35,
    ];
    const cin = [
        cur[0] - u[0] * s * 0.5 + bx * s * lu * 0.35,
        cur[1] - u[1] * s * 0.5 + by * s * lu * 0.35,
    ];
    return [cin, cout];
}
