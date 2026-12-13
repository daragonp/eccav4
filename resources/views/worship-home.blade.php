@extends('layouts.main')

@section('title', 'Palabra de vida · Historial')
@section('meta_description', 'Archivo histórico de Palabras de Vida diarias de E.C.C.A: imágenes, textos bíblicos, audios y descargas en PDF organizadas por fecha.')

@push('head')
  <style>[x-cloak]{display:none!important}</style>
@endpush

@section('page-hero')
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div class="space-y-3">
      <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
        <i class="fa-solid fa-book-bible text-emerald-600 dark:text-emerald-400"></i>
        <span>Devocional Diario • Archivo</span>
      </div>
      <h1 class="page-title">Palabras de vida</h1>
      <div class="hr-brand"></div>
      <p class="page-subtle text-base max-w-2xl">
        Explora reflexiones anteriores por mes o salta directamente a una fecha específica.
      </p>
    </div>

    <div class="rounded-2xl bg-slate-50 dark:bg-gray-800/90 border border-slate-200 dark:border-gray-700 p-3 sm:p-4 flex items-center gap-3 shrink-0 shadow-2xs">
      <div class="w-9 h-9 rounded-xl bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300 flex items-center justify-center shrink-0">
        <i class="fa-regular fa-calendar-days"></i>
      </div>
      <div>
        <label for="datePicker" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
          Ir a una fecha
        </label>
        <input
          type="date"
          id="datePicker"
          max="{{ date('Y-m-d') }}"
          class="mt-0.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-900 px-2.5 py-1
                 focus:ring-[var(--green-light)] focus:border-[var(--green-light)]
                 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100"
        />
      </div>
    </div>
  </div>
@endsection

@section('content')
  <div class="space-y-8">
    @forelse ($verses as $month => $group)
      <section class="space-y-4">
        <div class="flex items-center justify-between border-b border-slate-200/80 dark:border-gray-700/80 pb-2.5">
          <span class="inline-flex items-center gap-2 bg-[#0E6826] dark:bg-emerald-900 text-white px-4 py-1.5 rounded-full text-sm font-extrabold border border-[#0E6826]/40 shadow-xs">
            <i class="fa-regular fa-calendar text-amber-300"></i>
            <span>{{ $month }}</span>
          </span>
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">
            {{ $group->count() }} {{ $group->count() === 1 ? 'publicación' : 'publicaciones' }}
          </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
          @foreach ($group as $verse)
            @php
              $vDate = \Carbon\Carbon::parse($verse->date);
              $vIso = $vDate->format('Y-m-d');
              $vText = trim(preg_replace('/\s+/', ' ', strip_tags((string) ($verse->text ?? ''))));
            @endphp
            <article class="rounded-2xl bg-white dark:bg-gray-800/90 border border-slate-200/85 dark:border-gray-700/80 shadow-xs hover:shadow-md transition overflow-hidden flex flex-col">
              <div class="flex gap-4 p-4 items-start flex-1">
                <a href="{{ asset('images/bible/' . $verse->image) }}"
                   data-turbo="false"
                   data-lightbox="verses"
                   data-title="Derechos Reservados E.C.C.A. — {{ $vDate->format('d/m/Y') }}"
                   class="w-24 h-24 rounded-xl overflow-hidden bg-slate-100 dark:bg-gray-900 border border-slate-200 dark:border-gray-700 shrink-0 group">
                  <img src="{{ asset('images/bible/' . $verse->image) }}"
                       alt="Palabra de Vida {{ $vDate->format('d/m/Y') }}"
                       class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                       loading="lazy" decoding="async">
                </a>

                <div class="min-w-0 flex-1 space-y-1.5">
                  <div class="flex flex-wrap items-center gap-1.5">
                    <span class="text-xs font-bold text-emerald-700 dark:text-emerald-400">
                      {{ $vDate->format('d/m/Y') }}
                    </span>
                    @if ($verse->audio)
                      <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-indigo-100 text-indigo-800 dark:bg-indigo-950/60 dark:text-indigo-300">
                        <i class="fa-solid fa-headphones"></i> Audio
                      </span>
                    @endif
                  </div>

                  @if ($verse->reference)
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white truncate">
                      {{ $verse->reference }}
                    </h3>
                  @endif

                  @if ($vText !== '')
                    <p class="text-xs text-slate-600 dark:text-slate-300 line-clamp-3 leading-relaxed">
                      {{ $vText }}
                    </p>
                  @else
                    <p class="text-xs text-slate-400 italic">Imagen y documento del día disponibles.</p>
                  @endif
                </div>
              </div>

              <div class="px-4 py-3 bg-slate-50/90 dark:bg-gray-900/60 border-t border-slate-100 dark:border-gray-700/70 flex flex-wrap items-center justify-between gap-2">
                <a href="{{ url('/single-feed/' . $vIso) }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0E6826] dark:text-[#FFDA65] hover:underline">
                  <span>Ver reflexión</span>
                  <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>

                <div class="flex items-center gap-2">
                  @if ($verse->video)
                    <button type="button"
                      class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-slate-100 dark:hover:bg-gray-700 px-2.5 py-1 text-xs font-semibold text-slate-700 dark:text-slate-200 transition cursor-pointer"
                      title="Vista previa del PDF"
                      onclick="window.dispatchEvent(new CustomEvent('open-pdf', { detail: '{{ asset('documents/quote/' . $verse->video) }}' }))">
                      <i class="fa-solid fa-file-pdf text-rose-600 dark:text-rose-400"></i>
                      <span>PDF</span>
                    </button>
                  @else
                    <span class="text-[11px] text-slate-400">Sin PDF</span>
                  @endif
                </div>
              </div>
            </article>
          @endforeach
        </div>
      </section>
    @empty
      <div class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200 dark:border-gray-700 p-10 text-center space-y-2">
        <i class="fa-solid fa-book-bible text-3xl text-slate-400"></i>
        <p class="text-sm text-slate-500 dark:text-slate-400">Aún no hay publicaciones registradas en el historial.</p>
      </div>
    @endforelse
  </div>
