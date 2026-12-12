@php
    $todayIso = \Carbon\Carbon::now()->toDateString();
    $sourceQuotes = collect($quotes ?? []);
    if ($sourceQuotes->isEmpty() && !empty($quote)) {
        $sourceQuotes = collect([$quote]);
    }

    $verseSlides = $sourceQuotes->map(function ($v) use ($todayIso) {
        $carbonDate = $v->date ? \Carbon\Carbon::parse($v->date)->locale('es') : null;
        $dateIso = $carbonDate ? $carbonDate->toDateString() : '';
        $isToday = ($dateIso !== '' && $dateIso === $todayIso);

        $dateLong = $carbonDate
            ? mb_convert_case($carbonDate->isoFormat('dddd, D [de] MMMM [de] YYYY'), MB_CASE_TITLE, 'UTF-8')
            : 'Palabra de Vida';
        $dateShort = $carbonDate ? $carbonDate->isoFormat('D MMM') : '';

        $rawText = trim(preg_replace('/\s+/', ' ', strip_tags((string) ($v->text ?? ''))));
        $imgUrl = !empty($v->image)
            ? (str_starts_with($v->image, 'http://') || str_starts_with($v->image, 'https://')
                ? $v->image
                : asset('images/bible/' . $v->image))
            : asset('images/bible/placeholder.png');

        $pdfUrl = !empty($v->video)
            ? (str_starts_with($v->video, 'http://') || str_starts_with($v->video, 'https://')
                ? $v->video
                : asset('documents/quote/' . $v->video))
            : null;

        $audioUrl = !empty($v->audio)
            ? (str_starts_with($v->audio, 'http://') || str_starts_with($v->audio, 'https://')
                ? $v->audio
                : asset('audio/quote/' . $v->audio))
            : null;

        $reference = trim((string) ($v->reference ?? ''));
        if ($reference === '' && !empty($v->verses_refs) && is_array($v->verses_refs)) {
            $reference = implode(' · ', array_filter($v->verses_refs));
        }

        return [
            'id'         => $v->id,
            'date_iso'   => $dateIso,
            'date_label' => $isToday ? ('Hoy · ' . $dateLong) : $dateLong,
            'date_short' => $isToday ? 'Hoy' : $dateShort,
            'is_today'   => $isToday,
            'image_url'  => $imgUrl,
            'image_alt'  => !empty($v->image_alt) ? $v->image_alt : ('Palabra de Vida · ' . $dateLong),
            'reference'  => $reference,
            'text'       => $rawText,
            'pdf_url'    => $pdfUrl,
            'pdf_name'   => $pdfUrl ? basename($pdfUrl) : 'palabra-de-vida.pdf',
            'audio_url'  => $audioUrl,
            'detail_url' => $dateIso ? url('/single-feed/' . $dateIso) : url('/worship-home'),
        ];
    })->values();
@endphp

