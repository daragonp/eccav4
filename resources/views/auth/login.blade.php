@extends('layouts.main')

@section('title', 'Iniciar Sesión')
@section('meta_description', 'Inicia sesión en Tez Brillante (E.C.C.A) con verificación en dos pasos (2FA) o Passkey biométrica para guardar tus versículos favoritos y fechas de estudio.')

@section('content')
<div class="mx-auto max-w-5xl py-2 sm:py-6" x-data="{ showPassword: false, passkeyLoading: false, passkeyError: '' }">
  <div class="rounded-3xl overflow-hidden bg-white dark:bg-gray-900 border border-slate-200/80 dark:border-gray-800 shadow-2xl grid grid-cols-1 lg:grid-cols-12">

    {{-- Panel izquierdo de marca (visible arriba compacto en móvil o completo en lg+) --}}
    <aside class="lg:col-span-5 relative overflow-hidden bg-linear-to-br from-[#1f3216] via-[#2a3d1f] to-emerald-950 text-white p-7 sm:p-9 flex flex-col justify-between gap-6">
      <div class="pointer-events-none absolute -top-20 -right-20 w-60 h-60 rounded-full bg-amber-400/15 blur-3xl"></div>
      <div class="pointer-events-none absolute -bottom-24 -left-16 w-60 h-60 rounded-full bg-emerald-400/15 blur-3xl"></div>

      <div class="relative z-10 space-y-5">
        <div class="flex items-center gap-3">
          <img src="{{ asset('images/logo/logo.png') }}" alt="ECCA Logo" class="h-12 w-auto rounded-2xl bg-white/10 p-1.5 ring-1 ring-white/20">
          <div>
            <div class="text-base font-black tracking-tight">E.C.C.A · Tez Brillante</div>
            <div class="text-xs text-amber-300 font-semibold uppercase tracking-wider">Acceso Seguro</div>
          </div>
        </div>

        <div class="space-y-2.5">
          <h1 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight">
            Tu estudio bíblico siempre contigo
          </h1>
          <p class="text-sm text-emerald-100/90 leading-relaxed">
            Accede para sincronizar tus versículos favoritos, colores de subrayado, notas y fechas de estudio en cualquier dispositivo.
          </p>
        </div>

        <ul class="space-y-2.5 text-xs sm:text-sm text-emerald-50/95">
          <li class="flex items-center gap-2.5">
            <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-amber-300 shrink-0">
              <i class="fa-solid fa-highlighter text-xs"></i>
            </span>
            <span>Subrayados y favoritos guardados en la nube</span>
          </li>
          <li class="flex items-center gap-2.5">
            <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-amber-300 shrink-0">
              <i class="fa-regular fa-calendar-check text-xs"></i>
            </span>
            <span>Registro de múltiples fechas de estudio por versículo</span>
          </li>
          <li class="flex items-center gap-2.5">
            <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-emerald-300 shrink-0">
              <i class="fa-solid fa-shield-halved text-xs"></i>
            </span>
            <span>Protegido con código 2FA por correo o Passkey</span>
          </li>
        </ul>
      </div>

      <div class="relative z-10 pt-4 border-t border-white/15 text-xs text-emerald-100/80 flex items-center justify-between gap-2">
        <span>¿Aún no tienes cuenta?</span>
        @if (Route::has('register'))
          <a href="{{ route('register') }}" class="font-bold text-amber-300 hover:text-amber-200 underline underline-offset-4">
            Crear cuenta gratis →
          </a>
        @endif
      </div>
    </aside>

    {{-- Formulario de inicio de sesión --}}
    <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center">
      <div class="max-w-md w-full mx-auto space-y-6">
        <div>
          <h2 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">Iniciar sesión</h2>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
            Ingresa tus credenciales; te enviaremos un código 2FA y enlace directo a tu correo.
          </p>
        </div>

        @if (session('status'))
          <div class="rounded-2xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/50 p-4 text-sm text-emerald-800 dark:text-emerald-200 flex items-start gap-2.5">
            <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 mt-0.5 shrink-0"></i>
            <span>{{ session('status') }}</span>
          </div>
        @endif

        @if ($errors->any())
          <div class="rounded-2xl border border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-950/40 p-4 text-sm text-rose-800 dark:text-rose-200 space-y-1">
            @foreach ($errors->all() as $error)
              <div class="flex items-start gap-2">
                <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0"></i>
                <span>{{ $error }}</span>
              </div>
            @endforeach
          </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
          @csrf

          <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
              Correo electrónico
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <i class="fa-regular fa-envelope"></i>
              </span>
              <input id="email"
                     name="email"
                     type="email"
                     value="{{ old('email') }}"
                     required
                     autofocus
                     autocomplete="username"
                     placeholder="tu@correo.com"
                     class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 pl-10 pr-4 py-3 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:ring-emerald-600">
            </div>
          </div>

          <div>
            <div class="flex items-center justify-between mb-1.5">
              <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                Contraseña
              </label>
              @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">
                  ¿Olvidaste tu contraseña?
                </a>
              @endif
            </div>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <i class="fa-solid fa-lock"></i>
              </span>
              <input id="password"
                     name="password"
                     :type="showPassword ? 'text' : 'password'"
                     required
                     autocomplete="current-password"
                     placeholder="••••••••"
                     class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 pl-10 pr-11 py-3 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:ring-emerald-600">
              <button type="button"
                      @click="showPassword = !showPassword"
                      class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-700 dark:hover:text-white cursor-pointer"
                      aria-label="Mostrar u ocultar contraseña">
                <i class="fa-regular" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
              </button>
            </div>
          </div>

          <label class="inline-flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300 cursor-pointer">
            <input type="checkbox" name="remember" class="rounded border-slate-300 dark:border-gray-600 text-emerald-700 focus:ring-emerald-600">
            <span>Mantener sesión iniciada</span>
          </label>

          <button type="submit"
                  class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-[#2a3d1f] to-emerald-800 hover:brightness-110 text-white font-bold px-5 py-3 text-sm shadow-md transition cursor-pointer active:scale-[0.99]">
            <i class="fa-solid fa-right-to-bracket"></i>
            <span>Continuar con verificación 2FA</span>
          </button>
        </form>

        {{-- Divisor + Acceso con Passkey --}}
        <div class="relative flex items-center py-1">
          <div class="grow border-t border-slate-200 dark:border-gray-700"></div>
          <span class="shrink mx-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">o entra sin código</span>
          <div class="grow border-t border-slate-200 dark:border-gray-700"></div>
        </div>

        <div class="space-y-2">
          <button type="button"
                  id="passkeyLoginBtn"
                  :disabled="passkeyLoading"
                  @click="
                    (async () => {
                      passkeyError = '';
                      if (!window.PublicKeyCredential || !navigator.credentials) {
                        passkeyError = 'Este navegador no soporta Passkeys. Usa tu correo y contraseña.';
                        return;
                      }
                      passkeyLoading = true;
                      try {
                        const emailInput = document.getElementById('email')?.value || '';
                        const csrf = document.querySelector('meta[name=csrf-token]')?.content || '';
                        const optRes = await fetch('{{ route('passkeys.login.options') }}', {
                          method: 'POST',
                          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                          body: JSON.stringify({ email: emailInput })
                        });
                        const options = await optRes.json();
                        if (!optRes.ok) throw new Error(options.message || 'No se pudo iniciar Passkey.');

                        const b64ToBuf = (b64) => {
                          const norm = b64.replace(/-/g, '+').replace(/_/g, '/');
                          const pad = norm + '='.repeat((4 - norm.length % 4) % 4);
                          const bin = atob(pad);
                          return Uint8Array.from(bin, c => c.charCodeAt(0)).buffer;
                        };
                        const bufToB64 = (buf) => {
                          const bytes = new Uint8Array(buf);
                          let s = '';
                          bytes.forEach(b => s += String.fromCharCode(b));
                          return btoa(s).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
                        };

                        options.challenge = b64ToBuf(options.challenge);
                        if (Array.isArray(options.allowCredentials)) {
                          options.allowCredentials = options.allowCredentials.map(c => ({ ...c, id: b64ToBuf(c.id) }));
                        }

                        const cred = await navigator.credentials.get({ publicKey: options });
                        const verifyRes = await fetch('{{ route('passkeys.login.verify') }}', {
                          method: 'POST',
                          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                          body: JSON.stringify({
                            id: cred.id,
                            clientDataJSON: bufToB64(cred.response.clientDataJSON),
                            authenticatorData: bufToB64(cred.response.authenticatorData),
                            signature: bufToB64(cred.response.signature),
                            userHandle: cred.response.userHandle ? bufToB64(cred.response.userHandle) : null,
                          })
                        });
                        const data = await verifyRes.json();
                        if (!verifyRes.ok) throw new Error(data.message || 'Passkey no válida.');
                        window.location.href = data.redirect || '/biblia';
                      } catch (err) {
                        passkeyError = err?.name === 'NotAllowedError'
                          ? 'Autenticación cancelada o no encontrada en este dispositivo.'
                          : (err?.message || 'Error al validar Passkey.');
                      } finally {
                        passkeyLoading = false;
                      }
                    })()
                  "
                  class="w-full inline-flex items-center justify-center gap-2.5 rounded-xl border border-slate-300 dark:border-gray-700 bg-slate-50 dark:bg-gray-800 hover:bg-slate-100 dark:hover:bg-gray-700 text-slate-800 dark:text-white font-bold px-4 py-3 text-sm transition cursor-pointer disabled:opacity-60">
            <i class="fa-solid fa-fingerprint text-emerald-600 dark:text-emerald-400 text-base"></i>
            <span x-text="passkeyLoading ? 'Verificando Passkey…' : 'Iniciar sesión con Passkey (Huella / Face ID)'"></span>
          </button>

          <p x-show="passkeyError" x-cloak x-text="passkeyError" class="text-xs text-rose-600 dark:text-rose-400 text-center font-medium"></p>
        </div>

        @if (Route::has('register'))
          <p class="text-center text-xs text-slate-500 dark:text-slate-400 pt-1">
            ¿Primera vez en Tez Brillante?
            <a href="{{ route('register') }}" class="font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
              Regístrate aquí
            </a>
          </p>
        @endif
      </div>
    </div>

  </div>
</div>
@endsection
