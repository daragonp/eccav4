@extends('layouts.main')

@section('title', 'Mensajero veloz')
@section('meta_description', 'Programa Mensajero Veloz de E.C.C.A: evangelización, oración, visita y acompañamiento en comunidad.')

@section('page-hero')
  <div class="space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-100 text-amber-900 dark:bg-amber-950/70 dark:text-amber-300 border border-amber-200 dark:border-amber-800/70">
      <i class="fa-solid fa-bolt text-amber-600 dark:text-amber-400"></i>
      <span>Programa de Servicio y Evangelismo</span>
    </div>
    <h1 class="page-title">Mensajero veloz</h1>
    <div class="hr-brand"></div>
    <p class="page-subtle text-base max-w-2xl">
      Compartiendo el Evangelio con diligencia, compasión y acción solidaria.
    </p>
  </div>
@endsection

@section('content')
  <div class="space-y-8">
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <div class="lg:col-span-8 rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 sm:p-8 shadow-sm space-y-5">
        <p class="text-base sm:text-lg leading-relaxed text-slate-700 dark:text-slate-200">
          Este programa promueve y coordina acciones de evangelización, oración y servicio
          en la comunidad, con foco en las poblaciones afro y familias que necesitan acompañamiento cercano.
        </p>

        <div>
          <h2 class="text-base font-extrabold uppercase tracking-wider text-slate-900 dark:text-white mb-3">¿Cómo participar?</h2>
          <div class="space-y-3">
            <div class="flex items-center gap-3 rounded-2xl bg-slate-50 dark:bg-gray-900/70 border border-slate-200/70 dark:border-gray-700 p-3.5">
              <span class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-hands-praying text-sm"></i>
              </span>
              <span class="text-sm sm:text-base text-slate-700 dark:text-slate-200">Únete a equipos de visita, intercesión y oración comunitaria.</span>
            </div>
            <div class="flex items-center gap-3 rounded-2xl bg-slate-50 dark:bg-gray-900/70 border border-slate-200/70 dark:border-gray-700 p-3.5">
              <span class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-950 text-amber-700 dark:text-amber-300 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-share-nodes text-sm"></i>
              </span>
              <span class="text-sm sm:text-base text-slate-700 dark:text-slate-200">Comparte recursos, devocionales y materiales de discipulado.</span>
            </div>
            <div class="flex items-center gap-3 rounded-2xl bg-slate-50 dark:bg-gray-900/70 border border-slate-200/70 dark:border-gray-700 p-3.5">
              <span class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-950 text-rose-700 dark:text-rose-300 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-hand-holding-heart text-sm"></i>
              </span>
              <span class="text-sm sm:text-base text-slate-700 dark:text-slate-200">Apoya iniciativas de ayuda social y acompañamiento pastoral.</span>
            </div>
          </div>
        </div>
      </div>

      <aside class="lg:col-span-4 rounded-3xl bg-linear-to-br from-[#2a3d1f] to-emerald-900 text-white p-6 sm:p-7 shadow-lg flex flex-col justify-between gap-5">
        <div class="space-y-2">
          <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Contacto directo</span>
          <h3 class="text-xl font-black">¿Quieres sumarte al equipo?</h3>
          <p class="text-sm text-emerald-100/90 leading-relaxed">
            Escríbenos para conocer los próximos encuentros, jornadas de visita y grupos de apoyo.
          </p>
        </div>

        <div class="space-y-3">
          <a href="mailto:radio@emancipacioncristianaafro.org"
             class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold px-4 py-3 text-sm transition">
            <i class="fa-solid fa-envelope"></i>
            <span>Enviar correo</span>
          </a>
          <a href="{{ route('donate') }}"
             class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold px-4 py-2.5 text-sm border border-white/20 transition">
            <i class="fa-solid fa-hand-holding-heart text-amber-300"></i>
            <span>Apoyar el ministerio</span>
          </a>
        </div>
      </aside>
    </section>

    @include('partials.institutional-nav')
  </div>
@endsection
