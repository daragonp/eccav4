<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="csrf-token" content="{{ csrf_token() }}">

@php
  $googleTagId  = trim((string) config('services.google_analytics.measurement_id'));
  $isGtmTag     = $googleTagId !== '' && preg_match('/^GTM-[A-Z0-9]+$/i', $googleTagId) === 1;
  $isGa4Tag     = $googleTagId !== '' && preg_match('/^G-[A-Z0-9]+$/i', $googleTagId) === 1;
@endphp
@if($isGtmTag)
  {{-- Google Tag / Tag Manager --}}
  <script async src="https://www.googletagmanager.com/gtm.js?id={{ $googleTagId }}"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', @json($googleTagId));
    (function(){
      var initial = true;
      document.addEventListener('turbo:load', function () {
        if (initial) { initial = false; return; }
        window.dataLayer.push({
          event: 'page_view',
          page_title: document.title,
          page_location: window.location.href,
          page_path: window.location.pathname
        });
      });
    })();
  </script>
@elseif($isGa4Tag)
  {{-- Google Analytics 4 --}}
  <script async src="https://www.googletagmanager.com/gtag/js?id={{ $googleTagId }}"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', @json($googleTagId));
    (function(){
      var initial = true;
      document.addEventListener('turbo:load', function () {
        if (initial) { initial = false; return; }
        gtag('event', 'page_view', {
          page_title: document.title,
          page_location: window.location.href,
          page_path: window.location.pathname
        });
      });
    })();
  </script>
@endif

@php
  $seoPageTitle   = trim($__env->yieldContent('title', 'Tez Brillante'));
  $seoOgTitle     = trim($__env->yieldContent('og_title')) ?: ($seoPageTitle . ' - Emancipación Cristiana Afro');
  $seoDescription = trim($__env->yieldContent('meta_description')) ?: 'Emancipación Comunidad Cristiana Afro (E.C.C.A) · Tez Brillante: emisora cristiana 24/7, cultos dominicales, Palabras de Vida, Biblia en línea y recursos bíblicos.';
  $seoCanonical   = trim($__env->yieldContent('canonical')) ?: url()->current();
  $hasCustomImg   = trim($__env->yieldContent('og_image')) !== '';
  $seoImage       = $hasCustomImg ? trim($__env->yieldContent('og_image')) : asset('images/logo/logo-og.png');
  $seoImageType   = trim($__env->yieldContent('og_image_type')) ?: ($hasCustomImg ? '' : 'image/png');
  $seoImageWidth  = trim($__env->yieldContent('og_image_width')) ?: ($hasCustomImg ? '' : '600');
  $seoImageHeight = trim($__env->yieldContent('og_image_height')) ?: ($hasCustomImg ? '' : '579');
  $seoType        = trim($__env->yieldContent('og_type')) ?: 'website';
  $seoRobots      = trim($__env->yieldContent('meta_robots')) ?: 'index, follow, max-image-preview:large';

  $orgSchema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
      [
        '@type'  => ['Organization', 'RadioStation'],
        'name'   => 'Emancipación Comunidad Cristiana Afro (E.C.C.A) · Tez Brillante',
        'url'    => url('/'),
        'logo'   => asset('images/logo/logo.png'),
        'email'  => 'radio@emancipacioncristianaafro.org',
        'sameAs' => [
          'https://www.youtube.com/@tezbrillante',
          'https://www.instagram.com/tez_brillante/',
          'https://tunein.com/radio/Radio-Emancipacin-Cristiana-Afro-s292735/',
        ],
      ],
      [
        '@type' => 'WebSite',
        'name'  => 'Tez Brillante · E.C.C.A',
        'url'   => url('/'),
        'inLanguage' => 'es-CO',
        'potentialAction' => [
          '@type' => 'SearchAction',
          'target' => url('/search') . '?search={search_term_string}',
          'query-input' => 'required name=search_term_string',
        ],
      ],
    ],
  ];
@endphp

<title>{{ $seoPageTitle }} - Emancipación Cristiana Afro</title>
<meta name="description" content="{{ $seoDescription }}" />
<meta name="robots" content="{{ $seoRobots }}" />
<link rel="canonical" href="{{ $seoCanonical }}" />

