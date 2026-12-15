<!DOCTYPE html>
<html lang="es" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="turbo-visit-control" content="reload" />
    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0f172a" media="(prefers-color-scheme: dark)">
    <meta name="color-scheme" content="light dark">

    {{-- Favicons / manifest --}}
    <link rel="icon" href="{{ asset('images/fav/favicon.svg') }}" type="image/svg+xml" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/fav/apple-touch-icon.png') }}" />
    <link rel="manifest" href="{{ asset('images/fav/site.webmanifest') }}" />
    <title>@yield('title', 'Panel') — Emancipación Cristiana Afro</title>

    {{-- Pre-set tema (Claro / Oscuro / Sistema) y sidebar colapsado antes del primer render --}}
    <script>
      (function() {
        try {
          const mode = localStorage.getItem('theme') || 'system';
          const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
          const isDark = mode === 'dark' || (mode !== 'light' && prefersDark);
          document.documentElement.classList.toggle('dark', isDark);
          document.documentElement.dataset.themeMode = ['light', 'dark', 'system'].includes(mode) ? mode : 'system';

          const sidebarCollapsed = localStorage.getItem('sidebar_collapsed');
          if (sidebarCollapsed === '1' && window.innerWidth >= 1024) {
            document.documentElement.classList.add('sidebar-collapsed');
          }
        } catch(e) {}
      })();
    </script>

    @vite(['resources/css/dashboard.css', 'resources/js/dashboard.js'])
</head>

