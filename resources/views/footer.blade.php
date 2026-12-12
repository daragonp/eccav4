<footer class="mt-auto shrink-0 relative overflow-hidden bg-linear-to-b from-[#1f3016] via-[#172410] to-[#0f170a] text-white dark:from-gray-900 dark:via-gray-950 dark:to-black border-t border-white/10 text-left">
  {{-- Línea decorativa superior --}}
  <div class="h-1 w-full bg-linear-to-r from-[#2a3d1f] via-amber-400 to-[#8aa446]"></div>

  {{-- Glow ambiental --}}
  <div class="pointer-events-none absolute -top-24 right-0 w-80 h-80 rounded-full bg-amber-400/5 blur-3xl"></div>
  <div class="pointer-events-none absolute -bottom-24 left-0 w-80 h-80 rounded-full bg-emerald-400/5 blur-3xl"></div>

  <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-12 pb-10">

    {{-- Grid principal ordenado y alineado a la izquierda en 4 columnas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10 items-start">

      {{-- Columna 1: Identidad & Donaciones --}}
      <section aria-labelledby="footer-brand" class="space-y-4">
        <div class="flex items-center gap-3">
          <img src="{{ asset('images/logo/logo.png') }}" alt="ECCA Logo" class="h-11 w-auto rounded-xl bg-white/10 p-1 ring-1 ring-white/15 shrink-0">
          <div>
            <h2 id="footer-brand" class="text-base font-black tracking-tight text-white leading-tight">
              Emancipación Cristiana Afro
            </h2>
            <p class="text-xs text-emerald-300/90 font-medium mt-0.5">E.C.C.A • Radio &amp; Ministerio</p>
          </div>
        </div>

        <p class="text-xs sm:text-sm text-white/75 leading-relaxed">
          Compartiendo la Palabra de Dios, culto dominical en vivo, estudio bíblico y alabanza continua las 24 horas.
        </p>

        <div class="pt-1">
          <a href="{{ route('donate') }}"
             class="inline-flex items-center gap-2 rounded-full bg-linear-to-r from-amber-400 via-yellow-400 to-amber-500 px-4 py-2 text-xs font-bold text-slate-950 shadow-md hover:brightness-105 transition">
            <i class="fa-solid fa-hand-holding-heart text-rose-700"></i>
            <span>Donar con Bre-B (@EMANCIPACION)</span>
          </a>
        </div>
      </section>

      {{-- Columna 2: Menú de navegación --}}
      <section aria-labelledby="footer-nav">
        <h2 id="footer-nav" class="text-xs uppercase tracking-widest font-extrabold text-amber-300 mb-4 flex items-center gap-2">
          <span class="w-4 h-0.5 bg-amber-400 rounded-full"></span>
          <span>Explorar</span>
        </h2>
        <ul class="grid grid-cols-2 gap-x-4 gap-y-2.5 text-sm">
          <li>
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-amber-300 transition">
              <i class="fa-solid fa-chevron-right text-[10px] text-emerald-400"></i>
              <span>Inicio</span>
            </a>
          </li>
          <li>
            <a href="{{ url('en-vivo') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-amber-300 transition">
              <i class="fa-solid fa-chevron-right text-[10px] text-rose-400"></i>
              <span>En Vivo</span>
            </a>
          </li>
          <li>
            <a href="{{ url('worship') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-amber-300 transition">
              <i class="fa-solid fa-chevron-right text-[10px] text-emerald-400"></i>
              <span>Cultos</span>
            </a>
          </li>
          <li>
            <a href="{{ url('worship-home') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-amber-300 transition">
              <i class="fa-solid fa-chevron-right text-[10px] text-emerald-400"></i>
              <span>Palabra</span>
            </a>
          </li>
          <li>
            <a href="{{ url('biblia') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-amber-300 transition">
              <i class="fa-solid fa-chevron-right text-[10px] text-emerald-400"></i>
              <span>Biblia</span>
            </a>
          </li>
          <li>
            <a href="{{ url('library') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-amber-300 transition">
              <i class="fa-solid fa-chevron-right text-[10px] text-emerald-400"></i>
              <span>Biblioteca</span>
            </a>
          </li>
          <li>
            <a href="{{ url('lumbrera') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-amber-300 transition">
              <i class="fa-solid fa-chevron-right text-[10px] text-emerald-400"></i>
              <span>Programas</span>
            </a>
          </li>
          <li>
            <a href="{{ route('donate') }}" class="inline-flex items-center gap-2 text-amber-300 hover:text-amber-200 font-semibold transition">
              <i class="fa-solid fa-chevron-right text-[10px] text-amber-400"></i>
              <span>Donaciones</span>
            </a>
          </li>
        </ul>
      </section>

      {{-- Columna 3: Legal y Contacto --}}
      <section aria-labelledby="footer-legal">
        <h2 id="footer-legal" class="text-xs uppercase tracking-widest font-extrabold text-amber-300 mb-4 flex items-center gap-2">
          <span class="w-4 h-0.5 bg-amber-400 rounded-full"></span>
          <span>Legal &amp; Contacto</span>
        </h2>
        <ul class="space-y-2.5 text-sm">
          <li>
            <a href="{{ url('privacy') }}"
               class="inline-flex items-center gap-2.5 text-white/80 hover:text-white transition">
              <i class="fa-solid fa-shield-halved text-xs text-emerald-400 w-4 text-center"></i>
              <span>Tratamiento de datos</span>
            </a>
          </li>
          <li>
            <a href="{{ url('rights') }}"
               class="inline-flex items-center gap-2.5 text-white/80 hover:text-white transition">
              <i class="fa-solid fa-gavel text-xs text-emerald-400 w-4 text-center"></i>
              <span>Derechos del titular</span>
            </a>
          </li>
          <li>
            <a href="{{ url('pqr') }}"
               class="inline-flex items-center gap-2.5 text-white/80 hover:text-white transition">
              <i class="fa-solid fa-comments text-xs text-emerald-400 w-4 text-center"></i>
              <span>PQR en línea</span>
            </a>
          </li>
          <li>
            <a href="mailto:radio@emancipacioncristianaafro.org"
               class="inline-flex items-center gap-2.5 text-white/80 hover:text-amber-300 transition break-all">
              <i class="fa-solid fa-envelope text-xs text-amber-300 w-4 text-center shrink-0"></i>
              <span>radio@emancipacioncristianaafro.org</span>
            </a>
          </li>
        </ul>
      </section>

      {{-- Columna 4: Comunidad & Acceso en rejilla uniforme --}}
      <section aria-labelledby="footer-links">
        <h2 id="footer-links" class="text-xs uppercase tracking-widest font-extrabold text-amber-300 mb-4 flex items-center gap-2">
          <span class="w-4 h-0.5 bg-amber-400 rounded-full"></span>
          <span>Comunidad</span>
        </h2>

        <div class="grid grid-cols-2 gap-2">
          <a href="https://tunein.com/radio/Radio-Emancipacin-Cristiana-Afro-s292735/"
             target="_blank" rel="noopener" title="TuneIn"
             class="inline-flex items-center justify-start gap-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 px-3 py-2 text-xs font-medium text-white transition">
            <img src="{{ asset('images/brands/tunein.webp') }}" class="h-3.5 w-3.5 shrink-0" alt="TuneIn">
            <span>TuneIn</span>
          </a>

          <a href="https://www.youtube.com/@tezbrillante"
             target="_blank" rel="noopener" title="YouTube"
             class="inline-flex items-center justify-start gap-2 rounded-xl bg-white/10 hover:bg-red-600/80 border border-white/15 px-3 py-2 text-xs font-medium text-white transition">
            <i class="fa-brands fa-youtube text-red-400 shrink-0"></i>
            <span>YouTube</span>
          </a>

          <a href="https://www.instagram.com/tez_brillante/"
             target="_blank" rel="noopener" title="Instagram"
             class="inline-flex items-center justify-start gap-2 rounded-xl bg-white/10 hover:bg-pink-600/70 border border-white/15 px-3 py-2 text-xs font-medium text-white transition">
            <i class="fa-brands fa-instagram text-pink-300 shrink-0"></i>
            <span>Instagram</span>
          </a>

          <a href="https://webmail1.hostinger.co/" target="_blank" rel="noopener" title="Correo"
             class="inline-flex items-center justify-start gap-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 px-3 py-2 text-xs font-medium text-white transition">
            <i class="fa-solid fa-square-envelope text-amber-300 shrink-0"></i>
            <span>Correo</span>
          </a>

          @auth
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>

            <a href="{{ url('dashboard') }}" title="Dashboard"
               class="inline-flex items-center justify-start gap-2 rounded-xl bg-emerald-500/20 hover:bg-emerald-500/35 border border-emerald-400/30 px-3 py-2 text-xs font-semibold text-emerald-200 transition">
              <i class="fa-solid fa-table-columns shrink-0"></i>
              <span>Dashboard</span>
            </a>

            <a href="#"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               title="Cerrar sesión"
               class="inline-flex items-center justify-start gap-2 rounded-xl bg-white/10 hover:bg-rose-600/70 border border-white/15 px-3 py-2 text-xs font-medium text-white transition">
              <i class="fa-solid fa-right-from-bracket shrink-0"></i>
              <span>Salir</span>
            </a>
          @else
            <a href="{{ route('login') }}" title="Iniciar sesión"
               class="col-span-2 inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 px-3 py-2 text-xs font-medium text-white transition">
              <i class="fa-solid fa-right-to-bracket text-emerald-300 shrink-0"></i>
              <span>Iniciar sesión (Panel)</span>
            </a>
          @endauth
        </div>
      </section>
    </div>

    @php
      $versionService = app(\App\Services\VersionService::class);
      $footerVersion = $versionService->getVersion();
      $footerCommit = $versionService->getShortCommit();
      $footerCommitUrl = $versionService->getCommitUrl();
    @endphp

    {{-- Separador + barra inferior --}}
    <hr class="mt-10 mb-5 border-white/15">

    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-white/75">
      <div class="flex flex-wrap items-center gap-2">
        <span>&copy; {{ date('Y') }} Emancipación Cristiana Afro • Todos los derechos reservados</span>
        <span class="opacity-40">|</span>
        <a href="{{ route('about') }}" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/10 text-amber-300 font-mono text-xs transition" title="Ver información del sistema y registro de cambios">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
          {{ $footerVersion }}
        </a>
        @if($footerCommitUrl)
          <a href="{{ $footerCommitUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 opacity-75 hover:opacity-100 hover:text-white transition font-mono text-xs" title="Ver compilación en GitHub">
            <i class="fa-brands fa-github text-xs"></i>
            <span>{{ $footerCommit }}</span>
          </a>
        @endif
      </div>
      <img src="{{ asset('images/brands/logoda.png') }}" class="h-5 w-5 opacity-85 hover:opacity-100 transition" alt="Logo DA">
    </div>

  </div>
</footer>
