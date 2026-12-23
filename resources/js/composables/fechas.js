// Helpers de fecha en español: parseo, validación, futuro y formateo localizado
import dayjs from 'dayjs'
import utc from 'dayjs/plugin/utc'
import timezone from 'dayjs/plugin/timezone'
import customParseFormat from 'dayjs/plugin/customParseFormat'
import localizedFormat from 'dayjs/plugin/localizedFormat'

dayjs.extend(utc)
dayjs.extend(timezone)
dayjs.extend(customParseFormat)
dayjs.extend(localizedFormat)

// Zona horaria del sitio (config('app.timezone')). Las fechas y horas de los
// eventos se guardan como hora local de Madrid sin zona horaria: deben
// interpretarse en esta zona, no en la del navegador del visitante.
const ZONA_HORARIA = 'Europe/Madrid'

// aFecha: devuelve objeto Date si puede parsear, o null
function aFecha(raw) {
  if (!raw) return null
  // Si es Date ya
  if (raw instanceof Date) return isNaN(raw) ? null : raw
  // dayjs acepta muchos formatos; intentar parse con UTC y formatos comunes
  const s = String(raw)
  // Intentar formatos comunes: 'YYYY-MM-DD', 'YYYY-MM-DD HH:mm:ss', ISO
  const candidate = dayjs(s, ['YYYY-MM-DD', 'YYYY-MM-DD HH:mm:ss', dayjs.ISO_8601], true)
  if (candidate.isValid()) return candidate.toDate()
  // fallback: intentar parse lax
  const lax = dayjs(s)
  return lax.isValid() ? lax.toDate() : null
}

function esValida(raw) {
  return aFecha(raw) !== null
}

function esFechaFutura(raw, referencia = new Date()) {
  if (!raw) return false
  const ref = dayjs(referencia)

  // Fecha sin hora (YYYY-MM-DD): es futura si su día calendario en la zona
  // del sitio es hoy o posterior (no depende del huso del navegador).
  if (typeof raw === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(raw.trim())) {
    const dia = parseFechaHoraSitio(raw.trim())
    if (!dia || !dia.isValid()) return false
    const hoy = ref.tz(ZONA_HORARIA).startOf('day')
    return !dia.isBefore(hoy)
  }

  const d = aFecha(raw)
  if (!d) return false
  return !dayjs(d).isBefore(ref)
}

const fechaFormatoEsp = function (fecha, options) {
  const d = aFecha(fecha)
  if (!d) return ''
  const defaultOptions = { day: 'numeric', month: 'short', year: 'numeric' }
  const opts = { ...defaultOptions, ...(options || {}) }
  return d.toLocaleDateString('es-ES', opts).replace(/\sde\s/g, '/')
}

// Formatea fecha solo (all-day) como YYYYMMDD.
function formatDateOnly(dateInput, addDays = 0) {
  const d = aFecha(dateInput);
  if (!d) return '';
  const dt = new Date(d.getFullYear(), d.getMonth(), d.getDate());
  if (addDays) dt.setDate(dt.getDate() + addDays);
  const pad = (n) => String(n).padStart(2, '0');
  return `${dt.getFullYear()}${pad(dt.getMonth() + 1)}${pad(dt.getDate())}`;
}

// Formatea fecha+hora del sitio (Europe/Madrid) como instante UTC para Google
// Calendar: YYYYMMDDTHHMMSSZ. dateInput admite Date, string ISO o 'YYYY-MM-DD'
// / 'YYYY-MM-DD HH:MM:SS'. timeInput puede ser 'HH:MM' o 'HH:MM:SS'; si está
// vacío, intenta usar la hora presente en dateInput.
function formatDateTimeLocalToUTC(dateInput, timeInput) {
  if (!dateInput && !timeInput) return ''

  const d = parseFechaHoraSitio(dateInput, timeInput)
  if (!d || !d.isValid()) return ''

  // Convertir a UTC y formatear para Google Calendar
  return d.utc().format('YYYYMMDDTHHmmss') + 'Z'
}

// Parse dateInput + timeInput into a local Date object (not UTC).
// Devuelve null si no es posible.
function parseLocalDateTime(dateInput, timeInput) {
  if (!dateInput && !timeInput) return null
  // Usar dayjs para parseo local (no UTC)
  let d
  if (timeInput) {
    d = dayjs(`${String(dateInput || '').trim()} ${String(timeInput || '').trim()}`, ['YYYY-MM-DD HH:mm:ss', 'YYYY-MM-DD HH:mm', dayjs.ISO_8601], true)
  } else {
    d = dayjs(String(dateInput || '').trim(), ['YYYY-MM-DD', 'YYYY-MM-DD HH:mm:ss', dayjs.ISO_8601], true)
  }
  if (!d.isValid()) d = timeInput ? dayjs(`${dateInput} ${timeInput}`) : dayjs(dateInput)
  return d.isValid() ? d.toDate() : null
}

