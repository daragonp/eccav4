@php
  $pkList = ($passkeys ?? auth()->user()?->passkeys()->orderByDesc('id')->get() ?? collect());
@endphp

<div id="passkeysManagerCard"
     class="rounded-3xl bg-white dark:bg-gray-800/95 border border-slate-200/80 dark:border-gray-700/80 p-5 sm:p-6 shadow-sm space-y-5">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 dark:border-gray-700 pb-4">
    <div>
      <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">
        <i class="fa-solid fa-fingerprint"></i>
        Acceso Biométrico (WebAuthn)
      </span>
      <h2 class="text-lg font-extrabold text-slate-900 dark:text-white mt-0.5">Passkeys vinculadas a tu cuenta</h2>
      <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
        Inicia sesión con Face ID, Touch ID, huella o Windows Hello sin esperar el código 2FA por correo.
      </p>
    </div>
  </div>

  <div class="flex flex-col sm:flex-row gap-3">
    <input type="text" id="passkeyLabelInput" maxlength="120"
           placeholder="Nombre del dispositivo (ej. MacBook Touch ID / iPhone)"
           class="flex-1 rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white">
    <button type="button" id="registerPasskeyBtn"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0E6826] hover:bg-emerald-800 text-white font-bold px-4 py-2.5 text-sm transition cursor-pointer disabled:opacity-60 shrink-0">
      <i class="fa-solid fa-plus"></i>
      <span id="registerPasskeyBtnText">Registrar Passkey aquí</span>
    </button>
  </div>

  <p id="passkeySuccessMsg" class="hidden text-xs font-semibold text-emerald-700 dark:text-emerald-400"></p>
  <p id="passkeyErrorMsg" class="hidden text-xs font-semibold text-rose-600 dark:text-rose-400"></p>

  <div class="space-y-2.5">
    @forelse ($pkList as $pk)
      <div class="flex items-center justify-between gap-3 rounded-2xl bg-slate-50 dark:bg-gray-900/70 border border-slate-200/80 dark:border-gray-700 px-4 py-3">
        <div class="flex items-center gap-3 min-w-0">
          <span class="w-9 h-9 rounded-xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 flex items-center justify-center shrink-0">
            <i class="fa-solid fa-key"></i>
          </span>
          <div class="min-w-0">
            <div class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $pk->name }}</div>
            <div class="text-xs text-slate-500 dark:text-slate-400">
              Creada {{ optional($pk->created_at)->format('d/m/Y') }}
              @if($pk->last_used_at)
                &bull; Último uso {{ $pk->last_used_at->diffForHumans() }}
              @endif
            </div>
          </div>
        </div>

        <form action="{{ route('passkeys.destroy', $pk->id) }}" method="POST"
              onsubmit="return confirm('¿Eliminar esta Passkey de tu cuenta?');">
          @csrf
          @method('DELETE')
          <button type="submit"
                  class="rounded-xl bg-rose-100 hover:bg-rose-200 dark:bg-rose-950/60 dark:hover:bg-rose-900 text-rose-700 dark:text-rose-300 px-3 py-1.5 text-xs font-bold transition cursor-pointer">
            Eliminar
          </button>
        </form>
      </div>
    @empty
      <div class="rounded-2xl border border-dashed border-slate-200 dark:border-gray-700 p-5 text-center text-xs text-slate-500 dark:text-slate-400">
        Todavía no has vinculado ninguna Passkey en este usuario. Haz clic en <strong>«Registrar Passkey aquí»</strong> desde el navegador o teléfono que deseas usar para iniciar sesión.
      </div>
    @endforelse
  </div>
</div>

<script>
(function () {
  function initPasskeyRegistrar() {
    const btn = document.getElementById('registerPasskeyBtn');
    const btnText = document.getElementById('registerPasskeyBtnText');
    const input = document.getElementById('passkeyLabelInput');
    const okEl = document.getElementById('passkeySuccessMsg');
    const errEl = document.getElementById('passkeyErrorMsg');

    if (!btn || btn.dataset.bound === '1') return;
    btn.dataset.bound = '1';

    const showMsg = (el, text) => {
      if (!el) return;
      el.textContent = text;
      el.classList.toggle('hidden', !text);
    };

    const b64ToBuf = (b64) => {
      const norm = b64.replace(/-/g, '+').replace(/_/g, '/');
      const pad = norm + '='.repeat((4 - norm.length % 4) % 4);
      const bin = atob(pad);
      return Uint8Array.from(bin, (c) => c.charCodeAt(0)).buffer;
    };

    const bufToB64 = (buf) => {
      const bytes = new Uint8Array(buf);
      let s = '';
      bytes.forEach((b) => { s += String.fromCharCode(b); });
      return btoa(s).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
    };

    btn.addEventListener('click', async () => {
      showMsg(okEl, '');
      showMsg(errEl, '');

      if (!window.PublicKeyCredential || !navigator.credentials) {
        showMsg(errEl, 'Tu navegador actual no soporta WebAuthn / Passkeys o el sitio no está bajo HTTPS.');
        return;
      }

      btn.disabled = true;
      if (btnText) btnText.textContent = 'Activando dispositivo…';

      try {
        const csrf = document.querySelector('meta[name=csrf-token]')?.content || @json(csrf_token());
        const optRes = await fetch(@json(route('passkeys.register.options')), {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf
          }
        });
        const options = await optRes.json();
        if (!optRes.ok) throw new Error(options.message || 'No se pudieron obtener opciones de registro.');

        options.challenge = b64ToBuf(options.challenge);
        options.user.id = b64ToBuf(options.user.id);
        if (Array.isArray(options.excludeCredentials)) {
          options.excludeCredentials = options.excludeCredentials.map((c) => ({ ...c, id: b64ToBuf(c.id) }));
        }

        const cred = await navigator.credentials.create({ publicKey: options });
        const transports = typeof cred.response.getTransports === 'function' ? cred.response.getTransports() : [];

        const saveRes = await fetch(@json(route('passkeys.register.store')), {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf
          },
          body: JSON.stringify({
            name: (input?.value || '').trim() || (navigator.platform || 'Mi dispositivo'),
            clientDataJSON: bufToB64(cred.response.clientDataJSON),
            attestationObject: bufToB64(cred.response.attestationObject),
            transports
          })
        });
        const saved = await saveRes.json();
        if (!saveRes.ok) throw new Error(saved.message || 'No se pudo guardar la Passkey.');

        showMsg(okEl, 'Passkey registrada correctamente. Recargando…');
        setTimeout(() => window.location.reload(), 600);
      } catch (e) {
        const message = e?.name === 'NotAllowedError'
          ? 'Registro cancelado o expiró la confirmación biométrica.'
          : (e?.message || 'No se pudo registrar la Passkey.');
        showMsg(errEl, message);
      } finally {
        btn.disabled = false;
        if (btnText) btnText.textContent = 'Registrar Passkey aquí';
      }
    });
  }

  if (document.readyState !== 'loading') {
    initPasskeyRegistrar();
  }
  document.addEventListener('DOMContentLoaded', initPasskeyRegistrar);
  document.addEventListener('turbo:load', initPasskeyRegistrar);
})();
</script>
