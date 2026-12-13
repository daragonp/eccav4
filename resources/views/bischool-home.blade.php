@extends('layouts.main')

@section('title', 'Estudios bíblicos · Culto dominical')

@section('page-hero')
  <div class="space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
      <i class="fa-solid fa-church text-emerald-600 dark:text-emerald-400"></i>
      <span>Escuela Bíblica &amp; Enseñanza</span>
    </div>
    <h1 class="page-title">Estudios y cultos anteriores</h1>
    <div class="hr-brand"></div>
    <p class="page-subtle text-base max-w-2xl">
      Explora las enseñanzas más recientes y el archivo histórico disponible para lectura.
    </p>
  </div>
@endsection

@section('content')
  <div class="space-y-8">
    @if(!empty($feed))
      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 shadow-md overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-5 bg-slate-950 min-h-[240px]">
          <img src="{{ asset('images/worship/' . $feed->image) }}" alt="{{ $feed->title }}" class="w-full h-full max-h-[360px] object-cover">
        </div>
        <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between gap-4">
          <div class="space-y-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 dark:bg-amber-950/70 dark:text-amber-300">
              Destacado reciente
            </span>
            <h2 class="text-2xl font-black text-slate-900 dark:text-white">{{ $feed->title }}</h2>
            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">{{ $feed->abstract }}</p>
          </div>
          <div>
            <a href="{{ url('single-feed', $feed->slug) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-[#0E6826] hover:bg-emerald-800 text-white font-bold px-5 py-2.5 text-sm shadow-xs transition">
              <span>Leer estudio</span>
              <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
          </div>
        </div>
      </article>
    @endif

    @if(!empty($list) && $list->count())
      <section class="space-y-4">
        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">Ediciones anteriores</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach ($list as $l)
            <article class="rounded-2xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 shadow-xs hover:shadow-md transition overflow-hidden flex flex-col">
              <div class="h-44 bg-slate-100 dark:bg-gray-900 overflow-hidden">
                <img src="{{ asset('images/worship/' . $l->image) }}" alt="{{ $l->title }}" class="w-full h-full object-cover">
              </div>
              <div class="p-5 flex-1 flex flex-col justify-between gap-3">
                <div class="space-y-1.5">
                  @if ($l->badge)
                    <span class="inline-block px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300">
                      {{ $l->badge }}
                    </span>
                  @endif
                  <h4 class="text-base font-extrabold text-slate-900 dark:text-white leading-snug">{{ $l->title }}</h4>
                  <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 line-clamp-3">{{ $l->abstract }}</p>
                </div>
                <a href="{{ url('single-feed', $l->slug) }}" class="text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:underline inline-flex items-center gap-1">
                  <span>Leer más</span>
                  <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
              </div>
            </article>
          @endforeach
        </div>

        <div class="pt-2">
          {{ $list->links() }}
        </div>
      </section>
    @endif
  </div>
@endsection
