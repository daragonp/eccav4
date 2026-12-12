@extends('layouts.main')

@section('title', 'Mis Versículos Guardados')

@section('page-hero')
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div class="space-y-2">
      <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-100 text-amber-900 dark:bg-amber-950/70 dark:text-amber-300 border border-amber-200 dark:border-amber-800/70">
        <i class="fa-solid fa-star text-amber-500"></i>
        <span>Estudio Bíblico Personal</span>
      </div>
      <h1 class="page-title">Mis versículos y fechas de estudio</h1>
      <div class="hr-brand"></div>
      <p class="page-subtle text-sm max-w-2xl">
        Edita colores, marca favoritos, añade múltiples fechas de estudio congregacional, actualiza tus notas o elimina los versículos que ya no necesites.
      </p>
      <p class="text-xs text-slate-500 dark:text-slate-400">
        Sesión activa: <strong class="text-slate-800 dark:text-slate-200">{{ auth()->user()?->email }}</strong>
      </p>
    </div>

    <div class="flex flex-wrap gap-2">
      <a href="{{ url('biblia') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#2a3d1f] hover:bg-emerald-800 text-white font-bold px-4 py-2.5 text-xs sm:text-sm transition">
        <i class="fa-solid fa-book-bible"></i>
        <span>Abrir /biblia</span>
      </a>
      <a href="{{ route('account.index') }}" class="chip font-semibold">
        <i class="fa-solid fa-user-shield text-emerald-600 dark:text-emerald-400"></i>
        <span>Mi cuenta</span>
      </a>
    </div>
  </div>
@endsection

