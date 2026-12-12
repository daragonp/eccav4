@extends('layouts.main')

@section('title', 'Viéndome con los ojos de Dios')

@section('page-hero')
  <div class="space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
      <i class="fa-solid fa-podcast text-emerald-600 dark:text-emerald-400"></i>
      <span>Serie Radial</span>
    </div>
    <h1 class="page-title">Lumbrera a mi camino · Viéndome con los ojos de Dios</h1>
    <div class="hr-brand"></div>
    <p class="page-subtle text-base max-w-2xl">
      Episodios y reflexiones sobre nuestra identidad, valor y propósito en Cristo.
    </p>
  </div>
@endsection

@section('content')
  <div class="space-y-6">
    <section class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-4 sm:p-6 shadow-sm overflow-hidden">
      <iframe src="https://www.ivoox.com/player_es_podcast_1444438_zp_1.html?c1=e4e46b"
              width="100%" height="420" frameborder="0" allowfullscreen=""
              scrolling="no" loading="lazy" class="w-full rounded-2xl"></iframe>
    </section>

    <div class="flex justify-end">
      <a href="{{ url('lumbrera') }}" class="chip font-semibold">
        <i class="fa-solid fa-headphones text-emerald-600 dark:text-emerald-400"></i>
        <span>Ver todas las series de Programas</span>
      </a>
    </div>
  </div>
@endsection
