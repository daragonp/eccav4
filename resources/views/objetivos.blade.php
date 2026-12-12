@extends('layouts.main')

@section('title', 'Objetivos')
@section('meta_description', 'Objetivos estratégicos de Emancipación Comunidad Cristiana Afro (E.C.C.A) para la formación bíblica, el servicio, la familia y el Reino.')

@section('page-hero')
  <div class="space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
      <i class="fa-solid fa-bullseye text-emerald-600 dark:text-emerald-400"></i>
      <span>Identidad Ministerial</span>
    </div>
    <h1 class="page-title">Objetivos</h1>
    <div class="hr-brand"></div>
    <p class="page-subtle text-base max-w-2xl">
      Metas concretas que orientan nuestras acciones en la iglesia, las familias y las comunidades.
    </p>
  </div>
@endsection

@section('content')
  <div class="space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 shadow-sm flex items-start gap-4">
        <div class="w-12 h-12 rounded-2xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 flex items-center justify-center font-black text-lg shrink-0">
          01
        </div>
        <div class="space-y-1.5">
          <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Formación bíblica y liderazgo</h2>
          <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Fortalecer la formación bíblica y el liderazgo cristiano en comunidades afro con fundamento sólido en las Escrituras.
          </p>
        </div>
      </article>

      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 shadow-sm flex items-start gap-4">
        <div class="w-12 h-12 rounded-2xl bg-blue-100 dark:bg-blue-950/70 text-blue-700 dark:text-blue-300 flex items-center justify-center font-black text-lg shrink-0">
          02
        </div>
        <div class="space-y-1.5">
          <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Servicio y acompañamiento</h2>
          <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Impulsar espacios de servicio, intercesión y acompañamiento espiritual y social cercano a cada necesidad.
          </p>
        </div>
      </article>

      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 shadow-sm flex items-start gap-4">
        <div class="w-12 h-12 rounded-2xl bg-amber-100 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 flex items-center justify-center font-black text-lg shrink-0">
          03
        </div>
        <div class="space-y-1.5">
          <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Unidad y cuidado familiar</h2>
          <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Promover la unidad y el cuidado integral de la familia bajo principios bíblicos vivos y prácticos.
          </p>
        </div>
      </article>

      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 shadow-sm flex items-start gap-4">
        <div class="w-12 h-12 rounded-2xl bg-violet-100 dark:bg-violet-950/70 text-violet-700 dark:text-violet-300 flex items-center justify-center font-black text-lg shrink-0">
          04
        </div>
        <div class="space-y-1.5">
          <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Dones y talentos para el Reino</h2>
          <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Fomentar proyectos, emisora y programas educativos que desarrollen dones y talentos al servicio del Reino de Dios.
          </p>
        </div>
      </article>
    </div>

    @include('partials.institutional-nav')
  </div>
@endsection
