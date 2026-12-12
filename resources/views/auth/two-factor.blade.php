@extends('layouts.main')

@section('title', 'Verificación en Dos Pasos (2FA)')

@section('content')
<div class="mx-auto max-w-lg py-6 sm:py-10">
  <div class="rounded-3xl overflow-hidden bg-white dark:bg-gray-900 border border-slate-200/80 dark:border-gray-800 shadow-2xl">
    <div class="h-1.5 w-full bg-linear-to-r from-[#2a3d1f] via-amber-400 to-[#8aa446]"></div>

    <div class="p-6 sm:p-9 space-y-6">
      <div class="text-center space-y-2">
        <div class="mx-auto w-14 h-14 rounded-2xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 flex items-center justify-center text-2xl shadow-xs">
          <i class="fa-solid fa-shield-keyhole"></i>
        </div>
        <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">Verificación en dos pasos</h1>
        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
          Enviamos un código de 6 dígitos (formato <strong class="font-mono">XXX - XXX</strong>) y un enlace directo a
          <strong class="text-slate-900 dark:text-white">{{ $maskedEmail }}</strong>.
        </p>
      </div>

      @if (session('status'))
        <div class="rounded-2xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/50 p-3.5 text-sm text-emerald-800 dark:text-emerald-200 flex items-center gap-2">
          <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 shrink-0"></i>
          <span>{{ session('status') }}</span>
        </div>
      @endif

      @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-950/40 p-3.5 text-sm text-rose-800 dark:text-rose-200 space-y-1">
          @foreach ($errors->all() as $error)
            <div class="flex items-start gap-2">
              <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0"></i>
              <span>{{ $error }}</span>
            </div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('two-factor.verify') }}" class="space-y-4">
        @csrf
        <div>
          <label for="code" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2 text-center">
            Ingresa el código de 6 dígitos
          </label>
          <input id="code"
                 name="code"
                 type="text"
                 inputmode="numeric"
                 autocomplete="one-time-code"
                 maxlength="12"
                 autofocus
                 required
                 placeholder="000 - 000"
                 class="w-full text-center font-mono text-2xl sm:text-3xl font-black tracking-[0.2em] rounded-2xl border border-slate-300 dark:border-gray-700 bg-slate-50 dark:bg-gray-800 py-4 px-4 text-slate-900 dark:text-white focus:border-emerald-600 focus:ring-emerald-600">
        </div>

        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-[#2a3d1f] to-emerald-800 hover:brightness-110 text-white font-bold px-5 py-3 text-sm shadow-md transition cursor-pointer">
          <i class="fa-solid fa-check-double"></i>
          <span>Confirmar código y entrar</span>
        </button>
      </form>

      <div class="rounded-2xl bg-amber-50/80 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/60 p-3.5 text-xs text-amber-900 dark:text-amber-200 text-center leading-relaxed">
        <i class="fa-solid fa-bolt text-amber-500 mr-1"></i>
        ¿Prefieres no escribir el número? Abre el correo y pulsa el botón <strong>“Ingresar en 1 clic sin escribir el código”</strong>.
      </div>

      <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-gray-800 text-xs">
        <form method="POST" action="{{ route('two-factor.resend') }}">
          @csrf
          <button type="submit" class="font-bold text-emerald-700 dark:text-emerald-400 hover:underline cursor-pointer">
            <i class="fa-solid fa-rotate-right mr-1"></i> Reenviar nuevo código
          </button>
        </form>

        <form method="POST" action="{{ route('two-factor.cancel') }}">
          @csrf
          <button type="submit" class="font-semibold text-slate-500 hover:text-slate-800 dark:hover:text-white cursor-pointer">
            Cancelar y volver
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
