@extends('layouts.main')

@section('title', 'Programas · Lumbrera a mi camino')
@section('meta_description', 'Escucha las series radiales de E.C.C.A y Lumbrera a mi camino: La herencia espiritual de las generaciones, Viéndome con los ojos de Dios y Romanos.')

@section('page-hero')
  <div class="space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
      <i class="fa-solid fa-podcast text-emerald-600 dark:text-emerald-400"></i>
      <span>Podcasts &amp; Enseñanza Bíblica</span>
    </div>
    <h1 class="page-title">Lumbrera a mi camino</h1>
    <div class="hr-brand"></div>
    <p class="page-subtle text-base max-w-2xl">
      Series expositivas y devocionales en audio para crecer en la Palabra en cualquier momento.
    </p>
  </div>
@endsection

@section('content')
  <div class="space-y-8">
    <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-5 sm:p-6 shadow-sm space-y-4">
      <div class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 flex items-center justify-center shrink-0">
          <i class="fa-solid fa-seedling"></i>
        </span>
        <div>
          <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white">
            La herencia espiritual de las generaciones
          </h2>
          <p class="text-xs text-slate-500 dark:text-slate-400">Serie en audio • iVoox</p>
        </div>
      </div>
      <iframe src="https://www.ivoox.com/player_es_podcast_1444444_zp_1.html?c1=0d662b"
              width="100%" height="380" frameborder="0" allowfullscreen="" scrolling="no" loading="lazy"
              class="w-full rounded-2xl"></iframe>
    </article>

    <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-5 sm:p-6 shadow-sm space-y-4">
      <div class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 flex items-center justify-center shrink-0">
          <i class="fa-solid fa-eye"></i>
        </span>
        <div>
          <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white">
            Viéndome con los ojos de Dios
          </h2>
          <p class="text-xs text-slate-500 dark:text-slate-400">Serie en audio • iVoox</p>
        </div>
      </div>
      <iframe src="https://www.ivoox.com/player_es_podcast_1444438_zp_1.html?c1=1f7463"
              width="100%" height="380" frameborder="0" allowfullscreen="" scrolling="no" loading="lazy"
              class="w-full rounded-2xl"></iframe>
    </article>

    <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-5 sm:p-6 shadow-sm space-y-4">
      <div class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-950/70 text-indigo-700 dark:text-indigo-300 flex items-center justify-center shrink-0">
          <i class="fa-solid fa-scroll"></i>
        </span>
        <div>
          <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white">
            Estudio de Romanos
          </h2>
          <p class="text-xs text-slate-500 dark:text-slate-400">Serie en audio • iVoox</p>
        </div>
      </div>
      <iframe src="https://www.ivoox.com/player_es_podcast_1436180_zp_1.html?c1=579f51"
              width="100%" height="380" frameborder="0" allowfullscreen="" scrolling="yes" loading="lazy"
              class="w-full rounded-2xl"></iframe>
    </article>
  </div>
@endsection