<body class="antialiased font-sans bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
    @php
        $panelUser = auth()->user();
        $panelUserName = $panelUser?->name ?? 'Usuario';
        $panelUserEmail = $panelUser?->email ?? '';
        $panelAvatar = $panelUser?->avatar_url ?? asset('images/logo/logo.png');
        $panelRoleName = $panelUser?->roles->first()?->name ?? 'Administrador';
        $isSuperAdmin = \App\Support\PanelAccess::isSuperAdmin($panelUser);
        $canViewWorships = \App\Support\PanelAccess::can($panelUser, 'view-worships');
        $canViewSchedules = \App\Support\PanelAccess::can($panelUser, 'view-schedules');
        $canViewVerses = \App\Support\PanelAccess::can($panelUser, 'view-verses');
        $canViewNews = \App\Support\PanelAccess::can($panelUser, 'view-news');
        $canViewUsers = \App\Support\PanelAccess::can($panelUser, 'view-users');
        $canViewRoles = \App\Support\PanelAccess::can($panelUser, 'view-roles');
        $canViewDonations = \App\Support\PanelAccess::can($panelUser, 'view-donations');
        $canManageLive = \App\Support\PanelAccess::can($panelUser, 'manage-live');
        $canViewPodcasts = \App\Support\PanelAccess::can($panelUser, 'view-podcasts') || \App\Support\PanelAccess::can($panelUser, 'view-categories');
        $canViewLibrary = \App\Support\PanelAccess::can($panelUser, 'view-library');
        $canViewSliders = \App\Support\PanelAccess::can($panelUser, 'view-sliders');
        $canManageApi = \App\Support\PanelAccess::can($panelUser, 'manage-api-clients');
        $canViewEvents = \App\Support\PanelAccess::can($panelUser, 'view-events');
        $canCreateEvents = \App\Support\PanelAccess::can($panelUser, 'create-events');

        $pendingDonationsCount = 0;
        try {
            if ($canViewDonations && \Illuminate\Support\Facades\Schema::hasTable('donations')) {
                $pendingDonationsCount = (int) \App\Models\Donation::where('status', 'pending')->count();
            }
        } catch (\Throwable) {
            $pendingDonationsCount = 0;
        }

        $panelVersionService = app(\App\Services\VersionService::class);
        $panelVersionStr = $panelVersionService->getVersion();
        $panelCommitShort = $panelVersionService->getShortCommit();
        $panelCommitUrl = $panelVersionService->getCommitUrl();

        $panelLiveActive = false;
        try {
            $panelLiveActive = (bool) app(\App\Services\LiveStreamService::class)->isLive();
        } catch (\Throwable) {
            $panelLiveActive = false;
        }
    @endphp

    <div class="panel-shell">
        {{-- Backdrop para mobile drawer --}}
        <div id="sidebar-backdrop" class="sidebar-backdrop" aria-hidden="true"></div>

        {{-- ===================================================================== --}}
        {{-- SIDEBAR ORGANIZADO POR DOMINIOS                                       --}}
        {{-- ===================================================================== --}}
        <aside id="sidebar" class="panel-sidebar transition-all duration-300 ease-in-out" aria-label="Navegación principal">

            {{-- 1. Cabecera del Sidebar --}}
            <div class="h-16 px-4 flex items-center justify-between border-b border-slate-200/80 dark:border-slate-800/80 shrink-0">
                <a href="{{ url('dashboard') }}" class="flex items-center gap-3 overflow-hidden group !m-0 !p-0 hover:!bg-transparent">
                    <div class="w-9 h-9 shrink-0 rounded-xl bg-linear-to-br from-[#0E6826] to-[#C69214] flex items-center justify-center text-white font-black text-xs shadow-md shadow-emerald-900/20 group-hover:scale-105 transition-transform">
                        ECA
                    </div>
                    <div class="sidebar-full flex flex-col min-w-0">
                        <span class="font-extrabold text-base tracking-tight text-slate-900 dark:text-white leading-tight">ECCA Panel</span>
                        <span class="text-xs font-medium text-emerald-700 dark:text-emerald-400 leading-tight">Tez Brillante</span>
                    </div>
                </a>
                <button id="closeSidebar" type="button" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-white dark:hover:bg-slate-800 transition cursor-pointer" aria-label="Cerrar menú">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            {{-- 2. Tarjeta de Usuario --}}
            <div class="p-3 border-b border-slate-200/80 dark:border-slate-800/80 shrink-0">
                <a href="{{ url('profile') }}" class="sidebar-full flex items-center gap-3 p-2 !mx-0 rounded-xl bg-slate-100/80 dark:bg-slate-900/70 border border-slate-200/70 dark:border-slate-800/80 hover:border-emerald-300 dark:hover:border-emerald-700/60 transition" title="Ver mi perfil">
                    <div class="relative shrink-0">
                        <img src="{{ $panelAvatar }}" alt="{{ $panelUserName }}" class="w-9 h-9 rounded-lg object-cover shadow-xs">
                        <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-emerald-500 border-2 border-white dark:border-slate-900 rounded-full" title="Conectado"></span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-bold text-slate-800 dark:text-slate-100 truncate">{{ $panelUserName }}</div>
                        <div class="text-[11px] font-semibold text-emerald-700 dark:text-emerald-400 uppercase tracking-wider truncate">{{ $panelRoleName }}</div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 shrink-0"></i>
                </a>

                {{-- Versión compacta (sidebar colapsado) --}}
                <a href="{{ url('profile') }}" class="sidebar-compact hidden justify-center py-1 !mx-0" title="{{ $panelUserName }} ({{ $panelRoleName }})">
                    <div class="relative">
                        <img src="{{ $panelAvatar }}" alt="{{ $panelUserName }}" class="w-9 h-9 rounded-xl object-cover shadow-xs ring-2 ring-emerald-500/40">
                        <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-emerald-500 border-2 border-white dark:border-slate-900 rounded-full"></span>
                    </div>
                </a>
            </div>

            {{-- 3. Navegación Principal --}}
            <nav class="flex-1 overflow-y-auto px-1 py-3 space-y-2" aria-label="Menú lateral">

                {{-- DOMINIO 1: PRINCIPAL --}}
                <div class="nav-group">
                    <a href="{{ url('dashboard') }}" class="nav-item group {{ request()->is('dashboard') ? 'active' : '' }}" title="Panel Principal">
                        <div class="nav-icon">
                            <i class="fa-solid fa-gauge-high"></i>
                        </div>
                        <span class="nav-text">Panel Principal</span>
                    </a>
                </div>

                {{-- DOMINIO 2: EMISIÓN & CULTOS --}}
                <div class="nav-group pt-1">
                    <button type="button" data-nav-group-toggle="emision" class="nav-section-title" aria-expanded="true">
                        <span>Emisión &amp; Cultos</span>
                        <i data-nav-group-chevron class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200"></i>
                    </button>
                    <div class="nav-section-divider"></div>

                    <div class="nav-group-items">
                        @if($canManageLive)
                        <a href="{{ url('show-live') }}" class="nav-item group {{ request()->is('show-live*') ? 'active' : '' }}" title="Culto en Vivo (Transmisión)">
                            <div class="nav-icon {{ $panelLiveActive ? '!bg-rose-100 !text-rose-600 dark:!bg-rose-950/60 dark:!text-rose-400' : '' }}">
                                <i class="fa-solid fa-tower-broadcast"></i>
                            </div>
                            <span class="nav-text">Culto en Vivo</span>
                            @if($panelLiveActive)
                                <span class="sidebar-full ml-auto inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-[9px] font-extrabold bg-rose-600 text-white uppercase tracking-wide">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                    Vivo
                                </span>
                            @endif
                        </a>
                        @endif

                        @if($canViewWorships)
                        <a href="{{ url('show-worship') }}" class="nav-item group {{ request()->is('show-worship*') || request()->is('view-worship*') ? 'active' : '' }}" title="Cultos Dominicales con IA">
                            <div class="nav-icon">
                                <i class="fa-solid fa-church"></i>
                            </div>
                            <span class="nav-text">Cultos Dominicales</span>
                        </a>
                        @endif

                        @if($canViewEvents)
                        <a href="{{ route('admin.events.index') }}" class="nav-item group {{ request()->is('show-events*') || request()->is('events/*') ? 'active' : '' }}" title="Eventos Especiales y Cortinas Publicitarias">
                            <div class="nav-icon">
                                <i class="fa-solid fa-calendar-check"></i>
                            </div>
                            <span class="nav-text">Eventos Especiales</span>
                        </a>
                        @endif

                        @if($canViewSchedules)
                        <a href="{{ url('show-schedule') }}" class="nav-item group {{ request()->is('show-schedule*') || request()->is('view-schedule*') || request()->is('import-schedule*') ? 'active' : '' }}" title="Programación de Radio">
                            <div class="nav-icon">
                                <i class="fa-solid fa-calendar-week"></i>
                            </div>
                            <span class="nav-text">Programación Radio</span>
                        </a>

                        <a href="{{ url('/holiday-schedule') }}" class="nav-item group {{ request()->is('holiday-schedule*') ? 'active' : '' }}" title="Parrilla Días Festivos">
                            <div class="nav-icon">
                                <i class="fa-solid fa-calendar-day"></i>
                            </div>
                            <span class="nav-text">Días Festivos</span>
                        </a>
                        @endif

                        @if($canViewPodcasts)
                        <a href="{{ url('show-categories') }}" class="nav-item group {{ request()->is('show-categories*') || request()->is('*-podcast*') || request()->is('*-category*') ? 'active' : '' }}" title="Podcasts & Series">
                            <div class="nav-icon">
                                <i class="fa-solid fa-podcast"></i>
                            </div>
                            <span class="nav-text">Podcasts &amp; Series</span>
                        </a>
                        @endif
                    </div>
                </div>

                {{-- DOMINIO 3: CONTENIDOS & BIBLIOTECA --}}
                <div class="nav-group pt-1">
                    <button type="button" data-nav-group-toggle="contenidos" class="nav-section-title" aria-expanded="true">
                        <span>Contenidos &amp; Biblioteca</span>
                        <i data-nav-group-chevron class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200"></i>
                    </button>
                    <div class="nav-section-divider"></div>

                    <div class="nav-group-items">
                        @if($canViewLibrary)
                        <a href="{{ url('show-library') }}" class="nav-item group {{ request()->is('show-library*') && !request()->is('show-library-categories*') || request()->is('view-library*') ? 'active' : '' }}" title="Biblioteca Digital (Libros, Videos y Audios)">
                            <div class="nav-icon">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                            <span class="nav-text">Biblioteca</span>
                        </a>

                        <a href="{{ url('show-library-categories') }}" class="nav-item group {{ request()->is('show-library-categories*') ? 'active' : '' }}" title="Categorías de Biblioteca">
                            <div class="nav-icon">
                                <i class="fa-solid fa-folder-tree"></i>
                            </div>
                            <span class="nav-text">Categorías Biblioteca</span>
                        </a>
                        @endif

                        @if($canViewVerses)
                        <a href="{{ url('show-quote') }}" class="nav-item group {{ request()->is('show-quote*') || request()->is('view-quote*') ? 'active' : '' }}" title="Palabra de Vida (Versículo Diario)">
                            <div class="nav-icon">
                                <i class="fa-solid fa-book-bible"></i>
                            </div>
                            <span class="nav-text">Palabra de Vida</span>
                        </a>
                        @endif

                        @if($canViewNews)
                        <a href="{{ url('show-news') }}" class="nav-item group {{ request()->is('show-news*') || request()->is('admin/news*') || request()->is('view-news*') ? 'active' : '' }}" title="Mensaje de la Semana / Noticias">
                            <div class="nav-icon">
                                <i class="fa-solid fa-newspaper"></i>
                            </div>
                            <span class="nav-text">Mensaje de la Semana</span>
                        </a>

                        <a href="{{ url('show-looks') }}" class="nav-item group {{ request()->is('show-looks*') ? 'active' : '' }}" title="Mirada Afro (Artículos)">
                            <div class="nav-icon">
                                <i class="fa-solid fa-earth-africa"></i>
                            </div>
                            <span class="nav-text">Mirada Afro</span>
                        </a>
                        @endif

                        @if($canViewSliders)
                        <a href="{{ url('show-slider') }}" class="nav-item group {{ request()->is('show-slider*') || request()->is('view-slider*') ? 'active' : '' }}" title="Banner Carrusel de Portada">
                            <div class="nav-icon">
                                <i class="fa-solid fa-images"></i>
                            </div>
                            <span class="nav-text">Banner Carrusel</span>
                        </a>
                        @endif

                        @if($canViewDonations)
                        <a href="{{ route('admin.donations.index') }}" class="nav-item group {{ request()->is('show-donations*') || request()->is('donations*') ? 'active' : '' }}" title="Gestión de Donaciones y Bre-B">
                            <div class="nav-icon">
                                <i class="fa-solid fa-hand-holding-heart"></i>
                            </div>
                            <span class="nav-text">Donaciones &amp; Bre-B</span>
                            @if($pendingDonationsCount > 0)
                                <span class="sidebar-full ml-auto inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-400 text-slate-950" title="Pendientes por conciliar">
                                    {{ $pendingDonationsCount }}
                                </span>
                            @endif
                        </a>
                        @endif
                    </div>
                </div>

                {{-- DOMINIO 4: ADMINISTRACIÓN & SISTEMA --}}
                <div class="nav-group pt-1">
                    <button type="button" data-nav-group-toggle="sistema" class="nav-section-title" aria-expanded="true">
                        <span>Sistema &amp; Accesos</span>
                        <i data-nav-group-chevron class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200"></i>
                    </button>
                    <div class="nav-section-divider"></div>

                    <div class="nav-group-items">
                        @if($canViewUsers)
                        <a href="{{ url('show-users') }}" class="nav-item group {{ request()->is('show-users*') || request()->is('view-user*') || request()->is('*-user*') ? 'active' : '' }}" title="Gestión de Usuarios">
                            <div class="nav-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <span class="nav-text">Usuarios</span>
                        </a>
                        @endif

                        @if($canViewRoles)
                        <a href="{{ url('show-roles') }}" class="nav-item group {{ request()->is('show-roles*') || request()->is('*-role*') ? 'active' : '' }}" title="Roles y Permisos">
                            <div class="nav-icon">
                                <i class="fa-solid fa-user-shield"></i>
                            </div>
                            <span class="nav-text">Roles &amp; Permisos</span>
                        </a>
                        @endif

                        @if($isSuperAdmin)
                        <a href="{{ route('access.control') }}" class="nav-item group {{ request()->is('access-control*') ? 'active' : '' }}" title="Control de Accesos Avanzado">
                            <div class="nav-icon">
                                <i class="fa-solid fa-user-lock"></i>
                            </div>
                            <span class="nav-text">Control de Accesos</span>
                        </a>
                        @endif

                        @if($canManageApi)
                        <a href="{{ url('show-api-clients') }}" class="nav-item group {{ request()->is('show-api-clients*') || request()->is('*api-client*') ? 'active' : '' }}" title="Claves de API (emisora)">
                            <div class="nav-icon">
                                <i class="fa-solid fa-key"></i>
                            </div>
                            <span class="nav-text">Claves de API</span>
                        </a>

                        <a href="{{ url('api-stats') }}" class="nav-item group {{ request()->is('api-stats*') ? 'active' : '' }}" title="Estadísticas de uso de la API">
                            <div class="nav-icon">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>
                            <span class="nav-text">Estadísticas API</span>
                        </a>
                        @endif

                        <a href="{{ url('settings') }}" class="nav-item group {{ request()->is('settings*') ? 'active' : '' }}" title="Configuración y Diagnóstico">
                            <div class="nav-icon">
                                <i class="fa-solid fa-gear"></i>
                            </div>
                            <span class="nav-text">Configuración</span>
                        </a>

                        <a href="{{ url('suggestions') }}" class="nav-item group {{ request()->is('suggestions*') ? 'active' : '' }}" title="Buzón de Sugerencias">
                            <div class="nav-icon">
                                <i class="fa-solid fa-comment-dots"></i>
                            </div>
                            <span class="nav-text">Sugerencias</span>
                        </a>
                    </div>
                </div>
            </nav>

            {{-- 4. Pie Fijo del Sidebar (Accesos Externos + Versión) --}}
            <div class="p-3 border-t border-slate-200/80 dark:border-slate-800/80 shrink-0 bg-slate-50/70 dark:bg-slate-900/60">
                <div class="sidebar-full grid grid-cols-3 gap-1.5">
                    <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
                       class="!m-0 flex flex-col items-center justify-center gap-1 py-2 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400 border border-transparent hover:border-slate-200 dark:hover:border-slate-700 transition"
                       title="Abrir sitio web público">
                        <i class="fa-solid fa-globe text-sm"></i>
                        <span>Web</span>
                    </a>
                    <a href="{{ config('app.stream_station_url', 'https://widestream.app/') }}" target="_blank" rel="noopener noreferrer"
                       class="!m-0 flex flex-col items-center justify-center gap-1 py-2 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-800 hover:text-indigo-600 dark:hover:text-indigo-400 border border-transparent hover:border-slate-200 dark:hover:border-slate-700 transition"
                       title="Consola WideStream">
                        <i class="fa-solid fa-radio text-sm"></i>
                        <span>WideStream</span>
                    </a>
                    <a href="{{ route('about') }}"
                       class="!m-0 flex flex-col items-center justify-center gap-1 py-2 rounded-xl text-xs font-mono font-bold text-emerald-700 dark:text-emerald-300 hover:bg-white dark:hover:bg-slate-800 border border-transparent hover:border-slate-200 dark:hover:border-slate-700 transition"
                       title="Acerca del Sistema ({{ $panelVersionStr }})">
                        <i class="fa-solid fa-code-branch text-sm"></i>
                        <span>{{ $panelVersionStr }}</span>
                    </a>
                </div>

                {{-- Versión compacta en sidebar colapsado --}}
                <div class="sidebar-compact hidden justify-center">
                    <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
                       class="!m-0 w-9 h-9 rounded-xl flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-800 transition"
                       title="Ver Sitio Web Público">
                        <i class="fa-solid fa-globe text-sm"></i>
                    </a>
                </div>
            </div>
        </aside>

        {{-- ===================================================================== --}}
        {{-- ÁREA PRINCIPAL: TOPBAR + CONTENIDO + FOOTER                           --}}
        {{-- ===================================================================== --}}
        <main class="panel-main flex flex-col min-h-screen">

            {{-- Topbar Superior Modernizado --}}
            <header class="panel-topbar">
                {{-- Izquierda: Toggle + Breadcrumb + Estado En Vivo --}}
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <button id="toggleSidebar" type="button" class="btn-topbar-toggle shrink-0" aria-label="Colapsar o expandir menú" title="Alternar menú (Ctrl+B)">
                        <i class="fa-solid fa-bars-staggered text-slate-700 dark:text-slate-300"></i>
                    </button>

                    {{-- Breadcrumb interactivo --}}
                    <nav aria-label="Ruta actual" class="flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm min-w-0">
                        <a href="{{ url('dashboard') }}" class="font-bold text-slate-500 dark:text-slate-400 hover:text-emerald-700 dark:hover:text-emerald-400 transition shrink-0">
                            Panel
                        </a>
                        <span class="text-slate-300 dark:text-slate-600 shrink-0">/</span>
                        <h1 class="font-bold text-slate-900 dark:text-white truncate max-w-[140px] sm:max-w-xs m-0 text-xs sm:text-sm">
                            @yield('pageheading', 'Panel')
                        </h1>
                    </nav>

                    {{-- Estado rápido Culto en Vivo + Radio --}}
                    <div class="hidden xl:flex items-center gap-2 ml-2 pl-3 border-l border-slate-200 dark:border-slate-700/80">
                        @if($canManageLive)
                        <a href="{{ url('show-live') }}"
                           class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold transition shadow-2xs {{ $panelLiveActive ? 'bg-rose-600 text-white hover:bg-rose-700 shadow-rose-500/25' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:bg-slate-200/80' }}"
                           title="Estado de la transmisión del Culto en Vivo">
                            <span class="relative flex h-2 w-2">
                                @if($panelLiveActive)
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                                @else
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-slate-400"></span>
                                @endif
                            </span>
                            <span>{{ $panelLiveActive ? 'CULTO EN VIVO' : 'Culto: En espera' }}</span>
                        </a>
                        @endif

                        <a href="{{ config('app.stream_station_url', 'https://widestream.app/') }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100 transition shadow-2xs"
                           title="Abrir consola WideStream (Radio 24/7)">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                            </span>
                            <span>Radio 24/7</span>
                        </a>
                    </div>
                </div>

                {{-- Derecha: Búsqueda rápida (Ctrl+K) + "+ Nuevo" + Ver Web + Apariencia + Usuario --}}
                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">

                    {{-- Botón Paleta de Comandos (Ctrl+K) --}}
                    <button id="openCommandPalette" type="button"
                            class="inline-flex items-center gap-2 h-9 px-2.5 sm:px-3 rounded-xl text-[13px] font-medium text-slate-500 dark:text-slate-400 bg-slate-100/90 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700/80 hover:bg-slate-200/70 dark:hover:bg-slate-700/80 hover:text-slate-800 dark:hover:text-white transition cursor-pointer"
                            aria-label="Ir a cualquier módulo (Ctrl+K)"
                            title="Buscar módulo o acción rápida (Ctrl+K)">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        <span class="hidden md:inline">Ir a…</span>
                        <kbd class="hidden lg:inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-mono bg-white dark:bg-slate-900 text-slate-500 border border-slate-200 dark:border-slate-700">⌘K</kbd>
                    </button>

                    {{-- Menú "+ Nuevo" --}}
                    <div class="relative">
                        <button id="quickCreateBtn" type="button"
                                class="inline-flex items-center gap-1.5 h-9 px-2.5 sm:px-3 rounded-xl text-[13px] font-bold bg-[#0E6826] hover:bg-[#0A521D] text-white shadow-xs transition cursor-pointer"
                                aria-haspopup="true" aria-expanded="false" title="Acceso directo a creación de contenido">
                            <i class="fa-solid fa-plus text-xs"></i>
                            <span class="hidden sm:inline">Nuevo</span>
                        </button>

                        <div id="quickCreateMenu" class="hidden absolute right-0 mt-2 w-60 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-2xl p-1.5 z-50" role="menu">
                            <div class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Acceso rápido a módulos</div>
                            @if($canViewVerses)
                            <a href="{{ url('show-quote') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-slate-800 transition" role="menuitem">
                                <i class="fa-solid fa-book-bible w-4 text-center text-emerald-600 dark:text-emerald-400"></i>
                                <span>Palabra de Vida</span>
                            </a>
                            @endif
                            @if($canViewWorships)
                            <a href="{{ url('show-worship') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-amber-50 dark:hover:bg-slate-800 transition" role="menuitem">
                                <i class="fa-solid fa-church w-4 text-center text-amber-600 dark:text-amber-400"></i>
                                <span>Culto Dominical</span>
                            </a>
                            @endif
                            @if($canCreateEvents)
                            <a href="{{ route('admin.events.create') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-slate-800 transition" role="menuitem">
                                <i class="fa-solid fa-calendar-plus w-4 text-center text-emerald-600 dark:text-emerald-400"></i>
                                <span>Evento Especial</span>
                            </a>
                            @endif
                            @if($canViewLibrary)
                            <a href="{{ url('show-library') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-slate-800 transition" role="menuitem">
                                <i class="fa-solid fa-book-open w-4 text-center text-emerald-600 dark:text-emerald-400"></i>
                                <span>Recurso en Biblioteca</span>
                            </a>
                            @endif
                            @if($canViewNews)
                            <a href="{{ url('show-news') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-amber-50 dark:hover:bg-slate-800 transition" role="menuitem">
                                <i class="fa-solid fa-newspaper w-4 text-center text-amber-600 dark:text-amber-400"></i>
                                <span>Mensaje de la Semana</span>
                            </a>
                            @endif
                            @if($canViewSliders)
                            <a href="{{ url('show-slider') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-slate-800 transition" role="menuitem">
                                <i class="fa-solid fa-images w-4 text-center text-emerald-600 dark:text-emerald-400"></i>
                                <span>Slide del Carrusel</span>
                            </a>
                            @endif
                            @if($canViewDonations)
                            <a href="{{ route('admin.donations.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-amber-50 dark:hover:bg-slate-800 transition" role="menuitem">
                                <i class="fa-solid fa-hand-holding-heart w-4 text-center text-amber-600 dark:text-amber-400"></i>
                                <span>Donaciones &amp; Bre-B</span>
                            </a>
                            @endif
                        </div>
                    </div>

                    {{-- Ver Web --}}
                    <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
                       class="hidden md:inline-flex items-center gap-1.5 h-9 px-3 rounded-xl text-[13px] font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700/80 transition"
                       title="Abrir sitio web público">
                        <i class="fa-solid fa-arrow-up-right-from-square text-xs text-slate-500"></i>
                        <span>Web</span>
                    </a>

                    {{-- Selector unificado de Apariencia (Claro / Oscuro / Sistema) --}}
                    <div class="relative">
                        <button id="panelThemeMenuBtn" type="button"
                                class="inline-flex items-center gap-1.5 h-9 px-2.5 rounded-xl bg-slate-100/90 dark:bg-slate-800/80 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700/80 hover:bg-slate-200/70 dark:hover:bg-slate-700/80 transition cursor-pointer"
                                aria-haspopup="true" aria-expanded="false" aria-label="Elegir apariencia (Claro, Oscuro o Sistema)" title="Apariencia: Claro, Oscuro o Sistema">
                            <i id="panelThemeActiveIcon" class="fa-solid fa-desktop text-emerald-600 dark:text-emerald-400 text-sm"></i>
                            <span id="panelThemeActiveLabel" class="hidden sm:inline text-[13px] font-semibold">Sistema</span>
                        </button>

                        <div id="panelThemeMenu" class="hidden absolute right-0 mt-2 w-56 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-2xl p-2 space-y-1 z-50" role="menu">
                            <div class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Apariencia del panel</div>
                            <button type="button" data-panel-theme-option="light" class="w-full flex items-center justify-between px-2.5 py-2 rounded-xl text-left text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer" role="menuitem">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-sun text-amber-500 w-4 text-center"></i>
                                    <span>Modo Claro</span>
                                </span>
                                <i data-panel-theme-check class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-xs opacity-0"></i>
                            </button>
                            <button type="button" data-panel-theme-option="dark" class="w-full flex items-center justify-between px-2.5 py-2 rounded-xl text-left text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer" role="menuitem">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-moon text-indigo-400 w-4 text-center"></i>
                                    <span>Modo Oscuro</span>
                                </span>
                                <i data-panel-theme-check class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-xs opacity-0"></i>
                            </button>
                            <button type="button" data-panel-theme-option="system" class="w-full flex items-center justify-between px-2.5 py-2 rounded-xl text-left text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer" role="menuitem">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-desktop text-emerald-600 dark:text-emerald-400 w-4 text-center"></i>
                                    <span>Automático (Sistema)</span>
                                </span>
                                <i data-panel-theme-check class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-xs opacity-0"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Menú de usuario desplegable --}}
                    <div class="relative">
                        <button id="userMenuBtn" type="button" class="flex items-center gap-2 p-1 pr-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800/80 border border-transparent hover:border-slate-200 dark:hover:border-slate-700 transition cursor-pointer" aria-haspopup="true" aria-expanded="false" title="Menú de usuario">
                            <div class="relative">
                                <img src="{{ $panelAvatar }}" alt="{{ $panelUserName }}" class="w-8 h-8 rounded-lg object-cover shadow-xs">
                                <div class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-emerald-500 rounded-full border-2 border-white dark:border-slate-900"></div>
                            </div>
                            <div class="hidden md:flex flex-col items-start text-left">
                                <span class="text-xs font-semibold text-slate-800 dark:text-slate-200 leading-tight max-w-[110px] truncate">{{ $panelUserName }}</span>
                                <span class="text-[10px] text-slate-500 dark:text-slate-400 leading-tight">{{ $panelRoleName }}</span>
                            </div>
                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 ml-0.5"></i>
                        </button>

                        <div id="userMenu" class="absolute right-0 mt-2 w-64 card hidden shadow-2xl z-50 rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700" role="menu" aria-label="Menú de usuario">
                            <div class="p-4 border-b border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/70">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $panelAvatar }}" alt="{{ $panelUserName }}" class="w-10 h-10 rounded-xl object-cover shadow-sm">
                                    <div class="min-w-0">
                                        <div class="font-bold text-sm text-slate-900 dark:text-white truncate">{{ $panelUserName }}</div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $panelUserEmail }}</div>
                                        <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                                            {{ $panelRoleName }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="py-2 text-xs">
                                <a href="{{ url('profile') }}" class="menu-item" role="menuitem">
                                    <i class="fa-solid fa-user w-5 text-slate-500 text-center"></i>
                                    <div>
                                        <div class="font-semibold text-slate-800 dark:text-slate-200">Mi perfil</div>
                                        <div class="text-[11px] text-slate-500 dark:text-slate-400">Datos personales y contraseña</div>
                                    </div>
                                </a>

                                <a href="{{ url('settings') }}" class="menu-item" role="menuitem">
                                    <i class="fa-solid fa-gear w-5 text-slate-500 text-center"></i>
                                    <div>
                                        <div class="font-semibold text-slate-800 dark:text-slate-200">Configuración</div>
                                        <div class="text-[11px] text-slate-500 dark:text-slate-400">Diagnóstico y entorno</div>
                                    </div>
                                </a>

                                <a href="{{ route('about') }}" class="menu-item" role="menuitem">
                                    <i class="fa-solid fa-circle-info w-5 text-emerald-600 text-center"></i>
                                    <div>
                                        <div class="font-semibold text-slate-800 dark:text-slate-200">Acerca del sistema</div>
                                        <div class="text-[11px] text-slate-500 dark:text-slate-400">Versión {{ $panelVersionStr }} &bull; SemVer</div>
                                    </div>
                                </a>
                            </div>

                            <div class="p-2 border-t border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/70">
                                <button id="logout-button" type="button" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-red-600 hover:bg-red-50 dark:hover:bg-red-950/40 transition cursor-pointer" role="menuitem">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                    <span>Cerrar sesión</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- 5. Contenido Dinámico de la Vista --}}
            <div class="p-4 lg:p-6 space-y-4 flex-1">
                @if (isset($errors) && $errors->any())
                <div class="alert alert-danger shadow-xs">
                    <button class="close-btn" data-close aria-label="Cerrar">✕</button>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
                @endif

                @if (session('success') || session('mensaje'))
                <div class="alert alert-success shadow-xs">
                    <button class="close-btn" data-close aria-label="Cerrar">✕</button>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                        <span>{{ session('success') ?? session('mensaje') }}</span>
                    </div>
                </div>
                @endif

                @if (session('error'))
                <div class="alert alert-danger shadow-xs">
                    <button class="close-btn" data-close aria-label="Cerrar">✕</button>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
                @endif

                @hasSection('addbutton')
                <div class="flex justify-end">
                    <button data-modal-open="addModal" class="btn btn-primary shadow-sm hover:shadow-md transition">
                        <i class="fa-solid fa-plus-circle"></i> @yield('addbutton')
                    </button>
                </div>
                @endif

                @yield('datatable')
            </div>

            {{-- 6. Footer del Panel con SemVer y Build Info --}}
            <footer class="mt-auto px-4 lg:px-6 py-4 border-t border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 backdrop-blur-xs text-xs text-slate-500 dark:text-slate-400">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                        <span class="font-bold text-slate-800 dark:text-slate-200">ECCA Panel</span>
                        <span>&bull;</span>
                        <a href="{{ route('about') }}" class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md font-mono text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100 dark:hover:bg-emerald-900/80 transition" title="Ver información del sistema y notas de entrega">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            {{ $panelVersionStr }}
                        </a>
                        @if($panelCommitUrl)
                            <a href="{{ $panelCommitUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-mono text-xs text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition" title="Ver commit en GitHub">
                                <i class="fa-brands fa-github text-xs"></i>
                                <span>{{ $panelCommitShort }}</span>
                            </a>
                        @else
                            <span class="font-mono text-xs text-slate-400">{{ $panelCommitShort }}</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <a href="{{ route('about') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition font-medium">Acerca de &bull; SemVer</a>
                        <span>&bull;</span>
                        <span>&copy; {{ date('Y') }} Emancipación Cristiana Afro</span>
                    </div>
                </div>
            </footer>
        </main>
    </div>

    {{-- Paleta de Comandos / Búsqueda Rápida (Ctrl+K / Cmd+K) --}}
    <div id="panelCommandPalette" class="hidden fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-xs flex items-start justify-center pt-16 sm:pt-24 px-4" role="dialog" aria-modal="true" aria-label="Búsqueda rápida de módulos">
        <div class="w-full max-w-lg rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden">
            <div class="flex items-center gap-3 px-4 py-3 border-b border-slate-200 dark:border-slate-800">
                <i class="fa-solid fa-magnifying-glass text-slate-400 text-sm"></i>
                <input id="commandPaletteInput" type="text" placeholder="Escribe el módulo a abrir (ej. biblioteca, cultos, usuarios…)"
                       class="flex-1 bg-transparent border-0 text-sm text-slate-900 dark:text-white placeholder:text-slate-400 focus:ring-0 focus:outline-none">
                <button id="closeCommandPalette" type="button" class="text-xs font-mono px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 hover:text-slate-800 dark:hover:text-white">ESC</button>
            </div>

            <div id="commandPaletteResults" class="max-h-80 overflow-y-auto p-2 space-y-0.5">
                @php
                    $cmdModules = [
                        ['url' => url('dashboard'), 'icon' => 'fa-gauge-high', 'label' => 'Panel Principal', 'section' => 'Principal', 'kw' => 'dashboard inicio resumen cockpit radio', 'allow' => true],
                        ['url' => url('show-live'), 'icon' => 'fa-tower-broadcast', 'label' => 'Culto en Vivo', 'section' => 'Emisión', 'kw' => 'en vivo youtube directo transmision', 'allow' => $canManageLive],
                        ['url' => route('admin.events.index'), 'icon' => 'fa-calendar-check', 'label' => 'Eventos Especiales', 'section' => 'Emisión', 'kw' => 'eventos especiales cortinas novena vigilia meet radio', 'allow' => $canViewEvents],
                        ['url' => url('show-worship'), 'icon' => 'fa-church', 'label' => 'Cultos Dominicales', 'section' => 'Emisión', 'kw' => 'cultos dominicales ia predicaciones', 'allow' => $canViewWorships],
                        ['url' => url('show-schedule'), 'icon' => 'fa-calendar-week', 'label' => 'Programación Radio', 'section' => 'Emisión', 'kw' => 'programacion parrilla radio horarios', 'allow' => $canViewSchedules],
                        ['url' => url('import-schedule'), 'icon' => 'fa-file-csv', 'label' => 'Importar Parrilla CSV', 'section' => 'Emisión', 'kw' => 'importar csv parrilla horarios', 'allow' => $canViewSchedules],
                        ['url' => url('/holiday-schedule'), 'icon' => 'fa-calendar-day', 'label' => 'Días Festivos', 'section' => 'Emisión', 'kw' => 'festivos override programacion especial', 'allow' => $canViewSchedules],
                        ['url' => url('show-categories'), 'icon' => 'fa-podcast', 'label' => 'Podcasts & Series', 'section' => 'Emisión', 'kw' => 'podcasts series categorias audios', 'allow' => $canViewPodcasts],
                        ['url' => url('show-library'), 'icon' => 'fa-book-open', 'label' => 'Biblioteca Digital', 'section' => 'Contenidos', 'kw' => 'biblioteca libros pdf videos audios', 'allow' => $canViewLibrary],
                        ['url' => url('show-library-categories'), 'icon' => 'fa-folder-tree', 'label' => 'Categorías de Biblioteca', 'section' => 'Contenidos', 'kw' => 'biblioteca categorias', 'allow' => $canViewLibrary],
                        ['url' => url('show-quote'), 'icon' => 'fa-book-bible', 'label' => 'Palabra de Vida', 'section' => 'Contenidos', 'kw' => 'versiculo diario palabra de vida biblia', 'allow' => $canViewVerses],
                        ['url' => url('show-news'), 'icon' => 'fa-newspaper', 'label' => 'Mensaje de la Semana', 'section' => 'Contenidos', 'kw' => 'noticias boletin mensaje semanal', 'allow' => $canViewNews],
                        ['url' => url('show-looks'), 'icon' => 'fa-earth-africa', 'label' => 'Mirada Afro', 'section' => 'Contenidos', 'kw' => 'mirada afro opinion articulos', 'allow' => $canViewNews],
                        ['url' => url('show-slider'), 'icon' => 'fa-images', 'label' => 'Banner Carrusel', 'section' => 'Contenidos', 'kw' => 'carrusel slider portada banners', 'allow' => $canViewSliders],
                        ['url' => route('admin.donations.index'), 'icon' => 'fa-hand-holding-heart', 'label' => 'Donaciones & Bre-B', 'section' => 'Contenidos', 'kw' => 'donaciones breb qr payu ofrendas comprobantes', 'allow' => $canViewDonations],
                        ['url' => url('show-users'), 'icon' => 'fa-users', 'label' => 'Usuarios', 'section' => 'Sistema', 'kw' => 'usuarios cuentas miembros', 'allow' => $canViewUsers],
                        ['url' => url('show-roles'), 'icon' => 'fa-user-shield', 'label' => 'Roles & Permisos', 'section' => 'Sistema', 'kw' => 'roles permisos', 'allow' => $canViewRoles],
                        ['url' => url('show-api-clients'), 'icon' => 'fa-key', 'label' => 'Claves de API', 'section' => 'Sistema', 'kw' => 'api keys tokens clientes', 'allow' => $canManageApi],
                        ['url' => url('api-stats'), 'icon' => 'fa-chart-line', 'label' => 'Estadísticas API', 'section' => 'Sistema', 'kw' => 'estadisticas metricas api', 'allow' => $canManageApi],
                        ['url' => url('settings'), 'icon' => 'fa-gear', 'label' => 'Configuración & Diagnóstico', 'section' => 'Sistema', 'kw' => 'configuracion diagnostico entorno php', 'allow' => true],
                        ['url' => url('suggestions'), 'icon' => 'fa-comment-dots', 'label' => 'Sugerencias', 'section' => 'Sistema', 'kw' => 'sugerencias soporte comentarios', 'allow' => true],
                        ['url' => url('profile'), 'icon' => 'fa-user', 'label' => 'Mi Perfil', 'section' => 'Cuenta', 'kw' => 'perfil contraseña avatar', 'allow' => true],
                    ];
                    if ($isSuperAdmin) {
                        $cmdModules[] = ['url' => route('access.control'), 'icon' => 'fa-user-lock', 'label' => 'Control de Accesos', 'section' => 'Sistema', 'kw' => 'control accesos superadmin permisos', 'allow' => true];
                    }
                    $cmdModules = array_values(array_filter($cmdModules, fn ($m) => !empty($m['allow'])));
                @endphp
                @foreach($cmdModules as $cmd)
                    <a href="{{ $cmd['url'] }}" data-cmd-item data-cmd-keywords="{{ $cmd['kw'] }} {{ $cmd['label'] }} {{ $cmd['section'] }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs hover:bg-emerald-50 dark:hover:bg-slate-800 transition">
                        <span class="flex items-center gap-3 font-semibold text-slate-800 dark:text-slate-200">
                            <i class="fa-solid {{ $cmd['icon'] }} w-4 text-center text-emerald-600 dark:text-emerald-400"></i>
                            <span>{{ $cmd['label'] }}</span>
                        </span>
                        <span class="text-[11px] font-medium text-slate-400">{{ $cmd['section'] }}</span>
                    </a>
                @endforeach
                <div id="commandPaletteEmpty" class="hidden py-8 text-center text-xs text-slate-500 dark:text-slate-400">
                    No se encontraron módulos con ese criterio.
                </div>
            </div>
        </div>
    </div>

    {{-- Backdrop global para modales --}}
    <div id="backdrop" class="tw-modal-backdrop" aria-hidden="true"></div>

    @hasSection('modalFields')
    <section id="addModal" class="tw-modal" aria-modal="true" role="dialog" aria-hidden="true">
        <div class="tw-modal-panel">
            <div class="tw-modal-header">
                <h3 class="text-lg font-semibold">@yield('modalTitle','Crear registro')</h3>
                <button data-modal-close class="btn btn-ghost" aria-label="Cerrar"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form action="@yield('formaction')" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="tw-modal-body">@yield('modalFields')</div>
                <div class="tw-modal-footer">
                    <button type="button" data-modal-close class="btn">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </section>
    @endif

    @stack('scripts')

    <!-- Modal Logout Confirmación -->
    <section id="logoutModal" class="tw-modal hidden" role="dialog" aria-modal="true" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="tw-modal-panel transform scale-95 opacity-0 transition-all duration-200">
            <header class="tw-modal-header">
                <h3 id="logoutModalLabel" class="text-lg font-semibold">Confirmar cierre de sesión</h3>
                <button id="logoutModalClose" class="btn btn-ghost" aria-label="Cerrar modal">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </header>
            <div class="tw-modal-body">
                ¿Está seguro que desea cerrar sesión en el sistema ECCA Panel?
            </div>
            <footer class="tw-modal-footer">
                <button id="cancelLogout" type="button" class="btn btn-secondary">Cancelar</button>
                <button id="confirmLogout" type="button" class="btn btn-primary bg-red-600 hover:bg-red-700 border-red-600">Cerrar sesión</button>
            </footer>
        </div>
    </section>

    <!-- Modal Confirmación de Acción Unificado -->
    <section id="confirmActionModal" class="tw-modal hidden" role="dialog" aria-modal="true" aria-labelledby="confirmActionTitle" aria-hidden="true">
        <div class="tw-modal-panel transform scale-95 opacity-0 transition-all duration-200 max-w-md">
            <header class="tw-modal-header">
                <h3 id="confirmActionTitle" class="text-base sm:text-lg font-bold flex items-center gap-2">
                    <i id="confirmActionIcon" class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                    <span>Confirmar acción</span>
                </h3>
                <button id="confirmActionClose" type="button" class="btn btn-ghost" aria-label="Cerrar confirmación">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </header>
            <div id="confirmActionMessage" class="tw-modal-body text-sm text-slate-600 dark:text-slate-300">
                ¿Deseas continuar con esta acción?
            </div>
            <footer class="tw-modal-footer">
                <button id="confirmActionCancel" type="button" class="btn btn-secondary">Cancelar</button>
                <button id="confirmActionAccept" type="button" class="btn btn-primary bg-rose-600 hover:bg-rose-700 border-rose-600 text-white">Confirmar</button>
            </footer>
        </div>
    </section>

    {{-- Contenedor de Notificaciones Toast --}}
    <div id="panelToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

    <!-- Formulario oculto para el logout -->
    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    {{-- Contenedor para inyección dinámica de modales de edición --}}
    <div id="dynamic-modal-container"></div>
</body>
</html>
