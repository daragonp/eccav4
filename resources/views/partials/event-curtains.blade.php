@if(!empty($activeEventAd) && !request()->is('eventos/' . $activeEventAd['event']->slug))
    @php
        /** @var \App\Models\SpecialEvent $ev */
        $ev = $activeEventAd['event'];
        $isLive = !empty($activeEventAd['is_live']);
        $isBiblePage = request()->is('biblia*');
        $layoutMode = (string) ($ev->ad_layout_mode ?: 'curtains_and_ribbon');
        $clickAction = (string) ($ev->ad_click_action ?: 'event_page');
        $directLiveUrl = $activeEventAd['direct_live_url'] ?? null;

        $useModalClick = $clickAction === 'quick_modal';
        $openExternalDirect = $clickAction === 'smart_direct' && $isLive && !empty($directLiveUrl);
        $targetHref = $openExternalDirect ? $directLiveUrl : route('events.show', $ev->slug);

        $flyerUrl = $ev->flyer_url;
        $leftImgUrl = $ev->left_curtain_url ?: $flyerUrl;
        $rightImgUrl = $ev->right_curtain_url ?: $flyerUrl;
        $badgeLabel = $isLive ? 'EN VIVO AHORA' : ($ev->ad_badge_text ?: 'EVENTO ESPECIAL');
        $ctaLabel = $isLive && $ev->meet_url ? 'Entrar ahora' : ($ev->ad_cta_text ?: 'Ver evento');
        $dismissKey = 'ecca_event_ad_dismissed_' . $ev->id . '_' . ($ev->updated_at?->timestamp ?? 1);
    @endphp

    <div id="eccaEventAdRoot"
         data-event-ad-root
         data-event-id="{{ $ev->id }}"
         data-dismiss-key="{{ $dismissKey }}"
         data-track-url="{{ route('events.ad.click', $ev) }}">

        {{-- 1. CORTINAS LATERALES EN ESCRITORIO ANCHO (>= 1560px) --}}
        @if($layoutMode !== 'ribbon_only')
            {{-- Cortina Izquierda: Flyer Principal (visible en todo el sitio, incluido /biblia) --}}
            <aside class="ecca-event-curtain ecca-event-curtain-left" aria-label="Anuncio de evento especial (izquierda)">
                <div class="ecca-curtain-card group">
                    <button type="button"
                            data-event-ad-dismiss
                            aria-label="Cerrar anuncio lateral"
                            title="Ocultar anuncio temporalmente"
                            class="ecca-curtain-close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>

                    <a href="{{ $targetHref }}"
                       @if($openExternalDirect) target="_blank" rel="noopener noreferrer" @endif
                       @if($useModalClick) data-event-ad-open-modal @endif
                       data-event-ad-click
                       class="flex flex-col h-full text-inherit no-underline">
                        <div class="px-2.5 py-2 pr-8 flex items-center gap-1.5 bg-[#094A1B] text-white shrink-0">
                            @if($isLive)
                                <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse shrink-0"></span>
                            @else
                                <i class="fa-solid fa-calendar-star text-[#FFDA65] text-[10px] shrink-0"></i>
                            @endif
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#FFDA65] truncate">{{ $badgeLabel }}</span>
                        </div>

                        @if($leftImgUrl)
                            <div class="relative overflow-hidden bg-[#094A1B] shrink-0">
                                <img src="{{ $leftImgUrl }}"
                                     alt="{{ $ev->title }}"
                                     class="w-full aspect-[3/4] max-h-[42vh] object-cover group-hover:scale-[1.03] transition duration-500">
                            </div>
                        @endif

                        <div class="p-2.5 bg-[#094A1B] text-white space-y-1.5 shrink-0 border-t border-[#FFDA65]/30">
                            <div class="text-[11px] font-extrabold leading-tight line-clamp-2 text-white">
                                {{ $ev->title }}
                            </div>
                            <div class="text-[10px] font-semibold text-[#FFDA65] leading-snug">
                                {{ $activeEventAd['schedule_summary'] }}
                            </div>
                            <div class="pt-0.5">
                                <span class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-lg text-[11px] font-black bg-[#FFDA65] group-hover:bg-[#F5C842] text-[#094A1B] transition">
                                    <span>{{ $ctaLabel }}</span>
                                    <i class="fa-solid fa-arrow-right text-[9px]"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            </aside>

            {{-- Cortina Derecha: Compañera de Conexión / Flyer derecho (oculta en /biblia) --}}
            @if(! $isBiblePage)
                <aside class="ecca-event-curtain ecca-event-curtain-right" aria-label="Anuncio de evento especial (derecha)">
                    <div class="ecca-curtain-card group bg-white dark:bg-slate-900">
                        <button type="button"
                                data-event-ad-dismiss
                                aria-label="Cerrar anuncio lateral"
                                title="Ocultar anuncio temporalmente"
                                class="ecca-curtain-close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>

                        @if($ev->right_curtain_image)
                            <a href="{{ $targetHref }}"
                               @if($openExternalDirect) target="_blank" rel="noopener noreferrer" @endif
                               @if($useModalClick) data-event-ad-open-modal @endif
                               data-event-ad-click
                               class="flex flex-col h-full text-inherit no-underline">
                                <div class="relative overflow-hidden bg-[#094A1B] shrink-0">
                                    <img src="{{ $rightImgUrl }}"
                                         alt="{{ $ev->title }}"
                                         class="w-full aspect-[3/4] max-h-[46vh] object-cover group-hover:scale-[1.03] transition duration-500">
                                </div>
                                <div class="p-2.5 bg-[#0E6826] text-white text-center">
                                    <span class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-lg text-[11px] font-black bg-[#FFDA65] text-[#094A1B]">
                                        <span>{{ $isLive && $ev->meet_url ? 'Unirse en vivo' : 'Ver evento' }}</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                                    </span>
                                </div>
                            </a>
                        @else
                            <div class="flex flex-col bg-gradient-to-b from-[#0E6826] to-[#094A1B] text-white">
                                <div class="px-3 py-2.5 pr-8 border-b border-white/15">
                                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#FFDA65]">
                                        {{ $ev->event_type_label }}
                                    </div>
                                    <div class="mt-0.5 text-xs font-black leading-snug text-white">
                                        {{ $isLive ? '¡Transmitiendo ahora!' : 'Conéctate con nosotros' }}
                                    </div>
                                </div>

                                <div class="p-3 space-y-2.5 text-[11px]">
                                    <div class="rounded-xl bg-white/10 border border-white/15 p-2.5 space-y-1">
                                        <div class="text-[10px] uppercase tracking-wide font-bold text-[#FFDA65]">Horario</div>
                                        <div class="font-semibold text-white leading-snug">
                                            {{ $activeEventAd['schedule_summary'] }}
                                        </div>
                                    </div>

                                    @if(!empty($activeEventAd['hosts_list']))
                                        <div class="rounded-xl bg-white/10 border border-white/15 p-2.5 space-y-1">
                                            <div class="text-[10px] uppercase tracking-wide font-bold text-[#FFDA65]">Anfitriones</div>
                                            <div class="text-[11px] font-medium text-emerald-50 leading-snug">
                                                {{ collect($activeEventAd['hosts_list'])->pluck('name')->implode(', ') }}
                                            </div>
                                        </div>
                                    @endif

                                    @if($ev->use_radio)
                                        <button type="button"
                                                onclick="window.eccaHighlightRadioPlayer && window.eccaHighlightRadioPlayer()"
                                                class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-2.5 rounded-xl text-[11px] font-black bg-[#FFDA65] hover:bg-[#F5C842] text-[#094A1B] transition cursor-pointer">
                                            <i class="fa-solid fa-radio text-[10px]"></i>
                                            <span>Escuchar abajo</span>
                                            <i class="fa-solid fa-arrow-down text-[9px]"></i>
                                        </button>
                                    @endif

                                    <div class="space-y-1.5 pt-0.5">
                                        @if($ev->meet_url)
                                            <a href="{{ $ev->meet_url }}" target="_blank" rel="noopener noreferrer" data-event-ad-click
                                               class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-2.5 rounded-xl text-[11px] font-black bg-white hover:bg-emerald-50 text-[#094A1B] shadow-sm transition">
                                                <i class="fa-solid fa-video text-[10px] text-[#0E6826]"></i>
                                                <span>Google Meet</span>
                                            </a>
                                        @endif

                                        @if($ev->youtube_url)
                                            <a href="{{ $ev->youtube_url }}" target="_blank" rel="noopener noreferrer" data-event-ad-click
                                               class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-2.5 rounded-xl text-[11px] font-bold bg-rose-600 hover:bg-rose-700 text-white transition">
                                                <i class="fa-brands fa-youtube text-[11px]"></i>
                                                <span>Ver en YouTube</span>
                                            </a>
                                        @endif

                                        <a href="{{ route('events.show', $ev->slug) }}" data-event-ad-click
                                           class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-2.5 rounded-xl text-[11px] font-bold bg-white/15 hover:bg-white/25 text-white border border-white/25 transition">
                                            <span>Detalles e info</span>
                                            <i class="fa-solid fa-arrow-right text-[9px]"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </aside>
            @endif
        @endif

        {{-- 2. VERSIÓN RESPONSIVE PARA LAPTOPS MEDIANAS, TABLETS Y MÓVILES (< 1560px) --}}
        @if($layoutMode === 'curtains_and_card')
            {{-- Tarjeta compacta anclada a la IZQUIERDA encima del reproductor WideStream (no tapa controles derechos de /biblia) --}}
            <div class="ecca-event-mobile-block ecca-event-floating-card fixed left-3 bottom-[106px] z-40 max-w-[290px] sm:max-w-[340px]">
                <div class="relative rounded-2xl border-2 border-[#C69214] bg-[#094A1B] text-white shadow-2xl p-2.5 flex items-center gap-2.5">
                    <button type="button" data-event-ad-dismiss aria-label="Cerrar aviso"
                            class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-slate-900 text-white border border-white/30 flex items-center justify-center text-[11px] hover:bg-rose-600 transition cursor-pointer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>

                    <a href="{{ $targetHref }}"
                       @if($openExternalDirect) target="_blank" rel="noopener noreferrer" @endif
                       @if($useModalClick) data-event-ad-open-modal @endif
                       data-event-ad-click
                       class="flex items-center gap-2.5 min-w-0 flex-1 group">
                        @if($flyerUrl)
                            <img src="{{ $flyerUrl }}" alt="{{ $ev->title }}" class="w-12 h-14 rounded-xl object-cover shrink-0 border border-[#FFDA65]/40">
                        @endif
                        <div class="min-w-0 flex-1 space-y-0.5">
                            <div class="flex items-center gap-1.5 text-[10px] font-extrabold uppercase text-[#FFDA65]">
                                @if($isLive)
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                @endif
                                <span class="truncate">{{ $badgeLabel }}</span>
                            </div>
                            <div class="text-xs font-extrabold leading-tight line-clamp-2 text-white group-hover:text-[#FFDA65] transition">
                                {{ $ev->title }}
                            </div>
                            <div class="text-[10px] text-emerald-100/90 truncate">
                                {{ $activeEventAd['schedule_summary'] }}
                            </div>
                        </div>
                        <span class="px-2.5 py-1.5 rounded-xl bg-[#FFDA65] text-[#094A1B] text-[11px] font-black shrink-0">
                            <i class="fa-solid fa-chevron-right"></i>
                        </span>
                    </a>
                </div>
            </div>
        @else
            {{-- Cinta superior responsive (elegante en móviles/portátiles y limpia en /biblia) --}}
            <div class="{{ $layoutMode === 'ribbon_only' ? 'block' : 'ecca-event-mobile-block' }} relative z-30 w-full bg-linear-to-r from-[#094A1B] via-[#0E6826] to-[#094A1B] text-white border-b border-[#FFDA65]/40 shadow-sm">
                <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8 py-2 flex items-center justify-between gap-2.5">
                    <a href="{{ $targetHref }}"
                       @if($openExternalDirect) target="_blank" rel="noopener noreferrer" @endif
                       @if($useModalClick) data-event-ad-open-modal @endif
                       data-event-ad-click
                       class="flex items-center gap-2.5 min-w-0 flex-1 group">
                        @if($flyerUrl)
                            <img src="{{ $flyerUrl }}" alt="{{ $ev->title }}" class="w-8 h-10 rounded-lg object-cover shrink-0 border border-[#FFDA65]/50 hidden xs:block sm:block">
                        @endif
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wide shrink-0 {{ $isLive ? 'bg-rose-600 text-white' : 'bg-[#FFDA65] text-[#094A1B]' }}">
                            @if($isLive)
                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                            @endif
                            <span>{{ $isLive ? 'EN VIVO' : ($ev->event_type_label) }}</span>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs sm:text-sm font-bold text-white group-hover:text-[#FFDA65] truncate transition">
                                {{ $ev->title }}
                            </p>
                            <p class="text-[11px] text-emerald-100/90 truncate">
                                {{ $activeEventAd['schedule_summary'] }}
                            </p>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2.5 sm:px-3 py-1 rounded-full text-[11px] font-black bg-[#FFDA65] group-hover:bg-[#F5C842] text-[#094A1B] shrink-0 transition">
                            <span>{{ $ctaLabel }}</span>
                            <i class="fa-solid fa-arrow-right text-[9px]"></i>
                        </span>
                    </a>

                    <button type="button"
                            data-event-ad-dismiss
                            aria-label="Ocultar anuncio de evento"
                            class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs shrink-0 transition cursor-pointer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
        @endif

        {{-- 3. MODAL RÁPIDO DEL EVENTO (cuando ad_click_action === 'quick_modal' o desde botón) --}}
        <div id="eccaEventQuickModal"
             class="hidden fixed inset-0 z-[1000000] bg-black/70 backdrop-blur-xs flex items-center justify-center p-4"
             role="dialog" aria-modal="true" aria-labelledby="eccaEventModalTitle">
            <div class="relative w-full max-w-2xl rounded-3xl bg-white dark:bg-slate-900 border-2 border-[#0E6826]/30 dark:border-[#FFDA65]/30 shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
                <button type="button" id="eccaEventModalClose"
                        aria-label="Cerrar ventana"
                        class="absolute top-3 right-3 z-10 w-8 h-8 rounded-full bg-black/60 hover:bg-black/80 text-white flex items-center justify-center transition cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>

                <div class="overflow-y-auto grid grid-cols-1 sm:grid-cols-12">
                    @if($flyerUrl)
                        <div class="sm:col-span-5 bg-[#094A1B]">
                            <img src="{{ $flyerUrl }}" alt="{{ $ev->title }}" class="w-full h-56 sm:h-full object-cover">
                        </div>
                    @endif
                    <div class="{{ $flyerUrl ? 'sm:col-span-7' : 'sm:col-span-12' }} p-5 sm:p-6 space-y-4">
                        <div class="flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $isLive ? 'bg-rose-600 text-white' : 'bg-[#0E6826] text-white' }}">
                                {{ $activeEventAd['status_label'] }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#FFDA65] text-[#094A1B]">
                                {{ $ev->event_type_label }}
                            </span>
                        </div>

                        <div>
                            <h3 id="eccaEventModalTitle" class="text-lg font-black text-slate-900 dark:text-white leading-snug">
                                {{ $ev->title }}
                            </h3>
                            @if($ev->subtitle)
                                <p class="text-xs text-slate-600 dark:text-slate-300 mt-1">{{ $ev->subtitle }}</p>
                            @endif
                        </div>

                        <div class="text-xs font-semibold text-[#0E6826] dark:text-[#FFDA65] flex items-center gap-2">
                            <i class="fa-regular fa-calendar-clock"></i>
                            <span>{{ $activeEventAd['schedule_summary'] }}</span>
                        </div>

                        @if($ev->description)
                            <p class="text-xs text-slate-600 dark:text-slate-300 line-clamp-4 whitespace-pre-line">
                                {{ $ev->description }}
                            </p>
                        @endif

                        <div class="flex flex-wrap gap-2 pt-1">
                            @if($ev->meet_url)
                                <a href="{{ $ev->meet_url }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-extrabold bg-[#0E6826] hover:bg-[#094A1B] text-white transition">
                                    <i class="fa-solid fa-video"></i>
                                    <span>Entrar a Google Meet</span>
                                </a>
                            @endif
                            @if($ev->youtube_url)
                                <a href="{{ $ev->youtube_url }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white transition">
                                    <i class="fa-brands fa-youtube"></i>
                                    <span>YouTube</span>
                                </a>
                            @endif
                            <a href="{{ route('events.show', $ev->slug) }}"
                               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-extrabold bg-[#FFDA65] hover:bg-[#F5C842] text-[#094A1B] transition">
                                <span>Ver programación completa</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function () {
        function initEventAd() {
            const root = document.getElementById('eccaEventAdRoot');
            if (!root || root.dataset.bound === '1') return;
            root.dataset.bound = '1';

            const dismissKey = root.dataset.dismissKey || 'ecca_event_ad_dismissed';
            const trackUrl = root.dataset.trackUrl;

            try {
                if (window.sessionStorage && window.sessionStorage.getItem(dismissKey) === '1') {
                    root.style.display = 'none';
                    return;
                }
            } catch (_) {}

            function sendClickTrack() {
                if (!trackUrl) return;
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                if (navigator.sendBeacon && token) {
                    const form = new FormData();
                    form.append('_token', token);
                    navigator.sendBeacon(trackUrl, form);
                } else {
                    fetch(trackUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                        keepalive: true
                    }).catch(() => {});
                }
            }

            root.querySelectorAll('[data-event-ad-dismiss]').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    root.style.display = 'none';
                    try {
                        if (window.sessionStorage) window.sessionStorage.setItem(dismissKey, '1');
                    } catch (_) {}
                });
            });

            const modal = document.getElementById('eccaEventQuickModal');
            const closeBtn = document.getElementById('eccaEventModalClose');

            root.querySelectorAll('[data-event-ad-click]').forEach((link) => {
                link.addEventListener('click', (e) => {
                    sendClickTrack();
                    if (link.hasAttribute('data-event-ad-open-modal') && modal) {
                        e.preventDefault();
                        modal.classList.remove('hidden');
                    }
                });
            });

            if (modal && closeBtn) {
                closeBtn.addEventListener('click', () => modal.classList.add('hidden'));
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) modal.classList.add('hidden');
                });
            }
        }

        document.addEventListener('turbo:load', initEventAd);
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initEventAd, { once: true });
        } else {
            initEventAd();
        }
    })();
    </script>
@endif
