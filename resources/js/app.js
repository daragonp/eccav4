/**
 * ═══════════════════════════════════════════════════════════════════
 * APLICACIÓN PRINCIPAL - ECCA
 * ═══════════════════════════════════════════════════════════════════
 */

// ═══════════════════════════════════════════════════════════════════
// 1. TURBO (Navegación sin full reload)
// ═══════════════════════════════════════════════════════════════════
import * as Turbo from '@hotwired/turbo'
window.Turbo = Turbo
console.log('🚀 [APP] Turbo inicializado')

// ═══════════════════════════════════════════════════════════════════
// 2. BOOTSTRAP (Configuración base)
// ═══════════════════════════════════════════════════════════════════
import './bootstrap'

// ═══════════════════════════════════════════════════════════════════
// 3. ALPINE.JS (Framework reactivo)
// ═══════════════════════════════════════════════════════════════════
import Alpine from 'alpinejs'
import collapse from '@alpinejs/collapse'
import focus from '@alpinejs/focus'

window.Alpine = Alpine

// Registrar plugins
Alpine.plugin(collapse)
Alpine.plugin(focus)

console.log('✨ [APP] Alpine.js configurado')

// ═══════════════════════════════════════════════════════════════════
// 4. PRIVACIDAD (Importar SINCRÓNICO antes de Alpine.start)
// ═══════════════════════════════════════════════════════════════════
import './privacy-notice'

// ═══════════════════════════════════════════════════════════════════
// 5. LIGHTBOX2 (jQuery se expone en window antes de evaluar lightbox2)
// ═══════════════════════════════════════════════════════════════════
import './jquery-setup'
import lightbox from 'lightbox2'
window.lightbox = lightbox

// ═══════════════════════════════════════════════════════════════════
// 6. INICIAR ALPINE (Una sola vez, DESPUÉS de registrar componentes)
// ══════════════════════════════════════════════════════════════════
Alpine.start()
console.log('✅ [APP] Alpine.js iniciado')

// ═══════════════════════════════════════════════════════════════════
// 7. SWEETALERT (Notificaciones bonitas)
// ═══════════════════════════════════════════════════════════════════
import Swal from 'sweetalert2'
window.Swal = Swal
console.log('🎨 [APP] SweetAlert2 disponible')

/**
 * ═══════════════════════════════════════════════════════════════════
 * TEMA (Claro / Oscuro / Sistema)
 * ═══════════════════════════════════════════════════════════════════
 */
const root = document.documentElement
const THEME_KEY = 'theme'
const VALID_MODES = ['light', 'dark', 'system']

function getSavedThemeMode() {
  try {
    const saved = localStorage.getItem(THEME_KEY)
    return VALID_MODES.includes(saved) ? saved : 'system'
  } catch (_) {
    return 'system'
  }
}

function resolveDark(mode) {
  if (mode === 'dark') return true
  if (mode === 'light') return false
  return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches
}

function applyThemeMode(mode) {
  const normalized = VALID_MODES.includes(mode) ? mode : 'system'
  try {
    localStorage.setItem(THEME_KEY, normalized)
  } catch (_) {}

  const isDark = resolveDark(normalized)
  root.classList.toggle('dark', isDark)
  root.dataset.themeMode = normalized

  window.dispatchEvent(new CustomEvent('ecca-theme-changed', {
    detail: { mode: normalized, dark: isDark }
  }))
}

window.eccaTheme = {
  getMode: getSavedThemeMode,
  isDark: () => resolveDark(getSavedThemeMode()),
  setMode: applyThemeMode,
}

// Reaccionar si cambia la preferencia del sistema operativo cuando está en modo 'system'
if (window.matchMedia) {
  window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
    if (getSavedThemeMode() === 'system') {
      applyThemeMode('system')
    }
  })
}

// Ejecutar en primer load
document.addEventListener('DOMContentLoaded', () => {
  applyThemeMode(getSavedThemeMode())
})

// Re-ejecutar con cada navegación Turbo
document.addEventListener('turbo:load', () => {
  applyThemeMode(getSavedThemeMode())
})

/**
 * ═══════════════════════════════════════════════════════════════════
 * LIGHTBOX
 * ═══════════════════════════════════════════════════════════════════
 */

// Limpiar cualquier Service Worker obsoleto registrado en este dominio
if ('serviceWorker' in navigator) {
  navigator.serviceWorker.getRegistrations()
    .then((registrations) => registrations.forEach((registration) => registration.unregister()))
    .catch(() => {})
}

function configureLightbox() {
  if (typeof lightbox !== 'undefined' && lightbox.option) {
    lightbox.option({
      fadeDuration: 180,
      resizeDuration: 180,
      positionFromTop: 40,
      wrapAround: true,
      disableScrolling: true,
      albumLabel: "Imagen %1 de %2"
    })
  }
}

// Configurar Lightbox en primer load y tras cada navegación Turbo
window.addEventListener('load', configureLightbox)
document.addEventListener('turbo:load', configureLightbox)

// Prevenir que Lightbox interfiera con clics en links
document.addEventListener('turbo:click', (e) => {
  const a = e.target.closest && e.target.closest('a[data-lightbox]')
  if (a) {
    e.preventDefault() // Dejar que Lightbox maneje
  }
})

/**
 * ═══════════════════════════════════════════════════════════════════
 * EXPORTAR
 * ═══════════════════════════════════════════════════════════════════
 */
export { Alpine }

console.log('✅ [APP] Aplicación completamente inicializada')
