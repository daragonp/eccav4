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
// 5. LIGHTBOX2 (necesita jQuery en window)
// ═══════════════════════════════════════════════════════════════════
import jQuery from 'jquery'
window.jQuery = jQuery
window.$ = jQuery
import 'lightbox2'
console.log('🖼️ [APP] Lightbox2 inicializado')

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

  // También reiniciar Privacy Notice si es primera página
  initPrivacyNoticeOnTurboLoad()
})

/**
 * ═══════════════════════════════════════════════════════════════════
 * PRIVACIDAD - Integración con Turbo
 * ═══════════════════════════════════════════════════════════════════
 */
function initPrivacyNoticeOnTurboLoad() {
  // Solo en la primera carga (no en navegaciones Turbo posteriores)
  const currentPath = window.location.pathname
  const privacyInitPath = sessionStorage.getItem('privacyInitPath')

  if (privacyInitPath === null) {
    // Primera carga - inicializar privacidad
    sessionStorage.setItem('privacyInitPath', currentPath)
    console.log('🔐 [PRIVACY] Inicializando en primera carga')

    // Esperar a que el DOM esté listo
    setTimeout(() => {
      const wrapper = document.querySelector('[x-data="privacyNoticeApp()"]')
      if (wrapper && wrapper.__x) {
        console.log('🔐 [PRIVACY] Llamando a init()')
        wrapper.__x.$data.init()
      }
    }, 100)
  } else {
    console.log('⏭️ [PRIVACY] Ya inicializado, saltando')
  }
}

/**
 * ═══════════════════════════════════════════════════════════════════
 * LIGHTBOX
 * ═══════════════════════════════════════════════════════════════════
 */

// Configurar Lightbox en primer load
window.addEventListener('load', () => {
  if (typeof lightbox !== 'undefined' && lightbox.option) {
    console.log('🖼️ [LIGHTBOX] Configurando opciones')
    lightbox.option({
      fadeDuration: 180,
      resizeDuration: 180,
      positionFromTop: 40,
      wrapAround: true,
      disableScrolling: true,
      albumLabel: "Imagen %1 de %2"
    })
  }
})

// Prevenir que Lightbox interfiera con clics en links
document.addEventListener('turbo:click', (e) => {
  const a = e.target.closest && e.target.closest('a[data-lightbox]')
  if (a) {
    e.preventDefault() // Dejar que Lightbox maneje
    console.log('📸 [LIGHTBOX] Link clickeado')
  }
})

// Re-configurar Lightbox tras cada navegación Turbo
document.addEventListener('turbo:load', () => {
  if (typeof lightbox !== 'undefined' && lightbox.option) {
    console.log('🖼️ [LIGHTBOX] Re-configurando tras Turbo')
    lightbox.option({
      fadeDuration: 200,
      resizeDuration: 200,
      wrapAround: true,
      disableScrolling: true,
      positionFromTop: 50,
      albumLabel: "Imagen %1 de %2"
    })
  }
})

/**
 * ═══════════════════════════════════════════════════════════════════
 * EXPORTAR
 * ═══════════════════════════════════════════════════════════════════
 */
export { Alpine }

console.log('✅ [APP] Aplicación completamente inicializada')
