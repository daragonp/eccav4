@extends('layouts.main')

@section('title', 'Activa tu cuenta')

@section('content')
<div class="mx-auto max-w-lg py-6 sm:py-10">
  <div class="rounded-3xl overflow-hidden bg-white dark:bg-gray-900 border border-slate-200/80 dark:border-gray-800 shadow-2xl">
    <div class="h-1.5 w-full bg-linear-to-r from-[#2a3d1f] via-amber-400 to-[#8aa446]"></div>

    <div class="p-6 sm:p-9 space-y-6">
      <div class="text-center space-y-2">
        <div class="mx-auto w-14 h-14 rounded-2xl bg-amber-100 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 flex items-center justify-center text-2xl">
          <i class="fa-solid fa-envelope-open-text"></i>
        </div>
        <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">Valida tu correo electrónico</h1>
        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
          Para activar tu cuenta y proteger tus versículos y fechas de estudio, abre el enlace de activación que enviamos desde <strong>cuentas@tezbrillante.org</strong>.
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
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('verification.send') }}" class="space-y-4">
        @csrf
        <div>
          <label for="resend_email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
            Correo de la cuenta pendiente
          </label>
          <input id="resend_email"
                 name="email"
                 type="email"
                 required
                 value="{{ old('email', session('pending_verification_email', auth()->user()?->email)) }}"
                 placeholder="tu@correo.com"
                 class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-4 py-3 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:ring-emerald-600">
        </div>

        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-[#2a3d1f] to-emerald-800 hover:brightness-110 text-white font-bold px-5 py-3 text-sm shadow-md transition cursor-pointer">
          <i class="fa-solid fa-paper-plane"></i>
          <span>Reenviar nuevo enlace de activación</span>
        </button>
      </form>

      <div class="flex items-center justify-between pt-3 border-t border-slate-100 dark:border-gray-800 text-xs">
        <a href="{{ route('login') }}" class="font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
          ← Volver a iniciar sesión
        </a>
        <a href="{{ route('register') }}" class="text-slate-500 hover:text-slate-800 dark:hover:text-white">
          Registrar otro correo
        </a>
      </div>
    </div>
  </div>
</div>
@endsection
