@extends('layouts.panel')

@section('title', 'Panel principal')
@section('pageheading', 'Panel principal')
@section('noCard', true)

@section('datatable')
<div class="space-y-6">

    {{-- ========================================================================= --}}
    {{-- 1. COCKPIT ON-AIR: AHORA SUENA (WideStream en tiempo real) + REPRODUCTOR  --}}
    {{-- ========================================================================= --}}
    <div class="relative overflow-hidden rounded-3xl bg-linear-to-r from-emerald-600 via-teal-600 to-cyan-700 text-white shadow-xl p-5 sm:p-7 border border-emerald-400/30">
        {{-- Elementos decorativos de fondo --}}
        <div class="absolute -right-16 -top-16 w-56 h-56 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute right-1/3 -bottom-10 w-48 h-48 bg-teal-400/10 rounded-full blur-2xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            {{-- Info "Ahora suena" (poblada por fetch a /api/now-playing) --}}
            <div class="flex items-start sm:items-center gap-4 sm:gap-5 flex-1 min-w-0">
                <div class="relative shrink-0">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-white shadow-lg border border-white/20">
                        <i class="fas fa-music text-2xl sm:text-3xl text-emerald-100"></i>
                    </div>
                    <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 border-2 border-white"></span>
                    </span>
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-red-500/90 text-white text-[11px] font-bold uppercase tracking-wider shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span> En Vivo
                        </span>
                        <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur-xs text-white font-medium">
                            Radio Emancipación Cristiana Afro
                        </span>
                    </div>

                    {{-- Programa en emisión (poblado por fetch a /api/now-playing -> program) --}}
                    <div id="nowProgramWrap" class="mb-2 hidden">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-amber-200 mb-0.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-microphone-lines text-[10px]"></i>
                            <span>Programa al aire</span>
                        </div>
                        <h2 id="nowProgramName" class="text-xl sm:text-2xl font-black tracking-tight text-white truncate drop-shadow-xs leading-tight">&nbsp;</h2>
                        <p id="nowProgramMeta" class="text-xs sm:text-sm text-emerald-100 mt-0.5 truncate">&nbsp;</p>
                    </div>

                    <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-100 mb-0.5">Ahora suena</div>
                    <h2 id="nowPlayingTitle" class="text-base sm:text-lg font-bold tracking-tight text-white truncate drop-shadow-xs">
                        Cargando…
                    </h2>
                    <p id="nowPlayingArtist" class="text-xs sm:text-sm text-emerald-100 mt-1 truncate">
                        &nbsp;
                    </p>
                </div>
            </div>

            {{-- Reproductor On-Air: Control nativo en vivo --}}
            <div class="flex flex-wrap items-center gap-2.5 shrink-0 lg:border-l lg:border-white/20 lg:pl-6">
                {{-- Widget de reproducción --}}
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur-md rounded-2xl px-3.5 py-2.5 border border-white/20 shadow-inner">
                    <button id="dashboardLivePlayBtn" type="button"
                            class="w-11 h-11 rounded-xl bg-white text-emerald-700 hover:bg-emerald-50 active:scale-95 flex items-center justify-center shadow-md transition-all group cursor-pointer shrink-0"
                            title="Reproducir emisión en vivo">
                        <i id="dashboardPlayIcon" class="fas fa-play text-base ml-0.5 text-emerald-700 transition-transform group-hover:scale-110"></i>
                    </button>
                    <div class="min-w-0 pr-1">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-100 flex items-center gap-1.5">
                            <span>Señal Radial</span>
                            <div id="liveEqualizer" class="flex items-end gap-0.5 h-3">
                                <span class="eq-bar eq-bar-1 w-0.5 bg-emerald-200 rounded-full h-1"></span>
                                <span class="eq-bar eq-bar-2 w-0.5 bg-emerald-200 rounded-full h-3"></span>
                                <span class="eq-bar eq-bar-3 w-0.5 bg-emerald-200 rounded-full h-2"></span>
                            </div>
                        </div>
                        <span id="dashboardLiveStatusText" class="text-xs font-semibold text-white block truncate">
                            Listo para escuchar
                        </span>
                    </div>

                    {{-- Control de volumen y mute rápido --}}
                    <div class="flex items-center gap-1.5 pl-2.5 border-l border-white/15">
                        <button id="dashboardMuteBtn" type="button" class="text-white/80 hover:text-white p-1 text-xs transition cursor-pointer" title="Silenciar / Activar audio">
                            <i id="dashboardMuteIcon" class="fas fa-volume-high"></i>
                        </button>
                        <input id="dashboardVolumeSlider" type="range" min="0" max="1" step="0.05" value="0.8"
                               class="w-14 sm:w-16 h-1 bg-white/20 rounded-lg appearance-none cursor-pointer accent-amber-300"
                               title="Volumen">
                    </div>
                </div>

                {{-- Enlace rápido a consola WideStream --}}
                <a href="{{ config('app.stream_station_url', 'https://widestream.app/') }}" target="_blank" rel="noopener noreferrer"
                   class="hidden xl:inline-flex items-center gap-1.5 px-3 py-3 rounded-2xl text-xs font-semibold bg-white/10 hover:bg-white/20 text-emerald-100 hover:text-white border border-white/20 transition shadow-inner"
                   title="Abrir consola de emisión WideStream">
                    <i class="fas fa-tower-broadcast text-[11px]"></i>
                    <span>Consola</span>
                </a>

                {{-- Elemento de audio nativo --}}
                <audio id="dashboardAudioStream" preload="none">
                    <source src="{{ $streamUrl }}" type="audio/aac">
                    @if(!empty($streamHls))
                        <source src="{{ $streamHls }}" type="application/x-mpegURL">
                    @endif
                </audio>
            </div>
        </div>

        {{-- Barra de Progreso de la pista actual (poblada por fetch) --}}
        <div id="nowPlayingProgressWrap" class="mt-4 pt-3 border-t border-white/15 hidden">
            <div class="flex items-center justify-between text-xs text-emerald-100 mb-1.5 font-medium">
                <span id="nowPlayingAlbum" class="truncate">&nbsp;</span>
                <span id="nowPlayingTime">0:00 / 0:00</span>
            </div>
            <div class="w-full h-2 bg-black/20 rounded-full overflow-hidden p-0.5">
                <div id="nowPlayingProgressBar" class="h-full bg-linear-to-r from-amber-300 to-yellow-400 rounded-full transition-all duration-1000 shadow-sm" style="width: 0%"></div>
            </div>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 1b. CULTO EN VIVO: override rápido para el domingo                        --}}
    {{-- ========================================================================= --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 sm:p-5 shadow-xs border border-slate-200/80 dark:border-slate-700/80">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-lg bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-tower-broadcast"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Culto en Vivo</div>
                    <div class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                        @switch($liveSetting->mode)
                            @case('forzar_vivo') Forzado EN VIVO @break
                            @case('forzar_oculto') Forzado oculto @break
                            @default Automático (por ventana)
                        @endswitch
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <form action="{{ route('live.admin.toggle') }}" method="POST">
                    @csrf
                    @if ($liveSetting->mode === 'forzar_vivo')
                        <button type="submit" class="inline-flex items-center rounded-lg bg-slate-200 dark:bg-slate-700 px-3.5 py-2 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-300 dark:hover:bg-slate-600 transition-colors">
                            <i class="fa-solid fa-stop mr-1.5"></i> Finalizar transmisión
                        </button>
                    @else
                        <button type="submit" class="inline-flex items-center rounded-lg bg-red-600 px-3.5 py-2 text-xs font-bold text-white hover:bg-red-700 transition-colors">
                            <i class="fa-solid fa-tower-broadcast mr-1.5"></i> Estamos EN VIVO ahora
                        </button>
                    @endif
                </form>
                <a href="{{ url('show-live') }}" class="inline-flex items-center rounded-lg border border-slate-200 dark:border-slate-700 px-3.5 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                    <i class="fa-solid fa-sliders mr-1.5"></i> Configurar
                </a>
            </div>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 2. DOCK DE ACCIONES RÁPIDAS (CENTRO DE CONTROL OPERATIVO)                --}}
    {{-- ========================================================================= --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 sm:p-5 shadow-xs border border-slate-200/80 dark:border-slate-700/80">
        <div class="flex items-center justify-between mb-3.5">
            <h3 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-2">
                <i class="fas fa-bolt text-amber-500"></i> Acciones Rápidas
            </h3>
            <span class="text-xs text-slate-400">Publicación directa de contenido</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            {{-- Crear Versículo --}}
            <a href="{{ url('show-quote') }}" class="group flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-green-50 dark:bg-slate-700/40 dark:hover:bg-green-950/30 border border-slate-200/70 hover:border-green-300 dark:border-slate-700 dark:hover:border-green-800 transition-all">
                <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                    <i class="fas fa-book-bible"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-green-700 dark:group-hover:text-green-400 truncate">Palabra de Vida</div>
                    <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">+ Nuevo versículo</div>
                </div>
            </a>

            {{-- Subir Culto con IA --}}
            <a href="{{ url('show-worship') }}" class="group flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-amber-50 dark:bg-slate-700/40 dark:hover:bg-amber-950/30 border border-slate-200/70 hover:border-amber-300 dark:border-slate-700 dark:hover:border-amber-800 transition-all">
                <div class="w-10 h-10 rounded-lg bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                    <i class="fas fa-church"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-amber-700 dark:group-hover:text-amber-400 truncate">Culto Dominical</div>
                    <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">+ Audio con IA</div>
                </div>
            </a>

            {{-- Biblioteca Digital --}}
            <a href="{{ url('show-library') }}" class="group flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-teal-50 dark:bg-slate-700/40 dark:hover:bg-teal-950/30 border border-slate-200/70 hover:border-teal-300 dark:border-slate-700 dark:hover:border-teal-800 transition-all">
                <div class="w-10 h-10 rounded-lg bg-teal-100 dark:bg-teal-900/40 text-teal-700 dark:text-teal-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-teal-700 dark:group-hover:text-teal-400 truncate">Biblioteca</div>
                    <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">+ Libro, audio o video</div>
                </div>
            </a>

            {{-- Redactar Noticia --}}
            <a href="{{ url('show-news') }}" class="group flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-indigo-50 dark:bg-slate-700/40 dark:hover:bg-indigo-950/30 border border-slate-200/70 hover:border-indigo-300 dark:border-slate-700 dark:hover:border-indigo-800 transition-all">
                <div class="w-10 h-10 rounded-lg bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-indigo-700 dark:group-hover:text-indigo-400 truncate">Noticia / Boletín</div>
                    <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">+ Mensaje semanal</div>
                </div>
            </a>

            {{-- Configurar Festivos / Parrilla --}}
            <a href="{{ url('holiday-schedule') }}" class="group flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-purple-50 dark:bg-slate-700/40 dark:hover:bg-purple-950/30 border border-slate-200/70 hover:border-purple-300 dark:border-slate-700 dark:hover:border-purple-800 transition-all">
                <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                    <i class="fas fa-calendar-days"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-purple-700 dark:group-hover:text-purple-400 truncate">Días Festivos</div>
                    <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">Override de parrilla</div>
                </div>
            </a>

            {{-- Donaciones y Bre-B --}}
            @if(\App\Support\PanelAccess::can(auth()->user(), 'view-donations'))
            <a href="{{ route('admin.donations.index') }}" class="group flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-amber-50 dark:bg-slate-700/40 dark:hover:bg-amber-950/30 border border-slate-200/70 hover:border-amber-300 dark:border-slate-700 dark:hover:border-amber-800 transition-all">
                <div class="w-10 h-10 rounded-lg bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-amber-700 dark:group-hover:text-amber-400 truncate">Donaciones Bre-B</div>
                    <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                        {{ ($stats['donations_pending'] ?? 0) > 0 ? ($stats['donations_pending'] . ' por conciliar') : 'Historial y QR SHA-256' }}
                    </div>
                </div>
            </a>
            @endif
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 3. TARJETAS DE ESTADÍSTICAS INTELIGENTES (SMART KPIS)                    --}}
    {{-- ========================================================================= --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-4">
        <!-- Usuarios -->
        <div class="stat-card relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl shadow-xs hover:shadow-md border border-slate-200/80 dark:border-slate-700/80 transition-all duration-300">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-blue-500"></div>
            <div class="p-4 sm:p-5">
                <div class="flex items-center justify-between">
                    <div class="p-2.5 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-xl">
                        <i class="fas fa-users text-lg"></i>
                    </div>
                    <a href="{{ url('show-users') }}" class="text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 text-xs">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
                <div class="mt-3">
                    <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">{{ $stats['users'] ?? 0 }}</span>
                    <h4 class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-0.5">Usuarios del sistema</h4>
                </div>
                <div class="mt-2.5 pt-2.5 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
                    <span>Cuentas activas</span>
                    <span class="font-semibold text-blue-600 dark:text-blue-400">100%</span>
                </div>
            </div>
        </div>

        <!-- Versículos -->
        <div class="stat-card relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl shadow-xs hover:shadow-md border border-slate-200/80 dark:border-slate-700/80 transition-all duration-300">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-green-500"></div>
            <div class="p-4 sm:p-5">
                <div class="flex items-center justify-between">
                    <div class="p-2.5 bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-xl">
                        <i class="fas fa-book-bible text-lg"></i>
                    </div>
                    <a href="{{ url('show-quote') }}" class="text-slate-400 hover:text-green-600 dark:hover:text-green-400 text-xs">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
                <div class="mt-3">
                    <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">{{ $stats['verses'] ?? 0 }}</span>
                    <h4 class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-0.5">Palabra de vida</h4>
                </div>
                <div class="mt-2.5 pt-2.5 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
                    <span>Publicados este mes</span>
                    <span class="font-semibold text-green-600 dark:text-green-400">+{{ $smartMetrics['verses_this_month'] ?? 0 }}</span>
                </div>
            </div>
        </div>

        <!-- Cultos Dominicales -->
        <div class="stat-card relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl shadow-xs hover:shadow-md border border-slate-200/80 dark:border-slate-700/80 transition-all duration-300">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-amber-500"></div>
            <div class="p-4 sm:p-5">
                <div class="flex items-center justify-between">
                    <div class="p-2.5 bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 rounded-xl">
                        <i class="fas fa-church text-lg"></i>
                    </div>
                    <a href="{{ url('show-worship') }}" class="text-slate-400 hover:text-amber-600 dark:hover:text-amber-400 text-xs">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
                <div class="mt-3">
                    <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">{{ $stats['worships'] ?? 0 }}</span>
                    <h4 class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-0.5">Cultos grabados</h4>
                </div>
                <div class="mt-2.5 pt-2.5 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-[11px]">
                    <span class="text-slate-500 dark:text-slate-400">Procesados con IA</span>
                    <span class="inline-flex items-center gap-1 font-semibold text-amber-600 dark:text-amber-400">
                        <i class="fas fa-brain text-[10px]"></i> {{ $smartMetrics['worships_processed_ai'] ?? 0 }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Programación Radial -->
        <div class="stat-card relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl shadow-xs hover:shadow-md border border-slate-200/80 dark:border-slate-700/80 transition-all duration-300">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-purple-500"></div>
            <div class="p-4 sm:p-5">
                <div class="flex items-center justify-between">
                    <div class="p-2.5 bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 rounded-xl">
                        <i class="fas fa-clock text-lg"></i>
                    </div>
                    <a href="{{ url('show-schedule') }}" class="text-slate-400 hover:text-purple-600 dark:hover:text-purple-400 text-xs">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
                <div class="mt-3">
                    <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">{{ $stats['schedules'] ?? 0 }}</span>
                    <h4 class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-0.5">Bloques radiales</h4>
                </div>
                <div class="mt-2.5 pt-2.5 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
                    <span>Asignados hoy</span>
                    <span class="font-semibold text-purple-600 dark:text-purple-400">{{ $smartMetrics['schedules_today'] ?? 0 }} programas</span>
                </div>
            </div>
        </div>

        <!-- Biblioteca Digital -->
        <div class="stat-card relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl shadow-xs hover:shadow-md border border-slate-200/80 dark:border-slate-700/80 transition-all duration-300">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-teal-500"></div>
            <div class="p-4 sm:p-5">
                <div class="flex items-center justify-between">
                    <div class="p-2.5 bg-teal-50 dark:bg-teal-900/30 text-teal-600 dark:text-teal-400 rounded-xl">
                        <i class="fas fa-book-open text-lg"></i>
                    </div>
                    <a href="{{ url('show-library') }}" class="text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 text-xs">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
                <div class="mt-3">
                    <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">{{ $stats['library'] ?? 0 }}</span>
                    <h4 class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-0.5">Biblioteca Digital</h4>
                </div>
                <div class="mt-2.5 pt-2.5 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
                    <span>Publicados</span>
                    <span class="font-semibold text-teal-600 dark:text-teal-400">{{ $stats['library_published'] ?? 0 }} activos</span>
                </div>
            </div>
        </div>

        <!-- Noticias & Podcasts -->
        <div class="stat-card relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl shadow-xs hover:shadow-md border border-slate-200/80 dark:border-slate-700/80 transition-all duration-300">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-indigo-500"></div>
            <div class="p-4 sm:p-5">
                <div class="flex items-center justify-between">
                    <div class="p-2.5 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-xl">
                        <i class="fas fa-podcast text-lg"></i>
                    </div>
                    <a href="{{ url('show-news') }}" class="text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 text-xs">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
                <div class="mt-3">
                    <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">{{ ($stats['news'] ?? 0) + ($stats['podcasts'] ?? 0) }}</span>
                    <h4 class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-0.5">Noticias y Podcasts</h4>
                </div>
                <div class="mt-2.5 pt-2.5 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
                    <span>Podcasts: {{ $stats['podcasts'] ?? 0 }}</span>
                    <span>Noticias: {{ $stats['news'] ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Barra de Telemetría y Salud del Sistema --}}
    <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-2.5 bg-slate-100 dark:bg-slate-800/60 rounded-xl text-xs text-slate-600 dark:text-slate-400 border border-slate-200/60 dark:border-slate-700/60">
        <div class="flex items-center gap-3 flex-wrap">
            <span class="inline-flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <strong>Estado:</strong> Sistema Operativo
            </span>
            <span class="hidden sm:inline text-slate-300 dark:text-slate-600">•</span>
            <span><strong>PHP:</strong> {{ $smartMetrics['php_version'] ?? '8.4' }}</span>
            <span class="hidden sm:inline text-slate-300 dark:text-slate-600">•</span>
            <span><strong>Laravel:</strong> v{{ $smartMetrics['laravel_version'] ?? '13' }}</span>
            <span class="hidden sm:inline text-slate-300 dark:text-slate-600">•</span>
            <span><strong>Caché:</strong> {{ $smartMetrics['cache_driver'] ?? 'FILE' }}</span>
        </div>
        <div class="flex items-center gap-1.5 flex-wrap">
            @if(!empty($integrations['ga']))
                <span class="inline-flex items-center gap-1 text-[11px] px-2 py-0.5 rounded-md bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 font-medium">
                    <i class="fas fa-chart-simple"></i> GA4
                </span>
            @endif
            @if(!empty($integrations['indexnow']))
                <span class="inline-flex items-center gap-1 text-[11px] px-2 py-0.5 rounded-md bg-blue-100 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 font-medium">
                    <i class="fas fa-bolt"></i> IndexNow
                </span>
            @endif
            @if(!empty($integrations['breb']))
                <a href="{{ route('admin.donations.index') }}" class="inline-flex items-center gap-1 text-[11px] px-2 py-0.5 rounded-md bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 font-medium hover:brightness-95 transition">
                    <i class="fas fa-shield-halved"></i> Bre-B SHA-256
                </a>
            @endif
            <a href="{{ url('settings') }}" class="inline-flex items-center gap-1 text-[11px] px-2 py-0.5 rounded-md bg-slate-200/80 dark:bg-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-300 dark:hover:bg-slate-600 font-medium transition">
                <i class="fas fa-gear"></i> Diagnóstico
            </a>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 4. CENTRO DE CONTENIDO RECIENTE (TABS Y GESTIÓN)                          --}}
    {{-- ========================================================================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- COLUMNA 1: ÚLTIMOS CULTOS DOMINICALES (CON IA Y MULTIMEDIA) --}}
        <div class="card group hover:shadow-md transition-all duration-300">
            <div class="card-body p-4 sm:p-5">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2.5">
                        <div class="p-2 bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 rounded-xl">
                            <i class="fas fa-church"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white text-base">Cultos Dominicales</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Mensajes bíblicos y estado de síntesis IA</p>
                        </div>
                    </div>
                    <a href="{{ url('show-worship') }}" class="chip-brand text-xs font-semibold">
                        Ver todos <i class="fas fa-arrow-right text-[10px] ml-1"></i>
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse ($latestWorships as $w)
                    <div class="p-3.5 rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-800/40 hover:bg-white dark:hover:bg-slate-800 transition-all shadow-2xs">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <h4 class="font-bold text-sm text-slate-900 dark:text-white truncate">
                                    {{ $w->title }}
                                </h4>
                                <div class="flex items-center gap-2 mt-1 text-xs text-slate-500 dark:text-slate-400 flex-wrap">
                                    <span><i class="far fa-calendar mr-1"></i> {{ $w->broadcast ? $w->broadcast->format('d/m/Y') : 'Sin fecha' }}</span>
                                    <span>•</span>
                                    <span><i class="fas fa-user-pen mr-1"></i> {{ $w->autor ?: 'ECCA' }}</span>
                                </div>
                            </div>

                            {{-- Badge IA --}}
                            <div class="shrink-0">
                                @if($w->ai_processed)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                                        <i class="fas fa-brain text-[10px]"></i> IA Lista
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300">
                                        <i class="fas fa-hourglass-half text-[10px]"></i> Sin procesar
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Recursos multimedia --}}
                        <div class="flex items-center justify-between border-t border-slate-200/60 dark:border-slate-700/60 pt-2.5 mt-2.5">
                            <div class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                                <span class="text-[11px] font-medium mr-1">Recursos:</span>
                                @if($w->audio)
                                    <span class="w-6 h-6 rounded-md bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center" title="Audio"><i class="fas fa-volume-up text-[10px]"></i></span>
                                @endif
                                @if($w->video || $w->urlyt)
                                    <span class="w-6 h-6 rounded-md bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 flex items-center justify-center" title="Video"><i class="fab fa-youtube text-[10px]"></i></span>
                                @endif
                                @if($w->pdfdoc)
                                    <span class="w-6 h-6 rounded-md bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 flex items-center justify-center" title="PDF"><i class="fas fa-file-pdf text-[10px]"></i></span>
                                @endif
                                @if(!$w->audio && !$w->video && !$w->urlyt && !$w->pdfdoc)
                                    <span class="text-[11px] text-slate-400">—</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-1">
                                <a href="{{ url('view-worship/'.$w->id) }}" class="btn-action btn-action-info text-xs" title="Ver culto">
                                    <i class="fas fa-eye text-xs"></i>
                                </a>
                                @if(!$w->ai_processed && $w->audio)
                                <a href="{{ url('reprocess-worship-ai/'.$w->id) }}" class="btn-action btn-action-secondary text-xs" title="Procesar audio con IA">
                                    <i class="fas fa-wand-magic-sparkles text-xs text-amber-500"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="py-10 text-center text-slate-500">
                        <i class="fas fa-church text-3xl opacity-40 mb-2"></i>
                        <p class="text-sm">Sin cultos registrados aún</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- COLUMNA 2: PALABRA DE VIDA, NOTICIAS Y PODCASTS --}}
        <div class="space-y-6">

            {{-- Últimos Versículos (Palabra de Vida) --}}
            <div class="card group hover:shadow-md transition-all duration-300">
                <div class="card-body p-4 sm:p-5">
                    <div class="flex items-center justify-between mb-3.5">
                        <div class="flex items-center gap-2.5">
                            <div class="p-2 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-xl">
                                <i class="fas fa-book-bible"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 dark:text-white text-base">Últimos Versículos</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Devocionales diarios publicados</p>
                            </div>
                        </div>
                        <a href="{{ url('show-quote') }}" class="chip-brand text-xs font-semibold">
                            Ver todos <i class="fas fa-arrow-right text-[10px] ml-1"></i>
                        </a>
                    </div>

                    <div class="space-y-2.5">
                        @forelse ($latestVerses as $v)
                        <div class="flex items-center justify-between p-2.5 rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-800/40 hover:bg-white dark:hover:bg-slate-800 transition-all">
                            <div class="flex items-center gap-3">
                                @if($v->image)
                                    <img src="{{ asset('images/bible/'.$v->image) }}" alt="" class="w-10 h-10 rounded-lg object-cover shadow-2xs">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/40 text-green-600 flex items-center justify-center">
                                        <i class="fas fa-image text-xs"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white">
                                        {{ \Carbon\Carbon::parse($v->date)->format('d \d\e F, Y') }}
                                    </div>
                                    <span class="text-[11px] text-green-600 dark:text-green-400 font-medium">
                                        <i class="fas fa-check-circle text-[9px] mr-1"></i> Publicado
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                @if($v->video)
                                    <a href="{{ asset('documents/quote/'.$v->video) }}" target="_blank" class="px-2.5 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-lg text-xs font-semibold hover:bg-blue-200 transition-colors flex items-center gap-1">
                                        <i class="fas fa-file-pdf"></i> PDF
                                    </a>
                                @endif
                                <a href="{{ url('view-quote/'.$v->id) }}" class="btn-action btn-action-info text-xs">
                                    <i class="fas fa-eye text-xs"></i>
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="py-6 text-center text-slate-500 text-xs">Sin versículos recientes</div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Últimas Noticias & Mensajes Semanales --}}
            <div class="card group hover:shadow-md transition-all duration-300">
                <div class="card-body p-4 sm:p-5">
                    <div class="flex items-center justify-between mb-3.5">
                        <div class="flex items-center gap-2.5">
                            <div class="p-2 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-xl">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 dark:text-white text-base">Noticias y Mensajes</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Boletines y editoriales de la semana</p>
                            </div>
                        </div>
                        <a href="{{ url('show-news') }}" class="chip-brand text-xs font-semibold">
                            Ver todas <i class="fas fa-arrow-right text-[10px] ml-1"></i>
                        </a>
                    </div>

                    <div class="space-y-2.5">
                        @forelse ($latestNews as $n)
                        <div class="flex items-center justify-between p-2.5 rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-800/40 hover:bg-white dark:hover:bg-slate-800 transition-all">
                            <div class="min-w-0 flex-1 pr-3">
                                <h4 class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white truncate">{{ $n->title }}</h4>
                                <span class="text-[11px] text-slate-500 dark:text-slate-400">
                                    <i class="far fa-clock mr-1"></i> {{ $n->created_at->format('d/m/Y H:i') }}
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <a href="{{ url('view-news/'.$n->id) }}" class="btn-action btn-action-info text-xs" title="Ver">
                                    <i class="fas fa-eye text-xs"></i>
                                </a>
                                <button type="button" onclick="openDynamicEditModal('news', {{ $n->id }})" class="btn-action btn-action-secondary text-xs cursor-pointer" title="Editar">
                                    <i class="fas fa-pen text-xs"></i>
                                </button>
                            </div>
                        </div>
                        @empty
                        <div class="py-6 text-center text-slate-500 text-xs">Sin noticias publicadas</div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Biblioteca Digital Reciente --}}
            @if(isset($latestLibrary) && $latestLibrary->count() > 0)
            <div class="card group hover:shadow-md transition-all duration-300">
                <div class="card-body p-4 sm:p-5">
                    <div class="flex items-center justify-between mb-3.5">
                        <div class="flex items-center gap-2.5">
                            <div class="p-2 bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400 rounded-xl">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 dark:text-white text-base">Biblioteca Digital</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Últimos recursos incorporados</p>
                            </div>
                        </div>
                        <a href="{{ url('show-library') }}" class="chip-brand text-xs font-semibold">
                            Ver todos <i class="fas fa-arrow-right text-[10px] ml-1"></i>
                        </a>
                    </div>

                    <div class="space-y-2.5">
                        @foreach($latestLibrary as $lib)
                        <div class="flex items-center justify-between p-2.5 rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-800/40 hover:bg-white dark:hover:bg-slate-800 transition-all">
                            <div class="min-w-0 flex-1 pr-3">
                                <h4 class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white truncate">{{ $lib->title }}</h4>
                                <div class="flex items-center gap-2 text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                    <span class="uppercase font-semibold text-teal-700 dark:text-teal-400">{{ $lib->type }}</span>
                                    @if($lib->category)
                                        <span>• {{ $lib->category->name }}</span>
                                    @endif
                                    <span>• {{ $lib->published ? 'Publicado' : 'Oculto' }}</span>
                                </div>
                            </div>
                            <a href="{{ url('view-library/' . $lib->id) }}" class="btn-action btn-action-info text-xs shrink-0" title="Ver recurso">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- Podcasts Recientes --}}
            @if(isset($latestPodcasts) && $latestPodcasts->count() > 0)
            <div class="card group hover:shadow-md transition-all duration-300">
                <div class="card-body p-4 sm:p-5">
                    <div class="flex items-center justify-between mb-3.5">
                        <div class="flex items-center gap-2.5">
                            <div class="p-2 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-xl">
                                <i class="fas fa-podcast"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 dark:text-white text-base">Podcasts Recientes</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Episodios y reflexiones de audio</p>
                            </div>
                        </div>
                        <a href="{{ url('show-categories') }}" class="chip-brand text-xs font-semibold">
                            Ver todos <i class="fas fa-arrow-right text-[10px] ml-1"></i>
                        </a>
                    </div>

                    <div class="space-y-2.5">
                        @foreach ($latestPodcasts as $pod)
                        <div class="p-2.5 rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-800/40 hover:bg-white dark:hover:bg-slate-800 transition-all">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <h5 class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white truncate">{{ $pod->title }}</h5>
                                    <div class="flex items-center gap-2 text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                        @if($pod->category)
                                            <span class="px-2 py-0.2 rounded-full bg-blue-100 dark:bg-blue-950 text-blue-700 dark:text-blue-300 font-medium">{{ $pod->category->name }}</span>
                                        @endif
                                        <span><i class="far fa-clock mr-1"></i> {{ $pod->created_at ? $pod->created_at->format('d/m/Y') : '' }}</span>
                                    </div>
                                </div>
                                @if($pod->audio_file)
                                <a href="{{ asset('audio/'.$pod->audio_file) }}" target="_blank" class="px-2.5 py-1 bg-slate-200 hover:bg-blue-100 dark:bg-slate-700 dark:hover:bg-blue-950 text-slate-700 dark:text-slate-200 rounded-lg text-xs font-semibold transition-colors flex items-center gap-1">
                                    <i class="fas fa-play text-[10px]"></i> Audio
                                </a>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>