@section('content')
  @php
    $colorMeta = [
        'yellow' => ['label' => $colors['yellow'] ?? 'Cuando Dios habla', 'bg' => 'bg-yellow-100 text-yellow-900 dark:bg-yellow-900/40 dark:text-yellow-200 border-yellow-300 dark:border-yellow-700', 'dot' => 'bg-yellow-400'],
        'green'  => ['label' => $colors['green'] ?? 'Promesa', 'bg' => 'bg-green-100 text-green-900 dark:bg-green-900/40 dark:text-green-200 border-green-300 dark:border-green-700', 'dot' => 'bg-green-400'],
        'blue'   => ['label' => $colors['blue'] ?? 'Tez brillante', 'bg' => 'bg-blue-100 text-blue-900 dark:bg-blue-900/40 dark:text-blue-200 border-blue-300 dark:border-blue-700', 'dot' => 'bg-blue-400'],
        'red'    => ['label' => $colors['red'] ?? 'Mandato', 'bg' => 'bg-rose-100 text-rose-900 dark:bg-rose-900/40 dark:text-rose-200 border-rose-300 dark:border-rose-700', 'dot' => 'bg-red-400'],
        'orange' => ['label' => $colors['orange'] ?? 'Mesías', 'bg' => 'bg-orange-100 text-orange-900 dark:bg-orange-900/40 dark:text-orange-200 border-orange-300 dark:border-orange-700', 'dot' => 'bg-orange-400'],
    ];
    $hasActiveFilter = ($q !== '' || $colorFilter !== '' || $onlyFavorites || $onlyWithDates || $onlyWithColor || $dateFilter !== '');
  @endphp

  <div class="space-y-5">
    {{-- Pestañas rápidas de acceso directo --}}
    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('account.verses') }}"
         class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold border transition {{ !$hasActiveFilter ? 'bg-[#2a3d1f] text-white border-[#2a3d1f] dark:bg-[#8aa446] dark:text-slate-950' : 'bg-white dark:bg-gray-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-gray-700 hover:bg-slate-50' }}">
        <i class="fa-solid fa-layer-group"></i>
        <span>Todos ({{ $stats['total'] }})</span>
      </a>
      <a href="{{ route('account.verses', ['favorites' => 1]) }}"
         class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold border transition {{ $onlyFavorites ? 'bg-amber-500 text-white border-amber-500' : 'bg-white dark:bg-gray-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-gray-700 hover:bg-amber-50' }}">
        <i class="fa-solid fa-star {{ $onlyFavorites ? 'text-white' : 'text-amber-500' }}"></i>
        <span>Favoritos ({{ $stats['favorites'] }})</span>
      </a>
      <a href="{{ route('account.verses', ['has_dates' => 1]) }}"
         class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold border transition {{ $onlyWithDates ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white dark:bg-gray-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-gray-700 hover:bg-emerald-50' }}">
        <i class="fa-regular fa-calendar-check"></i>
        <span>Con fechas ({{ $stats['withDates'] }})</span>
      </a>
      <a href="{{ route('account.verses', ['has_color' => 1]) }}"
         class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold border transition {{ $onlyWithColor ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-gray-700 hover:bg-blue-50' }}">
        <i class="fa-solid fa-highlighter"></i>
        <span>Subrayados ({{ $stats['withColor'] }})</span>
      </a>
    </div>

    {{-- Barra de filtros detallados --}}
    <form method="GET" action="{{ route('account.verses') }}"
          class="rounded-3xl bg-white dark:bg-gray-800/95 border border-slate-200/80 dark:border-gray-700/80 p-4 sm:p-5 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
      <div class="lg:col-span-4">
        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Buscar cita o nota</label>
        <input type="text" name="q" value="{{ $q }}" placeholder="Ej. Isaías 18, Salmos, promesa…"
               class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm">
      </div>

      <div class="lg:col-span-3">
        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Color de marcado</label>
        <select name="color" class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm">
          <option value="">Todos los colores</option>
          @foreach ($colors as $cKey => $cLabel)
            <option value="{{ $cKey }}" {{ $colorFilter === $cKey ? 'selected' : '' }}>{{ $cLabel }}</option>
          @endforeach
        </select>
      </div>

      <div class="lg:col-span-2">
        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Fecha de estudio</label>
        <input type="date" name="date" value="{{ $dateFilter }}"
               class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm">
      </div>

      <div class="lg:col-span-3 flex flex-wrap items-center gap-2">
        <label class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 dark:border-gray-700 text-xs font-semibold cursor-pointer">
          <input type="checkbox" name="favorites" value="1" {{ $onlyFavorites ? 'checked' : '' }} class="rounded text-amber-500">
          <span>Solo ⭐ ({{ $stats['favorites'] }})</span>
        </label>
        <button type="submit" class="rounded-xl bg-[#2a3d1f] hover:bg-emerald-800 text-white font-bold px-4 py-2 text-xs sm:text-sm cursor-pointer transition">
          Filtrar
        </button>
        @if ($hasActiveFilter)
          <a href="{{ route('account.verses') }}" class="text-xs font-semibold text-slate-500 hover:underline px-1">Limpiar</a>
        @endif
      </div>
    </form>

    {{-- Lista de versículos --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
      @forelse ($verses as $item)
        @php
          $hashTarget = $item->book . '-' . $item->chapter . ':' . $item->verse;
        @endphp
        <article class="rounded-3xl bg-white dark:bg-gray-800/95 border border-slate-200/80 dark:border-gray-700/80 p-5 shadow-xs space-y-3.5 flex flex-col justify-between"
                 x-data="{
                    deleted: false,
                    newDate: '{{ date('Y-m-d') }}',
                    dates: @js($item->study_dates ?? []),
                    note: @js($item->note ?? ''),
                    color: @js($item->color),
                    isFav: {{ $item->is_favorite ? 'true' : 'false' }},
                    saving: false,
                    deleting: false,
                    statusMsg: '',
                    colorMap: @js($colorMeta),
                    async savePatch(feedback = 'Cambios guardados') {
                        this.saving = true;
                        this.statusMsg = '';
                        try {
                            const csrf = document.querySelector('meta[name=csrf-token]')?.content || @json(csrf_token());
                            const res = await fetch('{{ route('biblia.api.user_verses.upsert') }}', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                                body: JSON.stringify({
                                    book: @js($item->book),
                                    chapter: {{ (int) $item->chapter }},
                                    verse: {{ (int) $item->verse }},
                                    pretty_ref: @js($item->pretty_ref),
                                    verse_text: @js($item->verse_text),
                                    color: this.color || null,
                                    is_favorite: this.isFav,
                                    note: this.note,
                                    study_dates: this.dates
                                })
                            });
                            if (!res.ok) throw new Error('Error al guardar');
                            const data = await res.json();
                            if (data.deleted) {
                                this.deleted = true;
                            } else {
                                this.statusMsg = feedback;
                                setTimeout(() => { this.statusMsg = ''; }, 2400);
                            }
                        } catch (e) {
                            this.statusMsg = 'Error al guardar';
                        } finally {
                            this.saving = false;
                        }
                    },
                    async deleteVerse() {
                        if (!confirm('¿Eliminar {{ $item->pretty_ref }} de tus versículos guardados?')) return;
                        this.deleting = true;
                        try {
                            const csrf = document.querySelector('meta[name=csrf-token]')?.content || @json(csrf_token());
                            const url = @json(route('biblia.api.user_verses.destroy', [
                                'book' => $item->book,
                                'chapter' => (int) $item->chapter,
                                'verse' => (int) $item->verse,
                            ]));
                            const res = await fetch(url, {
                                method: 'DELETE',
                                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
                            });
                            if (res.ok) {
                                this.deleted = true;
                            }
                        } finally {
                            this.deleting = false;
                        }
                    },
                    setColor(nextColor) {
                        this.color = nextColor;
                        if (!this.color && !this.isFav && !(this.note || '').trim() && this.dates.length === 0) {
                            if (!confirm('Al quitar el último atributo el versículo se quitará de tu lista. ¿Continuar?')) {
                                return;
                            }
                        }
                        this.savePatch(nextColor ? 'Color actualizado' : 'Color quitado');
                    },
                    addDate() {
                        if (!this.newDate) return;
                        if (!this.dates.includes(this.newDate)) {
                            this.dates.unshift(this.newDate);
                            this.dates.sort().reverse();
                            this.savePatch('Fecha añadida');
                        }
                    },
                    removeDate(d) {
                        this.dates = this.dates.filter(x => x !== d);
                        this.savePatch('Fecha quitada');
                    }
                 }"
                 x-show="!deleted"
                 x-transition>
          <div class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div class="flex flex-wrap items-center gap-2">
                <a href="{{ url('biblia#' . $hashTarget) }}" class="text-base font-black text-[#2a3d1f] dark:text-[#8aa446] hover:underline">
                  {{ $item->pretty_ref }}
                </a>
                <template x-if="color && colorMap[color]">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold border" :class="colorMap[color].bg">
                    <span class="w-2 h-2 rounded-full" :class="colorMap[color].dot"></span>
                    <span x-text="colorMap[color].label"></span>
                  </span>
                </template>
              </div>

              <div class="flex items-center gap-1.5">
                <button type="button" @click="isFav = !isFav; savePatch(isFav ? 'Marcado como favorito' : 'Quitado de favoritos')"
                        class="w-8 h-8 rounded-full flex items-center justify-center transition cursor-pointer"
                        :class="isFav ? 'bg-amber-100 text-amber-500 dark:bg-amber-950/60' : 'bg-slate-100 text-slate-400 dark:bg-gray-700'"
                        title="Alternar favorito ⭐">
                  <i class="fa-star" :class="isFav ? 'fa-solid' : 'fa-regular'"></i>
                </button>
                <button type="button" @click="deleteVerse()" :disabled="deleting"
                        class="w-8 h-8 rounded-full bg-rose-50 hover:bg-rose-100 text-rose-600 dark:bg-rose-950/40 dark:hover:bg-rose-900/60 dark:text-rose-300 flex items-center justify-center transition cursor-pointer disabled:opacity-50"
                        title="Eliminar versículo guardado">
                  <i class="fa-solid fa-trash-can text-xs"></i>
                </button>
              </div>
            </div>

            @if ($item->verse_text)
              <p class="text-sm text-slate-700 dark:text-slate-200 leading-relaxed italic">
                “{{ $item->verse_text }}”
              </p>
            @endif

            {{-- Editor rápido de color de marcado --}}
            <div class="flex flex-wrap items-center gap-2 pt-0.5">
              <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Color:</span>
              <button type="button" @click="setColor('yellow')" title="Cuando Dios habla (Amarillo)"
                      class="w-5 h-5 rounded-full bg-yellow-400 border border-black/20 transition cursor-pointer"
                      :class="color === 'yellow' ? 'ring-2 ring-offset-1 ring-amber-500 scale-110' : 'opacity-75 hover:opacity-100'"></button>
              <button type="button" @click="setColor('green')" title="Promesa (Verde)"
                      class="w-5 h-5 rounded-full bg-green-400 border border-black/20 transition cursor-pointer"
                      :class="color === 'green' ? 'ring-2 ring-offset-1 ring-emerald-500 scale-110' : 'opacity-75 hover:opacity-100'"></button>
              <button type="button" @click="setColor('blue')" title="Pueblo de tez brillante (Azul)"
                      class="w-5 h-5 rounded-full bg-blue-400 border border-black/20 transition cursor-pointer"
                      :class="color === 'blue' ? 'ring-2 ring-offset-1 ring-blue-500 scale-110' : 'opacity-75 hover:opacity-100'"></button>
              <button type="button" @click="setColor('red')" title="Mandato (Rojo)"
                      class="w-5 h-5 rounded-full bg-red-400 border border-black/20 transition cursor-pointer"
                      :class="color === 'red' ? 'ring-2 ring-offset-1 ring-rose-500 scale-110' : 'opacity-75 hover:opacity-100'"></button>
              <button type="button" @click="setColor('orange')" title="Se refiere al Mesías (Naranja)"
                      class="w-5 h-5 rounded-full bg-orange-400 border border-black/20 transition cursor-pointer"
                      :class="color === 'orange' ? 'ring-2 ring-offset-1 ring-orange-500 scale-110' : 'opacity-75 hover:opacity-100'"></button>
              <button type="button" x-show="color" @click="setColor(null)" title="Quitar color"
                      class="px-2 py-0.5 rounded-full bg-slate-100 dark:bg-gray-700 text-[10px] font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-200 cursor-pointer">
                Quitar color
              </button>
            </div>

            {{-- Fechas de estudio múltiples --}}
            <div class="pt-1 space-y-2">
              <div class="flex flex-wrap items-center gap-1.5">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mr-1">
                  <i class="fa-regular fa-calendar"></i> Fechas:
                </span>
                <template x-for="d in dates" :key="d">
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 dark:bg-gray-900 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-gray-700">
                    <span x-text="d"></span>
                    <button type="button" @click="removeDate(d)" class="text-slate-400 hover:text-rose-500 cursor-pointer" title="Quitar fecha">&times;</button>
                  </span>
                </template>
                <span x-show="dates.length === 0" class="text-[11px] text-slate-400 italic">Sin fechas aún</span>
              </div>

              <div class="flex flex-wrap items-center gap-2">
                <input type="date" x-model="newDate" class="rounded-lg border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-2 py-1 text-xs">
                <button type="button" @click="addDate()" class="rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white px-2.5 py-1 text-xs font-bold cursor-pointer">
                  + Añadir fecha
                </button>
              </div>
            </div>

            {{-- Nota personal --}}
            <div class="pt-1">
              <textarea x-model="note" rows="2" placeholder="Añadir nota de estudio o predicación…"
                        class="w-full rounded-xl border border-slate-200 dark:border-gray-700 bg-slate-50 dark:bg-gray-900/60 px-3 py-2 text-xs text-slate-800 dark:text-slate-200"></textarea>
            </div>
          </div>

          <div class="pt-2.5 border-t border-slate-100 dark:border-gray-700/70 flex flex-wrap items-center justify-between gap-2">
            <a href="{{ url('biblia#' . $hashTarget) }}" class="text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
              Ir al versículo en /biblia →
            </a>
            <div class="flex items-center gap-2">
              <span x-show="statusMsg" x-text="statusMsg" class="text-[11px] font-bold text-emerald-600 dark:text-emerald-400"></span>
              <button type="button" @click="savePatch('Nota y cambios guardados')" :disabled="saving"
                      class="rounded-xl bg-[#2a3d1f] hover:bg-emerald-800 text-white px-3.5 py-1.5 text-xs font-bold cursor-pointer disabled:opacity-50">
                <span x-text="saving ? 'Guardando…' : 'Guardar cambios'"></span>
              </button>
            </div>
          </div>
        </article>
      @empty
        <div class="md:col-span-2 rounded-3xl bg-white dark:bg-gray-800/95 border border-slate-200 dark:border-gray-700 p-10 text-center space-y-3">
          <i class="fa-solid fa-book-bible text-4xl text-slate-400"></i>
          @if ($hasActiveFilter && $stats['total'] > 0)
            <h2 class="text-base font-bold text-slate-900 dark:text-white">
              Ninguno de tus {{ $stats['total'] }} versículos guardados coincide con este filtro
            </h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">
              Por ejemplo, si solo subrayaste con color o pusiste fechas sin marcar estrella ⭐, aparecerán al mostrar todos.
            </p>
            <a href="{{ route('account.verses') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#2a3d1f] text-white font-bold px-4 py-2 text-sm">
              Ver todos mis guardados ({{ $stats['total'] }})
            </a>
          @else
            <h2 class="text-base font-bold text-slate-900 dark:text-white">Aún no hay versículos guardados en esta cuenta</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">
              Abre la Biblia en línea con esta misma sesión (<strong>{{ auth()->user()?->email }}</strong>) y marca tus versículos con Guardar ⭐, color o fecha de estudio.
            </p>
            <a href="{{ url('biblia') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#2a3d1f] text-white font-bold px-4 py-2 text-sm">
              Ir a /biblia
            </a>
          @endif
        </div>
      @endforelse
    </div>
  </div>
@endsection
