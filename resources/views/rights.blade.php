@extends('layouts.main')

@section('title', 'Derechos del titular')

@section('page-hero')
  <div class="space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
      <i class="fa-solid fa-scale-balanced text-emerald-600 dark:text-emerald-400"></i>
      <span>Habeas Data • Colombia</span>
    </div>
    <h1 class="page-title">Derechos del titular</h1>
    <div class="hr-brand"></div>
    <p class="page-subtle text-base max-w-2xl">
      Garantías de acceso, actualización, rectificación y control sobre tus datos personales.
    </p>
  </div>
@endsection

@section('content')
  <section class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 sm:p-8 shadow-sm space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div class="rounded-2xl bg-slate-50 dark:bg-gray-900/70 border border-slate-200/70 dark:border-gray-700 p-4 flex items-start gap-3">
        <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 mt-1"></i>
        <span class="text-sm sm:text-base text-slate-700 dark:text-slate-200">Conocer, actualizar y rectificar los datos personales frente a los responsables o encargados del tratamiento.</span>
      </div>
      <div class="rounded-2xl bg-slate-50 dark:bg-gray-900/70 border border-slate-200/70 dark:border-gray-700 p-4 flex items-start gap-3">
        <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 mt-1"></i>
        <span class="text-sm sm:text-base text-slate-700 dark:text-slate-200">Solicitar prueba de la autorización otorgada para el tratamiento de tus datos.</span>
      </div>
      <div class="rounded-2xl bg-slate-50 dark:bg-gray-900/70 border border-slate-200/70 dark:border-gray-700 p-4 flex items-start gap-3">
        <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 mt-1"></i>
        <span class="text-sm sm:text-base text-slate-700 dark:text-slate-200">Ser informado, previa solicitud, respecto del uso que se ha dado a tu información.</span>
      </div>
      <div class="rounded-2xl bg-slate-50 dark:bg-gray-900/70 border border-slate-200/70 dark:border-gray-700 p-4 flex items-start gap-3">
        <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 mt-1"></i>
        <span class="text-sm sm:text-base text-slate-700 dark:text-slate-200">Presentar quejas ante la autoridad competente por infracciones a la normativa vigente y revocar o solicitar supresión cuando proceda.</span>
      </div>
    </div>

    <div class="flex flex-wrap gap-2.5 pt-2">
      <a href="{{ url('pqr') }}" class="chip font-semibold">
        <i class="fa-solid fa-file-pen text-emerald-600 dark:text-emerald-400"></i> Presentar PQR
      </a>
      <a href="{{ url('privacy') }}" class="chip font-semibold">
        <i class="fa-solid fa-shield-halved text-emerald-600 dark:text-emerald-400"></i> Política de privacidad
      </a>
      <a href="{{ route('privacy-policy') }}" class="chip font-semibold">
        <i class="fa-solid fa-file-lines text-emerald-600 dark:text-emerald-400"></i> Documento legal completo
      </a>
    </div>
  </section>
@endsection
