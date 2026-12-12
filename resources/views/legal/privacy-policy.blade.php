@extends('layouts.main')

@section('title', 'Política de Privacidad')
@section('meta_description', 'Política de privacidad y tratamiento de datos personales de Emancipación Comunidad Cristiana Afro (E.C.C.A) conforme a la Ley 1581 de 2012 en Colombia.')

@section('page-hero')
  <div class="space-y-4">
    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100/90 dark:bg-emerald-900/50 border border-emerald-200 dark:border-emerald-700/60 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-emerald-800 dark:text-emerald-300">
      <i class="fa-solid fa-shield-halved"></i>
      <span>Cumplimiento · Ley 1581 de 2012 (Colombia)</span>
    </span>

    <div>
      <h1 class="page-title">Política de Privacidad y Tratamiento de Datos</h1>
      <div class="hr-brand"></div>
      <p class="page-subtle">
        Emancipación Comunidad Cristiana Afro (E.C.C.A) · Tez Brillante · Última actualización: {{ now()->locale('es')->translatedFormat('d \d\e F \d\e Y') }}
      </p>
    </div>

    <div class="flex flex-wrap gap-2 pt-1">
      <a href="{{ url('rights') }}" class="chip">
        <i class="fa-solid fa-scale-balanced"></i> Derechos del titular
      </a>
      <a href="{{ url('pqr') }}" class="chip">
        <i class="fa-solid fa-file-pen"></i> PQR en línea
      </a>
      <a href="{{ route('cookies-policy') }}" class="chip">
        <i class="fa-solid fa-cookie-bite"></i> Política de cookies
      </a>
      <a href="{{ route('terms-conditions') }}" class="chip">
        <i class="fa-solid fa-file-contract"></i> Términos y condiciones
      </a>
    </div>
  </div>
@endsection

