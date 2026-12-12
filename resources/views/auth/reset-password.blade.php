@extends('layouts.main')

@section('title', 'Nueva Contraseña')

@section('content')
<div class="mx-auto max-w-lg py-6 sm:py-10" x-data="{ showPassword: false }">
  <div class="rounded-3xl overflow-hidden bg-white dark:bg-gray-900 border border-slate-200/80 dark:border-gray-800 shadow-2xl">
    <div class="h-1.5 w-full bg-linear-to-r from-[#2a3d1f] via-amber-400 to-[#8aa446]"></div>

    <div class="p-6 sm:p-9 space-y-6">
      <div class="text-center space-y-2">
        <div class="mx-auto w-14 h-14 rounded-2xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 flex items-center justify-center text-2xl">
          <i class="fa-solid fa-lock-open"></i>
        </div>
        <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">Restablecer contraseña</h1>
        <p class="text-sm text-slate-600 dark:text-slate-300">
          Elige una nueva contraseña segura para tu cuenta.
        </p>
      </div>

      @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-950/40 p-4 text-sm text-rose-800 dark:text-rose-200 space-y-1">
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
          <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
            Correo electrónico
          </label>
          <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus
                 class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-4 py-3 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:ring-emerald-600">
        </div>

        <div>
          <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
            Nueva contraseña
          </label>
          <div class="relative">
            <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="new-password"
                   class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-4 pr-11 py-3 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:ring-emerald-600">
            <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-700 dark:hover:text-white cursor-pointer">
              <i class="fa-regular" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
            </button>
          </div>
        </div>

        <div>
          <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
            Confirmar contraseña
          </label>
          <input id="password_confirmation" :type="showPassword ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password"
                 class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-4 py-3 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:ring-emerald-600">
        </div>

        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-[#2a3d1f] to-emerald-800 hover:brightness-110 text-white font-bold px-5 py-3 text-sm shadow-md transition cursor-pointer">
          <i class="fa-solid fa-check"></i>
          <span>Guardar nueva contraseña</span>
        </button>
      </form>
    </div>
  </div>
</div>
@endsection
