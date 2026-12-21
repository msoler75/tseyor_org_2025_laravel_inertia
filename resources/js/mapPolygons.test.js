import { describe, it, expect } from 'vitest';
import { parsePoints, hasCurve, pathD, defaultControls } from './mapPolygons.js';

describe('parsePoints', () => {
    it('parsea puntos rectos (formato actual)', () => {
        expect(parsePoints('10,20 30,40')).toEqual([
            [10, 20],
            [30, 40],
        ]);
    });

    it('parsea el par de controles ~ax,ay,bx,by (cin, cout)', () => {
        expect(parsePoints('10,20 30,40~55,45,60,65 100,10')).toEqual([
            [10, 20],
            [30, 40, 55, 45, 60, 65],
            [100, 10],
        ]);
    });

    it('el formato legado de una sola pareja se duplica a los dos lados', () => {
        expect(parsePoints('10,20 30,40~55,45 100,10')).toEqual([
            [10, 20],
            [30, 40, 55, 45, 55, 45],
            [100, 10],
        ]);
    });

    it('ignora controles mal formados sin romper', () => {
        expect(parsePoints('0,0 5,5~x,y 10,0')).toEqual([
            [0, 0],
            [5, 5],
            [10, 0],
        ]);
    });
});

describe('hasCurve', () => {
    it('detecta curvas en string y en arrays', () => {
        expect(hasCurve('1,1 2,2 3,3')).toBe(false);
        expect(hasCurve('1,1 2,2~9,9 9,9 3,3')).toBe(true);
        expect(hasCurve({ points: [[1, 1], [2, 2, 9, 9, 8, 8]] })).toBe(true);
        expect(hasCurve({ points: [[1, 1], [2, 2]] })).toBe(false);
    });
});

describe('pathD', () => {
    it('cierra con Z y usa L cuando no hay curvas', () => {
        const d = pathD(parsePoints('0,0 10,0 10,10'), true);
        expect(d).toBe('M0 0L10 0L10 10L0 0Z');
    });

    it('usa C cuando un vértice tiene control', () => {
        const d = pathD(parsePoints('0,0 10,0~20,20 10,10'), true);
        expect(d).toContain('C');
        expect(d.startsWith('M0 0')).toBe(true);
        expect(d.endsWith('Z')).toBe(true);
    });

    it('un vértice curvado dobla AMBOS segmentos adyacentes', () => {
        // vértice1 (índice1) con control: segmento0→1 (llegada) y1→2 (salida)
        const d = pathD(parsePoints('0,0 10,0~20,20 10,10 0,10'), true);
        const cCount = (d.match(/C/g) || []).length;
        expect(cCount).toBe(2);
    });

    it('abierto (sin Z) no cierra', () => {
        const d = pathD(parsePoints('0,0 10,0'), false);
        expect(d).toBe('M0 0L10 0');
    });
});

describe('defaultControls', () => {
    const rect = [[0, 0], [100, 0], [100, 100], [0, 100]]; // horario, área>0

    it('devuelve dos controles [cin, cout] hacia el interior', () => {
        const [cin, cout] = defaultControls(rect, 1, 0.35); // vértice (100,0)
        expect(cin).not.toBeNull();
        // cin avanza hacia el anterior (100,0)→(0,0): x <100
        expect(cin[0]).toBeLessThan(100);
        // cout avanza hacia el siguiente (100,0)→(100,100): y >0
        expect(cout[1]).toBeGreaterThan(0);
        // ambos empujados al interior (hacia el centro50,50)
        expect(cin[0]).toBeLessThan(100);
        expect(cout[0]).toBeLessThan(100);
        // y distintos entre sí (un lado no puede ser copia del otro)
        expect(cin[0]).not.toBeCloseTo(cout[0], 1);
        expect(cin[1]).not.toBeCloseTo(cout[1], 1);
    });

    it('la distancia crece con la intensidad t', () => {
        const [cinA] = defaultControls(rect, 1, 0.1);
        const [cinB] = defaultControls(rect, 1, 0.5);
        const dA = Math.hypot(cinA[0] - 100, cinA[1] - 0);
        const dB = Math.hypot(cinB[0] - 100, cinB[1] - 0);
        expect(dB).toBeGreaterThan(dA);
    });

    it('con orientación invertida (área negativa) sigue hacia el interior', () => {
        const ccw = [[0, 100], [100, 100], [100, 0], [0, 0]];
        const [cin, cout] = defaultControls(ccw, 1, 0.35); // vértice (100,100)
        // interior = centro (50,50): ambos controles con x<100 e y<100
        expect(cin[0]).toBeLessThan(100);
        expect(cin[1]).toBeLessThan(100);
        expect(cout[0]).toBeLessThan(100);
        expect(cout[1]).toBeLessThan(100);
    });
});
