@extends('layouts.main')

@section('title', 'Mis Versículos Guardados')

@section('page-hero')
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div class="space-y-2">
      <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[#0E6826]/10 text-[#0E6826] dark:bg-[#0E6826]/30 dark:text-[#FFDA65] border border-[#0E6826]/20">
        <i class="fa-solid fa-star text-[#C69214] dark:text-[#FFDA65]"></i>
        <span>Estudio Bíblico Personal</span>
      </div>
      <h1 class="page-title">Mis versículos, notas y fechas de estudio</h1>
      <div class="hr-brand"></div>
      <p class="page-subtle text-sm max-w-2xl">
        Organiza tus pasajes por filas o tarjetas, filtra combinando varias condiciones, agrega notas de hasta 500 caracteres y registra múltiples fechas de estudio congregacional.
      </p>
      <p class="text-xs text-slate-500 dark:text-slate-400">
        Sesión activa: <strong class="text-slate-800 dark:text-slate-200">{{ auth()->user()?->email }}</strong>
      </p>
    </div>

    <div class="flex flex-wrap gap-2">
      <a href="{{ url('biblia') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#0E6826] hover:bg-[#094A1B] text-white font-bold px-4 py-2.5 text-xs sm:text-sm transition">
        <i class="fa-solid fa-book-bible"></i>
        <span>Abrir /biblia</span>
      </a>
      <a href="{{ route('account.index') }}" class="chip font-semibold">
        <i class="fa-solid fa-user-shield text-[#0E6826] dark:text-[#FFDA65]"></i>
        <span>Mi cuenta</span>
      </a>
    </div>
  </div>
@endsection

@section('content')
  @php
    $colorMeta = [
        'yellow' => ['label' => $colors['yellow'] ?? 'Cuando Dios habla', 'bg' => 'bg-amber-50 text-amber-900 dark:bg-amber-950/50 dark:text-[#FFDA65] border-amber-300/80 dark:border-amber-700/70', 'dot' => 'bg-[#D4A017]'],
        'green'  => ['label' => $colors['green'] ?? 'Promesa', 'bg' => 'bg-[#EAF5EC] text-[#0E6826] dark:bg-[#094A1B]/60 dark:text-emerald-200 border-[#0E6826]/30', 'dot' => 'bg-[#0E6826]'],
        'blue'   => ['label' => $colors['blue'] ?? 'Tez brillante', 'bg' => 'bg-blue-50 text-[#0038B8] dark:bg-blue-950/60 dark:text-blue-200 border-[#0038B8]/30', 'dot' => 'bg-[#0038B8]'],
        'red'    => ['label' => $colors['red'] ?? 'Mandato', 'bg' => 'bg-rose-50 text-rose-800 dark:bg-rose-950/50 dark:text-rose-200 border-rose-300 dark:border-rose-700', 'dot' => 'bg-rose-700'],
        'orange' => ['label' => $colors['orange'] ?? 'Mesías', 'bg' => 'bg-orange-50 text-orange-800 dark:bg-orange-950/50 dark:text-orange-200 border-orange-300 dark:border-orange-700', 'dot' => 'bg-orange-600'],
    ];
    $hasActiveFilter = ($q !== '' || $colorFilter !== '' || $onlyFavorites || $onlyWithDates || $onlyWithColor || $onlyWithNote || $dateFilter !== '');
  @endphp

  <div class="space-y-5"
       x-data="{
         viewMode: localStorage.getItem('mis-versiculos-view') || 'rows',
         setView(mode) {
           this.viewMode = mode;
           try { localStorage.setItem('mis-versiculos-view', mode); } catch (_) {}
         }
       }">

    {{-- Barra superior: Pestañas rápidas + Selector Filas / Tarjetas --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
      <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('account.verses') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold border transition {{ !$hasActiveFilter ? 'bg-[#0E6826] text-white border-[#0E6826]' : 'bg-white dark:bg-gray-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-gray-700 hover:bg-slate-50' }}">
          <i class="fa-solid fa-layer-group"></i>
          <span>Todos ({{ $stats['total'] }})</span>
        </a>
        <a href="{{ route('account.verses', ['favorites' => 1]) }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold border transition {{ $onlyFavorites && !$onlyWithDates && !$onlyWithColor && !$onlyWithNote && $colorFilter === '' && $q === '' && $dateFilter === '' ? 'bg-[#C69214] text-white border-[#C69214]' : 'bg-white dark:bg-gray-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-gray-700 hover:bg-amber-50' }}">
          <i class="fa-solid fa-star {{ $onlyFavorites ? 'text-white' : 'text-[#C69214]' }}"></i>
          <span>Favoritos ({{ $stats['favorites'] }})</span>
        </a>
        <a href="{{ route('account.verses', ['has_dates' => 1]) }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold border transition {{ $onlyWithDates && !$onlyFavorites && !$onlyWithColor && !$onlyWithNote && $colorFilter === '' ? 'bg-[#0E6826] text-white border-[#0E6826]' : 'bg-white dark:bg-gray-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-gray-700 hover:bg-slate-50' }}">
          <i class="fa-regular fa-calendar-check"></i>
          <span>Con fechas ({{ $stats['withDates'] }})</span>
        </a>
        <a href="{{ route('account.verses', ['has_note' => 1]) }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold border transition {{ $onlyWithNote && !$onlyFavorites && !$onlyWithDates && !$onlyWithColor ? 'bg-[#0E6826] text-white border-[#0E6826]' : 'bg-white dark:bg-gray-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-gray-700 hover:bg-slate-50' }}">
          <i class="fa-regular fa-note-sticky"></i>
          <span>Con nota ({{ $stats['withNotes'] }})</span>
        </a>
        <a href="{{ route('account.verses', ['has_color' => 1]) }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold border transition {{ $onlyWithColor && !$onlyFavorites && !$onlyWithDates && !$onlyWithNote ? 'bg-[#0E6826] text-white border-[#0E6826]' : 'bg-white dark:bg-gray-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-gray-700 hover:bg-slate-50' }}">
          <i class="fa-solid fa-highlighter"></i>
          <span>Subrayados ({{ $stats['withColor'] }})</span>
        </a>
      </div>

      {{-- Organizar por Filas o Tarjetas --}}
      <div class="inline-flex items-center rounded-xl bg-slate-100 dark:bg-gray-800 p-1 border border-slate-200 dark:border-gray-700 self-start lg:self-auto shrink-0">
        <button type="button"
                @click="setView('rows')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer"
                :class="viewMode === 'rows' ? 'bg-[#0E6826] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900'">
          <i class="fa-solid fa-bars"></i>
          <span>Filas</span>
        </button>
        <button type="button"
                @click="setView('cards')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer"
                :class="viewMode === 'cards' ? 'bg-[#0E6826] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900'">
          <i class="fa-solid fa-grip"></i>
          <span>Tarjetas</span>
        </button>
      </div>
    </div>

    {{-- Panel de Filtros Multi-condición Combinables --}}
    <form method="GET" action="{{ route('account.verses') }}"
          class="rounded-3xl bg-white dark:bg-gray-800/95 border border-slate-200/80 dark:border-gray-700/80 p-4 sm:p-5 shadow-xs space-y-4">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-4">
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Buscar cita, texto o nota</label>
          <input type="text" name="q" value="{{ $q }}" placeholder="Ej. Salmos 23, promesa, fe…"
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
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Fecha exacta</label>
          <input type="date" name="date" value="{{ $dateFilter }}"
                 class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm">
        </div>

        <div class="lg:col-span-3">
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Ordenar por</label>
          <select name="sort" class="w-full rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm">
            <option value="recent" {{ $sort === 'recent' ? 'selected' : '' }}>Más recientes primero</option>
            <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Más antiguos primero</option>
            <option value="bible" {{ $sort === 'bible' ? 'selected' : '' }}>Orden alfabético / libro y capítulo</option>
            <option value="favorites_first" {{ $sort === 'favorites_first' ? 'selected' : '' }}>Favoritos primero</option>
          </select>
        </div>
      </div>

      <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100 dark:border-gray-700/70">
        <div class="flex flex-wrap items-center gap-2">
          <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mr-1">Combinar condiciones:</span>
          <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-gray-700 text-xs font-semibold cursor-pointer hover:bg-slate-50 dark:hover:bg-gray-900">
            <input type="checkbox" name="favorites" value="1" {{ $onlyFavorites ? 'checked' : '' }} class="rounded text-[#C69214] focus:ring-[#0E6826]">
            <span>Solo favoritos ⭐</span>
          </label>
          <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-gray-700 text-xs font-semibold cursor-pointer hover:bg-slate-50 dark:hover:bg-gray-900">
            <input type="checkbox" name="has_dates" value="1" {{ $onlyWithDates ? 'checked' : '' }} class="rounded text-[#0E6826] focus:ring-[#0E6826]">
            <span>Con fechas 📅</span>
          </label>
          <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-gray-700 text-xs font-semibold cursor-pointer hover:bg-slate-50 dark:hover:bg-gray-900">
            <input type="checkbox" name="has_note" value="1" {{ $onlyWithNote ? 'checked' : '' }} class="rounded text-[#0E6826] focus:ring-[#0E6826]">
            <span>Con nota 📝</span>
          </label>
          <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-gray-700 text-xs font-semibold cursor-pointer hover:bg-slate-50 dark:hover:bg-gray-900">
            <input type="checkbox" name="has_color" value="1" {{ $onlyWithColor ? 'checked' : '' }} class="rounded text-[#0E6826] focus:ring-[#0E6826]">
            <span>Con color 🎨</span>
          </label>
        </div>

        <div class="flex items-center gap-2">
          @if ($hasActiveFilter || $sort !== 'recent')
            <a href="{{ route('account.verses') }}" class="text-xs font-semibold text-slate-500 hover:underline px-2">Limpiar filtros</a>
          @endif
          <button type="submit" class="rounded-xl bg-[#0E6826] hover:bg-[#094A1B] text-white font-bold px-4 py-2 text-xs sm:text-sm cursor-pointer transition">
            Aplicar filtros ({{ $verses->count() }})
          </button>
        </div>
      </div>
    </form>

    {{-- Cabecera de columnas visible solo en modo Filas en escritorio --}}
    @if ($verses->count() > 0)
      <div x-show="viewMode === 'rows'"
           class="hidden lg:grid lg:grid-cols-12 gap-4 px-5 py-2.5 rounded-2xl bg-[#0E6826]/10 dark:bg-[#0E6826]/25 border border-[#0E6826]/20 text-[11px] font-extrabold uppercase tracking-wider text-[#0E6826] dark:text-[#FFDA65]">
        <div class="col-span-2">Cita y Favorito</div>
        <div class="col-span-5">Texto del versículo y Nota personal (500 car.)</div>
        <div class="col-span-2">Color de marcado</div>
        <div class="col-span-2">Fechas de estudio</div>
        <div class="col-span-1 text-right">Acciones</div>
      </div>
    @endif

    {{-- Listado (cambia dinámicamente entre Filas o Tarjetas) --}}
    <div :class="viewMode === 'rows' ? 'flex flex-col gap-3' : 'grid grid-cols-1 md:grid-cols-2 gap-5'">
      @forelse ($verses as $item)
        @php
          $hashTarget = $item->book . '-' . $item->chapter . ':' . $item->verse;
          $deleteUrl = route('biblia.api.user_verses.destroy', [
              'book' => $item->book,
              'chapter' => (int) $item->chapter,
              'verse' => (int) $item->verse,
          ]);
        @endphp
        <article class="rounded-2xl bg-white dark:bg-gray-800/95 border border-slate-200/80 dark:border-gray-700/80 p-4 sm:p-5 shadow-2xs transition hover:border-[#0E6826]/40"
                 :class="viewMode === 'rows' ? 'lg:grid lg:grid-cols-12 lg:gap-4 lg:items-start space-y-3 lg:space-y-0' : 'space-y-3.5 flex flex-col justify-between'"
                 x-data="{
                    deleted: false,
                    newDate: '{{ now('America/Bogota')->format('Y-m-d') }}',
                    editingDate: null,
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
                            const csrf = document.querySelector('meta[name=csrf-token]')?.content || @js(csrf_token());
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
                                    note: (this.note || '').slice(0, 500),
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
                            const csrf = document.querySelector('meta[name=csrf-token]')?.content || @js(csrf_token());
                            const url = @js($deleteUrl);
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
                    },
                    replaceDate(oldDate, nextDate) {
                        if (!nextDate || oldDate === nextDate) { this.editingDate = null; return; }
                        const list = this.dates.filter(x => x !== oldDate);
                        if (!list.includes(nextDate)) list.unshift(nextDate);
                        list.sort().reverse();
                        this.dates = list;
                        this.editingDate = null;
                        this.savePatch('Fecha actualizada');
                    }
                 }"
                 x-show="!deleted"
                 x-transition>

          {{-- Columna 1: Cita + Favorito --}}
          <div :class="viewMode === 'rows' ? 'lg:col-span-2 flex lg:flex-col items-center lg:items-start justify-between gap-2' : 'flex items-center justify-between gap-2'">
            <div>
              <a href="{{ url('biblia#' . $hashTarget) }}" class="text-base font-black text-[#0E6826] dark:text-[#FFDA65] hover:underline">
                {{ $item->pretty_ref }}
              </a>
              <div class="text-[11px] text-slate-400 mt-0.5">
                {{ optional($item->updated_at)->format('d/m/Y H:i') }}
              </div>
            </div>

            <div class="flex items-center gap-1.5">
              <button type="button" @click="isFav = !isFav; savePatch(isFav ? 'Marcado como favorito' : 'Quitado de favoritos')"
                      class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold transition cursor-pointer"
                      :class="isFav ? 'bg-amber-100 text-[#9A6E08] dark:bg-amber-950/60 dark:text-[#FFDA65]' : 'bg-slate-100 text-slate-500 dark:bg-gray-700 dark:text-slate-300'"
                      title="Alternar favorito ⭐">
                <i class="fa-star" :class="isFav ? 'fa-solid text-[#C69214]' : 'fa-regular'"></i>
                <span x-show="viewMode === 'rows'" class="lg:hidden xl:inline" x-text="isFav ? 'Favorito' : 'Marcar'"></span>
              </button>

              {{-- Botón eliminar visible en tarjetas (en filas va a columna Acciones) --}}
              <button x-show="viewMode === 'cards'" type="button" @click="deleteVerse()" :disabled="deleting"
                      class="w-8 h-8 rounded-full bg-rose-50 hover:bg-rose-100 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 flex items-center justify-center transition cursor-pointer disabled:opacity-50"
                      title="Eliminar versículo guardado">
                <i class="fa-solid fa-trash-can text-xs"></i>
              </button>
            </div>
          </div>

          {{-- Columna 2: Texto bíblico + Nota personal (máx. 500 caracteres) --}}
          <div :class="viewMode === 'rows' ? 'lg:col-span-5 space-y-2' : 'space-y-2.5'">
            @if ($item->verse_text)
              <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-200 leading-relaxed italic">
                “{{ $item->verse_text }}”
              </p>
            @endif

            <div class="space-y-1">
              <div class="flex items-center justify-between text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                <span><i class="fa-regular fa-note-sticky text-[#0E6826] dark:text-[#FFDA65] mr-1"></i>Nota de estudio</span>
                <span class="font-mono" :class="(note || '').length >= 480 ? 'text-rose-600 dark:text-rose-400 font-bold' : ''"
                      x-text="(note || '').length + ' / 500'"></span>
              </div>
              <textarea x-model="note" rows="2" maxlength="500"
                        placeholder="Escribe aquí una nota o reflexión personal (máx. 500 caracteres)…"
                        class="w-full rounded-xl border border-slate-200 dark:border-gray-700 bg-slate-50 dark:bg-gray-900/60 px-3 py-2 text-xs text-slate-800 dark:text-slate-200 focus:border-[#0E6826] focus:ring-[#0E6826]"></textarea>
            </div>
          </div>

          {{-- Columna 3: Color de marcado editable --}}
          <div :class="viewMode === 'rows' ? 'lg:col-span-2 space-y-2' : 'space-y-2'">
            <template x-if="color && colorMap[color]">
              <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold border" :class="colorMap[color].bg">
                <span class="w-2 h-2 rounded-full" :class="colorMap[color].dot"></span>
                <span x-text="colorMap[color].label"></span>
              </span>
            </template>
            <span x-show="!color" class="inline-block text-[11px] text-slate-400 italic">Sin color</span>

            <div class="flex flex-wrap items-center gap-1.5">
              <button type="button" @click="setColor('yellow')" title="Cuando Dios habla (Amarillo)"
                      class="w-4 h-4 rounded-full bg-[#D4A017] border border-black/20 transition cursor-pointer"
                      :class="color === 'yellow' ? 'ring-2 ring-offset-1 ring-[#D4A017] scale-110' : 'opacity-75 hover:opacity-100'"></button>
              <button type="button" @click="setColor('green')" title="Promesa (Verde)"
                      class="w-4 h-4 rounded-full bg-[#0E6826] border border-black/20 transition cursor-pointer"
                      :class="color === 'green' ? 'ring-2 ring-offset-1 ring-[#0E6826] scale-110' : 'opacity-75 hover:opacity-100'"></button>
              <button type="button" @click="setColor('blue')" title="Pueblo de tez brillante (Azul)"
                      class="w-4 h-4 rounded-full bg-[#0038B8] border border-black/20 transition cursor-pointer"
                      :class="color === 'blue' ? 'ring-2 ring-offset-1 ring-[#0038B8] scale-110' : 'opacity-75 hover:opacity-100'"></button>
              <button type="button" @click="setColor('red')" title="Mandato (Rojo)"
                      class="w-4 h-4 rounded-full bg-rose-700 border border-black/20 transition cursor-pointer"
                      :class="color === 'red' ? 'ring-2 ring-offset-1 ring-rose-700 scale-110' : 'opacity-75 hover:opacity-100'"></button>
              <button type="button" @click="setColor('orange')" title="Se refiere al Mesías (Naranja)"
                      class="w-4 h-4 rounded-full bg-orange-600 border border-black/20 transition cursor-pointer"
                      :class="color === 'orange' ? 'ring-2 ring-offset-1 ring-orange-600 scale-110' : 'opacity-75 hover:opacity-100'"></button>
              <button type="button" x-show="color" @click="setColor(null)" title="Quitar color"
                      class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-gray-700 text-[10px] font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-200 cursor-pointer">
                &times;
              </button>
            </div>
          </div>

          {{-- Columna 4: Fechas de estudio múltiples --}}
          <div :class="viewMode === 'rows' ? 'lg:col-span-2 space-y-2' : 'space-y-2'">
            <div class="flex flex-wrap items-center gap-1">
              <template x-for="d in dates" :key="d">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 dark:bg-gray-900 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-gray-700">
                  <template x-if="editingDate !== d">
                    <button type="button" @click="editingDate = d" class="hover:underline cursor-pointer" title="Haz clic para cambiar esta fecha" x-text="d"></button>
                  </template>
                  <template x-if="editingDate === d">
                    <input type="date" :value="d" @change="replaceDate(d, $event.target.value)" @blur="editingDate = null"
                           class="rounded border border-[#0E6826]/40 bg-white dark:bg-gray-800 px-1 py-0 text-[11px]">
                  </template>
                  <button type="button" @click="removeDate(d)" class="text-slate-400 hover:text-rose-600 cursor-pointer" title="Quitar fecha">&times;</button>
                </span>
              </template>
              <span x-show="dates.length === 0" class="text-[11px] text-slate-400 italic">Sin fechas</span>
            </div>

            <div class="flex flex-wrap items-center gap-1.5">
              <input type="date" x-model="newDate" class="rounded-lg border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-2 py-1 text-[11px] max-w-[130px]">
              <button type="button" @click="addDate()" class="rounded-lg bg-[#0E6826] hover:bg-[#094A1B] text-white px-2 py-1 text-[11px] font-bold cursor-pointer">
                + Fecha
              </button>
            </div>
          </div>

          {{-- Columna 5: Acciones --}}
          <div :class="viewMode === 'rows' ? 'lg:col-span-1 flex lg:flex-col items-center lg:items-end justify-between gap-2 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100 dark:border-gray-700' : 'pt-2.5 border-t border-slate-100 dark:border-gray-700/70 flex flex-wrap items-center justify-between gap-2'">
            <button type="button" @click="savePatch('Nota y cambios guardados')" :disabled="saving"
                    class="rounded-xl bg-[#0E6826] hover:bg-[#094A1B] text-white px-3 py-1.5 text-xs font-bold cursor-pointer disabled:opacity-50 whitespace-nowrap">
              <span x-text="saving ? 'Guardando…' : 'Guardar'"></span>
            </button>

            <div class="flex items-center gap-2">
              <a href="{{ url('biblia#' . $hashTarget) }}" class="text-[11px] font-bold text-[#0E6826] dark:text-[#FFDA65] hover:underline whitespace-nowrap">
                Ir a /biblia
              </a>
              <button x-show="viewMode === 'rows'" type="button" @click="deleteVerse()" :disabled="deleting"
                      class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 flex items-center justify-center transition cursor-pointer disabled:opacity-50"
                      title="Eliminar versículo guardado">
                <i class="fa-solid fa-trash-can text-[11px]"></i>
              </button>
            </div>

            <span x-show="statusMsg" x-text="statusMsg" class="text-[11px] font-bold text-[#0E6826] dark:text-[#FFDA65]"></span>
          </div>
        </article>
      @empty
        <div class="md:col-span-2 rounded-3xl bg-white dark:bg-gray-800/95 border border-slate-200 dark:border-gray-700 p-10 text-center space-y-3">
          <i class="fa-solid fa-book-bible text-4xl text-slate-400"></i>
          @if ($hasActiveFilter && $stats['total'] > 0)
            <h2 class="text-base font-bold text-slate-900 dark:text-white">
              Ninguno de tus {{ $stats['total'] }} versículos guardados coincide con los filtros seleccionados
            </h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">
              Prueba limpiando alguna condición para ver todos tus versículos guardados.
            </p>
            <a href="{{ route('account.verses') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#0E6826] text-white font-bold px-4 py-2 text-sm">
              Ver todos mis guardados ({{ $stats['total'] }})
            </a>
          @else
            <h2 class="text-base font-bold text-slate-900 dark:text-white">Aún no hay versículos guardados en esta cuenta</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">
              Abre la Biblia en línea con esta misma sesión (<strong>{{ auth()->user()?->email }}</strong>) y marca tus versículos con Guardar ⭐, nota, color o fecha de estudio.
            </p>
            <a href="{{ url('biblia') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#0E6826] text-white font-bold px-4 py-2 text-sm">
              Ir a /biblia
            </a>
          @endif
        </div>
      @endforelse
    </div>
  </div>
@endsection