{{-- Open Graph (WhatsApp, Facebook, LinkedIn) --}}
<meta property="og:site_name" content="Tez Brillante · E.C.C.A" />
<meta property="og:locale" content="es_CO" />
<meta property="og:type" content="{{ $seoType }}" />
<meta property="og:title" content="{{ $seoOgTitle }}" />
<meta property="og:description" content="{{ $seoDescription }}" />
<meta property="og:url" content="{{ $seoCanonical }}" />
<meta property="og:image" content="{{ $seoImage }}" />
<meta property="og:image:secure_url" content="{{ $seoImage }}" />
@if($seoImageType !== '')
<meta property="og:image:type" content="{{ $seoImageType }}" />
@endif
@if($seoImageWidth !== '' && $seoImageHeight !== '')
<meta property="og:image:width" content="{{ $seoImageWidth }}" />
<meta property="og:image:height" content="{{ $seoImageHeight }}" />
@endif
<meta property="og:image:alt" content="{{ $seoOgTitle }}" />

{{-- Twitter / X Cards --}}
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ $seoOgTitle }}" />
<meta name="twitter:description" content="{{ $seoDescription }}" />
<meta name="twitter:image" content="{{ $seoImage }}" />

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2633231257763494"
     crossorigin="anonymous"></script>

{{-- Favicons / manifest --}}
<link rel="icon" href="{{ asset('images/fav/favicon.svg') }}" type="image/svg+xml" />
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/fav/apple-touch-icon.png') }}" />
<link rel="manifest" href="{{ asset('images/fav/site.webmanifest') }}" />

{{-- Lightbox CSS (versión actualizada) --}}
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css"
      crossorigin="anonymous" referrerpolicy="no-referrer" />

{{-- Pre-set dark antes del CSS (evita FOUC, soporta Claro / Oscuro / Sistema) --}}
<script>
  (function() {
    const theme = localStorage.getItem('theme') || 'system';
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    if (theme === 'dark' || (theme === 'system' && prefersDark)) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
    document.documentElement.dataset.themeMode = theme;
  })();
</script>

{{-- Vite --}}
@vite([
  'resources/css/app.css',
  'resources/css/tw.css',
  'resources/css/radio-player.css',
  'resources/css/privacy-notice.css',
  'resources/js/app.js',
  'resources/js/radio-player.js',
])

<script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}</script>
@stack('schema')
@stack('head')
<script src="https://kit.fontawesome.com/71f1c28685.js" crossorigin="anonymous"></script>
</head>

<body class="min-h-svh flex flex-col font-sans antialiased bg-white text-gray-900 dark:bg-gray-900 dark:text-gray-100">
  
  {{-- Componente Alpine de Privacidad con inicialización segura y sticky footer flex --}}
  <div x-data="privacyNoticeApp()" class="flex-1 flex flex-col min-h-svh w-full">
    
    {{-- Header/Menu --}}
    @include('layouts.menu')

    {{-- Cortinas laterales y anuncio responsive de Evento Especial --}}
    @include('partials.event-curtains')

    {{-- Cabecera de página opcional --}}
    @hasSection('page-hero')
      <div class="w-full page-container page-hero shrink-0">
        @yield('page-hero')
      </div>
    @endif

    {{-- Contenido principal (flex-1 mantiene el footer anclado abajo en páginas cortas) --}}
    <main class="page-container flex-1 w-full py-6 sm:py-10">
      @yield('content')
    </main>

    {{-- Modales globales --}}
    @stack('modals')

    {{-- Footer + Player --}}
    @include('footer')
    @include('player')

    {{-- Aviso de Privacidad --}}
    @include('privacy-notice')

  </div>

  {{-- Lightbox2 ya se incluye empaquetado via Vite en resources/js/app.js --}}

  {{-- Fix z-index para Lightbox --}}
  <style>
    #lightboxOverlay{ z-index:2147483646 !important; position:fixed !important; inset:0 !important; }
    .lightbox, .lb-outerContainer, .lb-dataContainer{ z-index:2147483647 !important; }
  </style>

  {{-- Scripts por vista --}}
  @stack('scripts')
</body>
</html>