@extends('layouts.panel')

@section('title', ($isEdit ? 'Editar Evento' : 'Nuevo Evento Especial') . ' · Panel ECCA')
@section('pageheading', $isEdit ? 'Editar Evento Especial' : 'Nuevo Evento Especial')

@section('datatable')
@php
    $oldHosts = old('host_names')
        ? collect(old('host_names'))->map(fn ($name, $idx) => ['name' => $name, 'role' => old('host_roles.' . $idx, 'Anfitrión')])->all()
        : ($event->hosts ?: [['name' => '', 'role' => 'Anfitrión']]);

    $oldSessions = old('session_dates')
        ? collect(old('session_dates'))->map(fn ($d, $idx) => [
            'date' => $d,
            'start_time' => old('session_starts.' . $idx, '19:00'),
            'end_time' => old('session_ends.' . $idx, '20:00'),
            'topic' => old('session_topics.' . $idx, ''),
        ])->all()
        : ($event->custom_sessions ?: [['date' => now()->toDateString(), 'start_time' => '19:00', 'end_time' => '20:00', 'topic' => '']]);

    $startTimeVal = old('daily_start_time', substr((string) ($event->daily_start_time ?? '19:00:00'), 0, 5));
    $endTimeVal = old('daily_end_time', substr((string) ($event->daily_end_time ?? '20:00:00'), 0, 5));

    $oldRanges = old('range_start_dates')
        ? collect(old('range_start_dates'))->map(fn ($s, $idx) => [
            'start_date' => $s,
            'end_date' => old('range_end_dates.' . $idx, $s),
            'start_time' => old('range_start_times.' . $idx, $startTimeVal),
            'end_time' => old('range_end_times.' . $idx, $endTimeVal),
        ])->all()
        : (! empty($event->date_ranges) ? $event->date_ranges : [[
            'start_date' => optional($event->start_date)->format('Y-m-d') ?? now()->toDateString(),
            'end_date' => optional($event->end_date)->format('Y-m-d') ?? optional($event->start_date)->format('Y-m-d') ?? now()->toDateString(),
            'start_time' => $startTimeVal,
            'end_time' => $endTimeVal,
        ]]);

    $currentMode = old('schedule_mode', $event->schedule_mode ?: 'daily_range');
    $currentOverride = old('live_override', $event->live_override ?: 'auto');
    $currentAdRule = old('ad_display_rule', $event->ad_display_rule ?: 'pre_and_live');
    $currentPrimaryMedium = old('primary_medium', $event->primary_medium ?: 'hybrid');
@endphp

