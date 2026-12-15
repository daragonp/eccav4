@extends('layouts.main')

@section('title', 'Eventos Especiales')
@section('meta_description', 'Calendario de eventos especiales, vigilias, jornadas navideñas y transmisiones en vivo de E.C.C.A Tez Brillante por Emisora 24/7, Google Meet y YouTube.')

@section('content')
<div class="space-y-8 pb-20">

    {{-- Hero Institucional --}}
    <section class="relative overflow-hidden rounded-3xl bg-linear-to-br from-[#094A1B] via-[#0E6826] to-[#127D2F] text-white p-6 sm:p-10 shadow-xl border border-[#C69214]/30">
        <div class="relative z-10 max-w-3xl space-y-3">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-xs font-bold uppercase tracking-wider text-[#FFDA65]">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Eventos Especiales E.C.C.A</span>
            </span>
            <h1 class="text-2xl sm:text-4xl font-black tracking-tight leading-tight text-white">
                Convocatorias, Vigilias y Jornadas Especiales
            </h1>
            <p class="text-sm sm:text-base text-emerald-50/90 leading-relaxed">
                Acompáñanos en cada tiempo especial de adoración, enseñanza y oración por nuestra Emisora Tez Brillante 24/7, Google Meet y YouTube.
            </p>
        </div>
    </section>

    {{-- Evento destacado en vivo o próximo --}}
    @if ($liveEvent)
        @php $ev = $liveEvent['event']; @endphp
        <section class="rounded-3xl border-2 border-rose-500/70 bg-white dark:bg-slate-900 p-5 sm:p-7 shadow-lg grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
            @if ($ev->flyer_url)
                <div class="md:col-span-4">
                    <a href="{{ route('events.show', $ev->slug) }}" class="block overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">
                        <img src="{{ $ev->flyer_url }}" alt="{{ $ev->title }}" class="w-full h-64 sm:h-72 object-cover hover:scale-[1.02] transition duration-300">
                    </a>
                </div>
            @endif
            <div class="{{ $ev->flyer_url ? 'md:col-span-8' : 'md:col-span-12' }} space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-rose-600 text-white">
                        <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                        <span>{{ $liveEvent['status_label'] }}</span>
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-[#FFDA65]">
                        {{ $ev->event_type_label }}
                    </span>
                </div>

                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white">{{ $ev->title }}</h2>
                    @if ($ev->subtitle)
                        <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">{{ $ev->subtitle }}</p>
                    @endif
                </div>

                <div class="flex flex-wrap gap-3 text-xs sm:text-sm text-slate-700 dark:text-slate-200 font-medium">
                    <span class="inline-flex items-center gap-1.5 text-[#0E6826] dark:text-emerald-400">
                        <i class="fa-regular fa-clock"></i>
                        <span>{{ $liveEvent['schedule_summary'] }}</span>
                    </span>
                    @if (! empty($liveEvent['hosts_list']))
                        <span class="inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-microphone-lines text-[#C69214] dark:text-[#FFDA65]"></i>
                            <span>{{ collect($liveEvent['hosts_list'])->pluck('name')->implode(', ') }}</span>
                        </span>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    @if ($ev->meet_url)
                        <a href="{{ $ev->meet_url }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-extrabold bg-[#0E6826] hover:bg-[#094A1B] text-white shadow-md transition">
                            <i class="fa-solid fa-video"></i>
                            <span>Entrar a Google Meet</span>
                        </a>
                    @endif
                    <a href="{{ route('events.show', $ev->slug) }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-bold bg-[#FFDA65] hover:bg-[#F5C842] text-[#094A1B] transition">
                        <span>Ver detalles y transmisión</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Próximos eventos --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-lg sm:text-2xl font-black text-[#0E6826] dark:text-[#FFDA65] flex items-center gap-2.5">
                <i class="fa-solid fa-calendar-day"></i>
                <span>Próximos y en curso</span>
            </h2>
        </div>

        @if ($upcomingEvents->isEmpty())
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/60 p-8 text-center space-y-2">
                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                    No hay eventos especiales programados en este momento.
                </p>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Mantente conectado a nuestra Emisora 24/7 y a los cultos dominicales.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($upcomingEvents as $item)
                    @php $ev = $item['event']; @endphp
                    <article class="group rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden shadow-xs hover:shadow-xl transition flex flex-col">
                        <a href="{{ route('events.show', $ev->slug) }}" class="block relative aspect-[4/3] bg-slate-100 dark:bg-slate-800 overflow-hidden">
                            @if ($ev->flyer_url)
                                <img src="{{ $ev->flyer_url }}" alt="{{ $ev->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-[#0E6826]/10 text-[#0E6826] text-4xl">
                                    <i class="fa-solid fa-calendar-days"></i>
                                </div>
                            @endif
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold shadow-sm {{ $item['is_live'] ? 'bg-rose-600 text-white' : 'bg-[#0E6826] text-white' }}">
                                    {{ $item['status_label'] }}
                                </span>
                            </div>
                        </a>

                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-[#C69214] dark:text-[#FFDA65]">
                                    {{ $ev->event_type_label }}
                                </span>
                                <h3 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white leading-snug">
                                    <a href="{{ route('events.show', $ev->slug) }}" class="hover:text-[#0E6826] dark:hover:text-[#FFDA65] transition">
                                        {{ $ev->title }}
                                    </a>
                                </h3>
                                <p class="text-xs font-semibold text-[#0E6826] dark:text-emerald-400 flex items-center gap-1.5">
                                    <i class="fa-regular fa-clock"></i>
                                    <span>{{ $item['schedule_summary'] }}</span>
                                </p>
                                @if (! empty($item['hosts_list']))
                                    <p class="text-xs text-slate-600 dark:text-slate-300">
                                        <strong class="font-semibold">Con:</strong> {{ collect($item['hosts_list'])->pluck('name')->implode(', ') }}
                                    </p>
                                @endif
                            </div>

                            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5 text-[11px] text-slate-500 dark:text-slate-400">
                                    @if ($ev->use_radio)
                                        <span title="Emisora 24/7" class="px-2 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-300 font-semibold">Emisora</span>
                                    @endif
                                    @if ($ev->meet_url)
                                        <span title="Google Meet" class="px-2 py-0.5 rounded bg-amber-50 dark:bg-amber-950 text-amber-900 dark:text-[#FFDA65] font-semibold">Meet</span>
                                    @endif
                                    @if ($ev->youtube_url)
                                        <span title="YouTube" class="px-2 py-0.5 rounded bg-rose-50 dark:bg-rose-950 text-rose-700 dark:text-rose-300 font-semibold">YouTube</span>
                                    @endif
                                </div>
                                <a href="{{ route('events.show', $ev->slug) }}"
                                   class="inline-flex items-center gap-1 text-xs font-extrabold text-[#0E6826] dark:text-[#FFDA65] hover:underline">
                                    <span>Ver más</span>
                                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Eventos realizados --}}
    @if ($pastEvents->isNotEmpty())
        <section class="space-y-4 pt-4">
            <h2 class="text-lg font-extrabold text-slate-800 dark:text-slate-200 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-slate-400"></i>
                <span>Eventos anteriores</span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($pastEvents as $item)
                    @php $ev = $item['event']; @endphp
                    <article class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/80 dark:bg-slate-900/70 p-4 flex gap-4 items-center">
                        @if ($ev->flyer_url)
                            <img src="{{ $ev->flyer_url }}" alt="{{ $ev->title }}" class="w-16 h-20 rounded-xl object-cover shrink-0 border border-slate-200 dark:border-slate-700">
                        @endif
                        <div class="min-w-0 flex-1 space-y-1">
                            <span class="text-[10px] font-bold uppercase text-slate-500">{{ $ev->event_type_label }}</span>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white truncate">
                                <a href="{{ route('events.show', $ev->slug) }}" class="hover:text-[#0E6826] dark:hover:text-[#FFDA65]">{{ $ev->title }}</a>
                            </h3>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $item['schedule_summary'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
