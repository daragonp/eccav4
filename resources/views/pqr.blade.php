@extends('layouts.main')

@section('title', 'PQR en línea')

@section('page-hero')
  <div class="space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
      <i class="fa-solid fa-comments text-emerald-600 dark:text-emerald-400"></i>
      <span>Atención al Usuario</span>
    </div>
    <h1 class="page-title">PQR en línea</h1>
    <div class="hr-brand"></div>
    <p class="page-subtle text-base max-w-2xl">
      Canal abierto para Peticiones, Quejas, Reclamos, solicitudes de datos o sugerencias.
    </p>
  </div>
@endsection

@section('content')
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 sm:p-8 shadow-sm space-y-5">
      <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">¿Cómo tramitar tu solicitud?</h2>
      <p class="leading-relaxed text-slate-600 dark:text-slate-300">
        Apreciamos tus comentarios y consultas. Puedes diligenciar el formulario o escribirnos directamente;
        daremos respuesta oportuna conforme a nuestra política de tratamiento de datos personales.
      </p>

      <div class="flex flex-wrap gap-2.5 pt-1">
        <a href="{{ url('pqr/form') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#2a3d1f] hover:bg-emerald-800 text-white font-bold px-4 py-2.5 text-sm shadow-xs transition">
          <i class="fa-solid fa-file-pen"></i>
          <span>Abrir formulario PQR</span>
        </a>
        <a href="{{ url('privacy') }}" class="chip font-semibold">
          <i class="fa-solid fa-shield-halved text-emerald-600 dark:text-emerald-400"></i> Política de privacidad
        </a>
        <a href="{{ url('rights') }}" class="chip font-semibold">
          <i class="fa-solid fa-scale-balanced text-emerald-600 dark:text-emerald-400"></i> Derechos del titular
        </a>
      </div>
    </div>

    <aside class="lg:col-span-5 rounded-3xl bg-slate-50 dark:bg-gray-800/70 border border-slate-200/80 dark:border-gray-700/80 p-6 sm:p-8 flex flex-col justify-between gap-4">
      <div class="space-y-2">
        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Contacto directo</span>
        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">Canal alterno por correo</h3>
        <p class="text-sm text-slate-600 dark:text-slate-300">
          Para atención prioritaria sobre protección de datos, contenidos o emisora 24/7:
        </p>
      </div>
      <a href="mailto:radio@emancipacioncristianaafro.org"
         class="inline-flex items-center gap-2.5 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-700 px-4 py-3 text-sm font-bold text-emerald-800 dark:text-emerald-300 hover:border-emerald-400 transition">
        <i class="fa-solid fa-envelope"></i>
        <span class="truncate">radio@emancipacioncristianaafro.org</span>
      </a>
    </aside>
  </section>
@endsection
