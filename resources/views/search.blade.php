@extends('layouts.main')

@section('title', 'Resultados de búsqueda')

@section('page-hero')
  <div class="space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
      <i class="fa-solid fa-magnifying-glass text-emerald-600 dark:text-emerald-400"></i>
      <span>Buscador de Contenidos</span>
    </div>
    <h1 class="page-title">Resultados de la búsqueda</h1>
    <div class="hr-brand"></div>
    <p class="page-subtle text-base max-w-2xl">
      Publicaciones y boletines que coinciden con tu consulta.
    </p>
  </div>
@endsection

@section('content')
  <div class="space-y-6">
    <form action="{{ url('search') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por título o contenido…"
             class="flex-1 rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-4 py-2.5 text-sm text-slate-900 dark:text-white">
      <button type="submit"
              class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#2a3d1f] hover:bg-emerald-800 text-white font-bold px-5 py-2.5 text-sm transition cursor-pointer">
        <i class="fa-solid fa-magnifying-glass"></i>
        <span>Buscar</span>
      </button>
    </form>

    <section class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 p-6 shadow-sm">
      @if($buscar->isNotEmpty())
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          @foreach ($buscar as $post)
            <article class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 dark:border-gray-700 bg-slate-50/50 dark:bg-gray-900/60 shadow-2xs hover:shadow-md transition">
              @if ($post->image_url)
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="h-48 w-full object-cover">
              @endif
              <div class="flex flex-col justify-between gap-3 p-5 flex-1">
                <div class="space-y-2">
                  <h2 class="text-lg font-extrabold text-[var(--green-dark)] dark:text-[var(--green-light)] leading-snug">
                    {{ $post->title }}
                  </h2>
                  <div class="text-sm text-slate-600 dark:text-slate-300 line-clamp-3">
                    {{ Str::limit(strip_tags((string) $post->abstract), 150) }}
                  </div>
                </div>
                @if ($post->slug)
                  <a href="{{ url('showpost/' . $post->slug) }}" class="text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:underline inline-flex items-center gap-1">
                    <span>Leer publicación</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                  </a>
                @endif
              </div>
            </article>
          @endforeach
        </div>
      @else
        <div class="py-10 text-center space-y-2">
          <i class="fa-solid fa-folder-open text-3xl text-slate-400"></i>
          <p class="text-sm text-slate-500 dark:text-slate-400">No se encontraron publicaciones para "{{ request('search') }}".</p>
        </div>
      @endif
    </section>
  </div>
@endsection