// Construye start/end para Google Calendar dada la estructura de evento.
// Devuelve { start, end } donde cada campo es string con formato esperado por Google
// o '' si no está disponible. Centraliza la lógica usada por la UI.
function buildGoogleCalendarDates(evento) {
  if (!evento) return { start: '', end: '' };

  const hasStartTime = !!evento.hora_inicio;
  const hasEndTime = !!evento.hora_fin;
  const multiDay = !!evento.fecha_fin && evento.fecha_fin !== evento.fecha_inicio;

  let start = '';
  let end = '';

  if (hasStartTime) {
    start = formatDateTimeLocalToUTC(evento.fecha_inicio, evento.hora_inicio);

    if (hasEndTime) {
      end = formatDateTimeLocalToUTC(evento.fecha_fin || evento.fecha_inicio, evento.hora_fin);
    } else {
      // No hay hora de fin: asumir 1 hora de duración a partir de fecha+hora_inicio
      const inicio = parseFechaHoraSitio(evento.fecha_inicio, evento.hora_inicio);
      if (inicio && inicio.isValid()) {
        end = inicio.add(1, 'hour').utc().format('YYYYMMDDTHHmmss') + 'Z'
      }
    }
  } else {
    // Evento todo el día
    start = formatDateOnly(evento.fecha_inicio, 0);
    if (multiDay) {
      end = formatDateOnly(evento.fecha_fin, 1);
    } else {
      end = formatDateOnly(evento.fecha_inicio, 1);
    }
  }

  return { start, end };
}

// Parsea fecha (YYYY-MM-DD o ISO) + hora (HH:mm[:ss]) interpretándolas como hora
// local de la zona del sitio (Europe/Madrid). Devuelve un dayjs o null.
function parseFechaHoraSitio(fecha, hora = null) {
  if (!fecha) return null

  if (fecha instanceof Date || dayjs.isDayjs(fecha)) {
    if (!hora) {
      const d = dayjs(fecha)
      return d.isValid() ? d : null
    }
    const base = dayjs(fecha).tz(ZONA_HORARIA).format('YYYY-MM-DD')
    return parseFechaHoraSitio(base, hora)
  }

  const s = String(fecha).trim()
  if (!s) return null

  const m = s.match(/^(\d{4}-\d{2}-\d{2})/)
  if (!m) {
    const lax = dayjs(s)
    return lax.isValid() ? lax : null
  }

  const fechaSolo = m[1]

  if (!hora) {
    const conZona = /(?:[zZ]|[+-]\d{2}:?\d{2})$/.test(s)
    if (conZona) {
      // ISO con zona explícita: ya es un instante absoluto
      const abs = dayjs(s)
      return abs.isValid() ? abs : null
    }
    // Fecha y hora sin zona ("YYYY-MM-DD HH:mm[:ss]" o "YYYY-MM-DDTHH:mm[:ss]"):
    // son hora local del sitio
    const sinZona = s.match(/^(\d{4}-\d{2}-\d{2})[T ](\d{2}:\d{2}(?::\d{2})?)(?:\.\d+)?$/)
    if (sinZona) {
      return parseFechaHoraSitio(sinZona[1], sinZona[2])
    }
    if (s.length > 10) {
      const abs = dayjs(s)
      return abs.isValid() ? abs : null
    }
    const d = dayjs.tz(fechaSolo, 'YYYY-MM-DD', ZONA_HORARIA)
    return d.isValid() ? d : null
  }

  const h = String(hora).trim()
  const formato = /^\d{1,2}:\d{2}:\d{2}$/.test(h) ? 'YYYY-MM-DD HH:mm:ss' : 'YYYY-MM-DD HH:mm'
  const d = dayjs.tz(`${fechaSolo} ${h}`, formato, ZONA_HORARIA)
  return d.isValid() ? d : null
}

// Determina si un evento está actualmente en curso.
// Considera fecha_inicio, fecha_fin y hora_inicio, y aplica un margen de seguridad.
// Las fechas/horas del evento se interpretan en la zona del sitio (Europe/Madrid),
// nunca en la del navegador del visitante.
// Para eventos sin fecha_fin, asume duración de 2 horas desde la hora_inicio.
// Para eventos con fecha_fin, el último día termina a las '22:00'.
// Para eventos sin hora_inicio, dura todo el día.
// margenHoras: margen de seguridad en horas (default 2) antes del inicio y tras el fin
function esEventoEnCurso(fechaInicio, horaInicio = null, fechaFin = null, margenHoras = 2) {
  if (!fechaInicio) return false

  const ahora = dayjs()
  const duracionHoras = 2

  const inicio = parseFechaHoraSitio(fechaInicio, horaInicio)
  if (!inicio) return false

  // Si aún no ha comenzado (incluso con margen), no está en curso
  if (ahora.isBefore(inicio.subtract(margenHoras, 'hour'))) return false

  let fin
  if (fechaFin) {
    fin = parseFechaHoraSitio(fechaFin, '22:00')
  } else if (horaInicio) {
    // add() soporta el cruce de medianoche (p. ej. 23:00 -> 01:00 del día siguiente)
    fin = inicio.add(duracionHoras, 'hour')
  } else {
    // Evento de todo el día
    fin = inicio.endOf('day')
  }

  // Si ya pasó el fin (incluso con margen), no está en curso
  if (fin && fin.isValid() && ahora.isAfter(fin.add(margenHoras, 'hour'))) return false

  return true
}

// para manejar fechas_evento que pueden ser array, JSON string o CSV string
function splitFechas (fechas){
    if (!fechas) return [];
    if (Array.isArray(fechas)) return fechas;
    try {
        const parsed = JSON.parse(fechas);
        if (Array.isArray(parsed)) return parsed;
    } catch (e) {}
    // Si no es un array, intentar dividir por comas
    return fechas.split(",").map(s => s.trim());
}

function parsearFechasEvento (fechasCompact) {
    const fl = splitFechas(fechasCompact);
    return fl
        .map(f => fechaFormatoEsp(f, { day: "numeric", month: "long", year: "numeric" }));
}


export { aFecha, esValida, esFechaFutura, fechaFormatoEsp, formatDateOnly, formatDateTimeLocalToUTC, parseLocalDateTime, buildGoogleCalendarDates, esEventoEnCurso, splitFechas, parsearFechasEvento };
