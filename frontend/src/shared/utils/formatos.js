// Utilidades de formato para Wordly (español de España)
const LOCALE = 'es-ES';

// Convierte a Date. Acepta Date, timestamp o string de Laravel ("2026-12-03 14:32:00").
// El espacio se cambia por "T" porque algunos navegadores (Safari) no lo entienden.
function aFecha(valor) {
  if (valor instanceof Date) return valor;
  if (typeof valor === 'string') return new Date(valor.replace(' ', 'T'));
  return new Date(valor);
}

// ─── Números ──────────────────────────────────────────────

// Base del archivo: 1234.5 -> "1.234,50"
export function formatoEs(x, decimales = 2) {
  return new Intl.NumberFormat(LOCALE, {
    minimumFractionDigits: decimales,
    maximumFractionDigits: decimales,
    useGrouping: 'always',
  }).format(x);
}

// 1250 -> "1.250"
export function formatoEntero(n) {
  return formatoEs(n, 0);
}

// Recibe un valor de 0 a 100 (como progress_percentage): 65.5 -> "65,5 %"
export function formatoPorcentaje(valor, decimales = 1) {
  return `${formatoEs(valor, decimales)} %`;
}

// Precisión a partir de times_correct y times_failed: (8, 2) -> "80 %"
export function formatoPrecision(aciertos, fallos) {
  const total = aciertos + fallos;
  if (total === 0) return '0%'; // sin intentos todavía
  return formatoPorcentaje((aciertos / total) * 100, 0);
}

// ─── Tiempo ───────────────────────────────────────────────

// response_time_ms: 850 -> "850 ms", 2400 -> "2,4 s"
export function formatoTiempoRespuesta(ms) {
  if (ms < 1000) return `${formatoEs(ms, 0)} ms`;
  return `${formatoEs(ms / 1000, 1)} s`;
}

// 1 -> "1 día 🔥", 5 -> "5 días 🔥"
export function formatoRacha(dias) {
  return `${formatoPlural(dias, 'día')} 🔥`;
}

// next_review: null o ya pasado -> "pendiente", luego "hoy", "mañana", "dentro de 3 días"
export function formatoProximoRepaso(fecha, ahora = new Date()) {
  if (!fecha) return 'pendiente';
  const repaso = aFecha(fecha);
  if (repaso <= ahora) return 'pendiente';

  // Diferencia en días de calendario (no en bloques de 24 h)
  const inicioDia = (d) => new Date(d.getFullYear(), d.getMonth(), d.getDate());
  const dias = Math.round((inicioDia(repaso) - inicioDia(ahora)) / 86400000);
  if (dias === 0) return 'hoy';

  return new Intl.RelativeTimeFormat(LOCALE, { numeric: 'auto' }).format(dias, 'day');
}

// last_access_date, last_review: "hace 2 horas", "ayer", "hace 3 semanas"
export function formatoRelativo(fecha, ahora = new Date()) {
  if (!fecha) return '—';
  const rtf = new Intl.RelativeTimeFormat(LOCALE, { numeric: 'auto' });
  const seg = Math.round((aFecha(fecha) - ahora) / 1000);
  const unidades = [
    ['year', 31536000],
    ['month', 2592000],
    ['week', 604800],
    ['day', 86400],
    ['hour', 3600],
    ['minute', 60],
  ];
  for (const [unidad, s] of unidades) {
    if (Math.abs(seg) >= s) return rtf.format(Math.round(seg / s), unidad);
  }
  return 'ahora mismo';
}

// Hora de los mensajes del chat: "14:32"
export function formatoHora(fecha) {
  return new Intl.DateTimeFormat(LOCALE, { hour: '2-digit', minute: '2-digit' }).format(
    aFecha(fecha)
  );
}

// start_date del curso: "3 de diciembre de 2026"
export function formatoFecha(fecha) {
  return new Intl.DateTimeFormat(LOCALE, { dateStyle: 'long' }).format(aFecha(fecha));
}

// ─── Textos ───────────────────────────────────────────────

const NIVELES = {
  basic: 'Básico',
  intermediate: 'Intermedio',
  advanced: 'Avanzado',
};

// Enum level de user_paths: "intermediate" -> "Intermedio"
export function formatoNivel(level) {
  return NIVELES[level] ?? level;
}

// code de languages: "en" -> "inglés", "fr" -> "francés"
export function formatoIdioma(code) {
  try {
    return new Intl.DisplayNames([LOCALE], { type: 'language' }).of(code);
  } catch {
    return code; // código no válido
  }
}

// (1, 'palabra') -> "1 palabra", (3, 'palabra') -> "3 palabras"
export function formatoPlural(n, singular, plural = `${singular}s`) {
  return `${formatoEntero(n)} ${n === 1 ? singular : plural}`;
}