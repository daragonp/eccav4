@extends('layouts.main')

@section('title', 'Meta')
@section('meta_description', 'Nuestra meta en Emancipación Comunidad Cristiana Afro (E.C.C.A): discipulado continuo, alcance ministerial y fortalecimiento familiar.')

@section('page-hero')
  <div class="space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
      <i class="fa-solid fa-flag-checkered text-emerald-600 dark:text-emerald-400"></i>
      <span>Visión de Futuro</span>
    </div>
    <h1 class="page-title">Nuestra Meta</h1>
    <div class="hr-brand"></div>
    <p class="page-subtle text-base max-w-2xl">
      Hacia dónde caminamos como comunidad cristiana apasionada por Jesucristo.
    </p>
  </div>
@endsection

@section('content')
  <div class="space-y-8">
    <section class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 sm:p-8 shadow-sm space-y-6">
      <p class="text-base sm:text-lg leading-relaxed text-slate-700 dark:text-slate-200 max-w-3xl">
        Nuestra meta es consolidar una comunidad apasionada por Jesucristo, que refleje su amor y verdad
        en cada ámbito de la vida, sirviendo con excelencia, fidelidad y fe.
      </p>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="rounded-2xl bg-slate-50 dark:bg-gray-900/70 border border-slate-200/80 dark:border-gray-700/70 p-5 space-y-2">
          <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 flex items-center justify-center">
            <i class="fa-solid fa-seedling"></i>
          </div>
          <h2 class="font-bold text-slate-900 dark:text-white">Discipulado continuo</h2>
          <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
            Consolidar procesos de discipulado continuos que afiancen la madurez espiritual de cada miembro.
          </p>
        </div>

        <div class="rounded-2xl bg-slate-50 dark:bg-gray-900/70 border border-slate-200/80 dark:border-gray-700/70 p-5 space-y-2">
          <div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 flex items-center justify-center">
            <i class="fa-solid fa-tower-broadcast"></i>
          </div>
          <h2 class="font-bold text-slate-900 dark:text-white">Alcance ministerial</h2>
          <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
            Ampliar el alcance de los ministerios, la emisora 24/7 y los programas de edificación a más hogares.
          </p>
        </div>

        <div class="rounded-2xl bg-slate-50 dark:bg-gray-900/70 border border-slate-200/80 dark:border-gray-700/70 p-5 space-y-2">
          <div class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-950/70 text-indigo-700 dark:text-indigo-300 flex items-center justify-center">
            <i class="fa-solid fa-house-chimney-heart"></i>
          </div>
          <h2 class="font-bold text-slate-900 dark:text-white">Recursos para la familia</h2>
          <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
            Desarrollar recursos bíblicos, libros, devocionales y contenidos que apoyen la vida espiritual y familiar.
          </p>
        </div>
      </div>
    </section>

    @include('partials.institutional-nav')
  </div>
@endsection
