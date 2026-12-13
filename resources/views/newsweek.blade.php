@extends('layouts.main')

@section('title', 'Mensaje de la semana')
@section('meta_description', 'Reflexiones, boletines y documentos semanales de Emancipación Comunidad Cristiana Afro (E.C.C.A).')

@section('page-hero')
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div class="space-y-3">
      <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
        <i class="fa-solid fa-newspaper text-emerald-600 dark:text-emerald-400"></i>
        <span>Boletín Semanal</span>
      </div>
      <h1 class="page-title">Mensaje de la semana</h1>
      <div class="hr-brand"></div>
      <p class="page-subtle text-base max-w-2xl">
        Edificaciones escritas, audios y documentos semanales para toda la comunidad.
      </p>
    </div>

    <a href="{{ url('history') }}" class="chip font-semibold shrink-0">
      <i class="fa-solid fa-clock-rotate-left text-emerald-600 dark:text-emerald-400"></i>
      <span>Ver historial completo</span>
    </a>
  </div>
@endsection

@section('content')
  <div class="space-y-8">
    @forelse ($news as $nw)
      <article class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 shadow-sm overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12">
          @if ($nw->image_url)
            <div class="lg:col-span-5 bg-slate-950 flex items-center justify-center min-h-[240px]">
              <img src="{{ $nw->image_url }}" alt="{{ $nw->title }}" class="w-full h-full max-h-[380px] object-cover">
            </div>
          @endif

          <div class="{{ $nw->image_url ? 'lg:col-span-7' : 'lg:col-span-12' }} p-6 sm:p-8 flex flex-col justify-between gap-5">
            <div class="space-y-3">
              <div class="text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">
                {{ optional($nw->created_at)->format('d/m/Y') }}
                @if ($nw->autor) &bull; {{ $nw->autor }} @endif
              </div>
              <h2 class="text-2xl font-black text-slate-900 dark:text-white leading-tight">
                {{ $nw->title }}
              </h2>
              @if ($nw->abstract)
                <div class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed prose dark:prose-invert max-w-none">
                  {!! $nw->abstract !!}
                </div>
              @endif
            </div>

            <div class="space-y-3">
              @if ($nw->audio_url)
                <div class="rounded-2xl bg-slate-50 dark:bg-gray-900/70 border border-slate-200/80 dark:border-gray-700 p-3">
                  <div class="text-xs font-bold text-slate-600 dark:text-slate-300 mb-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-headphones text-emerald-600"></i> Escuchar audio
                  </div>
                  <audio controls class="w-full">
                    <source src="{{ $nw->audio_url }}" type="audio/mpeg">
                    Tu navegador no soporta audio HTML5.
                  </audio>
                </div>
              @endif

              <div class="flex flex-wrap gap-2.5">
                @if ($nw->slug)
                  <a href="{{ url('showpost/' . $nw->slug) }}"
                     class="inline-flex items-center gap-2 rounded-xl bg-[#0E6826] hover:bg-emerald-800 text-white font-bold px-4 py-2 text-xs sm:text-sm transition">
                    <span>Abrir lectura completa</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                  </a>
                @endif
                @if ($nw->pdf_url)
                  <a href="{{ $nw->pdf_url }}" target="_blank" rel="noopener noreferrer" class="chip font-semibold">
                    <i class="fa-solid fa-file-pdf text-rose-600 dark:text-rose-400"></i>
                    <span>Abrir PDF</span>
                  </a>
                @endif
              </div>
            </div>
          </div>
        </div>

        @if ($nw->pdf_url)
          <div class="border-t border-slate-200/80 dark:border-gray-700/80 bg-slate-100 dark:bg-gray-950 p-4">
            <iframe src="{{ $nw->pdf_url }}" class="w-full h-[540px] rounded-xl bg-white" style="border:0" loading="lazy" title="{{ $nw->title }}"></iframe>
          </div>
        @endif
      </article>
    @empty
      <div class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200 dark:border-gray-700 p-10 text-center text-slate-500 dark:text-slate-400">
        No hay mensajes semanales disponibles por el momento.
      </div>
    @endforelse

    <div class="pt-2">
      {{ $news->links() }}
    </div>
  </div>
@endsection