@section('content')
  @php
    $sections = [
      ['id' => 'sec-1',  'num' => '01', 'title' => 'Responsable del tratamiento'],
      ['id' => 'sec-2',  'num' => '02', 'title' => 'Datos que recopilamos'],
      ['id' => 'sec-3',  'num' => '03', 'title' => 'Finalidad del tratamiento'],
      ['id' => 'sec-4',  'num' => '04', 'title' => 'Fundamento legal'],
      ['id' => 'sec-5',  'num' => '05', 'title' => 'Compartición de datos'],
      ['id' => 'sec-6',  'num' => '06', 'title' => 'Seguridad de la información'],
      ['id' => 'sec-7',  'num' => '07', 'title' => 'Retención de datos'],
      ['id' => 'sec-8',  'num' => '08', 'title' => 'Derechos del titular (ARCO)'],
      ['id' => 'sec-9',  'num' => '09', 'title' => 'Cómo ejercer tus derechos'],
      ['id' => 'sec-10', 'num' => '10', 'title' => 'Cookies y rastreo'],
      ['id' => 'sec-11', 'num' => '11', 'title' => 'Cambios en esta política'],
      ['id' => 'sec-12', 'num' => '12', 'title' => 'Autoridades competentes'],
    ];
  @endphp

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

    {{-- Columna lateral: índice y acceso directo PQR --}}
    <aside class="lg:col-span-4 xl:col-span-3 lg:sticky lg:top-24 space-y-4">
      <nav aria-label="Índice de la política"
           class="rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900/75 p-5 shadow-xs">
        <h2 class="text-xs font-extrabold uppercase tracking-wider text-emerald-800 dark:text-emerald-400 mb-3 flex items-center gap-2">
          <i class="fa-solid fa-list-ul"></i>
          <span>Contenido</span>
        </h2>

        <div class="grid grid-cols-2 lg:grid-cols-1 gap-1">
          @foreach($sections as $item)
            <a href="#{{ $item['id'] }}"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-lg text-xs sm:text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-white/10 hover:text-[#2a3d1f] dark:hover:text-emerald-300 transition">
              <span class="font-mono text-[11px] font-bold text-emerald-700 dark:text-emerald-400 shrink-0">{{ $item['num'] }}</span>
              <span class="truncate">{{ $item['title'] }}</span>
            </a>
          @endforeach
        </div>
      </nav>

      <div class="rounded-2xl bg-linear-to-br from-[#2a3d1f] to-[#1a2912] p-5 text-white shadow-md space-y-3 border border-white/10">
        <div class="flex items-center gap-2.5 text-amber-300 font-bold text-sm">
          <i class="fa-solid fa-user-shield"></i>
          <span>¿Necesitas gestionar tus datos?</span>
        </div>
        <p class="text-xs font-normal text-white/85 leading-relaxed m-0">
          Puedes solicitar consulta, rectificación, actualización o supresión de tu información personal en cualquier momento.
        </p>
        <a href="{{ url('pqr') }}"
           class="inline-flex items-center justify-center gap-2 w-full rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold text-xs px-4 py-2.5 transition shadow-sm">
          <i class="fa-solid fa-paper-plane"></i>
          <span>Radicar solicitud PQR</span>
        </a>
      </div>
    </aside>

    {{-- Columna principal --}}
    <div class="lg:col-span-8 xl:col-span-9 space-y-5">

      {{-- Resumen destacado --}}
      <div class="rounded-2xl border border-emerald-200 dark:border-emerald-800/60 bg-emerald-50/70 dark:bg-emerald-950/30 p-5 sm:p-6 flex items-start gap-4">
        <span class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-xs">
          <i class="fa-solid fa-lock"></i>
        </span>
        <div class="space-y-1">
          <h2 class="text-base font-bold text-slate-900 dark:text-white m-0">Compromiso de protección de datos</h2>
          <p class="text-sm font-normal text-slate-700 dark:text-slate-300 leading-relaxed m-0">
            En <strong>Emancipación Comunidad Cristiana Afro (E.C.C.A)</strong> tratamos tus datos personales con absoluta reserva,
            finalidad legítima y pleno respeto por los principios de legalidad, finalidad, libertad, veracidad, transparencia y seguridad
            establecidos en la <strong>Ley 1581 de 2012</strong> y el Decreto 1377 de 2013.
          </p>
        </div>
      </div>

      {{-- 01 --}}
      <section id="sec-1" class="scroll-mt-24 rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900/75 p-6 sm:p-7 shadow-xs space-y-4">
        <div class="flex items-center gap-3">
          <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 font-mono text-xs font-extrabold">01</span>
          <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white m-0">Responsable del tratamiento de datos</h2>
        </div>
        <p class="text-sm sm:text-[15px] font-normal text-slate-600 dark:text-slate-300 leading-relaxed">
          <strong>Emancipación Comunidad Cristiana Afro (E.C.C.A)</strong> — portal <em>Tez Brillante</em> — es la organización responsable
          del tratamiento de tus datos personales conforme a la Ley 1581 de 2012 y sus decretos reglamentarios en la República de Colombia.
        </p>
        <div class="grid sm:grid-cols-3 gap-3 pt-1">
          <div class="rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200/70 dark:border-white/10 p-3.5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Correo oficial</div>
            <a href="mailto:radio@emancipacioncristianaafro.org" class="text-xs sm:text-sm font-semibold text-emerald-700 dark:text-emerald-400 hover:underline break-all">
              radio@emancipacioncristianaafro.org
            </a>
          </div>
          <div class="rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200/70 dark:border-white/10 p-3.5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Atención en línea</div>
            <a href="{{ url('pqr') }}" class="text-xs sm:text-sm font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">
              Canal PQR Tez Brillante
            </a>
          </div>
          <div class="rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200/70 dark:border-white/10 p-3.5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Jurisdicción</div>
            <span class="text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-200">Bogotá D.C., Colombia</span>
          </div>
        </div>
      </section>

      {{-- 02 --}}
      <section id="sec-2" class="scroll-mt-24 rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900/75 p-6 sm:p-7 shadow-xs space-y-4">
        <div class="flex items-center gap-3">
          <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 font-mono text-xs font-extrabold">02</span>
          <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white m-0">Información que recopilamos</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-4">
          <div class="rounded-xl bg-slate-50/90 dark:bg-white/5 border border-slate-200/70 dark:border-white/10 p-4 space-y-2.5">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2 m-0">
              <i class="fa-solid fa-id-card text-emerald-600 dark:text-emerald-400"></i>
              <span>Datos personales directos</span>
            </h3>
            <ul class="space-y-1.5 text-sm font-normal text-slate-600 dark:text-slate-300 p-0 m-0">
              <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-[11px] mt-1.5 shrink-0"></i><span>Nombre completo</span></li>
              <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-[11px] mt-1.5 shrink-0"></i><span>Correo electrónico</span></li>
              <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-[11px] mt-1.5 shrink-0"></i><span>Teléfono de contacto</span></li>
              <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-[11px] mt-1.5 shrink-0"></i><span>Información voluntaria en formularios y donaciones</span></li>
            </ul>
          </div>

          <div class="rounded-xl bg-slate-50/90 dark:bg-white/5 border border-slate-200/70 dark:border-white/10 p-4 space-y-2.5">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2 m-0">
              <i class="fa-solid fa-globe text-emerald-600 dark:text-emerald-400"></i>
              <span>Datos técnicos y de navegación</span>
            </h3>
            <ul class="space-y-1.5 text-sm font-normal text-slate-600 dark:text-slate-300 p-0 m-0">
              <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-[11px] mt-1.5 shrink-0"></i><span>Dirección IP y fecha de acceso</span></li>
              <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-[11px] mt-1.5 shrink-0"></i><span>Tipo de navegador y dispositivo</span></li>
              <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-[11px] mt-1.5 shrink-0"></i><span>Preferencias de tema y sesión</span></li>
              <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-[11px] mt-1.5 shrink-0"></i><span>Páginas consultadas en el sitio</span></li>
            </ul>
          </div>

          <div class="rounded-xl bg-slate-50/90 dark:bg-white/5 border border-slate-200/70 dark:border-white/10 p-4 space-y-2.5">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2 m-0">
              <i class="fa-solid fa-comments text-emerald-600 dark:text-emerald-400"></i>
              <span>Datos de comunicación</span>
            </h3>
            <ul class="space-y-1.5 text-sm font-normal text-slate-600 dark:text-slate-300 p-0 m-0">
              <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-[11px] mt-1.5 shrink-0"></i><span>Consultas, peticiones y PQR</span></li>
              <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-[11px] mt-1.5 shrink-0"></i><span>Suscripciones a boletines</span></li>
              <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-[11px] mt-1.5 shrink-0"></i><span>Constancia de aceptación de privacidad</span></li>
            </ul>
          </div>
        </div>
      </section>

      {{-- 03 --}}
      <section id="sec-3" class="scroll-mt-24 rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900/75 p-6 sm:p-7 shadow-xs space-y-3">
        <div class="flex items-center gap-3">
          <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 font-mono text-xs font-extrabold">03</span>
          <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white m-0">Finalidad del tratamiento</h2>
        </div>
        <p class="text-sm sm:text-[15px] font-normal text-slate-600 dark:text-slate-300">
          Utilizamos los datos personales únicamente para fines legítimos relacionados con la labor ministerial, informativa y comunitaria de E.C.C.A:
        </p>
        <ul class="grid sm:grid-cols-2 gap-2.5 p-0 m-0">
          @foreach([
            'Prestar y mejorar los contenidos digitales, transmisiones y recursos bíblicos.',
            'Gestionar solicitudes, PQR, suscripciones y aportes voluntarios.',
            'Enviar comunicaciones informativas del ministerio previa autorización.',
            'Cumplir obligaciones legales, contables y regulatorias vigentes.',
            'Garantizar la seguridad operativa del sitio y prevenir accesos maliciosos.',
            'Recordar preferencias técnicas del usuario como el modo visual o sesión.',
          ] as $purpose)
            <li class="font-normal flex items-start gap-2.5 rounded-xl bg-slate-50/70 dark:bg-white/5 px-3.5 py-2.5 text-sm text-slate-700 dark:text-slate-300">
              <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 mt-1 shrink-0"></i>
              <span>{{ $purpose }}</span>
            </li>
          @endforeach
        </ul>
      </section>

      {{-- 04 & 05 --}}
      <div class="grid md:grid-cols-2 gap-5">
        <section id="sec-4" class="scroll-mt-24 rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900/75 p-6 shadow-xs space-y-3">
          <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 font-mono text-xs font-extrabold">04</span>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white m-0">Fundamento legal</h2>
          </div>
          <ul class="space-y-2 text-sm font-normal text-slate-600 dark:text-slate-300 p-0 m-0">
            <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-gavel text-emerald-600 dark:text-emerald-400 text-xs mt-1.5 shrink-0"></i><span><strong>Consentimiento previo, expreso e informado</strong> del titular.</span></li>
            <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-gavel text-emerald-600 dark:text-emerald-400 text-xs mt-1.5 shrink-0"></i><span><strong>Cumplimiento de deberes legales</strong> conforme a la normativa colombiana.</span></li>
            <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-gavel text-emerald-600 dark:text-emerald-400 text-xs mt-1.5 shrink-0"></i><span><strong>Ejecución de solicitudes o servicios</strong> requeridos por el usuario.</span></li>
            <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-gavel text-emerald-600 dark:text-emerald-400 text-xs mt-1.5 shrink-0"></i><span><strong>Interés legítimo y seguridad</strong> en la operación de la plataforma.</span></li>
          </ul>
        </section>

        <section id="sec-5" class="scroll-mt-24 rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900/75 p-6 shadow-xs space-y-3">
          <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 font-mono text-xs font-extrabold">05</span>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white m-0">Compartición de datos</h2>
          </div>
          <p class="text-sm font-normal text-slate-600 dark:text-slate-300 leading-relaxed m-0">
            <strong>Tus datos NO se venden ni se ceden a terceros</strong> sin autorización previa, salvo en los casos estrictamente necesarios:
          </p>
          <ul class="space-y-2 text-sm font-normal text-slate-600 dark:text-slate-300 p-0 m-0">
            <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-server text-emerald-600 dark:text-emerald-400 text-xs mt-1.5 shrink-0"></i><span><strong>Proveedores tecnológicos esenciales</strong> (alojamiento, correo y pasarelas de pago) bajo confidencialidad.</span></li>
            <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-landmark text-emerald-600 dark:text-emerald-400 text-xs mt-1.5 shrink-0"></i><span><strong>Autoridades competentes</strong> cuando medie requerimiento legal válido.</span></li>
          </ul>
        </section>
      </div>

      {{-- 06 & 07 --}}
      <div class="grid md:grid-cols-2 gap-5">
        <section id="sec-6" class="scroll-mt-24 rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900/75 p-6 shadow-xs space-y-3">
          <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 font-mono text-xs font-extrabold">06</span>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white m-0">Seguridad de la información</h2>
          </div>
          <p class="text-sm font-normal text-slate-600 dark:text-slate-300 leading-relaxed">
            Aplicamos medidas técnicas y administrativas para prevenir adulteración, pérdida, consulta o acceso no autorizado:
          </p>
          <ul class="space-y-1.5 text-sm font-normal text-slate-600 dark:text-slate-300 p-0 m-0">
            <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-[11px] mt-1.5 shrink-0"></i><span>Cifrado SSL/TLS obligatorio en todo el portal.</span></li>
            <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-[11px] mt-1.5 shrink-0"></i><span>Control de acceso autenticado y privilegios por rol.</span></li>
            <li class="font-normal flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-[11px] mt-1.5 shrink-0"></i><span>Limitación de tasa en formularios y verificación criptográfica de integridad en activos sensibles.</span></li>
          </ul>
        </section>

        <section id="sec-7" class="scroll-mt-24 rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900/75 p-6 shadow-xs space-y-3">
          <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 font-mono text-xs font-extrabold">07</span>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white m-0">Retención de datos</h2>
          </div>
          <p class="text-sm font-normal text-slate-600 dark:text-slate-300 leading-relaxed">
            Conservamos los datos personales solo durante el tiempo necesario para cumplir la finalidad autorizada, atender peticiones vigentes
            o satisfacer obligaciones legales y contables. Una vez cumplida dicha finalidad, se procede a su eliminación segura o anonimización.
          </p>
        </section>
      </div>

      {{-- 08 --}}
      <section id="sec-8" class="scroll-mt-24 rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900/75 p-6 sm:p-7 shadow-xs space-y-4">
        <div class="flex items-center gap-3">
          <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 font-mono text-xs font-extrabold">08</span>
          <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white m-0">Derechos del titular (Habeas Data)</h2>
        </div>
        <p class="text-sm sm:text-[15px] font-normal text-slate-600 dark:text-slate-300">
          De conformidad con el artículo 8 de la Ley 1581 de 2012, como titular de los datos tienes derecho a:
        </p>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
          @foreach([
            ['Acceso', 'Conocer de forma gratuita los datos personales que hayan sido objeto de tratamiento.'],
            ['Actualización y rectificación', 'Corregir información parcial, inexacta, incompleta o fraccionada.'],
            ['Prueba de autorización', 'Solicitar constancia del consentimiento otorgado, salvo excepciones legales.'],
            ['Supresión (olvido)', 'Pedir la eliminación de tus datos cuando no se respeten principios o no exista deber legal.'],
            ['Revocación', 'Retirar la autorización de tratamiento en cualquier momento mediante solicitud formal.'],
            ['Quejas ante la SIC', 'Acudir ante la Superintendencia de Industria y Comercio por infracciones a la ley.'],
          ] as [$rightTitle, $rightDesc])
            <div class="rounded-xl border border-slate-200/80 dark:border-white/10 bg-slate-50/70 dark:bg-white/5 p-4 space-y-1">
              <div class="text-sm font-bold text-slate-900 dark:text-white">{{ $rightTitle }}</div>
              <p class="text-xs font-normal text-slate-600 dark:text-slate-300 leading-relaxed m-0">{{ $rightDesc }}</p>
            </div>
          @endforeach
        </div>
      </section>

      {{-- 09 & 10 --}}
      <div class="grid md:grid-cols-2 gap-5">
        <section id="sec-9" class="scroll-mt-24 rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900/75 p-6 shadow-xs space-y-3">
          <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 font-mono text-xs font-extrabold">09</span>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white m-0">Cómo ejercer tus derechos</h2>
          </div>
          <p class="text-sm font-normal text-slate-600 dark:text-slate-300 leading-relaxed">
            Envía tu solicitud indicando nombre completo, documento o medio de contacto y descripción clara de tu petición a través de
            <a href="{{ url('pqr') }}" class="content-link">PQR en línea</a> o escribiendo a
            <a href="mailto:radio@emancipacioncristianaafro.org" class="content-link">radio@emancipacioncristianaafro.org</a>.
          </p>
          <div class="rounded-xl bg-amber-50/80 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/60 px-4 py-3 text-xs font-normal text-amber-900 dark:text-amber-200">
            <strong>Plazo legal de respuesta:</strong> Consultas en máximo 10 días hábiles y reclamos en máximo 15 días hábiles (Ley 1581 de 2012).
          </div>
        </section>

        <section id="sec-10" class="scroll-mt-24 rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900/75 p-6 shadow-xs space-y-3">
          <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 font-mono text-xs font-extrabold">10</span>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white m-0">Cookies y tecnologías de sesión</h2>
          </div>
          <p class="text-sm font-normal text-slate-600 dark:text-slate-300 leading-relaxed">
            Empleamos cookies técnicas para mantener tu sesión segura, prevenir ataques CSRF y recordar tu preferencia de apariencia y consentimiento.
            Puedes consultar los detalles completos en nuestra <a href="{{ route('cookies-policy') }}" class="content-link">Política de Cookies</a>.
          </p>
        </section>
      </div>

      {{-- 11 & 12 --}}
      <section id="sec-11" class="scroll-mt-24 rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900/75 p-6 shadow-xs space-y-2.5">
        <div class="flex items-center gap-3">
          <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 font-mono text-xs font-extrabold">11</span>
          <h2 class="text-lg font-bold text-slate-900 dark:text-white m-0">Cambios en esta política</h2>
        </div>
        <p class="text-sm font-normal text-slate-600 dark:text-slate-300 leading-relaxed m-0">
          E.C.C.A podrá actualizar esta política para reflejar mejoras en nuestros servicios o cambios normativos. Toda modificación sustancial
          se publicará oportunamente en esta página indicando la fecha de actualización vigente.
        </p>
      </section>

      <section id="sec-12" class="scroll-mt-24 rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white dark:bg-slate-900/75 p-6 shadow-xs space-y-4">
        <div class="flex items-center gap-3">
          <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 font-mono text-xs font-extrabold">12</span>
          <h2 class="text-lg font-bold text-slate-900 dark:text-white m-0">Autoridades de control y contacto</h2>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
          <div class="rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200/70 dark:border-white/10 p-4 space-y-1.5">
            <div class="text-sm font-bold text-slate-900 dark:text-white">Superintendencia de Industria y Comercio (SIC)</div>
            <p class="text-xs font-normal text-slate-600 dark:text-slate-300 m-0">Autoridad nacional de protección de datos personales en Colombia.</p>
            <a href="https://www.sic.gov.co" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">
              <i class="fa-solid fa-up-right-from-square text-[11px]"></i>
              <span>www.sic.gov.co</span>
            </a>
          </div>

          <div class="rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200/70 dark:border-white/10 p-4 space-y-1.5">
            <div class="text-sm font-bold text-slate-900 dark:text-white">Defensoría del Pueblo / Consumidor</div>
            <p class="text-xs font-normal text-slate-600 dark:text-slate-300 m-0">Orientación ciudadana y garantía de derechos constitucionales.</p>
            <a href="https://www.defensoria.gov.co" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">
              <i class="fa-solid fa-up-right-from-square text-[11px]"></i>
              <span>www.defensoria.gov.co</span>
            </a>
          </div>
        </div>
      </section>

    </div>
  </div>
@endsection
