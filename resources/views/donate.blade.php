@extends('layouts.main')

@section('title', 'Donaciones')
@section('meta_description', 'Intercede, comparte y dona por el Ministerio Emancipación (E.C.C.A) usando Llave Bre-B @EMANCIPACION o PayU. Sostén nuestra emisora cristiana 24/7 y obra misionera.')
@section('og_image', asset('images/donate/bre-b-emancipacion-og.jpg'))
@section('og_image_type', 'image/jpeg')
@section('og_image_width', '1024')
@section('og_image_height', '548')

@section('page-hero')
  <div class="max-w-5xl mx-auto">
    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-100 text-amber-900 dark:bg-amber-950/70 dark:text-amber-300 border border-amber-300/70 dark:border-amber-700/60 mb-3">
      <i class="fa-solid fa-hand-holding-heart text-rose-600 dark:text-rose-400"></i>
      <span>Generosidad que transforma</span>
    </div>
    <h1 class="page-title">Donaciones</h1>
    <div class="hr-brand"></div>
    <p class="page-subtle max-w-2xl">
      Te invitamos a donar para seguir compartiendo el Evangelio, sostener nuestra emisora 24/7 y llevar esperanza a cada familia.
    </p>
  </div>
@endsection

@section('content')
@php
  $brebKey         = $brebQr['key'] ?? '@EMANCIPACION';
  $brebHolder      = $brebQr['holder'] ?? 'Emancipación Comunidad Cristiana Afro';
  $qrVerified      = !empty($brebQr['verified']) && !empty($brebQr['data_uri']);
  $qrTampered      = !empty($brebQr['tampered']);

  $heroBadge       = $campaign->hero_badge ?: 'Dona para compartir';
  $heroTitle       = $campaign->hero_title ?: 'Intercede, comparte y dona por el Ministerio Emancipación';
  $heroDescription = $campaign->hero_description ?: 'Cada aporte voluntario es una semilla que se multiplica en transmisión de culto dominical, palabra diaria de vida, estudio bíblico gratuito y acompañamiento espiritual para nuestra comunidad y oyentes alrededor del mundo.';
  $verseText       = $campaign->verse_text ?: '“9 Honra a Jehová con tus bienes, y con las primicias de todos tus frutos; 10 y serán llenos tus graneros con abundancia, y tus lagares rebosarán de mosto.”';
  $verseReference  = $campaign->verse_reference ?: 'Proverbios 3:9-10 • RVR1960';
  $campaignImage   = asset(ltrim((string) ($campaign->campaign_image ?: 'images/donate/bre-b-emancipacion.jpg'), '/'));
  $showReportForm  = (bool) ($campaign->show_report_form ?? true);
  $showPayuForm    = (bool) ($campaign->show_payu_form ?? false) && !empty($payuReady);
@endphp

