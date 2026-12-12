<header
    data-turbo-permanent
    class="sticky top-0 z-50 w-full
         bg-white/90 dark:bg-gray-950/90
         supports-[backdrop-filter]:bg-white/80 supports-[backdrop-filter]:dark:bg-gray-950/80
         backdrop-blur-xl
         border-b border-slate-200/70 dark:border-white/10
         transition-all duration-300 ease-in-out">

    {{-- Línea superior de acento de marca --}}
    <div class="h-0.5 w-full bg-linear-to-r from-[#2a3d1f] via-amber-400 to-[#8aa446]"></div>

    <nav x-data="{ open: false, mobileDropdownOpen: null }" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Barra principal --}}
        <div class="relative flex h-16 items-center justify-between gap-3">

            {{-- Izquierda: Logo + marca --}}
            <div class="flex-shrink-0">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
                    <img src="{{ asset('images/logo/logo.png') }}"
                         alt="ECCA Logo"
                         class="h-9 sm:h-10 w-auto transition-transform duration-300 ease-out group-hover:scale-105" />
                    <div class="hidden sm:flex xl:hidden 2xl:flex flex-col leading-none">
                        <span class="text-sm font-black tracking-tight text-slate-900 dark:text-white">E.C.C.A</span>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Tez Brillante</span>
                    </div>
                </a>
            </div>

            {{-- Menú de escritorio moderno en cápsula (xl+ para que nunca se descuadre) --}}
            <div class="hidden xl:flex xl:items-center">
                <div class="flex items-center gap-0.5 rounded-full bg-slate-100/90 dark:bg-white/5 p-1 border border-slate-200/70 dark:border-white/10 shadow-2xs">
                    <a href="{{ url('/') }}"
                       class="px-3 py-1.5 rounded-full text-[15px] font-medium transition-all duration-200 whitespace-nowrap {{ request()->is('/') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
                        Inicio
                    </a>

                    {{-- Dropdown "Conócenos" --}}
                    <div x-data="{ dd: false }" @mouseenter="dd = true" @mouseleave="dd = false" class="relative">
                        <button type="button"
                                @click="dd = !dd"
                                @focus="dd = true"
                                @blur="setTimeout(() => dd = false, 150)"
                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[15px] font-medium transition-all duration-200 whitespace-nowrap cursor-pointer {{ request()->is('mision', 'objetivos', 'declaracion', 'meta', 'mensajero') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
                            <span>Conócenos</span>
                            <svg class="h-3.5 w-3.5 transition-transform duration-200" :class="{ 'rotate-180': dd }" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div x-show="dd"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                             x-cloak
                             class="absolute top-full left-1/2 -translate-x-1/2 mt-3 w-64 rounded-2xl
                                    border border-slate-200/80 dark:border-white/10
                                    bg-white/95 dark:bg-slate-900/95 shadow-2xl backdrop-blur-xl p-2 space-y-0.5 z-50">
                            <a href="{{ url('mision') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-emerald-300 transition">
                                <i class="fa-solid fa-compass text-xs text-emerald-600 dark:text-emerald-400 w-4 text-center"></i>
                                <span>Misión</span>
                            </a>
                            <a href="{{ url('objetivos') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-emerald-300 transition">
                                <i class="fa-solid fa-bullseye text-xs text-emerald-600 dark:text-emerald-400 w-4 text-center"></i>
                                <span>Objetivo</span>
                            </a>
                            <a href="{{ url('declaracion') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-emerald-300 transition">
                                <i class="fa-solid fa-scroll text-xs text-emerald-600 dark:text-emerald-400 w-4 text-center"></i>
                                <span>Declaración de fe</span>
                            </a>
                            <a href="{{ url('meta') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-emerald-300 transition">
                                <i class="fa-solid fa-flag-checkered text-xs text-emerald-600 dark:text-emerald-400 w-4 text-center"></i>
                                <span>Meta</span>
                            </a>
                            <a href="{{ url('mensajero') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-emerald-300 transition">
                                <i class="fa-solid fa-bolt text-xs text-emerald-600 dark:text-emerald-400 w-4 text-center"></i>
                                <span>Mensajero veloz</span>
                            </a>
                        </div>
                    </div>

                    <a href="{{ url('worship-home') }}"
                       class="px-3 py-1.5 rounded-full text-[15px] font-medium transition-all duration-200 whitespace-nowrap {{ request()->is('worship-home') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
                        Palabras de vida
                    </a>

                    <a href="{{ url('worship') }}"
                       class="px-3 py-1.5 rounded-full text-[15px] font-medium transition-all duration-200 whitespace-nowrap {{ request()->is('worship*') && !request()->is('worship-home') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
                        Culto dominical
                    </a>

                    <a href="{{ url('biblia') }}"
                       class="px-3 py-1.5 rounded-full text-[15px] font-medium transition-all duration-200 whitespace-nowrap {{ request()->is('biblia*') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
                        Biblia
                    </a>

                    <a href="{{ url('library') }}"
                       class="px-3 py-1.5 rounded-full text-[15px] font-medium transition-all duration-200 whitespace-nowrap {{ request()->is('library*') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
                        Biblioteca
                    </a>

                    <a href="{{ url('lumbrera') }}"
                       class="px-3 py-1.5 rounded-full text-[15px] font-medium transition-all duration-200 whitespace-nowrap {{ request()->is('lumbrera') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
                        Programas
                    </a>
                </div>
            </div>

            {{-- Derecha: En Vivo (condicional) + Donaciones + Selector de Apariencia + Menú móvil --}}
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                @if(!empty($showLiveTopbarButton))
                    {{-- Botón destacado En Vivo: solo visible si hay evento en vivo y el usuario está autenticado --}}
                    <a href="{{ url('en-vivo') }}"
                       class="inline-flex items-center gap-1.5 sm:gap-2 rounded-full bg-linear-to-r from-rose-600 via-red-600 to-rose-500 px-2.5 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-bold text-white shadow-md shadow-rose-500/30 hover:shadow-lg hover:brightness-110 active:scale-95 transition-all duration-200 whitespace-nowrap shrink-0 {{ request()->is('en-vivo') ? 'ring-2 ring-rose-300 dark:ring-white ring-offset-2 ring-offset-white dark:ring-offset-gray-950' : '' }}"
                       aria-label="Ir a transmisión En Vivo">
                        <span class="relative flex h-2 w-2 shrink-0">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                        </span>
                        <span>En Vivo</span>
                    </a>
                @endif

                {{-- Botón destacado de Donaciones (siempre visible, color distinto) --}}
                <a href="{{ route('donate') }}"
                   class="inline-flex items-center gap-1.5 rounded-full bg-linear-to-r from-amber-400 via-yellow-400 to-amber-500 px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-bold text-slate-950 shadow-md shadow-amber-500/25 hover:shadow-lg hover:brightness-105 active:scale-95 transition-all duration-200 whitespace-nowrap shrink-0 {{ request()->is('donate*') ? 'ring-2 ring-emerald-700 dark:ring-white ring-offset-2 ring-offset-white dark:ring-offset-gray-950' : '' }}"
                   aria-label="Ir a Donaciones">
                    <i class="fa-solid fa-hand-holding-heart text-rose-700"></i>
                    <span>Donaciones</span>
                </a>

                {{-- Acceso Cuenta / Versículos guardados (Desktop) --}}
                @auth
                    <div class="relative hidden sm:block shrink-0"
                         x-data="{ accOpen: false }"
                         @click.outside="accOpen = false"
                         @keydown.escape.window="accOpen = false">
                        <button type="button"
                                @click="accOpen = !accOpen"
                                class="inline-flex items-center gap-1.5 h-9 px-2.5 rounded-full bg-slate-100/90 dark:bg-white/10 text-slate-800 dark:text-slate-100 border border-slate-200/80 dark:border-white/15 hover:bg-slate-200/80 dark:hover:bg-white/20 transition cursor-pointer text-xs font-bold">
                            <span class="w-5 h-5 rounded-full bg-[#2a3d1f] dark:bg-[#8aa446] text-white dark:text-slate-950 flex items-center justify-center text-[10px] font-black">
                                {{ strtoupper(mb_substr((string) auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden md:inline max-w-[95px] truncate">{{ strtok((string) auth()->user()->name, ' ') }}</span>
                            <i class="fa-solid fa-chevron-down text-[9px] opacity-60"></i>
                        </button>

                        <div x-show="accOpen"
                             x-cloak
                             x-transition
                             class="absolute right-0 mt-3 w-56 rounded-2xl border border-slate-200/90 dark:border-white/15 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl shadow-2xl p-2 space-y-0.5 z-50 text-left">
                            <div class="px-3 py-2 border-b border-slate-200/70 dark:border-white/10 mb-1">
                                <div class="text-xs font-extrabold text-slate-900 dark:text-white truncate">{{ auth()->user()->name }}</div>
                                <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ auth()->user()->email }}</div>
                            </div>
                            <a href="{{ route('account.verses') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-white/10 transition">
                                <i class="fa-solid fa-star w-4 text-center text-amber-500"></i>
                                <span>Mis versículos</span>
                            </a>
                            <a href="{{ route('account.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-white/10 transition">
                                <i class="fa-solid fa-fingerprint w-4 text-center text-emerald-600 dark:text-emerald-400"></i>
                                <span>Mi cuenta y Passkeys</span>
                            </a>
                            @if(auth()->user()->isPanelAdmin())
                                <a href="{{ url('dashboard') }}" data-turbo="false" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-white/10 transition">
                                    <i class="fa-solid fa-gauge-high w-4 text-center text-indigo-600 dark:text-indigo-400"></i>
                                    <span>Panel Admin</span>
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="pt-1 mt-1 border-t border-slate-200/70 dark:border-white/10">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition cursor-pointer">
                                    <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                                    <span>Cerrar sesión</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 h-9 px-3 rounded-full bg-slate-100/90 dark:bg-white/10 text-slate-800 dark:text-slate-100 border border-slate-200/80 dark:border-white/15 hover:bg-slate-200/80 dark:hover:bg-white/20 text-xs font-bold transition whitespace-nowrap shrink-0 {{ request()->is('login', 'register') ? 'ring-2 ring-emerald-700 dark:ring-amber-400' : '' }}"
                       title="Iniciar sesión o registrarse">
                        <i class="fa-regular fa-user text-emerald-700 dark:text-emerald-400"></i>
                        <span class="hidden md:inline">Entrar</span>
                    </a>
                @endauth

                {{-- Selector de Apariencia (Claro / Oscuro / Sistema) sin doble ícono --}}
                <div class="relative shrink-0"
                     x-data="{
                        menuOpen: false,
                        mode: (localStorage.getItem('theme') || 'system'),
                        init() {
                            if (!['light', 'dark', 'system'].includes(this.mode)) this.mode = 'system';
                            window.addEventListener('ecca-theme-changed', (e) => {
                                if (e.detail && e.detail.mode) this.mode = e.detail.mode;
                            });
                        },
                        select(newMode) {
                            this.mode = newMode;
                            if (window.eccaTheme) {
                                window.eccaTheme.setMode(newMode);
                            } else {
                                localStorage.setItem('theme', newMode);
                                const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                                document.documentElement.classList.toggle('dark', newMode === 'dark' || (newMode === 'system' && prefersDark));
                            }
                            this.menuOpen = false;
                        },
                        label() {
                            return this.mode === 'light' ? 'Claro' : (this.mode === 'dark' ? 'Oscuro' : 'Sistema');
                        }
                     }"
                     @click.outside="menuOpen = false"
                     @keydown.escape.window="menuOpen = false">

                    <button type="button"
                            @click="menuOpen = !menuOpen"
                            :aria-expanded="menuOpen.toString()"
                            aria-label="Elegir apariencia del sitio (Claro, Oscuro o Sistema)"
                            title="Apariencia: Claro, Oscuro o Sistema"
                            class="inline-flex items-center gap-1.5 h-9 px-2.5 sm:px-3 rounded-full bg-slate-100/90 dark:bg-white/10 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-white/15 hover:bg-slate-200/80 dark:hover:bg-white/20 transition-all duration-200 cursor-pointer shrink-0">
                        {{-- Ícono único limpio (SVG puro, inmune a colisiones de scripts) --}}
                        <svg x-show="mode === 'light'" x-cloak class="w-4 h-4 text-amber-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                        </svg>
                        <svg x-show="mode === 'dark'" x-cloak class="w-4 h-4 text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                        </svg>
                        <svg x-show="mode === 'system'" class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                        </svg>
                        <span class="hidden sm:inline text-xs font-semibold" x-text="label()"></span>
                        <svg class="hidden sm:inline w-3 h-3 opacity-60 transition-transform duration-200" :class="{ 'rotate-180': menuOpen }" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    {{-- Popover explicativo de Apariencia --}}
                    <div x-show="menuOpen"
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                         class="absolute right-0 mt-3 w-72 max-w-[calc(100vw-2rem)] rounded-2xl border border-slate-200/90 dark:border-white/15 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl shadow-2xl p-3 z-50 text-left">

                        <div class="px-2 pb-2.5 mb-2 border-b border-slate-200/80 dark:border-white/10">
                            <div class="text-xs font-extrabold uppercase tracking-wider text-slate-900 dark:text-white">
                                Apariencia visual
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 leading-snug">
                                Cambia los colores del sitio para leer y navegar más cómodo según la luz de tu entorno.
                            </p>
                        </div>

                        <div class="space-y-1">
                            {{-- Opción Claro --}}
                            <button type="button"
                                    @click="select('light')"
                                    class="w-full flex items-center justify-between gap-3 px-2.5 py-2 rounded-xl text-left transition cursor-pointer"
                                    :class="mode === 'light' ? 'bg-amber-50 dark:bg-amber-500/15 ring-1 ring-amber-300 dark:ring-amber-400/40' : 'hover:bg-slate-100 dark:hover:bg-white/5'">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-300 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-slate-900 dark:text-white">Modo Claro</div>
                                        <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">Fondo luminoso para el día</div>
                                    </div>
                                </div>
                                <svg x-show="mode === 'light'" class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </button>

                            {{-- Opción Oscuro --}}
                            <button type="button"
                                    @click="select('dark')"
                                    class="w-full flex items-center justify-between gap-3 px-2.5 py-2 rounded-xl text-left transition cursor-pointer"
                                    :class="mode === 'dark' ? 'bg-indigo-50 dark:bg-indigo-500/15 ring-1 ring-indigo-300 dark:ring-indigo-400/40' : 'hover:bg-slate-100 dark:hover:bg-white/5'">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-300 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-slate-900 dark:text-white">Modo Oscuro</div>
                                        <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">Descanso visual en poca luz</div>
                                    </div>
                                </div>
                                <svg x-show="mode === 'dark'" class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </button>

                            {{-- Opción Sistema --}}
                            <button type="button"
                                    @click="select('system')"
                                    class="w-full flex items-center justify-between gap-3 px-2.5 py-2 rounded-xl text-left transition cursor-pointer"
                                    :class="mode === 'system' ? 'bg-emerald-50 dark:bg-emerald-500/15 ring-1 ring-emerald-300 dark:ring-emerald-400/40' : 'hover:bg-slate-100 dark:hover:bg-white/5'">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-slate-900 dark:text-white">Automático (Sistema)</div>
                                        <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">Se adapta a tu dispositivo</div>
                                    </div>
                                </div>
                                <svg x-show="mode === 'system'" class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Botón menú responsive (< xl) --}}
                <button type="button"
                        @click="open = !open"
                        aria-label="Abrir menú"
                        :aria-expanded="open.toString()"
                        class="xl:hidden inline-flex items-center justify-center w-9 h-9 rounded-full bg-slate-100/90 dark:bg-white/10 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-white/15 hover:bg-slate-200/80 dark:hover:bg-white/20 transition-colors duration-200 cursor-pointer shrink-0">
                    <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Menú móvil y tablet (< xl) bien estructurado --}}
        <div x-show="open"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="xl:hidden border-t border-slate-200/80 dark:border-white/10 mt-1 pt-3 pb-5 max-h-[calc(100vh-5rem)] overflow-y-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                <a href="{{ url('/') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[15px] font-semibold transition {{ request()->is('/') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                    <i class="fa-solid fa-house w-4 text-center opacity-75"></i>
                    <span>Inicio</span>
                </a>

                <a href="{{ url('worship-home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[15px] font-semibold transition {{ request()->is('worship-home') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                    <i class="fa-solid fa-dove w-4 text-center opacity-75"></i>
                    <span>Palabras de vida</span>
                </a>

                <a href="{{ url('worship') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[15px] font-semibold transition {{ request()->is('worship*') && !request()->is('worship-home') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                    <i class="fa-solid fa-headphones w-4 text-center opacity-75"></i>
                    <span>Culto dominical</span>
                </a>

                <a href="{{ url('biblia') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[15px] font-semibold transition {{ request()->is('biblia*') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                    <i class="fa-solid fa-book-bible w-4 text-center opacity-75"></i>
                    <span>Biblia</span>
                </a>

                <a href="{{ url('library') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[15px] font-semibold transition {{ request()->is('library*') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                    <i class="fa-solid fa-book-open w-4 text-center opacity-75"></i>
                    <span>Biblioteca</span>
                </a>

                <a href="{{ url('lumbrera') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[15px] font-semibold transition {{ request()->is('lumbrera') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                    <i class="fa-solid fa-radio w-4 text-center opacity-75"></i>
                    <span>Programas</span>
                </a>

                {{-- Dropdown Móvil "Conócenos" --}}
                <div class="sm:col-span-2">
                    <button type="button"
                            @click="mobileDropdownOpen = mobileDropdownOpen === 'conocenos' ? null : 'conocenos'"
                            class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[15px] font-semibold transition cursor-pointer {{ request()->is('mision', 'objetivos', 'declaracion', 'meta', 'mensajero') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-church w-4 text-center opacity-75"></i>
                            <span>Conócenos</span>
                        </span>
                        <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': mobileDropdownOpen === 'conocenos' }" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div x-show="mobileDropdownOpen === 'conocenos'" x-cloak class="mt-1 ml-6 pl-3 border-l border-slate-200 dark:border-white/15 grid grid-cols-1 sm:grid-cols-2 gap-1">
                        <a href="{{ url('mision') }}" class="block px-3 py-2 rounded-lg text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/10">Misión</a>
                        <a href="{{ url('objetivos') }}" class="block px-3 py-2 rounded-lg text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/10">Objetivo</a>
                        <a href="{{ url('declaracion') }}" class="block px-3 py-2 rounded-lg text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/10">Declaración de fe</a>
                        <a href="{{ url('meta') }}" class="block px-3 py-2 rounded-lg text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/10">Meta</a>
                        <a href="{{ url('mensajero') }}" class="block px-3 py-2 rounded-lg text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/10">Mensajero veloz</a>
                    </div>
                </div>
            </div>

            <div class="pt-3 mt-3 border-t border-slate-200/70 dark:border-white/10 space-y-2">
                @if(!empty($showLiveTopbarButton))
                    <a href="{{ url('en-vivo') }}"
                       class="flex items-center justify-center gap-2.5 w-full rounded-xl bg-linear-to-r from-rose-600 via-red-600 to-rose-500 px-4 py-3 text-base font-bold text-white shadow-md shadow-rose-500/25 hover:brightness-110 transition">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-white"></span>
                        </span>
                        <span>Ver transmisión En Vivo</span>
                    </a>
                @endif
                <a href="{{ route('donate') }}"
                   class="flex items-center justify-center gap-2 w-full rounded-xl bg-linear-to-r from-amber-400 via-yellow-400 to-amber-500 px-4 py-3 text-base font-bold text-slate-950 shadow-md hover:brightness-105 transition">
                    <i class="fa-solid fa-hand-holding-heart text-rose-700"></i>
                    <span>Donaciones</span>
                </a>

                @auth
                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('account.verses') }}" class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/5 px-3 py-2.5 text-sm font-bold text-slate-800 dark:text-white">
                            <i class="fa-solid fa-star text-amber-500"></i>
                            <span>Mis versículos</span>
                        </a>
                        <a href="{{ route('account.index') }}" class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/5 px-3 py-2.5 text-sm font-bold text-slate-800 dark:text-white">
                            <i class="fa-solid fa-fingerprint text-emerald-600 dark:text-emerald-400"></i>
                            <span>Mi cuenta</span>
                        </a>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-xl border border-rose-200 dark:border-rose-800/60 bg-rose-50 dark:bg-rose-950/30 px-4 py-2.5 text-sm font-bold text-rose-700 dark:text-rose-300 cursor-pointer">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Cerrar sesión</span>
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 rounded-xl border border-slate-300 dark:border-white/20 px-3 py-2.5 text-sm font-bold text-slate-800 dark:text-white">
                            <i class="fa-solid fa-right-to-bracket text-emerald-700 dark:text-emerald-400"></i>
                            <span>Iniciar sesión</span>
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="flex items-center justify-center gap-2 rounded-xl bg-[#2a3d1f] text-white px-3 py-2.5 text-sm font-bold">
                                <i class="fa-solid fa-user-plus"></i>
                                <span>Crear cuenta</span>
                            </a>
                        @endif
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Sombra al hacer scroll --}}
    <script data-turbo-eval="true">
        (function() {
            const headerEl = document.currentScript.closest('header');
            if (!headerEl) return;
            const onScroll = () => {
                const y = window.scrollY || document.documentElement.scrollTop;
                if (y > 10) {
                    headerEl.classList.add('shadow-lg');
                    headerEl.classList.remove('shadow-xs');
                } else {
                    headerEl.classList.remove('shadow-lg');
                    headerEl.classList.add('shadow-xs');
                }
            };
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });
        })();
    </script>
</header>
