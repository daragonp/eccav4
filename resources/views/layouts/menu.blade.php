<header
    data-turbo-permanent
    class="sticky top-0 z-50 w-full
         bg-white/85 dark:bg-gray-950/85
         supports-[backdrop-filter]:bg-white/75 supports-[backdrop-filter]:dark:bg-gray-950/75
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
                         class="h-10 w-auto transition-transform duration-300 ease-out group-hover:scale-105" />
                    <div class="hidden xl:flex flex-col leading-none">
                        <span class="text-sm font-black tracking-tight text-slate-900 dark:text-white">E.C.C.A</span>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Tez Brillante</span>
                    </div>
                </a>
            </div>

            {{-- Menú de escritorio moderno en cápsula --}}
            <div class="hidden lg:flex lg:items-center">
                <div class="flex items-center gap-0.5 rounded-full bg-slate-100/85 dark:bg-white/5 p-1 border border-slate-200/70 dark:border-white/10 shadow-2xs">
                    <a href="{{ url('/') }}"
                       class="px-3 py-1.5 rounded-full text-[13px] xl:text-sm font-medium transition-all duration-200 whitespace-nowrap {{ request()->is('/') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
                        Inicio
                    </a>

                    {{-- Dropdown "Conócenos" --}}
                    <div x-data="{ dd: false }" @mouseenter="dd = true" @mouseleave="dd = false" class="relative">
                        <button type="button"
                                @click="dd = !dd"
                                @focus="dd = true"
                                @blur="setTimeout(() => dd = false, 150)"
                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[13px] xl:text-sm font-medium transition-all duration-200 whitespace-nowrap cursor-pointer {{ request()->is('mision', 'objetivos', 'declaracion', 'meta', 'mensajero') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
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
                                    bg-white/95 dark:bg-slate-900/95 shadow-2xl backdrop-blur-xl p-2 space-y-0.5">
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
                       class="px-3 py-1.5 rounded-full text-[13px] xl:text-sm font-medium transition-all duration-200 whitespace-nowrap {{ request()->is('worship-home') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
                        Palabras de vida
                    </a>

                    <a href="{{ url('worship') }}"
                       class="px-3 py-1.5 rounded-full text-[13px] xl:text-sm font-medium transition-all duration-200 whitespace-nowrap {{ request()->is('worship*') && !request()->is('worship-home') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
                        Culto dominical
                    </a>

                    <a href="{{ url('en-vivo') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[13px] xl:text-sm font-medium transition-all duration-200 whitespace-nowrap {{ request()->is('en-vivo') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                        <span>En Vivo</span>
                    </a>

                    <a href="{{ url('biblia') }}"
                       class="px-3 py-1.5 rounded-full text-[13px] xl:text-sm font-medium transition-all duration-200 whitespace-nowrap {{ request()->is('biblia*') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
                        Biblia
                    </a>

                    <a href="{{ url('library') }}"
                       class="px-3 py-1.5 rounded-full text-[13px] xl:text-sm font-medium transition-all duration-200 whitespace-nowrap {{ request()->is('library*') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
                        Biblioteca
                    </a>

                    <a href="{{ url('lumbrera') }}"
                       class="px-3 py-1.5 rounded-full text-[13px] xl:text-sm font-medium transition-all duration-200 whitespace-nowrap {{ request()->is('lumbrera') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 font-semibold shadow-xs' : 'text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-white' }}">
                        Programas
                    </a>
                </div>
            </div>

            {{-- Derecha: Acciones --}}
            <div class="flex items-center gap-2 sm:gap-2.5">
                {{-- Botón destacado de Donaciones (siempre visible, color distinto) --}}
                <a href="{{ route('donate') }}"
                   class="inline-flex items-center gap-1.5 rounded-full bg-linear-to-r from-amber-400 via-yellow-400 to-amber-500 px-3.5 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm font-bold text-slate-950 shadow-md shadow-amber-500/25 hover:shadow-lg hover:brightness-105 active:scale-95 transition-all duration-200 {{ request()->is('donate*') ? 'ring-2 ring-emerald-700 dark:ring-white ring-offset-2 ring-offset-white dark:ring-offset-gray-950' : '' }}"
                   aria-label="Ir a Donaciones">
                    <i class="fa-solid fa-hand-holding-heart text-rose-700"></i>
                    <span>Donaciones</span>
                </a>

                {{-- Toggle tema moderno --}}
                <button id="publicThemeToggle"
                        type="button"
                        aria-label="Cambiar tema"
                        title="Cambiar tema claro/oscuro"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-slate-100/90 dark:bg-white/10 text-slate-700 dark:text-amber-300 border border-slate-200/70 dark:border-white/10 hover:bg-slate-200/80 dark:hover:bg-white/20 transition-all duration-200 cursor-pointer">
                    <i id="publicThemeIcon" class="fa-solid fa-moon text-sm"></i>
                </button>

                {{-- Botón móvil --}}
                <button type="button"
                        @click="open = !open"
                        aria-label="Abrir menú"
                        :aria-expanded="open.toString()"
                        class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-full bg-slate-100/90 dark:bg-white/10 text-slate-700 dark:text-slate-200 border border-slate-200/70 dark:border-white/10 hover:bg-slate-200/80 dark:hover:bg-white/20 transition-colors duration-200 cursor-pointer">
                    <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Menú móvil moderno --}}
        <div x-show="open"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden border-t border-slate-200/80 dark:border-white/10 mt-1 pt-3 pb-5">
            <div class="space-y-1">
                <a href="{{ url('/') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('/') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                    <i class="fa-solid fa-house w-4 text-center opacity-75"></i>
                    <span>Inicio</span>
                </a>

                {{-- Dropdown Móvil "Conócenos" --}}
                <div>
                    <button type="button"
                            @click="mobileDropdownOpen = mobileDropdownOpen === 'conocenos' ? null : 'conocenos'"
                            class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('mision', 'objetivos', 'declaracion', 'meta', 'mensajero') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-church w-4 text-center opacity-75"></i>
                            <span>Conócenos</span>
                        </span>
                        <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': mobileDropdownOpen === 'conocenos' }" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div x-show="mobileDropdownOpen === 'conocenos'" x-cloak class="mt-1 ml-6 pl-3 border-l border-slate-200 dark:border-white/15 space-y-1">
                        <a href="{{ url('mision') }}" class="block px-3 py-2 rounded-lg text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/10">Misión</a>
                        <a href="{{ url('objetivos') }}" class="block px-3 py-2 rounded-lg text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/10">Objetivo</a>
                        <a href="{{ url('declaracion') }}" class="block px-3 py-2 rounded-lg text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/10">Declaración de fe</a>
                        <a href="{{ url('meta') }}" class="block px-3 py-2 rounded-lg text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/10">Meta</a>
                        <a href="{{ url('mensajero') }}" class="block px-3 py-2 rounded-lg text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/10">Mensajero veloz</a>
                    </div>
                </div>

                <a href="{{ url('worship-home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('worship-home') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                    <i class="fa-solid fa-dove w-4 text-center opacity-75"></i>
                    <span>Palabras de vida</span>
                </a>
                <a href="{{ url('worship') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('worship*') && !request()->is('worship-home') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                    <i class="fa-solid fa-headphones w-4 text-center opacity-75"></i>
                    <span>Culto dominical</span>
                </a>
                <a href="{{ url('en-vivo') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('en-vivo') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-tower-broadcast w-4 text-center text-rose-500"></i>
                        <span>En Vivo</span>
                    </span>
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                </a>
                <a href="{{ url('biblia') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('biblia*') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                    <i class="fa-solid fa-book-bible w-4 text-center opacity-75"></i>
                    <span>Biblia</span>
                </a>
                <a href="{{ url('library') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('library*') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                    <i class="fa-solid fa-book-open w-4 text-center opacity-75"></i>
                    <span>Biblioteca</span>
                </a>
                <a href="{{ url('lumbrera') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('lumbrera') ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10' }}">
                    <i class="fa-solid fa-radio w-4 text-center opacity-75"></i>
                    <span>Programas</span>
                </a>

                <div class="pt-3">
                    <a href="{{ route('donate') }}"
                       class="flex items-center justify-center gap-2 w-full rounded-xl bg-linear-to-r from-amber-400 via-yellow-400 to-amber-500 px-4 py-3 text-base font-bold text-slate-950 shadow-md hover:brightness-105 transition">
                        <i class="fa-solid fa-hand-holding-heart text-rose-700"></i>
                        <span>Donaciones</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Script para el tema y sombra al hacer scroll --}}
    <script data-turbo-eval="true">
        (function() {
            const root = document.documentElement;
            const icon = document.getElementById('publicThemeIcon');

            function syncIcon() {
                if (!icon) return;
                if (root.classList.contains('dark')) {
                    icon.className = 'fa-solid fa-sun text-sm';
                } else {
                    icon.className = 'fa-solid fa-moon text-sm';
                }
            }

            try {
                const saved = localStorage.getItem('theme');
                if (saved === 'dark') root.classList.add('dark');
                if (saved === 'light') root.classList.remove('dark');
            } catch (_) {}
            syncIcon();

            const btn = document.getElementById('publicThemeToggle');
            if (btn) {
                btn.onclick = () => {
                    root.classList.toggle('dark');
                    localStorage.setItem('theme', root.classList.contains('dark') ? 'dark' : 'light');
                    syncIcon();
                };
            }

            const headerEl = document.currentScript.closest('header');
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
