@extends('layouts.main')

@section('title', 'Declaración de fe')
@section('meta_description', 'Conoce los fundamentos doctrinales de Emancipación Comunidad Cristiana Afro (E.C.C.A): La Biblia, Dios y la Salvación en Cristo.')

@section('page-hero')
  <div class="space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
      <i class="fa-solid fa-scroll text-emerald-600 dark:text-emerald-400"></i>
      <span>Fundamentos Doctrinales</span>
    </div>
    <h1 class="page-title">Declaración de fe</h1>
    <div class="hr-brand"></div>
    <p class="page-subtle text-base max-w-2xl">
      Aquello que creemos, vivimos y enseñamos con fidelidad a las Sagradas Escrituras.
    </p>
  </div>
@endsection

@section('content')
  <div class="space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 shadow-sm space-y-3">
        <div class="w-11 h-11 rounded-2xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 flex items-center justify-center text-lg">
          <i class="fa-solid fa-book-bible"></i>
        </div>
        <h2 class="text-xl font-extrabold text-[var(--green-dark)] dark:text-[var(--green-light)]">
          1. La Biblia
        </h2>
        <p class="leading-relaxed text-slate-600 dark:text-slate-300">
          Creemos que la Biblia es la Palabra de Dios, inspirada y autoridad suprema en fe y conducta para todo creyente.
        </p>
      </article>

      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 shadow-sm space-y-3">
        <div class="w-11 h-11 rounded-2xl bg-amber-100 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 flex items-center justify-center text-lg">
          <i class="fa-solid fa-sun"></i>
        </div>
        <h2 class="text-xl font-extrabold text-[var(--green-dark)] dark:text-[var(--green-light)]">
          2. Dios
        </h2>
        <p class="leading-relaxed text-slate-600 dark:text-slate-300">
          Creemos en un solo Dios verdadero, eterno, creador y sustentador de todo, revelado en Padre, Hijo y Espíritu Santo.
        </p>
      </article>

      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 shadow-sm space-y-3">
        <div class="w-11 h-11 rounded-2xl bg-rose-100 dark:bg-rose-950/70 text-rose-700 dark:text-rose-300 flex items-center justify-center text-lg">
          <i class="fa-solid fa-cross"></i>
        </div>
        <h2 class="text-xl font-extrabold text-[var(--green-dark)] dark:text-[var(--green-light)]">
          3. Salvación
        </h2>
        <p class="leading-relaxed text-slate-600 dark:text-slate-300">
          La salvación es por gracia mediante la fe en Jesucristo, Señor y Salvador, quien transforma y restaura la vida humana.
        </p>
      </article>
    </div>

    @include('partials.institutional-nav')
  </div>
@endsection
