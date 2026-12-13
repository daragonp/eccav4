@extends('layouts.main')

@section('title', 'Crear Cuenta')
@section('meta_description', 'Crea tu cuenta gratuita en Tez Brillante (E.C.C.A) para guardar tus versículos favoritos de /biblia con colores de subrayado, notas y fechas de estudio.')

@section('content')
<div class="mx-auto max-w-5xl py-2 sm:py-6" x-data="{ showPassword: false, password: '' }">
  <div class="rounded-3xl overflow-hidden bg-white dark:bg-gray-900 border border-slate-200/80 dark:border-gray-800 shadow-2xl grid grid-cols-1 lg:grid-cols-12">

    {{-- Panel informativo de bienvenida --}}
    <aside class="lg:col-span-5 relative overflow-hidden bg-linear-to-br from-[#094A1B] via-[#0E6826] to-[#167A31] text-white p-7 sm:p-9 flex flex-col justify-between gap-6">
      <div class="pointer-events-none absolute -top-20 -right-20 w-60 h-60 rounded-full bg-[#0E6826]/10 blur-3xl"></div>
      <div class="pointer-events-none absolute -bottom-24 -left-16 w-60 h-60 rounded-full bg-[#0E6826]/10 blur-3xl"></div>

      <div class="relative z-10 space-y-5">
        <div class="flex items-center gap-3">
          <img src="{{ asset('images/logo/logo.png') }}" alt="ECCA Logo" class="h-12 w-auto rounded-2xl bg-white/10 p-1.5 ring-1 ring-white/20">
          <div>
            <div class="text-base font-black tracking-tight">E.C.C.A · Tez Brillante</div>
            <div class="text-xs text-amber-300 font-semibold uppercase tracking-wider">Registro de Lectores</div>
          </div>
        </div>

        <div class="space-y-2.5">
          <h1 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight">
            Guarda cada promesa y fecha de estudio
          </h1>
          <p class="text-sm text-emerald-100/90 leading-relaxed">
            Crea tu cuenta gratuita para conservar para siempre tus versículos favoritos, subrayados por color y las fechas en que los estudiaste en la iglesia.
          </p>
        </div>

        <div class="rounded-2xl bg-black/25 border border-white/15 p-4 space-y-2 text-xs text-emerald-100/90">
          <div class="font-bold text-amber-300 flex items-center gap-1.5">
            <i class="fa-solid fa-envelope-circle-check"></i>
            Activación segura por correo
          </div>
          <p class="leading-relaxed">
            Al registrarte te enviaremos un enlace desde <strong>cuentas@tezbrillante.org</strong> para activar tu cuenta. Si ya intentaste registrarte antes sin validarla, ingresa el mismo correo para recibir un nuevo enlace.
          </p>
        </div>
      </div>

      <div class="relative z-10 pt-4 border-t border-white/15 text-xs text-emerald-100/80 flex items-center justify-between gap-2">
        <span>¿Ya tienes una cuenta?</span>
        <a href="{{ route('login') }}" class="font-bold text-amber-300 hover:text-amber-200 underline underline-offset-4">
          Iniciar sesión →
        </a>
      </div>
    </aside>

    {{-- Formulario de registro --}}
    <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center">
      <div class="max-w-md w-full mx-auto space-y-6">
        <div>
          <h2 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">Crear cuenta</h2>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
            Completa tus datos para activar tu espacio personal en la Biblia en línea.
          </p>
        </div>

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

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
          @csrf
          <input type="hidden" name="_form_guard" value="{{ $formGuard ?? '' }}">

          {{-- Campo trampa invisible (honeypot) contra bots --}}
          <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;opacity:0;" aria-hidden="true">
            <label for="website_url">Sitio web</label>
            <input id="website_url" name="website_url" type="text" value="" tabindex="-1" autocomplete="off">
          </div>

          <div>
            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
              Nombre completo
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <i class="fa-regular fa-user"></i>
              </span>
              <input id="name"
                     name="name"
                     type="text"
                     value="{{ old('name') }}"
                     required
                     autofocus
                     autocomplete="name"
                     placeholder="Tu nombre completo"
                     class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 pl-10 pr-4 py-3 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:ring-emerald-600">
            </div>
          </div>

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
                     autocomplete="email"
                     placeholder="tu@correo.com"
                     class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 pl-10 pr-4 py-3 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:ring-emerald-600">
            </div>
          </div>

          <div>
            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
              Contraseña
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <i class="fa-solid fa-lock"></i>
              </span>
              <input id="password"
                     name="password"
                     x-model="password"
                     :type="showPassword ? 'text' : 'password'"
                     required
                     autocomplete="new-password"
                     placeholder="Mínimo 8 caracteres"
                     class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 pl-10 pr-11 py-3 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:ring-emerald-600">
              <button type="button"
                      @click="showPassword = !showPassword"
                      class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-700 dark:hover:text-white cursor-pointer"
                      aria-label="Mostrar u ocultar contraseña">
                <i class="fa-regular" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
              </button>
            </div>
            <div class="mt-2 h-1.5 w-full rounded-full bg-slate-200 dark:bg-gray-700 overflow-hidden" x-show="password.length > 0" x-cloak>
              <div class="h-full transition-all duration-300 rounded-full"
                   :class="password.length >= 12 ? 'w-full bg-emerald-500' : (password.length >= 8 ? 'w-2/3 bg-amber-500' : 'w-1/3 bg-rose-500')"></div>
            </div>
          </div>

          <div>
            <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
              Confirmar contraseña
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <i class="fa-solid fa-shield-check"></i>
              </span>
              <input id="password_confirmation"
                     name="password_confirmation"
                     :type="showPassword ? 'text' : 'password'"
                     required
                     autocomplete="new-password"
                     placeholder="Repite tu contraseña"
                     class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 pl-10 pr-4 py-3 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:ring-emerald-600">
            </div>
          </div>

          <div>
            <label for="human_answer" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
              Verificación humana: <span class="text-[#0E6826] dark:text-[#FFDA65]">{{ $mathQuestion ?? '¿Cuánto es 2 + 2?' }}</span>
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <i class="fa-solid fa-robot"></i>
              </span>
              <input id="human_answer"
                     name="human_answer"
                     type="number"
                     inputmode="numeric"
                     required
                     value="{{ old('human_answer') }}"
                     placeholder="Escribe el resultado numérico"
                     class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 pl-10 pr-4 py-3 text-sm text-slate-900 dark:text-white focus:border-[#0E6826] focus:ring-[#0E6826]">
            </div>
          </div>

          <button type="submit"
                  class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-[#0E6826] to-[#094A1B] hover:brightness-110 text-white font-bold px-5 py-3 text-sm shadow-md transition cursor-pointer active:scale-[0.99]">
            <i class="fa-solid fa-user-plus"></i>
            <span>Registrarme y enviar enlace de activación</span>
          </button>
        </form>

        <p class="text-center text-xs text-slate-500 dark:text-slate-400">
          ¿Ya tienes cuenta?
          <a href="{{ route('login') }}" class="font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
            Inicia sesión aquí
          </a>
        </p>
      </div>
    </div>

  </div>
</div>
@endsection
