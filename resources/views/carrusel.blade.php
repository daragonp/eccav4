@php
// Normaliza los slides del carrusel: soporta slides modernos de un solo medio
// (imagen, texto, video, YouTube) y slides duales heredados.
$slides = collect($slider ?? [])->map(function ($b) {
    if ($b->is_single) {
        $type = $b->single_media_type;
        $src  = $b->single_media_src;

        if ($type !== 'text' && empty($src)) {
            return null;
        }

        return [
            'id'        => $b->id,
            'layout'    => 'single',
            'type'      => $type,
            'src'       => $src,
            'mime'      => $b->single_media_mime,
            'embed_url' => $b->single_media_embed_url,
            'title'     => $b->title,
            'subtitle'  => $b->subtitle,
            'badge'     => $b->badge,
            'cta_text'  => $b->cta_text,
            'cta_url'   => $b->cta_url,
            'theme'     => $b->theme ?: 'emerald',
        ];
    }

    if (! $b->image_left || ! $b->image_right) {
        return null;
    }

    return [
        'id'     => $b->id,
        'layout' => 'dual',
        'left'   => [
            'type'      => $b->left_media_type,
            'src'       => $b->left_media_src,
            'mime'      => $b->left_media_mime,
            'embed_url' => $b->left_media_embed_url,
        ],
        'right'  => [
            'type'      => $b->right_media_type,
            'src'       => $b->right_media_src,
            'mime'      => $b->right_media_mime,
            'embed_url' => $b->right_media_embed_url,
        ],
    ];
})->filter()->values();

// Fallback elegante si no hay slides activos en BD
if ($slides->isEmpty()) {
    $slides = collect([
        [
            'id'        => 0,
            'layout'    => 'single',
            'type'      => 'image',
            'src'       => asset('images/donate/bre-b-emancipacion.jpg'),
            'mime'      => null,
            'embed_url' => null,
            'badge'     => 'Generosidad • Llave Bre-B',
            'title'     => 'Intercede, comparte y dona por el Ministerio Emancipación',
            'subtitle'  => 'Apoya nuestra emisora, el culto dominical y las obras del ministerio donando a la llave Bre-B @EMANCIPACION.',
            'cta_text'  => 'Ir a Donaciones',
            'cta_url'   => route('donate'),
            'theme'     => 'gold',
        ],
    ]);
}

$inner = ! empty($narrow)
    ? 'mx-auto w-[95dvw] max-w-7xl px-4 sm:px-6 lg:px-8'
    : 'mx-auto max-w-7xl px-4 sm:px-6 lg:px-8';
@endphp

