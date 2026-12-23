import { describe, it, expect, vi, afterEach } from "vitest";
import {
  esEventoEnCurso,
  esFechaFutura,
  formatDateTimeLocalToUTC,
  buildGoogleCalendarDates,
} from "./fechas.js";

const fijarAhora = (iso) => {
  vi.useFakeTimers();
  vi.setSystemTime(new Date(iso));
};

afterEach(() => {
  vi.useRealTimers();
});

describe("esEventoEnCurso (hora de Europe/Madrid)", () => {
  it("evento de hoy en curso según la hora de Madrid", () => {
    // 19:30 en Madrid (UTC+1 en noviembre)
    fijarAhora("2026-11-04T18:30:00Z");
    expect(esEventoEnCurso("2026-11-04", "19:00")).toBe(true);
  });

  it("no está en curso 3 horas antes de empezar", () => {
    // 16:00 en Madrid
    fijarAhora("2026-11-04T15:00:00Z");
    expect(esEventoEnCurso("2026-11-04", "19:00")).toBe(false);
  });

  it("sigue en curso tras el fin nominal dentro del margen de 2 horas", () => {
    // 21:59 en Madrid; fin nominal 21:00 + margen 2h = 23:00
    fijarAhora("2026-11-04T20:59:00Z");
    expect(esEventoEnCurso("2026-11-04", "19:00")).toBe(true);
  });

  it("ya no está en curso pasada la hora de fin más el margen", () => {
    // 23:01 en Madrid
    fijarAhora("2026-11-04T22:01:00Z");
    expect(esEventoEnCurso("2026-11-04", "19:00")).toBe(false);
  });

  it("un evento de ayer es pasado", () => {
    fijarAhora("2026-11-04T18:00:00Z");
    expect(esEventoEnCurso("2026-11-03", "19:00")).toBe(false);
  });

  it("cruza medianoche: 23:00 sigue en curso a las 00:30 del día siguiente", () => {
    // 00:30 del 5 de noviembre en Madrid
    fijarAhora("2026-11-04T23:30:00Z");
    expect(esEventoEnCurso("2026-11-04", "23:00")).toBe(true);
  });

  it("con fecha_fin el último día termina a las 22:00 de Madrid", () => {
    // 23:30 en Madrid del día de fin (fin 22:00 + margen 2h = 00:00 siguiente)
    fijarAhora("2026-11-04T22:30:00Z");
    expect(esEventoEnCurso("2026-11-04", "19:00", "2026-11-04")).toBe(true);
    // 00:30 del día siguiente en Madrid
    fijarAhora("2026-11-04T23:30:00Z");
    expect(esEventoEnCurso("2026-11-04", "19:00", "2026-11-04")).toBe(false);
  });

  it("evento multi-día sigue en curso durante los días intermedios", () => {
    // 11:00 en Madrid del día siguiente
    fijarAhora("2026-11-05T10:00:00Z");
    expect(esEventoEnCurso("2026-11-04", "19:00", "2026-11-05")).toBe(true);
  });

  it("evento de todo el día (sin hora) dura hasta el final del día de Madrid", () => {
    // 13:00 en Madrid
    fijarAhora("2026-11-04T12:00:00Z");
    expect(esEventoEnCurso("2026-11-04")).toBe(true);
    // 04:00 del día siguiente en Madrid
    fijarAhora("2026-11-05T03:00:00Z");
    expect(esEventoEnCurso("2026-11-04")).toBe(false);
  });

  it("sin fecha de inicio no está en curso", () => {
    fijarAhora("2026-11-04T12:00:00Z");
    expect(esEventoEnCurso(null, "19:00")).toBe(false);
  });
});

describe("formatDateTimeLocalToUTC y buildGoogleCalendarDates (hora de Madrid)", () => {
  it("invierno: 19:00 en Madrid son 18:00 UTC", () => {
    expect(formatDateTimeLocalToUTC("2026-11-04", "19:00")).toBe("20261104T180000Z");
  });

  it("verano: 19:00 en Madrid son 17:00 UTC", () => {
    expect(formatDateTimeLocalToUTC("2026-07-04", "19:00")).toBe("20260704T170000Z");
  });

  it("acepta fecha y hora sin zona explícita como hora del sitio", () => {
    expect(formatDateTimeLocalToUTC("2026-11-04 19:00:00")).toBe("20261104T180000Z");
  });

  it("respeta un ISO con zona explícita como instante absoluto", () => {
    expect(formatDateTimeLocalToUTC("2026-11-04T19:00:00Z")).toBe("20261104T190000Z");
  });

  it("evento con hora_inicio sin hora_fin: 1 hora de duración", () => {
    expect(
      buildGoogleCalendarDates({ fecha_inicio: "2026-11-04", hora_inicio: "19:00" })
    ).toEqual({ start: "20261104T180000Z", end: "20261104T190000Z" });
  });

  it("evento con hora_inicio y hora_fin", () => {
    expect(
      buildGoogleCalendarDates({
        fecha_inicio: "2026-11-04",
        fecha_fin: "2026-11-04",
        hora_inicio: "19:00",
        hora_fin: "21:00",
      })
    ).toEqual({ start: "20261104T180000Z", end: "20261104T200000Z" });
  });

  it("evento de todo el día usa formato YYYYMMDD sin hora", () => {
    expect(buildGoogleCalendarDates({ fecha_inicio: "2026-11-04" })).toEqual({
      start: "20261104",
      end: "20261105",
    });
  });
});

describe("esFechaFutura con fechas sin hora (día calendario de Madrid)", () => {
  it("una fecha de hoy es futura aunque ya haya pasado la medianoche local", () => {
    // 11:00 en Madrid
    fijarAhora("2026-11-04T10:00:00Z");
    expect(esFechaFutura("2026-11-04")).toBe(true);
  });

  it("una fecha anterior a hoy no es futura", () => {
    fijarAhora("2026-11-04T10:00:00Z");
    expect(esFechaFutura("2026-11-03")).toBe(false);
  });

  it("una fecha de mañana es futura", () => {
    fijarAhora("2026-11-04T10:00:00Z");
    expect(esFechaFutura("2026-11-05")).toBe(true);
  });

  it("respeta el cambio de día en Madrid, no en el huso del navegador", () => {
    // 00:30 del 5 de noviembre en Madrid
    fijarAhora("2026-11-04T23:30:00Z");
    expect(esFechaFutura("2026-11-04")).toBe(false);
    expect(esFechaFutura("2026-11-05")).toBe(true);
  });
});
