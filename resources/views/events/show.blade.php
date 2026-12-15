@extends('layouts.main')

@php
    /** @var \App\Models\SpecialEvent $ev */
    $ev = $state['event'];
    $waText = urlencode($ev->title . ' — ' . $state['schedule_summary'] . ' ' . route('events.show', $ev->slug));
    $nextSession = $state['next_session'];
    $calTarget = $state['active_session'] ?? $nextSession ?? $state['first_session'];
    $gcalStart = $calTarget ? $calTarget['start']->copy()->utc()->format('Ymd\THis\Z') : '';
    $gcalEnd = $calTarget ? $calTarget['end']->copy()->utc()->format('Ymd\THis\Z') : '';
    $gcalUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE&text=' . urlencode($ev->title)
        . ($gcalStart ? "&dates={$gcalStart}/{$gcalEnd}" : '')
        . '&details=' . urlencode(trim(($ev->description ?? '') . "\n" . route('events.show', $ev->slug)))
        . '&location=' . urlencode($ev->location_text ?: ($ev->meet_url ?: url('/')));
@endphp

@section('title', $ev->title)
@section('og_title', $ev->title)
@section('meta_description', $ev->subtitle ?: \Illuminate\Support\Str::limit(strip_tags((string) $ev->description), 155) ?: ($ev->event_type_label . ' · ' . $state['schedule_summary']))
@section('og_type', 'event')
@if ($ev->flyer_url)
    @section('og_image', $ev->flyer_url)
@endif

