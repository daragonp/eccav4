@extends('layouts.panel')

@section('title', 'Eventos Especiales · Panel ECCA')
@section('pageheading', 'Eventos Especiales')

@section('datatable')
@php
    $panelUser = auth()->user();
    $canCreateEvents = \App\Support\PanelAccess::can($panelUser, 'create-events');
    $canEditEvents = \App\Support\PanelAccess::can($panelUser, 'edit-events');
    $canDeleteEvents = \App\Support\PanelAccess::can($panelUser, 'delete-events');
@endphp

<div class="space-y-5">

    {{-- Cabecera institucional --}}
    <section class="rounded-2xl bg-gradient-to-br from-[#094A1B] via-[#0E6826] to-[#117A2E] text-white p-5 sm:p-6 shadow-md border border-[#0E6826]/30">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-bold tracking-wide uppercase text-[#FFDA65]">
                    <i class="fa-solid fa-calendar-star"></i>
                    <span>Agenda Especial · Emisora, Meet &amp; YouTube</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                    Eventos Especiales &amp; Cortinas Publicitarias
                </h2>
                <p class="text-xs sm:text-sm text-emerald-100/90 max-w-2xl">
                    Configura vigilias, novenas, jornadas y cultos especiales con fechas únicas o rangos horarios diarios. El sistema impide solapamientos y controla automáticamente las cortinas laterales en escritorio y el anuncio responsive en móviles.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('events.index') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-semibold bg-white/15 hover:bg-white/25 text-white border border-white/25 transition">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span>Ver /eventos</span>
                </a>
                @if($canCreateEvents)
                    <a href="{{ route('admin.events.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold bg-[#FFDA65] hover:bg-[#F5C842] text-slate-950 shadow-sm transition">
                        <i class="fa-solid fa-plus"></i>
                        <span>Nuevo Evento Especial</span>
                    </a>
                @endif
            </div>
        </div>

        <div class="mt-5 grid grid-cols-3 gap-3 max-w-xl">
            <div class="rounded-xl bg-white/10 border border-white/15 px-3.5 py-2.5">
                <div class="text-[11px] text-emerald-100/80 font-medium">Publicados</div>
                <div class="text-lg font-extrabold text-white">{{ $publishedCount }}</div>
            </div>
            <div class="rounded-xl bg-white/10 border border-white/15 px-3.5 py-2.5">
                <div class="text-[11px] text-emerald-100/80 font-medium">En vivo ahora</div>
                <div class="text-lg font-extrabold text-[#FFDA65]">{{ $liveCount }}</div>
            </div>
            <div class="rounded-xl bg-white/10 border border-white/15 px-3.5 py-2.5">
                <div class="text-[11px] text-emerald-100/80 font-medium">Clics en cortinas</div>
                <div class="text-lg font-extrabold text-white">{{ number_format($totalClicks) }}</div>
            </div>
        </div>
    </section>

    {{-- Listado de eventos --}}
    @if ($events->isEmpty())
        <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-10 text-center space-y-3">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-400 flex items-center justify-center text-2xl">
                <i class="fa-solid fa-calendar-plus"></i>
            </div>
            <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Aún no hay eventos especiales</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 max-w-md mx-auto">
                Crea tu primer evento especial para activar la página pública y las cortinas promocionales configurables.
            </p>
            @if($canCreateEvents)
                <div class="pt-2">
                    <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-extrabold bg-[#0E6826] hover:bg-[#094A1B] text-white transition">
                        <i class="fa-solid fa-plus"></i>
                        <span>Crear Evento</span>
                    </a>
                </div>
            @endif
        </section>
    @else
        <div class="grid grid-cols-1 gap-4">
            @foreach ($events as $state)
                @php
                    /** @var \App\Models\SpecialEvent $ev */
                    $ev = $state['event'];
                    $statusClasses = match ($state['status']) {
                        'live' => 'bg-rose-600 text-white',
                        'upcoming', 'between_sessions' => 'bg-[#0E6826] text-white',
                        'paused' => 'bg-amber-100 dark:bg-amber-950 text-amber-900 dark:text-[#FFDA65] border border-amber-300 dark:border-amber-800',
                        default => 'bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300',
                    };
                @endphp

                <article class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 sm:p-5 shadow-xs flex flex-col lg:flex-row gap-4">
                    {{-- Flyer --}}
                    <div class="w-full sm:w-44 lg:w-36 shrink-0">
                        <div class="aspect-[3/4] rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                            @if ($ev->flyer_url)
                                <img src="{{ $ev->flyer_url }}" alt="{{ $ev->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 text-xs gap-1 p-3 text-center">
                                    <i class="fa-solid fa-image text-xl"></i>
                                    <span>Sin flyer</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Información principal --}}
                    <div class="flex-1 min-w-0 flex flex-col justify-between gap-3">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $statusClasses }}">
                                    @if ($state['is_live'])
                                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                    @endif
                                    <span>{{ $state['status_label'] }}</span>
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-300">
                                    {{ $ev->event_type_label }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $state['ad_visible'] ? 'bg-[#FFDA65] text-slate-950' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">
                                    <i class="fa-solid fa-bullhorn mr-1"></i>
                                    {{ $state['ad_visible'] ? 'Cortinas activas ahora' : ($ev->ad_enabled ? 'Anuncio programado' : 'Anuncio desactivado') }}
                                </span>
                                @if (! $ev->is_published)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200">
                                        Borrador
                                    </span>
                                @endif
                            </div>

                            <div>
                                <h3 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white leading-snug">
                                    {{ $ev->title }}
                                </h3>
                                @if ($ev->subtitle)
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $ev->subtitle }}</p>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-slate-600 dark:text-slate-300">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-[#0E6826] dark:text-emerald-300">
                                    <i class="fa-regular fa-calendar-clock"></i>
                                    <span>{{ $state['schedule_summary'] }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-tower-broadcast text-[#C69214] dark:text-[#FFDA65]"></i>
                                    <span>{{ $ev->medium_label }}</span>
                                </span>
                                @if (! empty($state['hosts_list']))
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-user-tie text-slate-400"></i>
                                        <span>{{ collect($state['hosts_list'])->pluck('name')->implode(', ') }}</span>
                                    </span>
                                @endif
                            </div>

                            {{-- Medios y analítica --}}
                            <div class="flex flex-wrap items-center gap-2 pt-1 text-[11px]">
                                @if ($ev->use_radio)
                                    <span class="px-2 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 text-[#0E6826] dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 font-semibold">
                                        <i class="fa-solid fa-radio mr-1"></i>Radio Emancipación Cristiana Afro
                                    </span>
                                @endif
                                @if ($ev->meet_url)
                                    <a href="{{ $ev->meet_url }}" target="_blank" rel="noopener noreferrer"
                                       class="px-2 py-1 rounded-lg bg-amber-50 dark:bg-amber-950/40 text-amber-900 dark:text-[#FFDA65] border border-amber-200 dark:border-amber-800 font-semibold hover:underline">
                                        <i class="fa-solid fa-video mr-1"></i>Google Meet
                                    </a>
                                @endif
                                @if ($ev->youtube_url)
                                    <a href="{{ $ev->youtube_url }}" target="_blank" rel="noopener noreferrer"
                                       class="px-2 py-1 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800 font-semibold hover:underline">
                                        <i class="fa-brands fa-youtube mr-1"></i>YouTube
                                    </a>
                                @endif
                                <span class="ml-auto font-mono text-slate-500 dark:text-slate-400">
                                    {{ number_format($ev->ad_clicks) }} clics &bull; Regla: {{ \App\Models\SpecialEvent::AD_DISPLAY_RULES[$ev->ad_display_rule] ?? $ev->ad_display_rule }}
                                </span>
                            </div>
                        </div>

                        {{-- Acciones --}}
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-slate-200/80 dark:border-slate-800">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('events.show', $ev->slug) }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                                    <i class="fa-solid fa-eye"></i>
                                    <span>Abrir ficha</span>
                                </a>

                                @if ($canEditEvents)
                                    <a href="{{ route('admin.events.edit', $ev) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-[#0E6826] hover:bg-[#094A1B] !text-white shadow-xs transition">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Editar</span>
                                    </a>

                                    {{-- Forzar En Vivo / Automático --}}
                                    <form method="POST" action="{{ route('admin.events.toggle', $ev) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="action" value="live_override">
                                        <input type="hidden" name="live_override" value="{{ $ev->live_override === 'force_live' ? 'auto' : 'force_live' }}">
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer {{ $ev->live_override === 'force_live' ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'border border-rose-300 dark:border-rose-800 text-rose-700 dark:text-rose-300 hover:bg-rose-50 dark:hover:bg-rose-950/50' }}">
                                            <i class="fa-solid fa-tower-broadcast"></i>
                                            <span>{{ $ev->live_override === 'force_live' ? 'Volver a Automático' : 'Forzar EN VIVO' }}</span>
                                        </button>
                                    </form>

                                    {{-- Activar/Pausar anuncio --}}
                                    <form method="POST" action="{{ route('admin.events.toggle', $ev) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="action" value="toggle_ad">
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer {{ $ev->ad_enabled ? 'bg-[#FFDA65] hover:bg-[#F5C842] text-slate-950' : 'border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                                            <i class="fa-solid fa-bullhorn"></i>
                                            <span>{{ $ev->ad_enabled ? 'Ocultar cortinas' : 'Mostrar cortinas' }}</span>
                                        </button>
                                    </form>

                                    {{-- Publicar / Borrador --}}
                                    <form method="POST" action="{{ route('admin.events.toggle', $ev) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="action" value="toggle_publish">
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
                                            <i class="fa-solid {{ $ev->is_published ? 'fa-eye-slash' : 'fa-globe' }}"></i>
                                            <span>{{ $ev->is_published ? 'Pasar a borrador' : 'Publicar' }}</span>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            @if ($canDeleteEvents)
                                <form method="POST" action="{{ route('admin.events.destroy', $ev) }}"
                                      onsubmit="return confirm('¿Eliminar permanentemente el evento \"{{ addslashes($ev->title) }}\"?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 border border-rose-200 dark:border-rose-900 transition cursor-pointer">
                                        <i class="fa-solid fa-trash-can"></i>
                                        <span>Eliminar</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
