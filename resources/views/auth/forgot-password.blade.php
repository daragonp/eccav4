@extends('layouts.main')

@section('title', 'Recuperar Contraseña')

@section('content')
<div class="mx-auto max-w-lg py-6 sm:py-10">
  <div class="rounded-3xl overflow-hidden bg-white dark:bg-gray-900 border border-slate-200/80 dark:border-gray-800 shadow-2xl">
    <div class="h-1.5 w-full bg-linear-to-r from-[#2a3d1f] via-amber-400 to-[#8aa446]"></div>

    <div class="p-6 sm:p-9 space-y-6">
      <div class="text-center space-y-2">
        <div class="mx-auto w-14 h-14 rounded-2xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 flex items-center justify-center text-2xl">
          <i class="fa-solid fa-key"></i>
        </div>
        <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">¿Olvidaste tu contraseña?</h1>
        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
          Ingresa tu correo electrónico registrado y te enviaremos un enlace seguro para crear una nueva contraseña.
        </p>
      </div>

      @if (session('status'))
        <div class="rounded-2xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/50 p-4 text-sm text-emerald-800 dark:text-emerald-200">
          {{ session('status') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-950/40 p-4 text-sm text-rose-800 dark:text-rose-200 space-y-1">
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
          <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
            Correo electrónico
          </label>
          <input id="email"
                 name="email"
                 type="email"
                 value="{{ old('email') }}"
                 required
                 autofocus
                 placeholder="tu@correo.com"
                 class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-4 py-3 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:ring-emerald-600">
        </div>

        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-[#2a3d1f] to-emerald-800 hover:brightness-110 text-white font-bold px-5 py-3 text-sm shadow-md transition cursor-pointer">
          <i class="fa-solid fa-paper-plane"></i>
          <span>Enviar enlace de recuperación</span>
        </button>
      </form>

      <div class="text-center pt-2 border-t border-slate-100 dark:border-gray-800 text-xs">
        <a href="{{ route('login') }}" class="font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
          ← Volver a iniciar sesión
        </a>
      </div>
    </div>
  </div>
</div>
@endsection
