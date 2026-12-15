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
@endphp

<div class="max-w-5xl mx-auto space-y-5">

    <div class="flex items-center justify-between gap-3">
        <div>
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white">
                {{ $isEdit ? 'Editar: ' . $event->title : 'Crear Nuevo Evento Especial' }}
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">
                El sistema valida automáticamente que no existan solapamientos de horario con otros eventos publicados.
            </p>
        </div>
        <a href="{{ route('admin.events.index') }}"
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition shrink-0">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Volver al listado</span>
        </a>
    </div>

    <form method="POST"
          action="{{ $isEdit ? route('admin.events.update', $event) : route('admin.events.store') }}"
          enctype="multipart/form-data"
          class="space-y-5">
        @csrf

        {{-- 1. IDENTIDAD Y HOSTS --}}
        <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4 shadow-xs">
            <h3 class="text-sm font-extrabold text-[#0E6826] dark:text-[#FFDA65] flex items-center gap-2 border-b border-slate-200 dark:border-slate-800 pb-2.5">
                <i class="fa-solid fa-bullhorn"></i>
                <span>1. Información del Evento y Hosts</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2 space-y-1">
                    <label for="evTitle" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Título del evento *</label>
                    <input id="evTitle" type="text" name="title" required
                           value="{{ old('title', $event->title) }}"
                           placeholder="Ej. La Navidad: Guerra Espiritual e Identidad..."
                           class="w-full px-3.5 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-[#0E6826]/30 focus:border-[#0E6826]">
                </div>

                <div class="space-y-1">
                    <label for="evType" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Tipo de evento *</label>
                    <select id="evType" name="event_type"
                            class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                        @foreach (\App\Models\SpecialEvent::EVENT_TYPES as $key => $label)
                            <option value="{{ $key }}" @selected(old('event_type', $event->event_type) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="space-y-1">
                <label for="evSubtitle" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Subtítulo / Lema (opcional)</label>
                <input id="evSubtitle" type="text" name="subtitle"
                       value="{{ old('subtitle', $event->subtitle) }}"
                       placeholder="Ej. Jornada especial de predicación, adoración e intercesión"
                       class="w-full px-3.5 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
            </div>

            <div class="space-y-1">
                <label for="evDescription" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Descripción e invitación</label>
                <textarea id="evDescription" name="description" rows="4"
                          placeholder="Detalles de lo que se vivirá, versículos guía, recomendaciones para conectarse..."
                          class="w-full px-3.5 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">{{ old('description', $event->description) }}</textarea>
            </div>

            {{-- Repetidor de Hosts --}}
            <div class="space-y-2 pt-2">
                <div class="flex items-center justify-between">
                    <label class="text-xs font-bold text-slate-700 dark:text-slate-200">Anfitrión(es) / Predicadores / Hosts</label>
                    <button type="button" id="addHostRowBtn"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-300 hover:bg-emerald-200 transition cursor-pointer">
                        <i class="fa-solid fa-plus"></i>
                        <span>Agregar host</span>
                    </button>
                </div>
                <div id="hostsContainer" class="space-y-2">
                    @foreach ($oldHosts as $host)
                        <div data-host-row class="flex flex-col sm:flex-row gap-2">
                            <input type="text" name="host_names[]" value="{{ $host['name'] ?? '' }}"
                                   placeholder="Nombre del host o ministerio"
                                   class="flex-1 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                            <input type="text" name="host_roles[]" value="{{ $host['role'] ?? 'Anfitrión' }}"
                                   placeholder="Rol (ej. Predicador, Música)"
                                   class="sm:w-48 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                            <button type="button" data-remove-row
                                    class="px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 border border-slate-200 dark:border-slate-700 cursor-pointer shrink-0">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 2. FECHAS, HORAS Y RANGOS --}}
        <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4 shadow-xs">
            <h3 class="text-sm font-extrabold text-[#0E6826] dark:text-[#FFDA65] flex items-center gap-2 border-b border-slate-200 dark:border-slate-800 pb-2.5">
                <i class="fa-regular fa-calendar-days"></i>
                <span>2. Fechas, Horarios y Vigencia (Zona: {{ config('app.timezone', 'America/Bogota') }})</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label for="evScheduleMode" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Modalidad de horario *</label>
                    <select id="evScheduleMode" name="schedule_mode"
                            class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                        @foreach (\App\Models\SpecialEvent::SCHEDULE_MODES as $key => $label)
                            <option value="{{ $key }}" @selected(old('schedule_mode', $event->schedule_mode) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="evLiveOverride" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Control de emisión en vivo *</label>
                    <select id="evLiveOverride" name="live_override"
                            class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                        @foreach (\App\Models\SpecialEvent::LIVE_OVERRIDES as $key => $label)
                            <option value="{{ $key }}" @selected(old('live_override', $event->live_override) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Campos para single y daily_range --}}
            <div id="standardScheduleBlock" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="space-y-1">
                    <label for="evStartDate" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Fecha inicio *</label>
                    <input id="evStartDate" type="date" name="start_date"
                           value="{{ old('start_date', optional($event->start_date)->format('Y-m-d')) }}"
                           class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
                <div id="endDateWrapper" class="space-y-1">
                    <label for="evEndDate" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Fecha fin</label>
                    <input id="evEndDate" type="date" name="end_date"
                           value="{{ old('end_date', optional($event->end_date)->format('Y-m-d')) }}"
                           class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
                <div class="space-y-1">
                    <label for="evStartTime" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Hora inicio diaria *</label>
                    <input id="evStartTime" type="time" name="daily_start_time" value="{{ $startTimeVal }}"
                           class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
                <div class="space-y-1">
                    <label for="evEndTime" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Hora fin diaria *</label>
                    <input id="evEndTime" type="time" name="daily_end_time" value="{{ $endTimeVal }}"
                           class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
            </div>

            {{-- Campos para custom_sessions --}}
            <div id="customSessionsBlock" class="hidden space-y-2.5 pt-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Sesiones específicas</span>
                    <button type="button" id="addSessionRowBtn"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-300 hover:bg-emerald-200 transition cursor-pointer">
                        <i class="fa-solid fa-plus"></i>
                        <span>Agregar sesión</span>
                    </button>
                </div>
                <div id="sessionsContainer" class="space-y-2">
                    @foreach ($oldSessions as $sess)
                        <div data-session-row class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                            <input type="date" name="session_dates[]" value="{{ $sess['date'] ?? '' }}"
                                   class="sm:col-span-3 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                            <input type="time" name="session_starts[]" value="{{ substr((string) ($sess['start_time'] ?? '19:00'), 0, 5) }}"
                                   class="sm:col-span-2 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                            <input type="time" name="session_ends[]" value="{{ substr((string) ($sess['end_time'] ?? '20:00'), 0, 5) }}"
                                   class="sm:col-span-2 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                            <input type="text" name="session_topics[]" value="{{ $sess['topic'] ?? '' }}" placeholder="Tema o nota opcional"
                                   class="sm:col-span-4 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                            <button type="button" data-remove-row
                                    class="sm:col-span-1 px-2.5 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 border border-slate-200 dark:border-slate-700 cursor-pointer">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 3. MEDIOS DE EMISIÓN --}}
        <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4 shadow-xs">
            <h3 class="text-sm font-extrabold text-[#0E6826] dark:text-[#FFDA65] flex items-center gap-2 border-b border-slate-200 dark:border-slate-800 pb-2.5">
                <i class="fa-solid fa-tower-broadcast"></i>
                <span>3. Medios de Emisión y Enlaces Públicos</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label for="evMedium" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Medio principal *</label>
                    <select id="evMedium" name="primary_medium"
                            class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                        @foreach (\App\Models\SpecialEvent::MEDIUMS as $key => $label)
                            <option value="{{ $key }}" @selected(old('primary_medium', $event->primary_medium) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end pb-1">
                    <label class="flex items-center gap-2.5 p-2.5 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-950/60 cursor-pointer">
                        <input type="checkbox" name="use_radio" value="1" @checked(old('use_radio', $event->use_radio))
                               class="w-5 h-5 rounded border-slate-300 dark:border-slate-600 text-[#0E6826] focus:ring-[#0E6826]">
                        <span class="text-xs font-bold text-slate-800 dark:text-slate-100">
                            Transmitido en vivo por la Emisora Tez Brillante 24/7
                        </span>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label for="evMeetUrl" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Enlace de Google Meet (público)</label>
                    <input id="evMeetUrl" type="url" name="meet_url"
                           value="{{ old('meet_url', $event->meet_url) }}"
                           placeholder="https://meet.google.com/opq-wtpj-byd"
                           class="w-full px-3.5 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>

                <div class="space-y-1">
                    <label for="evYoutubeUrl" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Enlace de YouTube en Vivo (opcional)</label>
                    <input id="evYoutubeUrl" type="url" name="youtube_url"
                           value="{{ old('youtube_url', $event->youtube_url) }}"
                           placeholder="https://www.youtube.com/watch?v=..."
                           class="w-full px-3.5 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>

                <div class="space-y-1">
                    <label for="evRadioNote" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Nota para oyentes de la Emisora 24/7</label>
                    <input id="evRadioNote" type="text" name="radio_note"
                           value="{{ old('radio_note', $event->radio_note) }}"
                           placeholder="Ej. Escúchalo en el reproductor inferior o entra a Google Meet"
                           class="w-full px-3.5 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>

                <div class="space-y-1">
                    <label for="evLocation" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Lugar físico o modalidad</label>
                    <input id="evLocation" type="text" name="location_text"
                           value="{{ old('location_text', $event->location_text) }}"
                           placeholder="Ej. Virtual · Emisora ECCA & Google Meet / Sede Principal"
                           class="w-full px-3.5 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>

                <div class="space-y-1">
                    <label for="evFacebookUrl" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Facebook Live (opcional)</label>
                    <input id="evFacebookUrl" type="url" name="facebook_url"
                           value="{{ old('facebook_url', $event->facebook_url) }}"
                           class="w-full px-3.5 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>

                <div class="space-y-1">
                    <label for="evRecordingUrl" class="block text-xs font-bold text-slate-700 dark:text-slate-200">URL de Grabación / Replay (opcional)</label>
                    <input id="evRecordingUrl" type="url" name="recording_url"
                           value="{{ old('recording_url', $event->recording_url) }}"
                           class="w-full px-3.5 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
            </div>
        </section>

        {{-- 4. FLYERS, CORTINAS LATERALES Y REGLAS DEL ANUNCIO --}}
        <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-4 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 dark:border-slate-800 pb-2.5">
                <h3 class="text-sm font-extrabold text-[#0E6826] dark:text-[#FFDA65] flex items-center gap-2">
                    <i class="fa-solid fa-panorama"></i>
                    <span>4. Cortinas Publicitarias y Adaptación Responsive</span>
                </h3>
                <label class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50/70 dark:bg-emerald-950/30 text-xs font-bold text-slate-800 dark:text-slate-100 cursor-pointer">
                    <input type="checkbox" name="ad_enabled" value="1" @checked(old('ad_enabled', $event->ad_enabled))
                           class="w-5 h-5 rounded border-slate-300 dark:border-slate-600 text-[#0E6826] focus:ring-[#0E6826]">
                    <span>Mostrar cortinas / anuncio en el sitio público</span>
                </label>
            </div>

            <div class="rounded-xl border border-emerald-200 dark:border-emerald-900 bg-emerald-50/70 dark:bg-emerald-950/30 p-3 text-xs text-emerald-900 dark:text-emerald-200 flex items-start gap-2.5">
                <i class="fa-solid fa-circle-info mt-0.5 text-[#0E6826] dark:text-[#FFDA65]"></i>
                <span>
                    En monitores amplios se muestran las cortinas en las zonas blancas laterales (en <strong>/biblia</strong> solo en el lado izquierdo para no cubrir tus herramientas de lectura). En portátiles y celulares se adapta automáticamente en cinta/tarjeta responsive por encima del reproductor de radio.
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="space-y-1.5">
                    <label for="evFlyer" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Flyer principal *</label>
                    @if ($event->flyer_url)
                        <img src="{{ $event->flyer_url }}" alt="Flyer actual" class="w-28 h-36 object-cover rounded-xl border border-slate-200 dark:border-slate-700">
                    @endif
                    <input id="evFlyer" type="file" name="flyer_image" accept="image/*"
                           class="block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-[#0E6826] hover:file:bg-emerald-100">
                </div>

                <div class="space-y-1.5">
                    <label for="evLeftCurtain" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Cortina izquierda personalizada (opcional)</label>
                    @if ($event->left_curtain_image)
                        <img src="{{ asset($event->left_curtain_image) }}" alt="Cortina izquierda" class="w-28 h-36 object-cover rounded-xl border border-slate-200 dark:border-slate-700">
                        <label class="flex items-center gap-1.5 text-[11px] text-rose-600 cursor-pointer">
                            <input type="checkbox" name="remove_left_curtain" value="1">
                            <span>Usar flyer principal</span>
                        </label>
                    @endif
                    <input id="evLeftCurtain" type="file" name="left_curtain_image" accept="image/*"
                           class="block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-50 file:text-amber-900 hover:file:bg-amber-100">
                    <p class="text-[11px] text-slate-400">Si la dejas vacía, se usa el flyer principal.</p>
                </div>

                <div class="space-y-1.5">
                    <label for="evRightCurtain" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Cortina derecha personalizada (opcional)</label>
                    @if ($event->right_curtain_image)
                        <img src="{{ asset($event->right_curtain_image) }}" alt="Cortina derecha" class="w-28 h-36 object-cover rounded-xl border border-slate-200 dark:border-slate-700">
                        <label class="flex items-center gap-1.5 text-[11px] text-rose-600 cursor-pointer">
                            <input type="checkbox" name="remove_right_curtain" value="1">
                            <span>Usar flyer principal</span>
                        </label>
                    @endif
                    <input id="evRightCurtain" type="file" name="right_curtain_image" accept="image/*"
                           class="block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-50 file:text-amber-900 hover:file:bg-amber-100">
                    <p class="text-[11px] text-slate-400">Ocultada automáticamente en /biblia.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <div class="space-y-1">
                    <label for="evAdRule" class="block text-xs font-bold text-slate-700 dark:text-slate-200">¿En qué momentos mostrar el anuncio? *</label>
                    <select id="evAdRule" name="ad_display_rule"
                            class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                        @foreach (\App\Models\SpecialEvent::AD_DISPLAY_RULES as $key => $label)
                            <option value="{{ $key }}" @selected(old('ad_display_rule', $event->ad_display_rule) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="preDaysWrapper" class="space-y-1">
                    <label for="evPreDays" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Días de anticipación antes del evento</label>
                    <input id="evPreDays" type="number" min="0" max="90" name="ad_pre_days"
                           value="{{ old('ad_pre_days', $event->ad_pre_days ?? 7) }}"
                           class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
            </div>

            <div id="customWindowWrapper" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label for="evAdStart" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Inicio de publicación del anuncio</label>
                    <input id="evAdStart" type="datetime-local" name="ad_start_at"
                           value="{{ old('ad_start_at', optional($event->ad_start_at)->format('Y-m-d\TH:i')) }}"
                           class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
                <div class="space-y-1">
                    <label for="evAdEnd" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Fin de publicación del anuncio</label>
                    <input id="evAdEnd" type="datetime-local" name="ad_end_at"
                           value="{{ old('ad_end_at', optional($event->ad_end_at)->format('Y-m-d\TH:i')) }}"
                           class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label for="evLayoutMode" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Formato visual</label>
                    <select id="evLayoutMode" name="ad_layout_mode"
                            class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                        @foreach (\App\Models\SpecialEvent::AD_LAYOUT_MODES as $key => $label)
                            <option value="{{ $key }}" @selected(old('ad_layout_mode', $event->ad_layout_mode) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="evClickAction" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Acción al hacer clic</label>
                    <select id="evClickAction" name="ad_click_action"
                            class="w-full px-3 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                        @foreach (\App\Models\SpecialEvent::AD_CLICK_ACTIONS as $key => $label)
                            <option value="{{ $key }}" @selected(old('ad_click_action', $event->ad_click_action) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="evBadgeText" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Etiqueta superior de la cortina</label>
                    <input id="evBadgeText" type="text" name="ad_badge_text"
                           value="{{ old('ad_badge_text', $event->ad_badge_text ?? 'EVENTO ESPECIAL') }}"
                           class="w-full px-3.5 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>

                <div class="space-y-1">
                    <label for="evCtaText" class="block text-xs font-bold text-slate-700 dark:text-slate-200">Texto del botón en cortina</label>
                    <input id="evCtaText" type="text" name="ad_cta_text"
                           value="{{ old('ad_cta_text', $event->ad_cta_text ?? 'Ver evento') }}"
                           class="w-full px-3.5 py-2 rounded-xl text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
            </div>
        </section>

        {{-- PUBLICACIÓN Y GUARDADO --}}
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 shadow-xs">
            <label class="inline-flex items-center gap-2.5 px-3 py-2 rounded-xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50/70 dark:bg-emerald-950/30 text-xs font-bold text-slate-800 dark:text-slate-100 cursor-pointer">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $event->is_published))
                       class="w-5 h-5 rounded border-slate-300 dark:border-slate-600 text-[#0E6826] focus:ring-[#0E6826]">
                <span>Evento publicado y visible en /eventos y cortinas</span>
            </label>

            <div class="flex items-center gap-2.5 justify-end">
                <a href="{{ route('admin.events.index') }}"
                   class="px-4 py-2.5 rounded-xl text-xs font-semibold border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    Cancelar
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-extrabold bg-[#0E6826] hover:bg-[#094A1B] text-white shadow-sm transition cursor-pointer">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>{{ $isEdit ? 'Guardar cambios' : 'Crear evento' }}</span>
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
        const modeSelect = document.getElementById('evScheduleMode');
        const standardBlock = document.getElementById('standardScheduleBlock');
        const customBlock = document.getElementById('customSessionsBlock');
        const endDateWrapper = document.getElementById('endDateWrapper');

        const adRuleSelect = document.getElementById('evAdRule');
        const preDaysWrapper = document.getElementById('preDaysWrapper');
        const customWindowWrapper = document.getElementById('customWindowWrapper');

        function syncScheduleUi() {
            const mode = modeSelect?.value || 'daily_range';
            if (standardBlock && customBlock) {
                const isCustom = mode === 'custom_sessions';
                standardBlock.classList.toggle('hidden', isCustom);
                customBlock.classList.toggle('hidden', !isCustom);
            }
            if (endDateWrapper) {
                endDateWrapper.classList.toggle('opacity-60', mode === 'single');
            }
        }

        function syncAdRuleUi() {
            const rule = adRuleSelect?.value || 'pre_and_live';
            if (preDaysWrapper) {
                preDaysWrapper.classList.toggle('hidden', rule !== 'pre_and_live');
            }
            if (customWindowWrapper) {
                customWindowWrapper.classList.toggle('hidden', rule !== 'custom_window');
            }
        }

        modeSelect?.addEventListener('change', syncScheduleUi);
        adRuleSelect?.addEventListener('change', syncAdRuleUi);
        syncScheduleUi();
        syncAdRuleUi();

        const hostsContainer = document.getElementById('hostsContainer');
        document.getElementById('addHostRowBtn')?.addEventListener('click', () => {
            if (!hostsContainer) return;
            const row = document.createElement('div');
            row.setAttribute('data-host-row', '');
            row.className = 'flex flex-col sm:flex-row gap-2';
            row.innerHTML = `
                <input type="text" name="host_names[]" placeholder="Nombre del host o ministerio"
                       class="flex-1 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                <input type="text" name="host_roles[]" value="Anfitrión" placeholder="Rol (ej. Predicador, Música)"
                       class="sm:w-48 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                <button type="button" data-remove-row class="px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 border border-slate-200 dark:border-slate-700 cursor-pointer shrink-0">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            `;
            hostsContainer.appendChild(row);
        });

        const sessionsContainer = document.getElementById('sessionsContainer');
        document.getElementById('addSessionRowBtn')?.addEventListener('click', () => {
            if (!sessionsContainer) return;
            const row = document.createElement('div');
            row.setAttribute('data-session-row', '');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 items-center';
            row.innerHTML = `
                <input type="date" name="session_dates[]" class="sm:col-span-3 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                <input type="time" name="session_starts[]" value="19:00" class="sm:col-span-2 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                <input type="time" name="session_ends[]" value="20:00" class="sm:col-span-2 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                <input type="text" name="session_topics[]" placeholder="Tema o nota opcional" class="sm:col-span-4 px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                <button type="button" data-remove-row class="sm:col-span-1 px-2.5 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 border border-slate-200 dark:border-slate-700 cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            `;
            sessionsContainer.appendChild(row);
        });

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-remove-row]');
            if (!btn) return;
            const hostRow = btn.closest('[data-host-row]');
            if (hostRow && hostsContainer && hostsContainer.querySelectorAll('[data-host-row]').length > 1) {
                hostRow.remove();
            }
            const sessRow = btn.closest('[data-session-row]');
            if (sessRow && sessionsContainer && sessionsContainer.querySelectorAll('[data-session-row]').length > 1) {
                sessRow.remove();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEventForm, { once: true });
    } else {
        initEventForm();
    }
})();
</script>
@endpush