<div class="max-w-5xl mx-auto space-y-5">

    {{-- Barra superior con resumen --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-2xl bg-gradient-to-r from-[#094A1B] to-[#0E6826] text-white p-5 shadow-md">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/15 text-[#FFDA65] text-[10px] font-extrabold uppercase tracking-wider mb-1">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                <span>{{ $isEdit ? 'Editando evento' : 'Asistente de creación' }}</span>
            </div>
            <h2 class="text-lg sm:text-xl font-black text-white leading-tight">
                {{ $isEdit ? $event->title : 'Configurar Evento Especial' }}
            </h2>
            <p class="text-xs text-emerald-100/90 mt-0.5">
                Completa los 4 bloques esenciales. El sistema evita automáticamente cruces de horario con otros eventos publicados.
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            @if ($isEdit && $event->slug)
                <a href="{{ route('events.show', $event->slug) }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-white/15 hover:bg-white/25 text-white border border-white/25 transition">
                    <i class="fa-solid fa-eye"></i>
                    <span>Ver en web</span>
                </a>
            @endif
            <a href="{{ route('admin.events.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#FFDA65] hover:bg-[#F5C842] text-[#094A1B] transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Listado</span>
            </a>
        </div>
    </div>

    <form id="specialEventForm"
          method="POST"
          action="{{ $isEdit ? route('admin.events.update', $event) : route('admin.events.store') }}"
          enctype="multipart/form-data"
          class="space-y-5">
        @csrf
        <input type="hidden" id="evMediumHidden" name="primary_medium" value="{{ $currentPrimaryMedium }}">

        {{-- PASO 1: QUÉ ES EL EVENTO --}}
        <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4 shadow-xs">
            <div class="flex items-center gap-3 border-b border-slate-200 dark:border-slate-800 pb-3">
                <span class="w-7 h-7 rounded-full bg-[#0E6826] text-[#FFDA65] text-xs font-black flex items-center justify-center shrink-0">1</span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">¿Qué evento vamos a realizar?</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Nombre público, tipo de convocatoria y quiénes dirigen o predican.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2 space-y-1">
                    <label for="evTitle" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Nombre del evento *</label>
                    <input id="evTitle" type="text" name="title" required
                           value="{{ old('title', $event->title) }}"
                           placeholder="Ej. La Navidad: una celebración de Guerra Espiritual..."
                           class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                </div>

                <div class="space-y-1">
                    <label for="evType" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Categoría *</label>
                    <select id="evType" name="event_type"
                            class="w-full px-3 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                        @foreach (\App\Models\SpecialEvent::EVENT_TYPES as $key => $label)
                            <option value="{{ $key }}" @selected(old('event_type', $event->event_type) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label for="evSubtitle" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Frase corta o subtítulo (opcional)</label>
                    <input id="evSubtitle" type="text" name="subtitle"
                           value="{{ old('subtitle', $event->subtitle) }}"
                           placeholder="Ej. Noches de alabanza, Palabra e intercesión"
                           class="w-full px-3.5 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                </div>

                <div class="space-y-1">
                    <label for="evLocation" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Lugar o modalidad breve</label>
                    <input id="evLocation" type="text" name="location_text"
                           value="{{ old('location_text', $event->location_text) }}"
                           placeholder="Ej. Virtual · Emisora ECCA y Google Meet"
                           class="w-full px-3.5 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                </div>
            </div>

            <div class="space-y-1">
                <label for="evDescription" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Mensaje de invitación / descripción</label>
                <textarea id="evDescription" name="description" rows="3"
                          placeholder="Invitación para los hermanos, qué temas se tratarán y cómo prepararse..."
                          class="w-full px-3.5 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">{{ old('description', $event->description) }}</textarea>
            </div>

            {{-- Hosts --}}
            <div class="space-y-2 pt-1">
                <div class="flex items-center justify-between">
                    <label class="text-xs font-bold text-slate-700 dark:text-slate-200">Anfitrión(es) o predicadores</label>
                    <button type="button" id="addHostRowBtn"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-300 hover:bg-emerald-200 transition cursor-pointer">
                        <i class="fa-solid fa-plus"></i>
                        <span>Añadir otro</span>
                    </button>
                </div>
                <div id="hostsContainer" class="space-y-2">
                    @foreach ($oldHosts as $host)
                        <div data-host-row class="flex flex-col sm:flex-row gap-2">
                            <input type="text" name="host_names[]" value="{{ $host['name'] ?? '' }}"
                                   placeholder="Nombre (ej. Pastor / Ministerio)"
                                   class="flex-1 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                            <input type="text" name="host_roles[]" value="{{ $host['role'] ?? 'Anfitrión' }}"
                                   placeholder="Rol (ej. Predicador)"
                                   class="sm:w-44 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                            <button type="button" data-remove-row
                                    class="px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 border border-slate-200 dark:border-slate-700 cursor-pointer shrink-0">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- PASO 2: FECHAS, HORAS Y ESTADO EN VIVO --}}
        <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 dark:border-slate-800 pb-3">
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-full bg-[#0E6826] text-[#FFDA65] text-xs font-black flex items-center justify-center shrink-0">2</span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">¿Cuándo se transmite?</h3>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Hora local de Colombia ({{ config('app.timezone', 'America/Bogota') }}).</p>
                    </div>
                </div>

                {{-- Predicción en vivo de estado --}}
                <div id="liveStatusPreviewBadge" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-extrabold bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-[#FFDA65]">
                    <i class="fa-regular fa-clock"></i>
                    <span id="liveStatusPreviewText">Evaluando horario…</span>
                </div>
            </div>

            {{-- Tarjetas visuales de tipo de horario --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                <label class="p-3 rounded-xl border cursor-pointer transition flex items-start gap-2.5 {{ $currentMode === 'daily_range' ? 'border-[#0E6826] bg-emerald-50/70 dark:bg-emerald-950/30' : 'border-slate-200 dark:border-slate-800' }}" data-mode-card="daily_range">
                    <input type="radio" name="schedule_mode" value="daily_range" @checked($currentMode === 'daily_range') class="mt-0.5 text-[#0E6826]">
                    <div>
                        <div class="text-xs font-extrabold text-slate-900 dark:text-white">Rangos de fechas</div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400">Uno o varios rangos de días con horario</div>
                    </div>
                </label>

                <label class="p-3 rounded-xl border cursor-pointer transition flex items-start gap-2.5 {{ $currentMode === 'single' ? 'border-[#0E6826] bg-emerald-50/70 dark:bg-emerald-950/30' : 'border-slate-200 dark:border-slate-800' }}" data-mode-card="single">
                    <input type="radio" name="schedule_mode" value="single" @checked($currentMode === 'single') class="mt-0.5 text-[#0E6826]">
                    <div>
                        <div class="text-xs font-extrabold text-slate-900 dark:text-white">Un solo día / Vigilia</div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400">Una fecha con hora inicio y fin</div>
                    </div>
                </label>

                <label class="p-3 rounded-xl border cursor-pointer transition flex items-start gap-2.5 {{ $currentMode === 'custom_sessions' ? 'border-[#0E6826] bg-emerald-50/70 dark:bg-emerald-950/30' : 'border-slate-200 dark:border-slate-800' }}" data-mode-card="custom_sessions">
                    <input type="radio" name="schedule_mode" value="custom_sessions" @checked($currentMode === 'custom_sessions') class="mt-0.5 text-[#0E6826]">
                    <div>
                        <div class="text-xs font-extrabold text-slate-900 dark:text-white">Fechas sueltas</div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400">Varios días con horas distintas</div>
                    </div>
                </label>
            </div>

            {{-- Campos para daily_range (múltiples rangos de fechas) --}}
            <div id="multiRangesBlock" class="space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Rangos de fechas y franja horaria</span>
                    <button type="button" id="addRangeRowBtn"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-300 hover:bg-emerald-200 transition cursor-pointer">
                        <i class="fa-solid fa-plus"></i>
                        <span>Agregar otro rango de fechas</span>
                    </button>
                </div>

                <div id="rangesContainer" class="space-y-2.5">
                    @foreach ($oldRanges as $r)
                        <div data-range-row class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end p-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/50">
                            <div class="sm:col-span-3 space-y-1">
                                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">Desde el día *</label>
                                <input type="date" name="range_start_dates[]" value="{{ $r['start_date'] ?? '' }}"
                                       class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                            </div>
                            <div class="sm:col-span-3 space-y-1">
                                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">Hasta el día *</label>
                                <input type="date" name="range_end_dates[]" value="{{ $r['end_date'] ?? '' }}"
                                       class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                            </div>
                            <div class="sm:col-span-2 space-y-1">
                                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">Hora inicio *</label>
                                <input type="time" name="range_start_times[]" value="{{ substr((string) ($r['start_time'] ?? '19:00'), 0, 5) }}"
                                       class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                            </div>
                            <div class="sm:col-span-3 space-y-1">
                                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">Hora fin *</label>
                                <input type="time" name="range_end_times[]" value="{{ substr((string) ($r['end_time'] ?? '20:00'), 0, 5) }}"
                                       class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                            </div>
                            <div class="sm:col-span-1 flex justify-end">
                                <button type="button" data-remove-row title="Eliminar este rango"
                                        class="w-full sm:w-auto px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 border border-slate-200 dark:border-slate-700 cursor-pointer">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Campos para single (un solo día) --}}
            <div id="standardScheduleBlock" class="hidden grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="space-y-1">
                    <label for="evStartDate" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Día del evento *</label>
                    <input id="evStartDate" type="date" name="start_date"
                           value="{{ old('start_date', optional($event->start_date)->format('Y-m-d')) }}"
                           class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                </div>
                <div class="space-y-1">
                    <label for="evStartTime" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Hora inicio *</label>
                    <input id="evStartTime" type="time" name="daily_start_time" value="{{ $startTimeVal }}"
                           class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                </div>
                <div class="space-y-1">
                    <label for="evEndTime" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Hora fin *</label>
                    <input id="evEndTime" type="time" name="daily_end_time" value="{{ $endTimeVal }}"
                           class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                </div>
            </div>

            {{-- Campos para custom_sessions --}}
            <div id="customSessionsBlock" class="hidden space-y-2.5 pt-1">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Lista de sesiones</span>
                    <button type="button" id="addSessionRowBtn"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-300 hover:bg-emerald-200 transition cursor-pointer">
                        <i class="fa-solid fa-plus"></i>
                        <span>Agregar fecha</span>
                    </button>
                </div>
                <div id="sessionsContainer" class="space-y-2">
                    @foreach ($oldSessions as $sess)
                        <div data-session-row class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                            <input type="date" name="session_dates[]" value="{{ $sess['date'] ?? '' }}"
                                   class="sm:col-span-3 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                            <input type="time" name="session_starts[]" value="{{ substr((string) ($sess['start_time'] ?? '19:00'), 0, 5) }}"
                                   class="sm:col-span-2 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                            <input type="time" name="session_ends[]" value="{{ substr((string) ($sess['end_time'] ?? '20:00'), 0, 5) }}"
                                   class="sm:col-span-2 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                            <input type="text" name="session_topics[]" value="{{ $sess['topic'] ?? '' }}" placeholder="Tema del día (opcional)"
                                   class="sm:col-span-4 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                            <button type="button" data-remove-row
                                    class="sm:col-span-1 px-2.5 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 border border-slate-200 dark:border-slate-700 cursor-pointer">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Modo de estado EN VIVO (tarjetas claras para evitar errores) --}}
            <div class="pt-2 space-y-2">
                <span class="block text-xs font-bold text-slate-700 dark:text-slate-200">Control de etiqueta "EN VIVO"</span>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <label class="p-3 rounded-xl border cursor-pointer transition flex items-start gap-2.5 {{ $currentOverride === 'auto' ? 'border-[#0E6826] bg-emerald-50/70 dark:bg-emerald-950/30' : 'border-slate-200 dark:border-slate-800' }}" data-override-card="auto">
                        <input type="radio" name="live_override" value="auto" @checked($currentOverride === 'auto') class="mt-0.5 text-[#0E6826]">
                        <div>
                            <div class="text-xs font-extrabold text-slate-900 dark:text-white">Automático (Recomendado)</div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400">Solo muestra "EN VIVO" dentro de la hora del evento</div>
                        </div>
                    </label>

                    <label class="p-3 rounded-xl border cursor-pointer transition flex items-start gap-2.5 {{ $currentOverride === 'force_live' ? 'border-rose-500 bg-rose-50/70 dark:bg-rose-950/30' : 'border-slate-200 dark:border-slate-800' }}" data-override-card="force_live">
                        <input type="radio" name="live_override" value="force_live" @checked($currentOverride === 'force_live') class="mt-0.5 text-rose-600">
                        <div>
                            <div class="text-xs font-extrabold text-rose-700 dark:text-rose-300">Forzar EN VIVO ahora</div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400">Ignora el reloj y marca que ya empezó</div>
                        </div>
                    </label>

                    <label class="p-3 rounded-xl border cursor-pointer transition flex items-start gap-2.5 {{ $currentOverride === 'paused' ? 'border-amber-500 bg-amber-50/70 dark:bg-amber-950/30' : 'border-slate-200 dark:border-slate-800' }}" data-override-card="paused">
                        <input type="radio" name="live_override" value="paused" @checked($currentOverride === 'paused') class="mt-0.5 text-amber-600">
                        <div>
                            <div class="text-xs font-extrabold text-amber-800 dark:text-[#FFDA65]">Pausado</div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400">Detiene temporalmente las cortinas</div>
                        </div>
                    </label>
                </div>
            </div>
        </section>

        {{-- PASO 3: CÓMO SE CONECTA EL PÚBLICO --}}
        <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4 shadow-xs">
            <div class="flex items-center gap-3 border-b border-slate-200 dark:border-slate-800 pb-3">
                <span class="w-7 h-7 rounded-full bg-[#0E6826] text-[#FFDA65] text-xs font-black flex items-center justify-center shrink-0">3</span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">¿Por dónde se conecta el público?</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Activa los canales disponibles para los oyentes y asistentes.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Emisora 24/7 --}}
                <div class="rounded-xl border border-emerald-200 dark:border-emerald-800/70 p-4 flex flex-col justify-between gap-2 bg-emerald-50/40 dark:bg-emerald-950/20">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input id="chkUseRadio" type="checkbox" name="use_radio" value="1" @checked(old('use_radio', $event->use_radio))
                               class="mt-0.5 w-5 h-5 rounded border-slate-300 dark:border-slate-600 text-[#0E6826]">
                        <div>
                            <div class="text-xs font-extrabold text-slate-900 dark:text-white flex items-center gap-1.5">
                                <i class="fa-solid fa-radio text-[#0E6826] dark:text-[#FFDA65]"></i>
                                <span>Radio Emancipación Cristiana Afro (Reproductor inferior)</span>
                            </div>
                            <p class="text-[11px] text-slate-600 dark:text-slate-300 mt-1 leading-relaxed">
                                No requiere enlace adicional: los visitantes escuchan el evento directo en el reproductor fijo de la parte inferior.
                            </p>
                        </div>
                    </label>
                </div>

                {{-- Google Meet --}}
                <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-4 space-y-2.5 bg-slate-50/60 dark:bg-slate-950/40">
                    <div class="flex items-center justify-between gap-2">
                        <div class="text-xs font-extrabold text-slate-900 dark:text-white flex items-center gap-1.5">
                            <i class="fa-solid fa-video text-[#0E6826] dark:text-[#FFDA65]"></i>
                            <span>Sala de Google Meet (opcional)</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <button type="button" id="fillDefaultMeetBtn"
                                    data-default-meet="{{ \App\Models\SpecialEvent::DEFAULT_MEET_URL }}"
                                    class="text-[11px] font-bold text-[#0E6826] dark:text-[#FFDA65] hover:underline cursor-pointer">
                                Usar enlace habitual
                            </button>
                            <button type="button" id="clearMeetBtn"
                                    class="text-[11px] font-semibold text-slate-400 hover:text-rose-600 cursor-pointer">
                                Quitar
                            </button>
                        </div>
                    </div>
                    <input id="evMeetUrl" type="url" name="meet_url"
                           value="{{ old('meet_url', $event->meet_url) }}"
                           placeholder="https://meet.google.com/opq-wtpj-byd"
                           class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Déjalo vacío si el evento se transmite solo por la Emisora o YouTube.</p>
                </div>
            </div>

            {{-- Opcionales: YouTube / Facebook / Grabación --}}
            <details class="rounded-xl border border-slate-200 dark:border-slate-800 p-3.5 bg-slate-50/40 dark:bg-slate-950/30">
                <summary class="text-xs font-bold text-slate-700 dark:text-slate-200 cursor-pointer select-none flex items-center gap-2">
                    <i class="fa-brands fa-youtube text-rose-600"></i>
                    <span>Agregar YouTube en Vivo, Facebook o enlace de grabación (opcional)</span>
                </summary>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-3">
                    <div class="space-y-1">
                        <label for="evYoutubeUrl" class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">YouTube Live</label>
                        <input id="evYoutubeUrl" type="url" name="youtube_url" value="{{ old('youtube_url', $event->youtube_url) }}"
                               placeholder="https://www.youtube.com/watch?v=..."
                               class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                    </div>
                    <div class="space-y-1">
                        <label for="evFacebookUrl" class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">Facebook Live</label>
                        <input id="evFacebookUrl" type="url" name="facebook_url" value="{{ old('facebook_url', $event->facebook_url) }}"
                               class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                    </div>
                    <div class="space-y-1">
                        <label for="evRecordingUrl" class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">Grabación / Replay posterior</label>
                        <input id="evRecordingUrl" type="url" name="recording_url" value="{{ old('recording_url', $event->recording_url) }}"
                               class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                    </div>
                </div>
            </details>
        </section>

        {{-- PASO 4: FLYER Y CORTINAS PUBLICITARIAS --}}
        <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 dark:border-slate-800 pb-3">
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-full bg-[#0E6826] text-[#FFDA65] text-xs font-black flex items-center justify-center shrink-0">4</span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Imagen (Flyer) y Cortinas en la Web</h3>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">En /biblia se muestra solo en el lado izquierdo. En móviles se adapta arriba sin estorbar.</p>
                    </div>
                </div>

                <label class="inline-flex items-center gap-2.5 px-3 py-2 rounded-xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50/70 dark:bg-emerald-950/30 text-xs font-bold text-slate-900 dark:text-white cursor-pointer">
                    <input type="checkbox" name="ad_enabled" value="1" @checked(old('ad_enabled', $event->ad_enabled))
                           class="w-5 h-5 rounded border-slate-300 dark:border-slate-600 text-[#0E6826]">
                    <span>Activar cortinas / anuncio</span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                {{-- Subida y vista previa del Flyer --}}
                <div class="md:col-span-5 flex gap-3 items-start">
                    <div class="w-24 aspect-[3/4] rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shrink-0 flex items-center justify-center">
                        <img id="flyerPreviewImg"
                             src="{{ $event->flyer_url ?: '' }}"
                             alt="Vista previa flyer"
                             class="w-full h-full object-cover {{ $event->flyer_url ? '' : 'hidden' }}">
                        <i id="flyerPreviewPlaceholder" class="fa-regular fa-image text-2xl text-slate-400 {{ $event->flyer_url ? 'hidden' : '' }}"></i>
                    </div>
                    <div class="space-y-1.5 min-w-0 flex-1">
                        <label for="evFlyer" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Imagen o Flyer del evento</label>
                        <input id="evFlyer" type="file" name="flyer_image" accept="image/*"
                               class="block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-[#0E6826] hover:file:bg-emerald-200 cursor-pointer">
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">JPG, PNG o WebP (se usa también en las cortinas y al compartir por WhatsApp).</p>
                    </div>
                </div>

                {{-- Cuándo mostrar las cortinas --}}
                <div class="md:col-span-7 space-y-2.5">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-200">¿Cuándo deben aparecer las cortinas en la web?</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @foreach ([
                            'pre_and_live' => ['Días previos + Evento', 'Empieza unos días antes hasta terminar'],
                            'only_live' => ['Solo durante el evento', 'Únicamente en el horario En Vivo'],
                            'always_while_published' => ['Siempre que esté publicado', 'Todo el tiempo hasta ocultarlo'],
                            'custom_window' => ['Fecha/hora personalizada', 'Elige inicio y fin del anuncio'],
                        ] as $ruleKey => [$ruleTitle, $ruleDesc])
                            <label class="p-2.5 rounded-xl border cursor-pointer transition flex items-start gap-2 {{ $currentAdRule === $ruleKey ? 'border-[#0E6826] bg-emerald-50/70 dark:bg-emerald-950/30' : 'border-slate-200 dark:border-slate-800' }}" data-adrule-card="{{ $ruleKey }}">
                                <input type="radio" name="ad_display_rule" value="{{ $ruleKey }}" @checked($currentAdRule === $ruleKey) class="mt-0.5 text-[#0E6826]">
                                <div>
                                    <div class="text-xs font-bold text-slate-900 dark:text-white">{{ $ruleTitle }}</div>
                                    <div class="text-[10px] text-slate-500 dark:text-slate-400 leading-tight">{{ $ruleDesc }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <div id="preDaysWrapper" class="pt-1 flex items-center gap-2.5">
                        <label for="evPreDays" class="text-xs font-semibold text-slate-700 dark:text-slate-200">Mostrar desde</label>
                        <input id="evPreDays" type="number" min="0" max="90" name="ad_pre_days"
                               value="{{ old('ad_pre_days', $event->ad_pre_days ?? 7) }}"
                               class="w-20 px-2.5 py-1.5 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                        <span class="text-xs text-slate-500 dark:text-slate-400">días antes del inicio</span>
                    </div>

                    <div id="customWindowWrapper" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1">
                        <div class="space-y-1">
                            <label for="evAdStart" class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">Mostrar desde</label>
                            <input id="evAdStart" type="datetime-local" name="ad_start_at"
                                   value="{{ old('ad_start_at', optional($event->ad_start_at)->format('Y-m-d\TH:i')) }}"
                                   class="w-full px-3 py-1.5 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                        </div>
                        <div class="space-y-1">
                            <label for="evAdEnd" class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">Mostrar hasta</label>
                            <input id="evAdEnd" type="datetime-local" name="ad_end_at"
                                   value="{{ old('ad_end_at', optional($event->ad_end_at)->format('Y-m-d\TH:i')) }}"
                                   class="w-full px-3 py-1.5 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Opciones avanzadas del anuncio --}}
            <details class="rounded-xl border border-slate-200 dark:border-slate-800 p-3.5 bg-slate-50/40 dark:bg-slate-950/30">
                <summary class="text-xs font-bold text-slate-700 dark:text-slate-200 cursor-pointer select-none">
                    Personalización avanzada (imágenes izquierda/derecha separadas, texto del botón y comportamiento al clic)
                </summary>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-3">
                    <div class="space-y-1">
                        <label for="evLayoutMode" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Formato en pantallas medianas/móvil</label>
                        <select id="evLayoutMode" name="ad_layout_mode" class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                            @foreach (\App\Models\SpecialEvent::AD_LAYOUT_MODES as $key => $label)
                                <option value="{{ $key }}" @selected(old('ad_layout_mode', $event->ad_layout_mode) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label for="evClickAction" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Al hacer clic en la cortina</label>
                        <select id="evClickAction" name="ad_click_action" class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                            @foreach (\App\Models\SpecialEvent::AD_CLICK_ACTIONS as $key => $label)
                                <option value="{{ $key }}" @selected(old('ad_click_action', $event->ad_click_action) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label for="evBadgeText" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Texto superior de la cortina</label>
                        <input id="evBadgeText" type="text" name="ad_badge_text" value="{{ old('ad_badge_text', $event->ad_badge_text ?? 'EVENTO ESPECIAL') }}"
                               class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                    </div>
                    <div class="space-y-1">
                        <label for="evCtaText" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Texto del botón</label>
                        <input id="evCtaText" type="text" name="ad_cta_text" value="{{ old('ad_cta_text', $event->ad_cta_text ?? 'Ver evento') }}"
                               class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                    </div>
                    <div class="space-y-1">
                        <label for="evLeftCurtain" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Cortina izquierda distinta (opcional)</label>
                        @if ($event->left_curtain_image)
                            <label class="flex items-center gap-1.5 text-[11px] text-rose-600 cursor-pointer pb-1">
                                <input type="checkbox" name="remove_left_curtain" value="1">
                                <span>Volver a usar el flyer principal</span>
                            </label>
                        @endif
                        <input id="evLeftCurtain" type="file" name="left_curtain_image" accept="image/*" class="block w-full text-xs text-slate-500">
                    </div>
                    <div class="space-y-1">
                        <label for="evRightCurtain" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Cortina derecha distinta (opcional)</label>
                        @if ($event->right_curtain_image)
                            <label class="flex items-center gap-1.5 text-[11px] text-rose-600 cursor-pointer pb-1">
                                <input type="checkbox" name="remove_right_curtain" value="1">
                                <span>Volver a tarjeta informativa / flyer</span>
                            </label>
                        @endif
                        <input id="evRightCurtain" type="file" name="right_curtain_image" accept="image/*" class="block w-full text-xs text-slate-500">
                    </div>
                </div>
            </details>
        </section>

        {{-- BARRA FINAL DE PUBLICACIÓN --}}
        <div class="sticky bottom-3 z-20 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md p-4 shadow-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <label class="inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50/70 dark:bg-emerald-950/30 text-xs font-bold text-slate-900 dark:text-white cursor-pointer">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $event->is_published))
                       class="w-5 h-5 rounded border-slate-300 dark:border-slate-600 text-[#0E6826]">
                <span>Evento publicado en el sitio web</span>
            </label>

            <div class="flex items-center gap-2.5 justify-end">
                <a href="{{ route('admin.events.index') }}"
                   class="px-4 py-2.5 rounded-xl text-xs font-semibold border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    Cancelar
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-extrabold bg-[#0E6826] hover:bg-[#094A1B] text-white shadow-sm transition cursor-pointer">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>{{ $isEdit ? 'Guardar cambios' : 'Publicar evento' }}</span>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(() => {
    function initEventForm() {
        const modeRadios = Array.from(document.querySelectorAll('input[name="schedule_mode"]'));
        const overrideRadios = Array.from(document.querySelectorAll('input[name="live_override"]'));
        const adRuleRadios = Array.from(document.querySelectorAll('input[name="ad_display_rule"]'));

        const multiRangesBlock = document.getElementById('multiRangesBlock');
        const standardBlock = document.getElementById('standardScheduleBlock');
        const customBlock = document.getElementById('customSessionsBlock');
        const preDaysWrapper = document.getElementById('preDaysWrapper');
        const customWindowWrapper = document.getElementById('customWindowWrapper');

        const startDateEl = document.getElementById('evStartDate');
        const startTimeEl = document.getElementById('evStartTime');
        const endTimeEl = document.getElementById('evEndTime');
        const previewBadge = document.getElementById('liveStatusPreviewBadge');
        const previewText = document.getElementById('liveStatusPreviewText');

        function getCheckedValue(radios, fallback) {
            const found = radios.find(r => r.checked);
            return found ? found.value : fallback;
        }

        function syncScheduleUi() {
            const mode = getCheckedValue(modeRadios, 'daily_range');
            modeRadios.forEach(r => {
                const card = r.closest('[data-mode-card]');
                if (!card) return;
                card.classList.toggle('border-[#0E6826]', r.checked);
                card.classList.toggle('bg-emerald-50/70', r.checked);
                card.classList.toggle('dark:bg-emerald-950/30', r.checked);
                card.classList.toggle('border-slate-200', !r.checked);
                card.classList.toggle('dark:border-slate-800', !r.checked);
            });
            if (multiRangesBlock) multiRangesBlock.classList.toggle('hidden', mode !== 'daily_range');
            if (standardBlock) standardBlock.classList.toggle('hidden', mode !== 'single');
            if (customBlock) customBlock.classList.toggle('hidden', mode !== 'custom_sessions');
            updateLivePreview();
        }

        function syncOverrideUi() {
            overrideRadios.forEach(r => {
                const card = r.closest('[data-override-card]');
                if (!card) return;
                card.classList.remove('border-[#0E6826]', 'bg-emerald-50/70', 'dark:bg-emerald-950/30', 'border-rose-500', 'bg-rose-50/70', 'dark:bg-rose-950/30', 'border-amber-500', 'bg-amber-50/70', 'dark:bg-amber-950/30', 'border-slate-200', 'dark:border-slate-800');
                if (r.checked) {
                    if (r.value === 'force_live') card.classList.add('border-rose-500', 'bg-rose-50/70', 'dark:bg-rose-950/30');
                    else if (r.value === 'paused') card.classList.add('border-amber-500', 'bg-amber-50/70', 'dark:bg-amber-950/30');
                    else card.classList.add('border-[#0E6826]', 'bg-emerald-50/70', 'dark:bg-emerald-950/30');
                } else {
                    card.classList.add('border-slate-200', 'dark:border-slate-800');
                }
            });
            updateLivePreview();
        }

        function syncAdRuleUi() {
            const rule = getCheckedValue(adRuleRadios, 'pre_and_live');
            adRuleRadios.forEach(r => {
                const card = r.closest('[data-adrule-card]');
                if (!card) return;
                card.classList.toggle('border-[#0E6826]', r.checked);
                card.classList.toggle('bg-emerald-50/70', r.checked);
                card.classList.toggle('dark:bg-emerald-950/30', r.checked);
                card.classList.toggle('border-slate-200', !r.checked);
                card.classList.toggle('dark:border-slate-800', !r.checked);
            });
            if (preDaysWrapper) preDaysWrapper.classList.toggle('hidden', rule !== 'pre_and_live');
            if (customWindowWrapper) customWindowWrapper.classList.toggle('hidden', rule !== 'custom_window');
        }

        function updateLivePreview() {
            if (!previewText || !previewBadge) return;
            const override = getCheckedValue(overrideRadios, 'auto');
            if (override === 'force_live') {
                previewText.textContent = 'Se mostrará: EN VIVO AHORA (Forzado)';
                previewBadge.className = 'inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-extrabold bg-rose-600 text-white';
                return;
            }
            if (override === 'paused') {
                previewText.textContent = 'Estado: Pausado manualmente';
                previewBadge.className = 'inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-extrabold bg-amber-100 text-amber-900';
                return;
            }
            const mode = getCheckedValue(modeRadios, 'daily_range');
            const now = new Date();
            const todayStr = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
            const nowTime = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');

            if (mode === 'daily_range') {
                const rows = Array.from(document.querySelectorAll('[data-range-row]'));
                let isLiveNow = false;
                for (const row of rows) {
                    const sD = row.querySelector('input[name="range_start_dates[]"]')?.value || '';
                    const eD = row.querySelector('input[name="range_end_dates[]"]')?.value || sD;
                    const sT = row.querySelector('input[name="range_start_times[]"]')?.value || '19:00';
                    const eT = row.querySelector('input[name="range_end_times[]"]')?.value || '20:00';
                    if (sD && eD && todayStr >= sD && todayStr <= eD && nowTime >= sT && nowTime < eT) {
                        isLiveNow = true;
                        break;
                    }
                }
                if (isLiveNow) {
                    previewText.textContent = 'Automático: EN VIVO ahora por horario';
                    previewBadge.className = 'inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-extrabold bg-rose-600 text-white';
                } else {
                    previewText.textContent = `Automático: ${rows.length} ${rows.length === 1 ? 'rango' : 'rangos'} configurados`;
                    previewBadge.className = 'inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-extrabold bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-[#FFDA65]';
                }
                return;
            }

            const sDate = startDateEl?.value || '';
            const sTime = startTimeEl?.value || '19:00';
            const eTime = endTimeEl?.value || '20:00';
            if (mode === 'single' && sDate && todayStr === sDate && nowTime >= sTime && nowTime < eTime) {
                previewText.textContent = 'Automático: EN VIVO ahora por horario';
                previewBadge.className = 'inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-extrabold bg-rose-600 text-white';
            } else {
                previewText.textContent = sDate ? `Automático: Programado (${sTime} – ${eTime})` : 'Automático según horario';
                previewBadge.className = 'inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-extrabold bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-[#FFDA65]';
            }
        }

        function syncMediumHidden() {
            const useRadio = document.getElementById('chkUseRadio')?.checked;
            const hasMeet = (document.getElementById('evMeetUrl')?.value || '').trim() !== '';
            const hasYt = (document.getElementById('evYoutubeUrl')?.value || '').trim() !== '';
            const hidden = document.getElementById('evMediumHidden');
            if (!hidden) return;
            const count = (useRadio ? 1 : 0) + (hasMeet ? 1 : 0) + (hasYt ? 1 : 0);
            if (count > 1) hidden.value = 'hybrid';
            else if (hasMeet) hidden.value = 'meet';
            else if (hasYt) hidden.value = 'youtube';
            else if (useRadio) hidden.value = 'radio';
            else hidden.value = 'presencial';
        }

        modeRadios.forEach(r => r.addEventListener('change', syncScheduleUi));
        overrideRadios.forEach(r => r.addEventListener('change', syncOverrideUi));
        adRuleRadios.forEach(r => r.addEventListener('change', syncAdRuleUi));
        [startDateEl, startTimeEl, endTimeEl].forEach(el => el?.addEventListener('change', updateLivePreview));
        document.getElementById('rangesContainer')?.addEventListener('change', updateLivePreview);

        document.getElementById('chkUseRadio')?.addEventListener('change', syncMediumHidden);
        document.getElementById('evMeetUrl')?.addEventListener('input', syncMediumHidden);
        document.getElementById('evYoutubeUrl')?.addEventListener('input', syncMediumHidden);
        document.getElementById('specialEventForm')?.addEventListener('submit', syncMediumHidden);

        document.getElementById('fillDefaultMeetBtn')?.addEventListener('click', (e) => {
            const url = e.currentTarget.dataset.defaultMeet;
            const input = document.getElementById('evMeetUrl');
            if (input && url) {
                input.value = url;
                syncMediumHidden();
            }
        });

        document.getElementById('clearMeetBtn')?.addEventListener('click', () => {
            const input = document.getElementById('evMeetUrl');
            if (input) {
                input.value = '';
                syncMediumHidden();
            }
        });

        document.getElementById('evFlyer')?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const img = document.getElementById('flyerPreviewImg');
            const ph = document.getElementById('flyerPreviewPlaceholder');
            if (img) {
                img.src = URL.createObjectURL(file);
                img.classList.remove('hidden');
            }
            if (ph) ph.classList.add('hidden');
        });

        const hostsContainer = document.getElementById('hostsContainer');
        document.getElementById('addHostRowBtn')?.addEventListener('click', () => {
            if (!hostsContainer) return;
            const row = document.createElement('div');
            row.setAttribute('data-host-row', '');
            row.className = 'flex flex-col sm:flex-row gap-2';
            row.innerHTML = `
                <input type="text" name="host_names[]" placeholder="Nombre (ej. Pastor / Ministerio)" class="flex-1 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                <input type="text" name="host_roles[]" value="Anfitrión" placeholder="Rol (ej. Predicador)" class="sm:w-44 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                <button type="button" data-remove-row class="px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 border border-slate-200 dark:border-slate-700 cursor-pointer shrink-0"><i class="fa-solid fa-xmark"></i></button>
            `;
            hostsContainer.appendChild(row);
        });

        const rangesContainer = document.getElementById('rangesContainer');
        document.getElementById('addRangeRowBtn')?.addEventListener('click', () => {
            if (!rangesContainer) return;
            const lastRow = rangesContainer.querySelector('[data-range-row]:last-child');
            const defStartTime = lastRow?.querySelector('input[name="range_start_times[]"]')?.value || '19:00';
            const defEndTime = lastRow?.querySelector('input[name="range_end_times[]"]')?.value || '20:00';
            const row = document.createElement('div');
            row.setAttribute('data-range-row', '');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end p-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/50';
            row.innerHTML = `
                <div class="sm:col-span-3 space-y-1">
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">Desde el día *</label>
                    <input type="date" name="range_start_dates[]" class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                </div>
                <div class="sm:col-span-3 space-y-1">
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">Hasta el día *</label>
                    <input type="date" name="range_end_dates[]" class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                </div>
                <div class="sm:col-span-2 space-y-1">
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">Hora inicio *</label>
                    <input type="time" name="range_start_times[]" value="${defStartTime}" class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                </div>
                <div class="sm:col-span-3 space-y-1">
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">Hora fin *</label>
                    <input type="time" name="range_end_times[]" value="${defEndTime}" class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                </div>
                <div class="sm:col-span-1 flex justify-end">
                    <button type="button" data-remove-row title="Eliminar este rango" class="w-full sm:w-auto px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 border border-slate-200 dark:border-slate-700 cursor-pointer"><i class="fa-solid fa-xmark"></i></button>
                </div>
            `;
            rangesContainer.appendChild(row);
            updateLivePreview();
        });

        const sessionsContainer = document.getElementById('sessionsContainer');
        document.getElementById('addSessionRowBtn')?.addEventListener('click', () => {
            if (!sessionsContainer) return;
            const row = document.createElement('div');
            row.setAttribute('data-session-row', '');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 items-center';
            row.innerHTML = `
                <input type="date" name="session_dates[]" class="sm:col-span-3 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                <input type="time" name="session_starts[]" value="19:00" class="sm:col-span-2 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                <input type="time" name="session_ends[]" value="20:00" class="sm:col-span-2 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                <input type="text" name="session_topics[]" placeholder="Tema del día (opcional)" class="sm:col-span-4 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700">
                <button type="button" data-remove-row class="sm:col-span-1 px-2.5 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 border border-slate-200 dark:border-slate-700 cursor-pointer"><i class="fa-solid fa-xmark"></i></button>
            `;
            sessionsContainer.appendChild(row);
        });

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-remove-row]');
            if (!btn) return;
            const hostRow = btn.closest('[data-host-row]');
            if (hostRow && hostsContainer && hostsContainer.querySelectorAll('[data-host-row]').length > 1) hostRow.remove();
            const rangeRow = btn.closest('[data-range-row]');
            if (rangeRow && rangesContainer && rangesContainer.querySelectorAll('[data-range-row]').length > 1) {
                rangeRow.remove();
                updateLivePreview();
            }
            const sessRow = btn.closest('[data-session-row]');
            if (sessRow && sessionsContainer && sessionsContainer.querySelectorAll('[data-session-row]').length > 1) sessRow.remove();
        });

        syncScheduleUi();
        syncOverrideUi();
        syncAdRuleUi();
        syncMediumHidden();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEventForm, { once: true });
    } else {
        initEventForm();
    }
})();
</script>
@endpush