@endsection

@push('modals')
  {{-- Modal PDF fuera del <main> para evitar stacking/transform issues --}}
  <div x-data="{ show:false, pdfSrc:'' }"
       x-init="
         window.addEventListener('open-pdf', e => {
           pdfSrc = e.detail;
           show = true;
           document.body.classList.add('overflow-hidden');
         });
       "
       x-on:keydown.escape.window="show=false; pdfSrc=''; document.body.classList.remove('overflow-hidden')"
       x-cloak>
    <div x-show="show"
         x-transition.opacity
         x-on:click.self="show=false; pdfSrc=''; document.body.classList.remove('overflow-hidden')"
         class="fixed inset-0 z-[2147483647] grid place-items-center p-4 bg-black/60"
         role="dialog" aria-modal="true" aria-labelledby="pdfModalTitle">
      <div class="w-full max-w-6xl bg-white dark:bg-gray-900 rounded-xl shadow-xl ring-1 ring-gray-200 dark:ring-gray-800 overflow-hidden"
           x-on:click.stop>
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 dark:border-gray-800">
          <h3 id="pdfModalTitle" class="text-base font-semibold">Vista previa del PDF</h3>
          <button type="button"
                  class="inline-flex items-center justify-center rounded-md px-2 py-1
                         hover:bg-black/5 dark:hover:bg-white/10 focus:outline-none
                         focus-visible:ring-2 focus-visible:ring-[var(--green-light)]"
                  aria-label="Cerrar"
                  x-on:click="show=false; pdfSrc=''; document.body.classList.remove('overflow-hidden')">
            <i class="fa-solid fa-xmark text-lg"></i>
          </button>
        </div>
        <iframe :src="pdfSrc"
                class="w-full h-[90svh] min-h-[720px]"
                style="border:none"
                loading="lazy"
                allowfullscreen>
        </iframe>
      </div>
    </div>
  </div>
@endpush

@push('scripts')
<script data-turbo-eval="true">
(function(){
  const AVAILABLE = new Set(@json($availableDates ?? []));

  function bindDatepicker() {
    const datePicker = document.getElementById('datePicker');
    if (!datePicker || datePicker.dataset.bound === '1') return;
    datePicker.dataset.bound = '1';

    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');
    const todayStr = `${yyyy}-${mm}-${dd}`;
    datePicker.setAttribute('max', todayStr);

    datePicker.addEventListener('change', function () {
      const selectedDate = this.value;
      if (!selectedDate) return;

      if (selectedDate > todayStr) {
        if (window.Swal && typeof Swal.fire === 'function') {
          Swal.fire({
            icon: 'error',
            title: 'Fecha inválida',
            text: 'No puedes seleccionar una fecha futura.',
            confirmButtonColor: '#0E6826',
            confirmButtonText: 'Entendido'
          });
        }
        this.value = '';
        return;
      }

      if (AVAILABLE.has(selectedDate)) {
        const url = '/single-feed/' + selectedDate;
        if (window.Turbo && typeof window.Turbo.visit === 'function') {
          window.Turbo.visit(url);
        } else {
          window.location.href = url;
        }
      } else {
        if (window.Swal && typeof Swal.fire === 'function') {
          Swal.fire({
            icon: 'warning',
            title: 'Sin contenido',
            text: 'No hay registro disponible para esa fecha.',
            confirmButtonColor: '#0E6826',
            confirmButtonText: 'Aceptar'
          });
        }
        this.value = '';
      }
    });
  }

  document.addEventListener('DOMContentLoaded', bindDatepicker);
  document.addEventListener('turbo:load', bindDatepicker);
})();
</script>
@endpush