</div>
@endsection

@push('scripts')
<style>
@keyframes eqDance1 { 0%, 100% { height: 4px; } 50% { height: 12px; } }
@keyframes eqDance2 { 0%, 100% { height: 12px; } 50% { height: 4px; } }
@keyframes eqDance3 { 0%, 100% { height: 6px; } 50% { height: 11px; } }
.eq-playing .eq-bar-1 { animation: eqDance1 0.7s infinite ease-in-out !important; }
.eq-playing .eq-bar-2 { animation: eqDance2 0.5s infinite ease-in-out !important; }
.eq-playing .eq-bar-3 { animation: eqDance3 0.6s infinite ease-in-out !important; }
</style>
<script>
(function() {
    // =========================================================================
    // 1. "AHORA SUENA" EN TIEMPO REAL (endpoint proxy /api/now-playing)
    // =========================================================================
    function fmtTime(seconds) {
        seconds = Math.max(0, Math.floor(seconds || 0));
        const m = Math.floor(seconds / 60);
        const s = seconds % 60;
        return m + ':' + (s < 10 ? '0' : '') + s;
    }

    function renderProgram(program) {
        const wrapEl = document.getElementById('nowProgramWrap');
        const nameEl = document.getElementById('nowProgramName');
        const metaEl = document.getElementById('nowProgramMeta');
        if (!wrapEl || !nameEl || !metaEl) return;

        if (!program || !program.name) {
            wrapEl.classList.add('hidden');
            return;
        }

        nameEl.textContent = program.name;

        // Línea secundaria: presentador + tema (lo que esté disponible).
        const parts = [];
        if (program.host_name) {
            const role = program.host_role ? program.host_role : 'Conduce';
            parts.push(role + ': ' + program.host_name);
        }
        if (program.theme) parts.push(program.theme);
        metaEl.textContent = parts.join('  ·  ') || '\u00A0';

        wrapEl.classList.remove('hidden');
    }

    function renderNowPlaying(data) {
        const titleEl   = document.getElementById('nowPlayingTitle');
        const artistEl  = document.getElementById('nowPlayingArtist');
        const albumEl   = document.getElementById('nowPlayingAlbum');
        const timeEl    = document.getElementById('nowPlayingTime');
        const barEl     = document.getElementById('nowPlayingProgressBar');
        const wrapEl    = document.getElementById('nowPlayingProgressWrap');
        if (!titleEl) return;

        // El programa es independiente de que haya pista con metadatos.
        renderProgram(data ? data.program : null);

        if (!data || data.playing === false || !data.title) {
            titleEl.textContent = 'Música y alabanza continua';
            artistEl.textContent = 'Transmisión 24/7';
            if (wrapEl) wrapEl.classList.add('hidden');
            return;
        }

        titleEl.textContent  = data.title;
        artistEl.textContent = data.artist || '';

        const dur = Number(data.duration) || 0;
        const elapsed = Number(data.elapsed_seconds) || 0;
        if (dur > 0 && wrapEl) {
            wrapEl.classList.remove('hidden');
            if (albumEl) albumEl.textContent = data.album || '';
            if (timeEl)  timeEl.textContent = fmtTime(elapsed) + ' / ' + fmtTime(dur);
            if (barEl)   barEl.style.width = Math.min(100, Math.round((elapsed / dur) * 100)) + '%';
        } else if (wrapEl) {
            wrapEl.classList.add('hidden');
        }
    }

    function fetchNowPlaying() {
        fetch('{{ url('api/now-playing') }}', { headers: { 'Accept': 'application/json' } })
            .then(r => r.ok ? r.json() : null)
            .then(renderNowPlaying)
            .catch(() => { /* silencioso: no romper el dashboard si WideStream no responde */ });
    }

    fetchNowPlaying();
    // Refresca cada 15s mientras la pestaña está visible.
    const npTimer = setInterval(function() {
        if (document.visibilityState === 'visible') fetchNowPlaying();
    }, 15000);
    window.addEventListener('beforeunload', () => clearInterval(npTimer));

    // =========================================================================
    // 1b. REPRODUCTOR ON-AIR NATIVO EN TIEMPO REAL
    // =========================================================================
    const audioEl = document.getElementById('dashboardAudioStream');
    const playBtn = document.getElementById('dashboardLivePlayBtn');
    const playIcon = document.getElementById('dashboardPlayIcon');
    const statusText = document.getElementById('dashboardLiveStatusText');
    const eqContainer = document.getElementById('liveEqualizer');
    const muteBtn = document.getElementById('dashboardMuteBtn');
    const muteIcon = document.getElementById('dashboardMuteIcon');
    const volumeSlider = document.getElementById('dashboardVolumeSlider');

    if (audioEl && playBtn) {
        let isPlaying = false;
        let lastVolume = volumeSlider ? Number(volumeSlider.value) : 0.8;
        audioEl.volume = lastVolume;

        playBtn.addEventListener('click', function() {
            if (!isPlaying) {
                playBtn.disabled = true;
                if (statusText) statusText.textContent = 'Conectando…';
                if (playIcon) playIcon.className = 'fas fa-spinner fa-spin text-base text-emerald-700';

                // Recargar con timestamp para evitar chunks retrasados de stream
                const baseSrc = '{{ $streamUrl }}';
                audioEl.src = baseSrc + (baseSrc.includes('?') ? '&' : '?') + 't=' + Date.now();
                audioEl.load();

                audioEl.play().then(() => {
                    isPlaying = true;
                    playBtn.disabled = false;
                    if (playIcon) playIcon.className = 'fas fa-pause text-base text-emerald-700';
                    if (statusText) statusText.textContent = 'En vivo (Al aire)';
                    if (eqContainer) eqContainer.classList.add('eq-playing');
                }).catch(err => {
                    console.warn('Error al reproducir streaming:', err);
                    playBtn.disabled = false;
                    isPlaying = false;
                    if (playIcon) playIcon.className = 'fas fa-play text-base ml-0.5 text-emerald-700';
                    if (statusText) statusText.textContent = 'Error al conectar';
                    if (eqContainer) eqContainer.classList.remove('eq-playing');
                });
            } else {
                audioEl.pause();
                audioEl.src = '';
                isPlaying = false;
                if (playIcon) playIcon.className = 'fas fa-play text-base ml-0.5 text-emerald-700';
                if (statusText) statusText.textContent = 'Pausado';
                if (eqContainer) eqContainer.classList.remove('eq-playing');
            }
        });

        audioEl.addEventListener('error', function() {
            isPlaying = false;
            playBtn.disabled = false;
            if (playIcon) playIcon.className = 'fas fa-play text-base ml-0.5 text-emerald-700';
            if (statusText) statusText.textContent = 'Señal no disponible';
            if (eqContainer) eqContainer.classList.remove('eq-playing');
        });

        if (volumeSlider) {
            volumeSlider.addEventListener('input', function() {
                const vol = Number(this.value);
                audioEl.volume = vol;
                if (vol > 0 && audioEl.muted) {
                    audioEl.muted = false;
                }
                lastVolume = vol;
                updateVolumeUI();
            });
        }

        if (muteBtn) {
            muteBtn.addEventListener('click', function() {
                audioEl.muted = !audioEl.muted;
                updateVolumeUI();
            });
        }

        function updateVolumeUI() {
            if (!muteIcon) return;
            if (audioEl.muted || audioEl.volume === 0) {
                muteIcon.className = 'fas fa-volume-xmark text-amber-300';
            } else if (audioEl.volume < 0.5) {
                muteIcon.className = 'fas fa-volume-low text-white';
            } else {
                muteIcon.className = 'fas fa-volume-high text-white';
            }
        }

        window.addEventListener('beforeunload', () => {
            if (audioEl) {
                audioEl.pause();
                audioEl.src = '';
            }
        });
    }

    // =========================================================================
    // 2. ANIMACIÓN SUAVE DE NÚMEROS KPI
    // =========================================================================
    document.querySelectorAll('.stat-card .text-2xl, .stat-card .text-3xl').forEach(stat => {
        const text = stat.textContent.trim();
        const numValue = parseInt(text.replace(/[^0-9]/g, '')) || 0;
        if (numValue > 0) {
            let current = 0;
            const step = Math.max(1, Math.floor(numValue / 20));
            const timer = setInterval(() => {
                current += step;
                if (current >= numValue) {
                    stat.textContent = numValue.toLocaleString();
                    clearInterval(timer);
                } else {
                    stat.textContent = current.toLocaleString();
                }
            }, 30);
        }
    });
})();
</script>
@endpush
