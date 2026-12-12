@extends('layouts.main')

@section('title', 'Misión')
@section('meta_description', 'Conoce la misión de Emancipación Comunidad Cristiana Afro (E.C.C.A): evangelización, liderazgo cristiano afro y discipulado bíblico.')

@section('page-hero')
  <div class="space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
      <i class="fa-solid fa-compass text-emerald-600 dark:text-emerald-400"></i>
      <span>Identidad Ministerial</span>
    </div>
    <h1 class="page-title">Nuestra Misión</h1>
    <div class="hr-brand"></div>
    <p class="page-subtle text-base max-w-2xl">
      Quiénes somos, el llamado que Dios nos ha confiado y el propósito que guía cada acción de E.C.C.A.
    </p>
  </div>
@endsection

@section('content')
  <div class="space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 shadow-sm hover:shadow-md transition flex flex-col gap-4">
        <div class="flex items-center justify-between">
          <span class="w-11 h-11 rounded-2xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 flex items-center justify-center text-lg">
            <i class="fa-solid fa-heart-pulse"></i>
          </span>
          <span class="font-mono text-xs font-bold text-slate-400">01</span>
        </div>
        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Evangelio sanador</h2>
        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
          Llevar el Evangelio sanador de nuestro Señor Jesucristo a las comunidades de población afro, anunciando esperanza, restauración y salvación.
        </p>
      </article>

      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 shadow-sm hover:shadow-md transition flex flex-col gap-4">
        <div class="flex items-center justify-between">
          <span class="w-11 h-11 rounded-2xl bg-amber-100 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 flex items-center justify-center text-lg">
            <i class="fa-solid fa-people-group"></i>
          </span>
          <span class="font-mono text-xs font-bold text-slate-400">02</span>
        </div>
        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Liderazgo comprometido</h2>
        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
          Capacitar líderes cristianos afro en todos los ámbitos de la vida, comprometidos a servir con integridad para ser guarda de sus hermanos.
        </p>
      </article>

      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 shadow-sm hover:shadow-md transition flex flex-col gap-4">
        <div class="flex items-center justify-between">
          <span class="w-11 h-11 rounded-2xl bg-indigo-100 dark:bg-indigo-950/70 text-indigo-700 dark:text-indigo-300 flex items-center justify-center text-lg">
            <i class="fa-solid fa-book-bible"></i>
          </span>
          <span class="font-mono text-xs font-bold text-slate-400">03</span>
        </div>
        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Discipulado en la Palabra</h2>
        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
          Equipar discípulos que amplíen su comprensión de seguir a Jesús, trabajando por los ideales bíblicos en la familia y la comunidad.
        </p>
      </article>
    </div>

    <div class="rounded-3xl bg-linear-to-r from-[#2a3d1f] to-emerald-900 text-white p-6 sm:p-8 shadow-lg border border-emerald-700/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="space-y-1.5">
        <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Principio rector</span>
        <blockquote class="text-lg sm:text-xl font-bold italic">
          “Biblia solo Biblia, el dedo índice en la palabra de Dios.”
        </blockquote>
      </div>
      <a href="{{ url('biblia') }}" class="inline-flex items-center gap-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold px-4 py-2.5 text-sm shrink-0 transition">
        <i class="fa-solid fa-book-open"></i>
        <span>Ir a la Biblia en línea</span>
      </a>
    </div>

    @include('partials.institutional-nav')
  </div>
@endsection