@section('content')
<div class="space-y-8 pb-20">

    <div>
        <a href="{{ route('events.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#0E6826] dark:text-[#FFDA65] hover:underline">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Todos los eventos especiales</span>
        </a>
    </div>

    {{-- Cabecera principal + Flyer --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- Flyer --}}
        @if ($ev->flyer_url)
            <div class="lg:col-span-5">
                <a href="{{ $ev->flyer_url }}" data-lightbox="event-flyer" data-title="{{ $ev->title }}"
                   class="block rounded-3xl overflow-hidden border-2 border-[#0E6826]/20 dark:border-[#FFDA65]/20 shadow-2xl bg-white dark:bg-slate-900">
                    <img src="{{ $ev->flyer_url }}" alt="{{ $ev->title }}" class="w-full h-auto object-cover">
                </a>
            </div>
        @endif

        {{-- Detalles y Acciones --}}
        <div class="{{ $ev->flyer_url ? 'lg:col-span-7' : 'lg:col-span-12' }} space-y-6">
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold {{ $state['is_live'] ? 'bg-rose-600 text-white' : ($state['status'] === 'ended' ? 'bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300' : 'bg-[#0E6826] text-white') }}">
                        @if ($state['is_live'])
                            <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                        @endif
                        <span>{{ $state['status_label'] }}</span>
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#FFDA65] text-[#094A1B]">
                        {{ $ev->event_type_label }}
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                        {{ $ev->medium_label }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-4xl font-black text-slate-900 dark:text-white leading-tight">
                    {{ $ev->title }}
                </h1>

                @if ($ev->subtitle)
                    <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 font-medium">
                        {{ $ev->subtitle }}
                    </p>
                @endif
            </div>

            {{-- Tarjeta de Horario y Countdown --}}
            <div class="rounded-2xl border border-emerald-200 dark:border-emerald-900/70 bg-emerald-50/70 dark:bg-emerald-950/30 p-4 sm:p-5 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="flex items-center gap-2.5 text-sm font-extrabold text-[#0E6826] dark:text-[#FFDA65]">
                        <i class="fa-regular fa-calendar-clock text-base"></i>
                        <span>{{ $state['schedule_summary'] }}</span>
                    </div>
                    @if ($ev->location_text)
                        <span class="text-xs font-medium text-slate-600 dark:text-slate-300 flex items-center gap-1.5">
                            <i class="fa-solid fa-location-dot text-[#C69214] dark:text-[#FFDA65]"></i>
                            <span>{{ $ev->location_text }}</span>
                        </span>
                    @endif
                </div>

                @if (! $state['is_live'] && $nextSession)
                    <div id="eventCountdownBox"
                         data-target-iso="{{ $nextSession['start']->toIso8601String() }}"
                         class="pt-2 border-t border-emerald-200/70 dark:border-emerald-800/60 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="font-semibold text-slate-700 dark:text-slate-200">
                            Próxima sesión: {{ $nextSession['start']->locale('es')->translatedFormat('l d \d\e F · g:i A') }}
                        </span>
                        <span id="eventCountdownText" class="font-mono font-extrabold px-2.5 py-1 rounded-lg bg-white dark:bg-slate-900 text-[#0E6826] dark:text-[#FFDA65] border border-emerald-200 dark:border-emerald-800">
                            Calculando…
                        </span>
                    </div>
                @endif
            </div>

            {{-- Botones de Conexión / Emisión --}}
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4 shadow-xs">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-700 dark:text-slate-200 flex items-center gap-2">
                    <i class="fa-solid fa-tower-broadcast text-[#0E6826] dark:text-[#FFDA65]"></i>
                    <span>Cómo conectarse en vivo</span>
                </h2>

                <div class="flex flex-wrap gap-3">
                    @if ($ev->use_radio)
                        <button type="button"
                                onclick="window.eccaHighlightRadioPlayer && window.eccaHighlightRadioPlayer()"
                                class="inline-flex items-center gap-2.5 px-5 py-3 rounded-xl text-sm font-extrabold bg-[#FFDA65] hover:bg-[#F5C842] text-[#094A1B] shadow-sm transition cursor-pointer">
                            <i class="fa-solid fa-radio"></i>
                            <span>Escuchar en Radio Emancipación (reproductor inferior)</span>
                            <i class="fa-solid fa-arrow-down text-xs"></i>
                        </button>
                    @endif

                    @if ($ev->meet_url)
                        <a href="{{ $ev->meet_url }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2.5 px-5 py-3 rounded-xl text-sm font-extrabold shadow-sm transition {{ $state['is_live'] ? 'bg-[#0E6826] hover:bg-[#094A1B] text-white ring-2 ring-[#FFDA65]' : 'bg-[#0E6826] hover:bg-[#094A1B] text-white' }}">
                            <i class="fa-solid fa-video"></i>
                            <span>{{ $state['is_live'] ? 'Entrar ahora por Google Meet' : 'Enlace de Google Meet' }}</span>
                        </a>
                    @endif

                    @if ($ev->youtube_url)
                        <a href="{{ $ev->youtube_url }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-bold bg-rose-600 hover:bg-rose-700 text-white shadow-sm transition">
                            <i class="fa-brands fa-youtube"></i>
                            <span>Ver en YouTube</span>
                        </a>
                    @endif

                    @if ($ev->facebook_url)
                        <a href="{{ $ev->facebook_url }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-4 py-3 rounded-xl text-xs font-bold border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                            <i class="fa-brands fa-facebook"></i>
                            <span>Facebook</span>
                        </a>
                    @endif

                    @if ($ev->recording_url)
                        <a href="{{ $ev->recording_url }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-extrabold bg-[#FFDA65] hover:bg-[#F5C842] text-[#094A1B] transition">
                            <i class="fa-solid fa-circle-play"></i>
                            <span>Ver grabación</span>
                        </a>
                    @endif
                </div>

                @if ($ev->use_radio)
                    <div class="rounded-xl bg-amber-50/80 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/70 p-3.5 text-xs text-amber-950 dark:text-amber-100 flex items-start gap-2.5">
                        <i class="fa-solid fa-radio text-[#C69214] dark:text-[#FFDA65] text-sm mt-0.5 shrink-0"></i>
                        <div class="space-y-2">
                            <div>
                                <div class="font-bold">Transmisión por Radio Emancipación Cristiana Afro</div>
                                <p class="mt-0.5 opacity-90">
                                    {{ $ev->radio_note ?: 'Puedes escuchar este evento directamente desde el reproductor flotante de la emisora en la parte inferior de la pantalla.' }}
                                </p>
                            </div>
                            <div>
                                <a href="https://mytuner-radio.com/es/emisora/radio-emancipacion-cristiana-colombiana-afro-509221/"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white dark:bg-slate-900 border border-amber-300 dark:border-amber-700 text-[#0E6826] dark:text-[#FFDA65] font-bold hover:bg-amber-100/70 dark:hover:bg-slate-800 transition">
                                    <i class="fa-solid fa-headphones"></i>
                                    <span>Escuchar en myTuner Radio</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px] opacity-80"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Embed de YouTube si existe --}}
            @if ($state['youtube_embed_url'])
                <div class="rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-800 shadow-md aspect-video bg-black">
                    <iframe src="{{ $state['youtube_embed_url'] }}"
                            title="{{ $ev->title }}"
                            class="w-full h-full"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                </div>
            @endif

            {{-- Descripción --}}
            @if ($ev->description)
                <div class="prose prose-slate dark:prose-invert max-w-none text-sm sm:text-base leading-relaxed whitespace-pre-line">
                    {{ $ev->description }}
                </div>
            @endif

            {{-- Hosts / Ministrantes --}}
            @if (! empty($state['hosts_list']))
                <div class="space-y-2.5">
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-700 dark:text-slate-200">
                        Anfitriones y participantes
                    </h2>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach ($state['hosts_list'] as $host)
                            <div class="inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                                <span class="w-8 h-8 rounded-full bg-[#0E6826] text-[#FFDA65] flex items-center justify-center text-xs font-extrabold">
                                    {{ mb_strtoupper(mb_substr($host['name'], 0, 1)) }}
                                </span>
                                <div class="leading-tight">
                                    <div class="text-xs font-bold text-slate-900 dark:text-white">{{ $host['name'] }}</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ $host['role'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Calendario & Compartir --}}
            <div class="flex flex-wrap items-center gap-2.5 pt-2 border-t border-slate-200 dark:border-slate-800">
                <a href="{{ route('events.ics', $ev->slug) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <i class="fa-regular fa-calendar-plus text-[#0E6826] dark:text-[#FFDA65]"></i>
                    <span>Descargar calendario (.ics)</span>
                </a>
                <a href="{{ $gcalUrl }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <i class="fa-brands fa-google text-[#0E6826] dark:text-[#FFDA65]"></i>
                    <span>Agregar a Google Calendar</span>
                </a>
                <a href="https://wa.me/?text={{ $waText }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#0E6826]/10 text-[#0E6826] dark:text-[#FFDA65] hover:bg-[#0E6826]/20 transition">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>Compartir por WhatsApp</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Cronograma detallado si tiene varias sesiones --}}
    @if ($state['sessions_count'] > 1)
        <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4">
            <h2 class="text-base font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-list-check text-[#0E6826] dark:text-[#FFDA65]"></i>
                <span>Programación de sesiones ({{ $state['sessions_count'] }})</span>
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach ($state['sessions'] as $idx => $sess)
                    @php
                        $nowTz = now(config('app.timezone', 'America/Bogota'));
                        $isNow = $nowTz->gte($sess['start']) && $nowTz->lt($sess['end']);
                        $isPast = $nowTz->gte($sess['end']);
                    @endphp
                    <div class="rounded-xl border p-3 text-xs {{ $isNow ? 'border-rose-500 bg-rose-50/70 dark:bg-rose-950/30' : ($isPast ? 'border-slate-200/70 dark:border-slate-800 opacity-65' : 'border-emerald-200 dark:border-emerald-900/70 bg-emerald-50/40 dark:bg-emerald-950/20') }}">
                        <div class="flex items-center justify-between gap-2 font-bold">
                            <span class="text-slate-900 dark:text-white">Sesión {{ $idx + 1 }}</span>
                            @if ($isNow)
                                <span class="px-2 py-0.5 rounded-full text-[10px] bg-rose-600 text-white">EN VIVO</span>
                            @elseif ($isPast)
                                <span class="text-[10px] text-slate-500">Completada</span>
                            @else
                                <span class="text-[10px] text-[#0E6826] dark:text-[#FFDA65]">Programada</span>
                            @endif
                        </div>
                        <div class="mt-1 font-semibold text-slate-700 dark:text-slate-200 capitalize">
                            {{ $sess['start']->locale('es')->translatedFormat('l d M') }}
                        </div>
                        <div class="text-slate-500 dark:text-slate-400">
                            {{ $sess['start']->format('g:i A') }} – {{ $sess['end']->format('g:i A') }}
                        </div>
                        @if (! empty($sess['topic']))
                            <div class="mt-1 text-[#0E6826] dark:text-emerald-300 font-medium">{{ $sess['topic'] }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
(() => {
    function initEventCountdown() {
        const box = document.getElementById('eventCountdownBox');
        const label = document.getElementById('eventCountdownText');
        if (!box || !label) return;
        const targetMs = Date.parse(box.dataset.targetIso || '');
        if (!Number.isFinite(targetMs)) return;

        function tick() {
            const diff = Math.max(0, Math.floor((targetMs - Date.now()) / 1000));
            if (diff <= 0) {
                label.textContent = '¡Comenzando ahora!';
                return;
            }
            const d = Math.floor(diff / 86400);
            const h = Math.floor((diff % 86400) / 3600);
            const m = Math.floor((diff % 3600) / 60);
            const s = diff % 60;
            const parts = [];
            if (d > 0) parts.push(`${d}d`);
            parts.push(`${String(h).padStart(2, '0')}h`);
            parts.push(`${String(m).padStart(2, '0')}m`);
            parts.push(`${String(s).padStart(2, '0')}s`);
            label.textContent = `Faltan ${parts.join(' ')}`;
        }

        tick();
        const timer = window.setInterval(() => {
            if (!document.body.contains(label)) {
                window.clearInterval(timer);
                return;
            }
            tick();
        }, 1000);
    }

    document.addEventListener('turbo:load', initEventCountdown);
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEventCountdown, { once: true });
    } else {
        initEventCountdown();
    }
})();
</script>
@endpush
