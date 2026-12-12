/**
 * Aviso de Privacidad y Cookies
 * Compatible con Turbo y Alpine.js
 */

const PRIVACY_NOTICE_CONFIG = {
  cookieName: 'privacy_notice_accepted',
  sessionDuration: 30 * 24 * 60 * 60 * 1000,
}

/**
 * Componente Alpine para Privacy Notice
 */
const privacyNoticeApp = () => ({
  privacyNoticeVisible: false,
  _initialized: false,

  /**
   * Inicializa el aviso (invocado automáticamente por Alpine v3)
   */
  init() {
    if (this._initialized) {
      return
    }
    this._initialized = true
    setTimeout(() => this.checkAndShow(), 50)
  },

  /**
   * Verifica y muestra si es necesario
   */
  checkAndShow() {
    // Si ya aceptó la política (cookie persistente) o la descartó en esta sesión (sessionStorage)
    let dismissed = false
    try {
      dismissed = sessionStorage.getItem('privacy_notice_dismissed') === 'true'
    } catch (_) {
      dismissed = false
    }

    if (!this.hasAcceptedPrivacy() && !dismissed) {
      this.show()
    }
  },

  /**
   * Muestra el modal
   */
  show() {
    this.privacyNoticeVisible = true
    document.body.style.overflow = 'hidden'
  },

  /**
   * Verifica la cookie de aceptación
   */
  hasAcceptedPrivacy() {
    return this.getCookie(PRIVACY_NOTICE_CONFIG.cookieName) !== null
  },

  /**
   * Lee una cookie
   */
  getCookie(name) {
    const nameEQ = name + '='
    const cookies = document.cookie.split(';')
    
    for (let i = 0; i < cookies.length; i++) {
      let cookie = cookies[i].trim()
      if (cookie.indexOf(nameEQ) === 0) {
        return decodeURIComponent(cookie.substring(nameEQ.length))
      }
    }
    
    return null
  },

  /**
   * Escribe una cookie
   */
  setCookie(name, value, days = 30) {
    const expires = new Date()
    expires.setTime(expires.getTime() + days * 24 * 60 * 60 * 1000)
    
    const cookieString = 
      name + '=' + encodeURIComponent(value) +
      '; expires=' + expires.toUTCString() +
      '; path=/' +
      '; SameSite=Lax'
    
    document.cookie = cookieString
  },

  /**
   * Usuario acepta el aviso
   */
  acceptPrivacyNotice() {
    
    this.setCookie(
      PRIVACY_NOTICE_CONFIG.cookieName,
      JSON.stringify({
        accepted: true,
        timestamp: new Date().toISOString(),
        userAgent: navigator.userAgent,
      }),
      30
    )

    this.logPrivacyAcceptance()
    this.closePrivacyNotice()
  },

  /**
   * Cierra el modal
   */
  closePrivacyNotice() {
    try {
      sessionStorage.setItem('privacy_notice_dismissed', 'true')
    } catch (_) {
      console.warn('⚠️ [PRIVACY] No se pudo guardar en sessionStorage')
    }
    this.privacyNoticeVisible = false
    document.body.style.overflow = 'auto'
  },

  /**
   * Abre la política completa
   */
  openPrivacyPolicy() {
    window.open('/legal/privacy', '_blank')
  },

  /**
   * Registra la aceptación en el servidor
   */
  logPrivacyAcceptance() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')

    if (!csrfToken) {
      return
    }

    fetch('/api/privacy-acceptance', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json',
      },
      body: JSON.stringify({
        accepted: true,
        timestamp: new Date().toISOString(),
        userAgent: navigator.userAgent,
        pageUrl: window.location.href,
      }),
    })
    .catch(error => console.error('❌ [PRIVACY] Error:', error))
  },
})

const registerPrivacyNotice = () => {
  if (typeof Alpine !== 'undefined' && !window.__eccaPrivacyRegistered) {
    window.__eccaPrivacyRegistered = true
    Alpine.data('privacyNoticeApp', privacyNoticeApp)
  }
}

document.addEventListener('alpine:init', registerPrivacyNotice)
registerPrivacyNotice()

// Exportar para compatibilidad con módulos
export default privacyNoticeApp