@if ($verseSlides->isNotEmpty())
<div
    x-data='{
        index: 0,
        slides: @json($verseSlides),
        expanded: false,
        paused: true,
        timer: null,
        touchStartX: 0,
        get current() {
            return this.slides[this.index] || this.slides[0];
        },
        init() {
            this.expanded = false;
        },
        start() {
            this.stop();
            if (this.slides.length <= 1 || this.paused) return;
            this.timer = setInterval(() => this.next(), 9000);
        },
        stop() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },
        toggleAuto() {
            this.paused = !this.paused;
            if (this.paused) {
                this.stop();
            } else {
                this.start();
            }
        },
        next() {
            this.index = (this.index + 1) % this.slides.length;
            this.expanded = false;
        },
        prev() {
            this.index = (this.index - 1 + this.slides.length) % this.slides.length;
            this.expanded = false;
        },
        go(i) {
            this.index = i;
            this.expanded = false;
        },
        onTouchStart(e) {
            this.touchStartX = e.changedTouches[0].clientX;
        },
        onTouchEnd(e) {
            const dx = e.changedTouches[0].clientX - this.touchStartX;
            if (Math.abs(dx) > 45) {
                dx < 0 ? this.next() : this.prev();
            }
        }
    }'
    x-cloak
    @keydown.arrow-right.prevent="next()"
    @keydown.arrow-left.prevent="prev()"
    @touchstart.passive="onTouchStart($event)"
    @touchend.passive="onTouchEnd($event)"
    tabindex="0"
    role="region"
    aria-roledescription="carrusel"
    aria-label="Palabra de Vida del Día y días anteriores"
    class="w-full select-none space-y-4">

    {{-- Encabezado de la sección --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div class="space-y-1">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800/70">
                <i class="fa-solid fa-book-bible text-emerald-600 dark:text-emerald-400"></i>
                <span>Devocional Diario</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-900 dark:text-white">
                PALABRA DE VIDA <span class="text-[#2a3d1f] dark:text-[#8aa446]">DEL DÍA</span>
            </h2>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <template x-if="slides.length > 1">
                <span class="inline-flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-3 py-1.5 rounded-full border border-slate-200 dark:border-slate-700">
                    <i class="fa-solid fa-clock-rotate-left text-emerald-600 dark:text-emerald-400"></i>
                    <span>Incluye últimos <strong x-text="slides.length"></strong> días</span>
                </span>
            </template>
            <a href="{{ url('worship-home') }}"
               class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#2a3d1f] dark:text-[#8aa446] hover:underline px-2 py-1">
                <span>Ver archivo completo</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>

    {{-- Tarjeta Slide elegante (mismo lenguaje visual que Donaciones / Carrusel principal) --}}
    <div class="relative rounded-3xl overflow-hidden bg-white dark:bg-slate-900 border border-slate-200/85 dark:border-slate-700/75 shadow-2xl">

        {{-- Barra superior de acento de marca --}}
        <div class="h-1 w-full bg-linear-to-r from-[#2a3d1f] via-[#8aa446] to-amber-400"></div>

        {{-- Escenario visual con fondo ambientado + imagen centrada sin recorte --}}
        <div class="relative">
            <template x-for="(slide, i) in slides" :key="slide.id ?? i">
                <div x-show="index === i"
                     x-transition:enter="transition ease-out duration-400"
                     x-transition:enter-start="opacity-0 scale-[0.99]"
                     x-transition:enter-end="opacity-100 scale-100">

                    <div class="relative w-full h-[290px] sm:h-[400px] md:h-[460px] lg:h-[520px] bg-slate-950 overflow-hidden flex items-center justify-center">
                        {{-- Fondo ambientado difuminado --}}
                        <img :src="slide.image_url"
                             alt=""
                             aria-hidden="true"
                             class="img-no-filter absolute inset-0 w-full h-full object-cover blur-2xl scale-110 opacity-40 pointer-events-none">

                        {{-- Etiqueta flotante de fecha en la esquina superior izquierda --}}
                        <div class="absolute top-3 left-3 sm:top-4 sm:left-4 z-20 inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold shadow-md backdrop-blur-md border"
                             :class="slide.is_today
                                ? 'bg-emerald-600/90 text-white border-emerald-400/50'
                                : 'bg-slate-900/80 text-amber-200 border-white/20'">
                            <span class="w-1.5 h-1.5 rounded-full" :class="slide.is_today ? 'bg-white animate-pulse' : 'bg-amber-300'"></span>
                            <span x-text="slide.is_today ? 'Palabra de Hoy' : slide.date_short"></span>
                        </div>

                        {{-- Imagen principal --}}
                        <a :href="slide.detail_url"
                           class="relative z-10 w-full h-full flex items-center justify-center p-2 sm:p-5 group"
                           :title="'Abrir Palabra de Vida · ' + slide.date_label">
                            <img :src="slide.image_url"
                                 :alt="slide.image_alt"
                                 class="img-no-filter max-w-full max-h-full object-contain rounded-xl shadow-2xl transition-transform duration-500 group-hover:scale-[1.015]"
                                 loading="lazy"
                                 decoding="async"
                                 draggable="false">
                        </a>
                    </div>

                    {{-- Franja editorial inferior (fecha + cita + texto debajo + acciones) --}}
                    <div class="px-5 sm:px-8 py-5 bg-linear-to-r from-slate-50 via-white to-slate-50 dark:from-slate-900 dark:via-slate-800/95 dark:to-slate-900 border-t border-slate-200/80 dark:border-slate-700/70 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                        <div class="min-w-0 flex-1 space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300">
                                    <i class="fa-regular fa-calendar"></i>
                                    <span x-text="slide.date_label"></span>
                                </span>

                                <template x-if="slide.reference">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900 dark:bg-amber-500/20 dark:text-amber-300">
                                        <i class="fa-solid fa-bookmark text-[10px]"></i>
                                        <span x-text="slide.reference"></span>
                                    </span>
                                </template>

                                <template x-if="slide.audio_url">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-indigo-100 text-indigo-800 dark:bg-indigo-950/60 dark:text-indigo-300">
                                        <i class="fa-solid fa-headphones text-[10px]"></i>
                                        Audio disponible
                                    </span>
                                </template>
                            </div>

                            <template x-if="slide.text">
                                <div>
                                    <p class="text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-relaxed"
                                       :class="expanded ? '' : 'line-clamp-3'"
                                       x-text="slide.text"></p>
                                    <button type="button"
                                            x-show="slide.text.length > 190"
                                            @click="expanded = !expanded"
                                            class="mt-1 text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:underline cursor-pointer">
                                        <span x-text="expanded ? 'Mostrar menos' : 'Leer texto completo'"></span>
                                    </button>
                                </div>
                            </template>

                            <template x-if="!slide.text">
                                <p class="text-sm text-slate-500 dark:text-slate-400 italic">
                                    Haz clic en la imagen o en “Ver reflexión” para consultar la lectura y recursos de este día.
                                </p>
                            </template>
                        </div>

                        {{-- Botones de acción --}}
                        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                            <template x-if="slide.pdf_url">
                                <a :href="slide.pdf_url"
                                   :download="slide.pdf_name"
                                   class="relative inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-[#2a3d1f] to-emerald-800 hover:brightness-110 text-white px-4 py-2.5 text-sm font-bold shadow-md transition active:scale-95">
                                    <i class="fa-solid fa-file-pdf text-amber-300"></i>
                                    <span>Descarga PDF</span>
                                    <template x-if="slide.is_today">
                                        <span class="ml-1 px-1.5 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[10px] font-black uppercase">Nuevo</span>
                                    </template>
                                </a>
                            </template>

                            <a :href="slide.detail_url"
                               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-100 px-4 py-2.5 text-sm font-semibold shadow-2xs transition active:scale-95">
                                <span>Ver reflexión</span>
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Botones flotantes Anterior / Siguiente sobre el escenario visual --}}
            <template x-if="slides.length > 1">
                <div>
                    <button type="button"
                            @click="prev()"
                            class="absolute left-3 top-[145px] sm:top-[200px] md:top-[230px] lg:top-[260px] -translate-y-1/2 z-20 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/85 dark:bg-slate-900/80 backdrop-blur-md text-slate-900 dark:text-white border border-black/10 dark:border-white/20 shadow-lg hover:scale-105 hover:bg-white dark:hover:bg-slate-800 transition flex items-center justify-center cursor-pointer"
                            aria-label="Palabra de Vida anterior">
                        <i class="fa-solid fa-chevron-left text-sm"></i>
                    </button>
                    <button type="button"
                            @click="next()"
                            class="absolute right-3 top-[145px] sm:top-[200px] md:top-[230px] lg:top-[260px] -translate-y-1/2 z-20 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/85 dark:bg-slate-900/80 backdrop-blur-md text-slate-900 dark:text-white border border-black/10 dark:border-white/20 shadow-lg hover:scale-105 hover:bg-white dark:hover:bg-slate-800 transition flex items-center justify-center cursor-pointer"
                            aria-label="Siguiente Palabra de Vida">
                        <i class="fa-solid fa-chevron-right text-sm"></i>
                    </button>
                </div>
            </template>
        </div>

        {{-- Barra inferior de historial rápido por fecha y controles --}}
        <template x-if="slides.length > 1">
            <div class="px-4 sm:px-6 py-3 bg-slate-100/85 dark:bg-slate-950/75 border-t border-slate-200/80 dark:border-white/10 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-600 dark:text-slate-300 shrink-0">
                    <button type="button"
                            @click="toggleAuto()"
                            class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition cursor-pointer"
                            :title="paused ? 'Reproducción automática' : 'Pausar reproducción automática'"
                            :aria-label="paused ? 'Reproducción automática' : 'Pausar reproducción automática'">
                        <i class="fa-solid text-[10px]" :class="paused ? 'fa-play ml-0.5' : 'fa-pause'"></i>
                    </button>
                    <span class="font-mono" x-text="(index + 1) + ' / ' + slides.length"></span>
                </div>

                {{-- Selector rápido por fecha --}}
                <div class="flex items-center gap-1.5 overflow-x-auto max-w-full py-0.5">
                    <template x-for="(s, i) in slides" :key="'date-pill-' + (s.id ?? i)">
                        <button type="button"
                                @click="go(i)"
                                class="px-2.5 py-1 rounded-full text-[11px] font-bold transition whitespace-nowrap cursor-pointer"
                                :class="i === index
                                    ? 'bg-[#2a3d1f] text-white dark:bg-amber-400 dark:text-slate-950 shadow-xs'
                                    : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200/80 dark:border-slate-700 hover:bg-slate-200/70 dark:hover:bg-slate-700'"
                                x-text="s.date_short || ('#' + (i + 1))">
                        </button>
                    </template>
                </div>
            </div>
        </template>
    </div>
</div>
@endif
