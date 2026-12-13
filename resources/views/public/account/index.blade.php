@extends('layouts.main')

@section('title', 'Mi Cuenta y Seguridad')

@section('page-hero')
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div class="space-y-2">
      <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
        <i class="fa-solid fa-user-shield text-emerald-600 dark:text-emerald-400"></i>
        <span>Cuenta Personal</span>
      </div>
      <h1 class="page-title">{{ $user->name }}</h1>
      <div class="hr-brand"></div>
      <p class="page-subtle text-sm">{{ $user->email }} &bull; Verificada</p>
    </div>

    <div class="flex flex-wrap gap-2">
      <a href="{{ route('account.verses') }}"
         class="inline-flex items-center gap-2 rounded-xl bg-[#0E6826] hover:bg-emerald-800 text-white font-bold px-4 py-2.5 text-xs sm:text-sm transition">
        <i class="fa-solid fa-star text-amber-300"></i>
        <span>Mis versículos ({{ $versesCount }})</span>
      </a>
      <a href="{{ url('biblia') }}" class="chip font-semibold">
        <i class="fa-solid fa-book-bible text-emerald-600 dark:text-emerald-400"></i>
        <span>Abrir Biblia</span>
      </a>
    </div>
  </div>
@endsection

@section('content')
  <div class="space-y-6 max-w-4xl">
    @if (session('status'))
      <div class="rounded-2xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/50 p-4 text-sm text-emerald-800 dark:text-emerald-200">
        <i class="fa-solid fa-circle-check mr-1.5"></i>{{ session('status') }}
      </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div class="rounded-2xl bg-white dark:bg-gray-800/95 border border-slate-200/80 dark:border-gray-700/80 p-5 flex items-center justify-between">
        <div>
          <div class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Versículos guardados</div>
          <div class="text-3xl font-black text-slate-900 dark:text-white mt-1">{{ $versesCount }}</div>
          <div class="text-xs text-emerald-700 dark:text-emerald-400 mt-1">{{ $favoritesCount }} favoritos</div>
        </div>
        <span class="w-12 h-12 rounded-2xl bg-amber-100 dark:bg-amber-950/70 text-amber-600 dark:text-amber-300 flex items-center justify-center text-xl">
          <i class="fa-solid fa-bookmark"></i>
        </span>
      </div>

      <div class="rounded-2xl bg-white dark:bg-gray-800/95 border border-slate-200/80 dark:border-gray-700/80 p-5 flex items-center justify-between">
        <div>
          <div class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Seguridad activa</div>
          <div class="text-lg font-black text-slate-900 dark:text-white mt-1">2FA Correo + {{ $passkeys->count() }} Passkey(s)</div>
          <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Sincronizado en la nube</div>
        </div>
        <span class="w-12 h-12 rounded-2xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 flex items-center justify-center text-xl">
          <i class="fa-solid fa-shield-halved"></i>
        </span>
      </div>
    </div>

    {{-- Datos básicos --}}
    <form action="{{ route('account.profile.update') }}" method="POST"
          class="rounded-3xl bg-white dark:bg-gray-800/95 border border-slate-200/80 dark:border-gray-700/80 p-5 sm:p-6 shadow-sm space-y-4">
      @csrf
      <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Tus datos</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="account_name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Nombre</label>
          <input id="account_name" name="name" type="text" required value="{{ old('name', $user->name) }}"
                 class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3.5 py-2.5 text-sm">
        </div>
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Correo electrónico</label>
          <input type="text" disabled value="{{ $user->email }}"
                 class="w-full rounded-xl border border-slate-200 dark:border-gray-700 bg-slate-100 dark:bg-gray-900/60 px-3.5 py-2.5 text-sm text-slate-500">
        </div>
      </div>
      <div class="flex justify-end">
        <button type="submit" class="rounded-xl bg-[#0E6826] hover:bg-emerald-800 text-white font-bold px-4 py-2 text-xs sm:text-sm transition cursor-pointer">
          Guardar nombre
        </button>
      </div>
    </form>

    {{-- Gestor Passkeys --}}
    @include('partials.passkeys-manager', ['passkeys' => $passkeys])
  </div>
@endsection