<div class="max-w-5xl mx-auto space-y-8"
     x-data="{
        copied: false,
        shared: false,
        qrCompromised: false,
        copyKey() {
            navigator.clipboard.writeText(@js($brebKey)).then(() => {
                this.copied = true;
                setTimeout(() => this.copied = false, 2500);
            });
        },
        sharePage() {
            const shareData = {
                title: 'Donaciones — Ministerio Emancipación (E.C.C.A)',
                text: 'Intercede, comparte y dona por el Ministerio Emancipación a través de la llave Bre-B ' + @js($brebKey) + '.',
                url: window.location.href
            };
            if (navigator.share) {
                navigator.share(shareData).catch(() => {});
            } else {
                navigator.clipboard.writeText(shareData.text + ' ' + shareData.url).then(() => {
                    this.shared = true;
                    setTimeout(() => this.shared = false, 2500);
                });
            }
        }
     }">

  {{-- Tarjeta principal: Mensaje de invitación + Imagen adjunta Bre-B --}}
  <section class="relative overflow-hidden rounded-3xl bg-linear-to-br from-[#1f3216] via-[#2a3d1f] to-emerald-950 text-white shadow-2xl border border-amber-400/30">
    {{-- Decoración sutil --}}
    <div class="absolute -right-24 -top-24 w-72 h-72 rounded-full bg-amber-400/15 blur-3xl pointer-events-none"></div>
    <div class="absolute -left-24 -bottom-24 w-72 h-72 rounded-full bg-emerald-400/15 blur-3xl pointer-events-none"></div>

    <div class="relative z-10 p-6 sm:p-10 space-y-8">
      {{-- Mensaje de invitación a donar para compartir --}}
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-6 space-y-5">
          <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-400/20 border border-amber-300/40 text-amber-200 text-xs font-bold uppercase tracking-wider">
            <i class="fa-solid fa-heart text-amber-300"></i>
            {{ $heroBadge }}
          </span>

          <h2 class="text-2xl sm:text-4xl font-black tracking-tight leading-tight text-white">
            {{ $heroTitle }}
          </h2>

          <p class="text-sm sm:text-base text-emerald-100/95 leading-relaxed">
            {{ $heroDescription }}
          </p>

          <blockquote class="rounded-2xl bg-black/25 border-l-4 border-amber-400 p-4 text-sm text-amber-100/95 italic">
            {{ $verseText }}
            <footer class="mt-2 not-italic font-bold text-amber-300 text-xs uppercase tracking-wider">
              {{ $verseReference }}
            </footer>
          </blockquote>
        </div>

        {{-- Imagen adjunta Bre-B --}}
        <div class="lg:col-span-6">
          <a href="{{ $campaignImage }}"
             data-lightbox="donate-breb"
             data-title="Dona a Llave Bre-B {{ $brebKey }} — Ministerio Emancipación"
             class="block group relative rounded-2xl overflow-hidden shadow-2xl ring-2 ring-amber-400/50 hover:ring-amber-300 transition-all duration-300 bg-amber-400/10">
            <img src="{{ $campaignImage }}"
                 alt="Dona a Llave Bre-B {{ $brebKey }} — Intercede, comparte y dona por el Ministerio Emancipación"
                 class="w-full h-auto object-contain transition-transform duration-500 group-hover:scale-[1.02]"
                 loading="eager"
                 decoding="async">
            <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-full bg-black/70 backdrop-blur-md text-white text-xs font-semibold px-3 py-1.5 opacity-90 group-hover:opacity-100 transition">
              <i class="fa-solid fa-magnifying-glass-plus text-amber-300"></i>
              Ampliar imagen
            </span>
          </a>
        </div>
      </div>

      {{-- Sección de pago: Llave Bre-B + Escaneo QR verificado contra alteraciones --}}
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        {{-- Panel izquierdo: Llave Bre-B interactiva --}}
        <div class="lg:col-span-7 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 p-5 sm:p-6 flex flex-col justify-between gap-5">
          <div class="space-y-2">
            <p class="text-xs font-bold uppercase tracking-wider text-amber-300">
              Llave Bre-B Oficial (Transferencia inmediata en Colombia)
            </p>
            <div class="flex flex-wrap items-center gap-3">
              <span class="text-2xl sm:text-3xl font-black tracking-wide text-white font-mono select-all">
                {{ $brebKey }}
              </span>
              <span class="inline-flex items-center gap-1 text-xs px-2.5 py-0.5 rounded-full bg-emerald-500/30 text-emerald-100 border border-emerald-400/40">
                <i class="fa-solid fa-shield-halved text-emerald-300"></i>
                Titular: {{ $brebHolder }}
              </span>
            </div>
            <p class="text-xs text-emerald-100/85 leading-relaxed">
              Al transferir o escanear el código QR desde tu app bancaria, verifica siempre en pantalla que la llave de destino sea <strong class="text-amber-300 font-mono">{{ $brebKey }}</strong> antes de confirmar.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3">
            <button type="button"
                    @click="copyKey()"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-amber-400 to-yellow-400 hover:from-amber-300 hover:to-yellow-300 text-slate-950 font-bold px-5 py-3 text-sm shadow-lg transition active:scale-95 cursor-pointer">
              <i class="fa-solid" :class="copied ? 'fa-check text-emerald-800' : 'fa-copy'"></i>
              <span x-text="copied ? '¡Llave copiada!' : 'Copiar llave {{ $brebKey }}'"></span>
            </button>

            <button type="button"
                    @click="sharePage()"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold px-4 py-3 text-sm border border-white/25 transition active:scale-95 cursor-pointer">
              <i class="fa-solid" :class="shared ? 'fa-check text-amber-300' : 'fa-share-nodes'"></i>
              <span x-text="shared ? '¡Enlace copiado!' : 'Compartir'"></span>
            </button>
          </div>
        </div>

        {{-- Panel derecho: Código QR Bre-B protegido con verificación SHA-256 --}}
        <div class="lg:col-span-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 p-5 sm:p-6 flex flex-col items-center justify-center text-center gap-3">
          @if ($qrVerified)
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/25 border border-emerald-300/40 text-emerald-100 text-[11px] font-bold uppercase tracking-wider">
              <i class="fa-solid fa-lock text-emerald-300"></i>
              QR Bre-B Verificado (SHA-256)
            </div>

            <div x-show="!qrCompromised" class="bg-white p-3 rounded-2xl shadow-xl ring-2 ring-amber-400/50">
              <img id="brebOfficialQrImg"
                   src="{{ $brebQr['data_uri'] }}"
                   data-integrity-sha256="{{ $brebQr['sha256'] }}"
                   alt="Código QR Bre-B oficial para donar a {{ $brebKey }}"
                   class="w-44 h-44 sm:w-48 sm:h-48 object-contain select-none"
                   draggable="false">
            </div>

            <div x-show="qrCompromised" x-cloak class="rounded-xl bg-rose-950/70 border border-rose-400/50 p-4 text-xs text-rose-100">
              <i class="fa-solid fa-triangle-exclamation text-amber-300 text-base mb-1 block"></i>
              Se detectó una alteración en el navegador sobre la imagen QR y fue ocultada por tu seguridad. Usa la llave verificada <strong class="font-mono">{{ $brebKey }}</strong>.
            </div>

            <p class="text-[11px] text-emerald-100/80 leading-snug">
              Escanea desde tu app bancaria compatible con <strong>Bre-B</strong>.<br>
              Huella digital: <span class="font-mono text-amber-200">{{ substr($brebQr['sha256'], 0, 12) }}…</span>
            </p>
          @elseif ($qrTampered)
            <div class="rounded-xl bg-rose-950/70 border border-rose-400/50 p-4 space-y-2 text-xs text-rose-100">
              <i class="fa-solid fa-shield-exclamation text-amber-300 text-2xl"></i>
              <div class="font-bold text-sm text-white">QR bloqueado por verificación de integridad</div>
              <p class="leading-relaxed">
                Por protección antifraude, no mostramos el código QR si su firma SHA-256 en servidor no coincide. Dona de forma segura usando la llave oficial <strong class="font-mono text-amber-300">{{ $brebKey }}</strong>.
              </p>
            </div>
          @else
            <div class="w-12 h-12 rounded-2xl bg-amber-400/20 border border-amber-300/30 flex items-center justify-center text-amber-300">
              <i class="fa-solid fa-qrcode text-2xl"></i>
            </div>
            <div class="space-y-1">
              <div class="text-sm font-bold text-white">Escaneo QR Bre-B protegido</div>
              <p class="text-xs text-emerald-100/85 leading-relaxed max-w-xs">
                Para evitar suplantaciones, el código QR oficial emitido por el banco solo se habilita tras ser fijado y verificado por hash <strong>SHA-256</strong> en el servidor. Mientras tanto, transfiere directo con la llave <strong class="font-mono text-amber-300">{{ $brebKey }}</strong>.
              </p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>

  {{-- Guía rápida en 3 pasos --}}
  <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
    <div class="rounded-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 p-6 shadow-sm">
      <div class="w-11 h-11 rounded-xl bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 flex items-center justify-center font-black text-lg mb-4">
        1
      </div>
      <h3 class="font-bold text-gray-900 dark:text-white mb-1.5">Abre tu app bancaria</h3>
      <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
        Ingresa a tu banco o billetera digital compatible con el sistema de pagos inmediatos <strong>Bre-B</strong> en Colombia.
      </p>
    </div>

    <div class="rounded-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 p-6 shadow-sm">
      <div class="w-11 h-11 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 flex items-center justify-center font-black text-lg mb-4">
        2
      </div>
      <h3 class="font-bold text-gray-900 dark:text-white mb-1.5">Escanea el QR o usa la llave</h3>
      <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
        Elige pagar con <strong>QR Bre-B</strong> o ingresa la llave <strong class="font-mono text-emerald-700 dark:text-emerald-300">{{ $brebKey }}</strong>, verifica el titular y confirma tu aporte.
      </p>
    </div>

    <div class="rounded-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 p-6 shadow-sm">
      <div class="w-11 h-11 rounded-xl bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300 flex items-center justify-center font-black text-lg mb-4">
        3
      </div>
      <h3 class="font-bold text-gray-900 dark:text-white mb-1.5">Comparte e intercede</h3>
      <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
        Comparte esta invitación con familiares y amigos para que juntos sigamos extendiendo el Reino de Dios.
      </p>
    </div>
  </section>

  @if ($showReportForm)
  {{-- Reportar transferencia Bre-B y petición de oración --}}
  <section id="reportar-breb" class="rounded-3xl bg-white dark:bg-gray-800/95 border border-gray-200 dark:border-gray-700 shadow-lg p-6 sm:p-8 space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 dark:border-gray-700 pb-4">
      <div>
        <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">
          <i class="fa-solid fa-receipt"></i>
          Confirmación voluntaria
        </span>
        <h3 class="text-xl font-black text-gray-900 dark:text-white mt-0.5">
          ¿Ya realizaste tu aporte por Bre-B?
        </h3>
        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
          Registra tu comprobante o déjanos tu petición de oración para acompañarte y conciliar tu aporte.
        </p>
      </div>
    </div>

    @if (session('breb_reported'))
      @php $reported = session('breb_reported'); @endphp
      <div class="rounded-2xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/50 p-4 text-sm text-emerald-900 dark:text-emerald-200 flex items-start gap-3">
        <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 text-lg mt-0.5 shrink-0"></i>
        <div>
          <div class="font-bold">¡Gracias, {{ $reported['name'] }}! Hemos registrado tu reporte de donación.</div>
          <p class="text-xs mt-1 text-emerald-800 dark:text-emerald-300">
            Referencia asignada: <strong class="font-mono">{{ $reported['reference'] }}</strong> &bull; Monto reportado: <strong>${{ $reported['amount'] }} COP</strong>. Nuestro equipo verificará la transferencia en el extracto Bre-B y estará orando por ti.
          </p>
        </div>
      </div>
    @endif

    @if ($errors->any())
      <div class="rounded-2xl border border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-950/40 p-4 text-sm text-rose-800 dark:text-rose-200">
        <ul class="list-disc list-inside space-y-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('donate.report_breb') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @csrf
      <div>
        <label for="breb_donor_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">
          Nombre o Familia <span class="text-rose-500">*</span>
        </label>
        <input id="breb_donor_name" name="name" type="text" maxlength="64" required value="{{ old('name') }}"
               placeholder="Ej. Familia Gómez / Iglesia local"
               class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white focus:border-emerald-500 focus:ring-emerald-500">
      </div>

      <div>
        <label for="breb_donor_amount" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">
          Monto transferido (COP) <span class="text-rose-500">*</span>
        </label>
        <input id="breb_donor_amount" name="amount" type="number" min="1000" step="500" required value="{{ old('amount') }}"
               placeholder="Ej. 50000"
               class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white focus:border-emerald-500 focus:ring-emerald-500">
      </div>

      <div>
        <label for="breb_receipt_code" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">
          Número de comprobante / aprobación (opcional)
        </label>
        <input id="breb_receipt_code" name="receipt_code" type="text" maxlength="64" value="{{ old('receipt_code') }}"
               placeholder="Ej. 00481920 o últimos dígitos"
               class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white focus:border-emerald-500 focus:ring-emerald-500">
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label for="breb_donor_email" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">
            Correo (opcional)
          </label>
          <input id="breb_donor_email" name="email" type="email" maxlength="64" value="{{ old('email') }}"
                 placeholder="tucorreo@ejemplo.com"
                 class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white focus:border-emerald-500 focus:ring-emerald-500">
        </div>
        <div>
          <label for="breb_donor_phone" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">
            Teléfono (opcional)
          </label>
          <input id="breb_donor_phone" name="phone" type="text" maxlength="20" value="{{ old('phone') }}"
                 placeholder="+57 300 000 0000"
                 class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white focus:border-emerald-500 focus:ring-emerald-500">
        </div>
      </div>

      <div class="md:col-span-2">
        <label for="breb_donor_message" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">
          Motivo de oración o nota (opcional)
        </label>
        <textarea id="breb_donor_message" name="message" rows="2" maxlength="500"
                  placeholder="Cuéntanos por qué podemos orar contigo..."
                  class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-emerald-500 focus:ring-emerald-500">{{ old('message') }}</textarea>
      </div>

      <div class="md:col-span-2 flex justify-end">
        <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold px-5 py-2.5 text-sm shadow-sm transition cursor-pointer">
          <i class="fa-solid fa-paper-plane"></i>
          <span>Registrar comprobante y oración</span>
        </button>
      </div>
    </form>
  </section>
  @endif

  @if ($showPayuForm)
  {{-- Pasarela alternativa PayU (habilitable desde el dashboard) --}}
  <section class="rounded-3xl bg-white dark:bg-gray-800/95 border border-gray-200 dark:border-gray-700 shadow-lg p-6 sm:p-8 space-y-4">
    <div>
      <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-indigo-700 dark:text-indigo-400">
        <i class="fa-solid fa-credit-card"></i>
        Pasarela en línea
      </span>
      <h3 class="text-xl font-black text-gray-900 dark:text-white mt-0.5">Donar con tarjeta o PSE vía PayU</h3>
      <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">{{ $description }}</p>
    </div>

    <form action="{{ url('adddonor') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @csrf
      <div>
        <label for="payu_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Nombre completo *</label>
        <input id="payu_name" name="name" type="text" maxlength="64" required
               class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white">
      </div>
      <div>
        <label for="payu_donate" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Monto (COP) *</label>
        <input id="payu_donate" name="donate" type="number" min="100" required
               class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white">
      </div>
      <div>
        <label for="payu_email" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Correo electrónico *</label>
        <input id="payu_email" name="email" type="email" maxlength="64" required
               class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white">
      </div>
      <div>
        <label for="payu_phone" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Teléfono</label>
        <input id="payu_phone" name="phone" type="text" maxlength="20"
               class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white">
      </div>
      <div class="md:col-span-2">
        <label for="payu_message" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Mensaje / oración</label>
        <input id="payu_message" name="message" type="text" maxlength="500"
               class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white">
      </div>
      <div class="md:col-span-2 flex justify-end">
        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-5 py-2.5 text-sm shadow-sm transition cursor-pointer">
          <i class="fa-solid fa-lock"></i>
          <span>Continuar a PayU</span>
        </button>
      </div>
    </form>
  </section>
  @endif

</div>

@if ($qrVerified)
@push('scripts')
<script>
(function () {
    const img = document.getElementById('brebOfficialQrImg');
    if (!img) return;
    const expectedSrc = img.getAttribute('src');
    const expectedSha = img.dataset.integritySha256;

    const flagTamper = () => {
        const root = img.closest('[x-data]');
        if (root && root.__x && root.__x.$data) {
            root.__x.$data.qrCompromised = true;
        }
        img.removeAttribute('src');
        img.style.display = 'none';
    };

    const observer = new MutationObserver(() => {
        if (img.getAttribute('src') !== expectedSrc || img.dataset.integritySha256 !== expectedSha) {
            flagTamper();
            observer.disconnect();
        }
    });

    observer.observe(img, { attributes: true, attributeFilter: ['src', 'data-integrity-sha256'] });
})();
</script>
@endpush
@endif
@endsection