<section
    x-data='{
        index: 0,
        slides: @json($slides),
        timer: null,
        paused: false,
        mediaPaused: false,
        interval: 8000,
        touchStartX: 0,
        init() {
            if (this.slides.length > 1) {
                this.start();
            }
        },
        start() {
            this.stop();
            if (this.slides.length <= 1 || this.paused || this.mediaPaused) return;
            this.timer = setInterval(() => this.next(), this.interval);
        },
        stop() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },
        togglePause() {
            this.paused = !this.paused;
            if (this.paused) {
                this.stop();
            } else {
                this.mediaPaused = false;
                this.start();
            }
        },
        pauseByMedia() {
            this.mediaPaused = true;
            this.stop();
        },
        resumeByMedia() {
            this.mediaPaused = false;
            this.start();
        },
        next() {
            this.mediaPaused = false;
            this.index = (this.index + 1) % this.slides.length;
            this.start();
        },
        prev() {
            this.mediaPaused = false;
            this.index = (this.index - 1 + this.slides.length) % this.slides.length;
            this.start();
        },
        go(i) {
            this.mediaPaused = false;
            this.index = i % this.slides.length;
            this.start();
        },
        onTouchStart(e) {
            this.touchStartX = e.changedTouches[0].screenX;
        },
        onTouchEnd(e) {
            const diff = e.changedTouches[0].screenX - this.touchStartX;
            if (Math.abs(diff) > 45 && this.slides.length > 1) {
                diff < 0 ? this.next() : this.prev();
            }
        },
        youtubeEmbed(url) {
            if (!url) return "";
            const match = url.match(/(?:youtube(?:-nocookie)?\.com\/(?:.*[?&]v=|embed\/|shorts\/|v\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/);
            return match ? `https://www.youtube.com/embed/${match[1]}?rel=0` : url;
        },
        themeGradient(theme) {
            switch (theme) {
                case "gold":
                    return "bg-linear-to-br from-amber-950 via-[#4a3208] to-slate-950";
                case "slate":
                    return "bg-linear-to-br from-slate-900 via-slate-800 to-zinc-950";
                case "sky":
                    return "bg-linear-to-br from-sky-950 via-teal-900 to-emerald-950";
                default:
                    return "bg-linear-to-br from-[#182811] via-[#2a3d1f] to-emerald-950";
            }
        },
        ctaClasses(theme) {
            if (theme === "gold") {
                return "bg-linear-to-r from-amber-400 via-yellow-400 to-amber-500 text-slate-950 hover:brightness-105 shadow-amber-500/25";
            }
            return "bg-linear-to-r from-emerald-600 to-emerald-700 text-white hover:from-emerald-500 hover:to-emerald-600 shadow-emerald-600/25";
        },
        hasCaption(slide) {
            return Boolean(slide.badge || slide.title || slide.subtitle || (slide.cta_text && slide.cta_url));
        }
    }'
    x-init="init()"
    x-cloak
    class="relative full-bleed px-none py-2 select-none"
    @mouseenter="stop()"
    @mouseleave="start()"
    @keydown.arrow-right.prevent="next()"
    @keydown.arrow-left.prevent="prev()"
    @touchstart.passive="onTouchStart($event)"
    @touchend.passive="onTouchEnd($event)"
    tabindex="0"
    role="region"
    aria-roledescription="carrusel"
    aria-label="Destacados y anuncios"
    aria-live="polite">

    <div class="{{ $inner }}">
        <div class="relative rounded-3xl overflow-hidden bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700/70 shadow-2xl">

            {{-- Barra superior decorativa de acento --}}
            <div class="h-1 w-full bg-linear-to-r from-[#2a3d1f] via-amber-400 to-[#8aa446]"></div>

            {{-- Contenedor de Slides --}}
            <div class="relative">
                <template x-for="(slide, i) in slides" :key="slide.id ?? i">
                    <div x-show="index === i"
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0 scale-[0.99]"
                         x-transition:enter-end="opacity-100 scale-100">

                        {{-- ========================================================= --}}
                        {{-- MODO 1: SLIDE DE UN SOLO MEDIO (DISEÑO HERO PRINCIPAL)    --}}
                        {{-- ========================================================= --}}
                        <template x-if="slide.layout === 'single'">
                            <div>
                                {{-- 1A. IMAGEN ÚNICA --}}
                                <template x-if="slide.type === 'image'">
                                    <div class="relative w-full h-[230px] sm:h-[380px] md:h-[460px] lg:h-[520px] bg-slate-950 overflow-hidden flex items-center justify-center">
                                        {{-- Fondo ambiental difuminado para encuadre elegante sin recortar --}}
                                        <img :src="slide.src"
                                             aria-hidden="true"
                                             class="absolute inset-0 w-full h-full object-cover blur-2xl scale-110 opacity-45 pointer-events-none">
                                        <div class="absolute inset-0 bg-radial from-transparent via-black/20 to-black/60 pointer-events-none"></div>

                                        <template x-if="slide.cta_url">
                                            <a :href="slide.cta_url" class="relative z-10 flex items-center justify-center w-full h-full p-2 sm:p-4 group">
                                                <img :src="slide.src"
                                                     :alt="slide.title || ('Slide ' + (i + 1))"
                                                     class="max-w-full max-h-full object-contain rounded-xl shadow-2xl transition-transform duration-500 group-hover:scale-[1.01]"
                                                     loading="lazy"
                                                     decoding="async"
                                                     draggable="false">
                                            </a>
                                        </template>
                                        <template x-if="!slide.cta_url">
                                            <div class="relative z-10 flex items-center justify-center w-full h-full p-2 sm:p-4">
                                                <img :src="slide.src"
                                                     :alt="slide.title || ('Slide ' + (i + 1))"
                                                     class="max-w-full max-h-full object-contain rounded-xl shadow-2xl"
                                                     loading="lazy"
                                                     decoding="async"
                                                     draggable="false">
                                            </div>
                                        </template>
                                    </div>
                                </template>

                                {{-- 1B. TEXTO / ANUNCIO EDITORIAL --}}
                                <template x-if="slide.type === 'text'">
                                    <div :class="themeGradient(slide.theme)"
                                         class="relative min-h-[280px] sm:min-h-[380px] md:min-h-[450px] flex items-center justify-center px-8 sm:px-16 py-12 sm:py-16 text-center text-white overflow-hidden">
                                        {{-- Orbes decorativos --}}
                                        <div class="absolute -right-24 -top-24 w-72 h-72 rounded-full bg-amber-400/15 blur-3xl pointer-events-none"></div>
                                        <div class="absolute -left-24 -bottom-24 w-72 h-72 rounded-full bg-emerald-400/15 blur-3xl pointer-events-none"></div>

                                        <div class="relative z-10 max-w-3xl mx-auto space-y-5">
                                            <template x-if="slide.badge">
                                                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-amber-300 text-xs font-bold uppercase tracking-wider"
                                                      x-text="slide.badge"></span>
                                            </template>

                                            <template x-if="slide.title">
                                                <h3 class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight text-white drop-shadow-sm"
                                                    x-text="slide.title"></h3>
                                            </template>

                                            <template x-if="slide.subtitle">
                                                <p class="text-sm sm:text-lg text-white/90 leading-relaxed max-w-2xl mx-auto whitespace-pre-line"
                                                   x-text="slide.subtitle"></p>
                                            </template>

                                            <template x-if="slide.cta_text && slide.cta_url">
                                                <div class="pt-2">
                                                    <a :href="slide.cta_url"
                                                       :class="ctaClasses(slide.theme)"
                                                       class="inline-flex items-center gap-2 rounded-full px-6 py-3 text-sm font-bold shadow-lg transition-all duration-200 active:scale-95">
                                                        <span x-text="slide.cta_text"></span>
                                                        <i class="fa-solid fa-arrow-right text-xs"></i>
                                                    </a>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                {{-- 1C. VIDEO LOCAL --}}
                                <template x-if="slide.type === 'video'">
                                    <div class="relative w-full h-[240px] sm:h-[380px] md:h-[460px] lg:h-[520px] bg-black flex items-center justify-center overflow-hidden">
                                        <video controls
                                               playsinline
                                               preload="metadata"
                                               :src="slide.src"
                                               @play="pauseByMedia()"
                                               @ended="resumeByMedia()"
                                               class="w-full h-full object-contain">
                                            Tu navegador no soporta el elemento de video.
                                        </video>
                                    </div>
                                </template>

                                {{-- 1D. YOUTUBE --}}
                                <template x-if="slide.type === 'youtube'">
                                    <div class="relative w-full h-[240px] sm:h-[380px] md:h-[460px] lg:h-[520px] bg-black flex items-center justify-center overflow-hidden"
                                         @mouseenter="pauseByMedia()"
                                         @focusin="pauseByMedia()">
                                        <iframe :src="slide.embed_url || youtubeEmbed(slide.src)"
                                                class="w-full h-full max-w-5xl mx-auto aspect-video"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen></iframe>
                                    </div>
                                </template>

                                {{-- Franja editorial inferior (para imagen/video/YouTube cuando tienen texto o CTA) --}}
                                <template x-if="slide.type !== 'text' && hasCaption(slide)">
                                    <div class="px-5 sm:px-8 py-4 sm:py-5 bg-linear-to-r from-slate-50 via-white to-slate-50 dark:from-slate-900 dark:via-slate-800/95 dark:to-slate-900 border-t border-slate-200/80 dark:border-slate-700/70 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div class="min-w-0 space-y-1">
                                            <template x-if="slide.badge">
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-amber-100 text-amber-900 dark:bg-amber-500/20 dark:text-amber-300"
                                                      x-text="slide.badge"></span>
                                            </template>
                                            <template x-if="slide.title">
                                                <h3 class="text-base sm:text-xl font-extrabold text-slate-900 dark:text-white tracking-tight"
                                                    x-text="slide.title"></h3>
                                            </template>
                                            <template x-if="slide.subtitle">
                                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 line-clamp-2"
                                                   x-text="slide.subtitle"></p>
                                            </template>
                                        </div>
                                        <template x-if="slide.cta_text && slide.cta_url">
                                            <a :href="slide.cta_url"
                                               :class="ctaClasses(slide.theme)"
                                               class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-bold shadow-md transition-all duration-200 shrink-0 active:scale-95">
                                                <span x-text="slide.cta_text"></span>
                                                <i class="fa-solid fa-arrow-right text-xs"></i>
                                            </a>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>

                        {{-- ========================================================= --}}
                        {{-- MODO 2: RETROCOMPATIBILIDAD CON SLIDES DUALES HEREDADOS   --}}
                        {{-- ========================================================= --}}
                        <template x-if="slide.layout === 'dual'">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4 p-3 sm:p-5 bg-slate-100/80 dark:bg-slate-950/70">
                                {{-- Lado izquierdo --}}
                                <div class="relative rounded-2xl overflow-hidden bg-slate-950 h-[240px] sm:h-[340px] md:h-[400px] shadow-md flex items-center justify-center">
                                    <template x-if="slide.left.type === 'image'">
                                        <div class="relative w-full h-full flex items-center justify-center">
                                            <img :src="slide.left.src" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover blur-xl scale-110 opacity-40 pointer-events-none">
                                            <img :src="slide.left.src" :alt="`Banner izquierdo ${i+1}`" class="relative z-10 max-w-full max-h-full object-contain" loading="lazy" decoding="async" draggable="false">
                                        </div>
                                    </template>
                                    <template x-if="slide.left.type === 'video'">
                                        <video controls playsinline preload="metadata" :src="slide.left.src" @play="pauseByMedia()" @ended="resumeByMedia()" class="w-full h-full object-contain"></video>
                                    </template>
                                    <template x-if="slide.left.type === 'youtube'">
                                        <iframe :src="slide.left.embed_url || youtubeEmbed(slide.left.src)" @mouseenter="pauseByMedia()" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                    </template>
                                </div>

                                {{-- Lado derecho --}}
                                <div class="relative rounded-2xl overflow-hidden bg-slate-950 h-[240px] sm:h-[340px] md:h-[400px] shadow-md flex items-center justify-center">
                                    <template x-if="slide.right.type === 'image'">
                                        <div class="relative w-full h-full flex items-center justify-center">
                                            <img :src="slide.right.src" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover blur-xl scale-110 opacity-40 pointer-events-none">
                                            <img :src="slide.right.src" :alt="`Banner derecho ${i+1}`" class="relative z-10 max-w-full max-h-full object-contain" loading="lazy" decoding="async" draggable="false">
                                        </div>
                                    </template>
                                    <template x-if="slide.right.type === 'video'">
                                        <video controls playsinline preload="metadata" :src="slide.right.src" @play="pauseByMedia()" @ended="resumeByMedia()" class="w-full h-full object-contain"></video>
                                    </template>
                                    <template x-if="slide.right.type === 'youtube'">
                                        <iframe :src="slide.right.embed_url || youtubeEmbed(slide.right.src)" @mouseenter="pauseByMedia()" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                {{-- Botones flotantes Anterior / Siguiente --}}
                <template x-if="slides.length > 1">
                    <div>
                        <button type="button"
                                @click="prev()"
                                class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/85 dark:bg-slate-900/80 backdrop-blur-md text-slate-900 dark:text-white border border-black/10 dark:border-white/20 shadow-lg hover:scale-105 hover:bg-white dark:hover:bg-slate-800 transition flex items-center justify-center cursor-pointer"
                                aria-label="Slide anterior">
                            <i class="fa-solid fa-chevron-left text-sm"></i>
                        </button>
                        <button type="button"
                                @click="next()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/85 dark:bg-slate-900/80 backdrop-blur-md text-slate-900 dark:text-white border border-black/10 dark:border-white/20 shadow-lg hover:scale-105 hover:bg-white dark:hover:bg-slate-800 transition flex items-center justify-center cursor-pointer"
                                aria-label="Slide siguiente">
                            <i class="fa-solid fa-chevron-right text-sm"></i>
                        </button>
                    </div>
                </template>
            </div>

            {{-- Barra inferior de controles e indicadores --}}
            <template x-if="slides.length > 1">
                <div class="px-5 py-3 bg-slate-100/80 dark:bg-slate-950/75 border-t border-slate-200/80 dark:border-white/10 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2.5 text-xs font-semibold text-slate-600 dark:text-slate-300">
                        <button type="button"
                                @click="togglePause()"
                                class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition cursor-pointer"
                                :title="paused ? 'Reanudar carrusel' : 'Pausar carrusel'"
                                :aria-label="paused ? 'Reanudar carrusel' : 'Pausar carrusel'">
                            <i class="fa-solid text-[10px]" :class="paused ? 'fa-play ml-0.5' : 'fa-pause'"></i>
                        </button>
                        <span class="font-mono" x-text="(index + 1) + ' / ' + slides.length"></span>
                    </div>

                    <div class="flex items-center gap-2">
                        <template x-for="(s, i) in slides" :key="'dot-' + (s.id ?? i)">
                            <button type="button"
                                    @click="go(i)"
                                    :aria-label="'Ir al slide ' + (i + 1)"
                                    class="h-2.5 rounded-full transition-all duration-300 cursor-pointer"
                                    :class="i === index
                                        ? 'w-8 bg-[#2a3d1f] dark:bg-amber-400 shadow-xs'
                                        : 'w-2.5 bg-slate-300 dark:bg-slate-700 hover:bg-slate-400 dark:hover:bg-slate-500'">
                            </button>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>
