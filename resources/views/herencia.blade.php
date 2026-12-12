@extends('layouts.main')

@section('title', 'Herencia')
@section('meta_description', 'Herencia de fe cristiana, raíces y memoria de la diáspora africana en Emancipación Comunidad Cristiana Afro (E.C.C.A).')

@section('page-hero')
  <div class="space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
      <i class="fa-solid fa-seedling text-emerald-600 dark:text-emerald-400"></i>
      <span>Identidad y Raíces</span>
    </div>
    <h1 class="page-title">Herencia</h1>
    <div class="hr-brand"></div>
    <p class="page-subtle text-base max-w-2xl">
      Fe cristiana, memoria histórica y dignidad desde las raíces de la diáspora africana.
    </p>
  </div>
@endsection

@section('content')
  <div class="space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 shadow-sm space-y-3">
        <div class="w-11 h-11 rounded-2xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 flex items-center justify-center text-lg">
          <i class="fa-solid fa-cross"></i>
        </div>
        <h2 class="text-xl font-extrabold text-[var(--green-dark)] dark:text-[var(--green-light)]">
          Una herencia de fe
        </h2>
        <p class="leading-relaxed text-slate-600 dark:text-slate-300">
          Como comunidad de población afro, reconocemos que nuestra mayor herencia es el Evangelio
          de nuestro Señor Jesucristo. En Él encontramos identidad, dignidad y esperanza, caminando
          como pueblo guardado por la Palabra de Dios.
        </p>
      </article>

      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 shadow-sm space-y-3">
        <div class="w-11 h-11 rounded-2xl bg-amber-100 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 flex items-center justify-center text-lg">
          <i class="fa-solid fa-earth-africa"></i>
        </div>
        <h2 class="text-xl font-extrabold text-[var(--green-dark)] dark:text-[var(--green-light)]">
          Raíces y memoria
        </h2>
        <p class="leading-relaxed text-slate-600 dark:text-slate-300">
          Valoramos la historia y la memoria de la diáspora africana: su resiliencia, su fe y su aporte
          a la vida de nuestras comunidades. Honrar estas raíces nos ayuda a comprender quiénes somos y
          a transmitir con gratitud lo recibido.
        </p>
      </article>

      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 shadow-sm space-y-3">
        <div class="w-11 h-11 rounded-2xl bg-indigo-100 dark:bg-indigo-950/70 text-indigo-700 dark:text-indigo-300 flex items-center justify-center text-lg">
          <i class="fa-solid fa-hands-holding-child"></i>
        </div>
        <h2 class="text-xl font-extrabold text-[var(--green-dark)] dark:text-[var(--green-light)]">
          Legado generacional
        </h2>
        <p class="leading-relaxed text-slate-600 dark:text-slate-300">
          Nuestro compromiso es dejar un legado de fe, servicio y unidad, formando líderes que edifiquen
          la familia bajo el principio: “Biblia solo Biblia, el dedo índice en la Palabra de Dios”.
        </p>
      </article>
    </div>

    @include('partials.institutional-nav')
  </div>
@endsection
