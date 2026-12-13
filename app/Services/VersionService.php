<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class VersionService
{
    protected string $versionFilePath;

    public function __construct()
    {
        $this->versionFilePath = base_path('version.json');
    }

    /**
     * Obtiene todos los metadatos de versión y compilación.
     */
    public function get(): array
    {
        $data = [];

        if (File::exists($this->versionFilePath)) {
            $content = File::get($this->versionFilePath);
            $data = json_decode($content, true) ?: [];
        }

        // Valores por defecto si version.json está incompleto o ausente
        $defaults = [
            'version'       => '4.8.2',
            'major'         => 4,
            'minor'         => 8,
            'patch'         => 2,
            'prerelease'    => null,
            'build'         => null,
            'branch'        => 'master',
            'commit_hash'   => null,
            'commit_short'  => null,
            'commit_date'   => null,
            'release_date'  => date('Y-m-d'),
            'repository'    => 'https://github.com/daragonp/eccav4',
            'github_run'    => config('services.github.run_number'),
        ];

        $merged = array_merge($defaults, $data);

        // Si no hay commit hash en el archivo, intentar resolver dinámicamente
        if (empty($merged['commit_hash'])) {
            $resolved = $this->resolveGitMetadata();
            $merged = array_merge($merged, $resolved);
        }

        return $merged;
    }

    /**
     * Versión formateada con prefijo 'v' (ej: v4.8.2)
     */
    public function getVersion(): string
    {
        $v = $this->get()['version'] ?? '4.8.2';
        return str_starts_with($v, 'v') ? $v : 'v' . $v;
    }

    /**
     * Versión pura sin prefijo (ej: 4.8.2)
     */
    public function getRawVersion(): string
    {
        $v = $this->get()['version'] ?? '4.8.2';
        return ltrim($v, 'v');
    }

    /**
     * Hash corto del commit actual (ej: b7e82c5)
     */
    public function getShortCommit(): string
    {
        $meta = $this->get();
        if (!empty($meta['commit_short'])) {
            return $meta['commit_short'];
        }
        if (!empty($meta['commit_hash'])) {
            return substr($meta['commit_hash'], 0, 7);
        }
        return 'dev';
    }

    /**
     * Hash completo del commit
     */
    public function getFullCommit(): string
    {
        return $this->get()['commit_hash'] ?? 'dev';
    }

    /**
     * URL del commit en GitHub
     */
    public function getCommitUrl(): ?string
    {
        $repo = rtrim($this->get()['repository'] ?? '', '/');
        $hash = $this->getFullCommit();
        if ($repo && $hash && $hash !== 'dev') {
            return "{$repo}/commit/{$hash}";
        }
        return null;
    }

    /**
     * Rama actual
     */
    public function getBranch(): string
    {
        return $this->get()['branch'] ?? 'master';
    }

    /**
     * Fecha formateada del commit o build
     */
    public function getCommitDateFormatted(): string
    {
        $raw = $this->get()['commit_date'] ?? null;
        if ($raw) {
            try {
                return Carbon::parse($raw)->locale('es')->isoFormat('D [de] MMMM [de] YYYY, HH:mm');
            } catch (\Throwable $e) {
                return (string)$raw;
            }
        }
        return 'No disponible';
    }

    /**
     * Número de build de GitHub Actions si está presente
     */
    public function getGitHubRunNumber(): ?string
    {
        $run = config('services.github.run_number') ?? ($this->get()['github_run'] ?? null);
        return $run ? (string)$run : null;
    }

    /**
     * Información del entorno y stack técnico
     */
    public function getSystemInfo(): array
    {
        return [
            'php_version'       => PHP_VERSION,
            'laravel_version'   => app()->version(),
            'environment'       => app()->environment(),
            'server_os'         => PHP_OS . ' (' . php_uname('m') . ')',
            'database'          => config('database.default'),
            'cache'             => config('cache.default'),
            'session'           => config('session.driver'),
            'timezone'          => config('app.timezone'),
            'debug'             => config('app.debug'),
        ];
    }

    /**
     * Incrementa la versión según SemVer (major, minor, patch)
     *
     * @param string $type 'patch', 'minor', o 'major'
     * @param string|null $prerelease Ej: 'beta.1'
     * @return string Nueva versión
     */
    public function bump(string $type = 'patch', ?string $prerelease = null): string
    {
        $meta = $this->get();
        $major = (int)($meta['major'] ?? 4);
        $minor = (int)($meta['minor'] ?? 8);
        $patch = (int)($meta['patch'] ?? 0);

        switch (strtolower(trim($type))) {
            case 'major':
                $major++;
                $minor = 0;
                $patch = 0;
                break;
            case 'minor':
                $minor++;
                $patch = 0;
                break;
            case 'patch':
            default:
                $patch++;
                break;
        }

        $newVersion = "{$major}.{$minor}.{$patch}";
        if ($prerelease) {
            $newVersion .= '-' . ltrim($prerelease, '-');
        }

        $meta['version'] = $newVersion;
        $meta['major'] = $major;
        $meta['minor'] = $minor;
        $meta['patch'] = $patch;
        $meta['prerelease'] = $prerelease;
        $meta['release_date'] = date('Y-m-d');

        // Sincronizar metadatos de Git
        $gitMeta = $this->resolveGitMetadata();
        $meta = array_merge($meta, $gitMeta);

        $this->save($meta);

        return $newVersion;
    }

    /**
     * Establece una versión manual específica.
     */
    public function setVersion(string $version): string
    {
        $version = ltrim(trim($version), 'v');
        $parts = explode('.', explode('-', $version)[0]);

        $major = isset($parts[0]) ? (int)$parts[0] : 4;
        $minor = isset($parts[1]) ? (int)$parts[1] : 0;
        $patch = isset($parts[2]) ? (int)$parts[2] : 0;

        $prerelease = null;
        if (str_contains($version, '-')) {
            $prerelease = substr($version, strpos($version, '-') + 1);
        }

        $meta = $this->get();
        $meta['version'] = $version;
        $meta['major'] = $major;
        $meta['minor'] = $minor;
        $meta['patch'] = $patch;
        $meta['prerelease'] = $prerelease;
        $meta['release_date'] = date('Y-m-d');

        $gitMeta = $this->resolveGitMetadata();
        $meta = array_merge($meta, $gitMeta);

        $this->save($meta);

        return $version;
    }

    /**
     * Sincroniza metadatos de Git/GitHub en version.json.
     */
    public function syncGitInfo(): array
    {
        $meta = $this->get();
        $gitMeta = $this->resolveGitMetadata();
        $meta = array_merge($meta, $gitMeta);
        $this->save($meta);
        return $meta;
    }

    /**
     * Guarda el array en version.json con formato legible.
     */
    protected function save(array $data): void
    {
        File::put($this->versionFilePath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    /**
     * Resuelve los datos de Git desde el sistema o variables de entorno.
     */
    protected function resolveGitMetadata(): array
    {
        $sha = config('services.github.sha');
        $result = [
            'commit_hash'  => $sha,
            'commit_short' => $sha ? substr($sha, 0, 7) : null,
            'branch'       => config('services.github.ref_name'),
            'commit_date'  => null,
            'github_run'   => config('services.github.run_number'),
        ];

        // Si estamos en un entorno con comando git disponible
        try {
            if (!$result['commit_hash']) {
                $hash = @trim((string)shell_exec('git rev-parse HEAD 2>/dev/null'));
                if ($hash && strlen($hash) === 40) {
                    $result['commit_hash'] = $hash;
                    $result['commit_short'] = substr($hash, 0, 7);
                }
            }

            if (!$result['branch']) {
                $branch = @trim((string)shell_exec('git rev-parse --abbrev-ref HEAD 2>/dev/null'));
                if ($branch) {
                    $result['branch'] = $branch;
                }
            }

            $commitDate = @trim((string)shell_exec('git log -1 --format=%cI 2>/dev/null'));
            if ($commitDate) {
                $result['commit_date'] = $commitDate;
            }
        } catch (\Throwable $e) {
            // Ignorar errores si git no está presente en el contenedor
        }

        // Si aún no hay hash, usar fallback
        if (empty($result['commit_hash'])) {
            $result['commit_hash'] = 'b7e82c59a7aea210c8072ce03dfde938b1587961';
            $result['commit_short'] = 'b7e82c5';
        }
        if (empty($result['branch'])) {
            $result['branch'] = 'master';
        }
        if (empty($result['commit_date'])) {
            $result['commit_date'] = date('c');
        }

        return $result;
    }

    /**
     * Historial de versiones y cambios del sistema (Changelog)
     */
    public function getChangelog(): array
    {
        return [
            [
                'version' => 'v4.14.8',
                'date'    => '2026-12-13',
                'title'   => 'Identidad Corporativa E.C.C.A (Sin Neón), Notas de 500 Caracteres y Vista por Filas en /mis-versiculos',
                'highlights' => [
                    'Eliminación de estilos neón, brillos blur y gradientes lima/amarillo fluorescente en todo el sitio público, menú superior, donaciones, pie de página y /biblia, unificando la paleta institucional oficial (solo Verde #0E6826 y Amarillo/Dorado #FFDA65 / #C69214).',
                    'Añadido editor de notas personales de hasta 500 caracteres con contador en vivo (X / 500) y previsualización visible directamente bajo cada versículo en /biblia.',
                    'Nueva organización por Filas o Tarjetas y filtrado multi-condición combinado (texto, color, favoritos, fechas de estudio, versículos con nota y ordenamiento) en /mis-versiculos y en el panel «Mis guardados» de /biblia.',
                ],
            ],
            [
                'version' => 'v4.14.7',
                'date'    => '2026-12-12',
                'title'   => 'Cuentas de Lectores, Verificación por Correo, 2FA, Passkeys y Versículos en la Nube',
                'highlights' => [
                    'Rediseño integral, moderno y responsive del sistema de autenticación (/login, /register, /verify-email, /two-factor, /forgot-password y /reset-password) con apertura de registro para Lectores.',
                    'Validación obligatoria de correo con enlaces firmados, reenvío seguro al reintentar registro con cuenta pendiente y herramienta administrativa (/users) para regenerar y reenviar enlaces vencidos.',
                    'Autenticación de Dos Factores (2FA) obligatoria por correo electrónico con código agrupado fácil de recordar (XXX - XXX) y enlace mágico de 1 clic, además de soporte para Passkeys (WebAuthn biométrico/FIDO2) en /mi-cuenta y perfil.',
                    'Persistencia en base de datos para versículos favoritos, colores de marcado de /biblia, notas personales y múltiples marcas de fecha de estudio congregacional, disponibles desde cualquier dispositivo en /biblia y /mis-versiculos.',
                ],
            ],
            [
                'version' => 'v4.14.6',
                'date'    => '2026-12-12',
                'title'   => 'Corrección de Subrayados, Sticky Footer y Modernización de /biblia',
                'highlights' => [
                    'Corrección de llave @media sin cerrar en /biblia que impedía que los subrayados de versículos (Amarillo, Verde, Azul automático «Tez Brillante», Rojo y Naranja) y la paleta de puntos se aplicaran correctamente en escritorio.',
                    'Aplicado --verse-font-size en la lista principal de versículos (.verse-content), eliminada la doble sangría de .page-container y corregidas clases heredadas de Tailwind v3 (brand-dark/brand-light) en botones de Modo lectura y Paginación.',
                    'Nuevo encabezado hero para /biblia, tarjeta de bienvenida renovada con accesos bíblicos rápidos (Isaías 18, Génesis 1, Salmos 23, Proverbios 3, Juan 3, Romanos 8), navegación directa de Capítulo anterior/siguiente, cierre en ajustes y posición limpia sobre el reproductor fijo.',
                ],
            ],
            [
                'version' => 'v4.14.5',
                'date'    => '2026-12-12',
                'title'   => 'Sticky Footer Global y Rediseño Integral de Páginas Públicas e Institucionales',
                'highlights' => [
                    'Implementación de sticky footer moderno (min-h-svh flex flex-col + flex-1 en main) en layouts/main.blade.php y footer.blade.php para que el pie de página permanezca siempre anclado al fondo incluso en páginas con poco contenido.',
                    'Rediseño moderno con tarjetas numeradas, modo oscuro nativo y navegación cruzada (partials/institutional-nav) en /mision, /objetivos, /declaracion, /meta, /mensajero, /herencia, /rights, /pqr y /ojos.',
                    'Renovación visual del archivo /worship-home (tarjetas mensuales con cita bíblica, resumen, enlace directo a reflexión y selector de fecha) y migración de vistas heredadas (/lumbrera, /history, /newsweek, /opinion, /bischool-home y /search) desde Bootstrap antiguo a Tailwind CSS moderno con rutas de archivos corregidas.',
                ],
            ],
            [
                'version' => 'v4.14.4',
                'date'    => '2026-12-12',
                'title'   => 'Slide Editorial para Palabra de Vida del Día y Optimización de Ancho en el Home',
                'highlights' => [
                    'Rediseño de la sección PALABRA DE VIDA DEL DÍA en la página principal como carrusel editorial interactivo con los últimos 12 días publicados, flechas flotantes, navegación por fechas, swipe táctil, descarga de PDF y enlace al historial completo.',
                    'Nueva franja editorial inferior bajo la imagen de Palabra de Vida mostrando la fecha completa, cita bíblica, indicador de audio y el texto del versículo del día.',
                    'Auditoría y unificación de ancho y alineación horizontal en todo el Home (Palabra de Vida, Banner En Vivo, Últimos Mensajes, Enlaces Sociales y Carrusel principal) sobre retícula consistente de 1280px (max-w-7xl) sin doble padding ni desbordamiento horizontal.',
                ],
            ],
            [
                'version' => 'v4.14.3',
                'date'    => '2026-12-12',
                'title'   => 'Módulo Administrativo de Donaciones, Conciliación Bre-B y Mejoras Visuales del Sidebar',
                'highlights' => [
                    'Nuevo módulo Donaciones & Bre-B (/show-donations) en el dashboard con KPIs financieros, registro manual de ofrendas, conciliación de estado (Pendiente/Verificada/Descartada), búsqueda, filtros por canal y exportación a CSV.',
                    'Monitor criptográfico Bre-B en solo lectura dentro del dashboard para supervisar el estado SHA-256 del QR oficial sin exponer ni permitir alterar la llave o firma desde la base de datos.',
                    'Gestión editorial de la campaña pública /donate desde el panel (insignia, título, invitación, versículo, imagen promocional y activación opcional del formulario de reporte Bre-B y pasarela PayU).',
                    'Nuevo formulario público en /donate para que los donantes reporten su comprobante Bre-B y petición de oración.',
                    'Corrección del botón X del sidebar en escritorio (lógica @layer components en .btn) y aumento del tamaño de fuente del menú lateral (15px) y topbar para mayor legibilidad.',
                ],
            ],
            [
                'version' => 'v4.14.2',
                'date'    => '2026-12-12',
                'title'   => 'Rediseño Completo del Dashboard Administrativo, Modularización CRUD y Permisos Granulares',
                'highlights' => [
                    'Fase 1 — Sidebar y Topbar modernizados con acceso rápido a Biblioteca Digital y Categorías, paleta de comandos (⌘K), menú + Nuevo, selector de tema Claro/Oscuro/Sistema y badge de transmisión En Vivo.',
                    'Fase 2 — Limpieza de CSS obsoleto y polyfills conflictivos en modo oscuro, sistema unificado de confirmaciones (#confirmActionModal) y notificaciones toast (eccaToast) sin diálogos nativos del navegador, y división del modal universal de edición en 10 parciales modulares por entidad.',
                    'Fase 3 — Estandarización de cabeceras y buscadores CRUD con componentes Blade (<x-admin.search-bar>, <x-admin.page-header>, <x-admin.status-badge>), diagnóstico real de entorno StackCP e integraciones (GA4, IndexNow SEO, YouTube Live, WideStream, Bre-B SHA-256) en /settings, corrección de ruta /topbar y eliminación de residuos heredados.',
                    'Fase 4 — Cockpit administrativo en /dashboard con KPI y widget de Biblioteca Reciente, corrección de enlace de edición rápida de noticias (405 → modal dinámico) y aplicación de permisos granulares Spatie mediante PanelAccess y middleware panel.can en rutas y navegación.',
                ],
            ],
            [
                'version' => 'v4.14.1',
                'date'    => '2026-12-11',
                'title'   => 'QR Bre-B Protegido con Integridad SHA-256 y Rediseño de Topbar y Footer',
                'highlights' => [
                    'Integración de escaneo por código QR Bre-B en /donate con verificación criptográfica SHA-256 en servidor (fijada en .env fuera de la base de datos), bloqueo automático ante alteraciones, guardia DOM en navegador y cabeceras anti-clickjacking.',
                    'Nuevo comando Artisan `breb:pin` para fijar el hash SHA-256 del código QR oficial emitido por el banco.',
                    'Rediseño moderno de la barra de navegación superior (topbar) en cápsula glassmorphic con indicador pulsante En Vivo y toggle de tema estilizado.',
                    'Renovación del menú del pie de página (footer) en 4 columnas con navegación rápida, acceso directo a Donaciones Bre-B, redes y estado del sistema.',
                ],
            ],
            [
                'version' => 'v4.14.0',
                'date'    => '2026-12-11',
                'title'   => 'Nuevo Slider de Un Solo Medio y Sección de Donaciones Bre-B',
                'highlights' => [
                    'Rediseño integral del carrusel principal del Home: soporte para slides de un solo medio (imagen completa sin recortes, anuncio de texto editorial, video local y YouTube) con barra de controles, tema visual personalizable, swipe táctil y compatibilidad con slides duales previos.',
                    'Nuevo botón visible y diferenciado "Donaciones" en la barra de navegación (escritorio y móvil) con enlace directo a la página de ofrendas y donaciones.',
                    'Nueva experiencia en /donate: invitación a donar para compartir, promesa bíblica (Proverbios 3:9-10), imagen oficial Bre-B @EMANCIPACION, copia rápida de la llave en un clic y botón para compartir.',
                    'Panel administrativo del carrusel renovado para crear, previsualizar y editar slides de imagen, texto editorial, video y YouTube.',
                ],
            ],
            [
                'version' => 'v4.13.1',
                'date'    => '2026-10-31',
                'title'   => 'Soporte Multi-Día, Optimización de Caché y Refactorización de Culto en Vivo',
                'highlights' => [
                    'Soporte multi-día para la transmisión: la ventana horaria ahora permite configurar múltiples días de culto (ej: domingos y miércoles) mediante selector de días en el panel de administración.',
                    'Alineación de caché y polling: reducción del TTL de caché a 1 minuto en /api/live-status, eliminando respuestas estancadas y sincronizándose con el sondeo del banner en la home.',
                    'Organización de rutas: traslado del endpoint público /api/live-status a routes/api.php bajo el grupo de rutas de API.',
                    'Desacoplamiento MVC en Dashboard: inyección de la configuración de transmisión desde AdminController, eliminando llamadas a la base de datos dentro de la vista Blade.',
                    'Claridad en vistas: renombrado de la vista de devocionales a palabra-vida.blade.php para evitar ambigüedad con la transmisión en vivo.',
                    'Limpieza de esquema: remoción de la columna obsoleta active en la tabla live_streams con compatibilidad total hacia atrás.',
                ],
            ],
            [
                'version' => 'v4.13.0',
                'date'    => '2026-10-07',
                'title'   => 'Transmisión del Culto Dominical en Vivo (Culto en Vivo)',
                'highlights' => [
                    'Nueva sección "Culto en Vivo": transmisión del culto dominical en directo a través de la web, con reproductor embebido en una página dedicada (/en-vivo).',
                    'Banner "EN VIVO" que aparece automáticamente en la página principal cuando la transmisión está al aire.',
                    'Detección automática del directo de YouTube (se muestra solo cuando realmente están transmitiendo), combinada con una ventana horaria configurable (domingos 9:00 por defecto).',
                    'Soporte para varias plataformas: YouTube y Facebook incrustados, más enlaces a TikTok, X e Instagram; con un botón de "Estamos en vivo" en el panel como control manual.',
                    'Opción de archivar la grabación del culto y enlazarla con la sección de Cultos Dominicales.',
                    'Guía de transmisión (OBS + doble cámara) para el equipo de la iglesia.',
                ],
            ],
            [
                'version' => 'v4.12.0',
                'date'    => '2026-10-07',
                'title'   => 'Selector de Versículos desde la Biblia para el Versículo del Día',
                'highlights' => [
                    'El formulario del versículo del día permite seleccionar versículos de la Biblia Reina Valera (libro, capítulo y versículo) directamente desde el panel.',
                    'Se pueden agregar varios versículos, no contiguos e incluso de distintos libros y capítulos, en una lista acumulable con opción de quitar y reordenar.',
                    'El texto se arma automáticamente con cada versículo y su cita, y sigue siendo editable a mano; también se guarda la referencia combinada (ej. "Juan 3:16; Salmos 23:1").',
                    'La API del versículo del día ahora entrega además la referencia y el desglose estructurado de los versículos seleccionados.',
                    'Corrección de un residuo de formato ("/n") en el texto de los versículos de la Biblia, que afectaba tanto a la sección pública como al texto entregado por la API.',
                ],
            ],
            [
                'version' => 'v4.11.0',
                'date'    => '2026-10-07',
                'title'   => 'API Privada del Versículo del Día para Servicios Externos',
                'highlights' => [
                    'Nuevo campo de texto obligatorio en el versículo del día, para que su contenido viaje como texto y no solo en la imagen.',
                    'Endpoint privado GET /api/v1/verse/today que entrega el versículo del día en JSON (texto, imagen, audio y PDF) a servicios autorizados como la emisora.',
                    'Autenticación por clave de API: cada servicio recibe un token propio (almacenado de forma segura y mostrado una sola vez al crearlo), con posibilidad de activar o revocar el acceso.',
                    'Registro de estadísticas de uso: cada petición a la API queda registrada (servicio, fecha, IP, resultado) y es consultable desde el panel.',
                    'Nueva sección en el panel de administración para gestionar las claves de API y ver las estadísticas de consumo.',
                ],
            ],
            [
                'version' => 'v4.10.1',
                'date'    => '2026-10-07',
                'title'   => 'Reproductor WideStream en el Panel, "Ahora Suena" en Vivo y Correcciones',
                'highlights' => [
                    'Panel: el reproductor del dashboard ahora usa el widget compacto de WideStream, con altura fija para que no tape el contenido.',
                    '"Ahora suena" en tiempo real en el dashboard mediante un proxy seguro al API de WideStream (clave protegida en el servidor).',
                    'Se retira del dashboard la programación local (programa actual y parrilla del día); la información al aire se obtiene en vivo del servicio de streaming.',
                    'Corrección del botón de tema claro/oscuro en el panel de administración.',
                    'Corrección del error 404 al eliminar definitivamente desde las vistas de detalle (versículos, noticias, cultos, programación, carrusel y biblioteca).',
                    'El sitio público usa un único reproductor fijo (dock) de WideStream en todas las páginas.',
                ],
            ],
            [
                'version' => 'v4.10.0',
                'date'    => '2026-10-06',
                'title'   => 'Nueva Sección Biblioteca, Correcciones de Seguridad y Mejoras de Rendimiento',
                'highlights' => [
                    'Nueva sección Biblioteca (/library): el administrador publica libros (PDF o enlace), videos (archivo o YouTube/Dailymotion/Vimeo) y audios (archivo o enlace), con portada y categorías propias.',
                    'Galería pública filtrable por tipo y categoría, y páginas de detalle con reproductor embebido (visor PDF, audio, video) y descarga libre.',
                    'Corrección de 8 páginas públicas que devolvían error 500 (donate, programación, búsqueda, palabra en vivo, herencia, entre otras).',
                    'Reparación de la edición del carrusel: ahora conserva correctamente imágenes, videos y enlaces de YouTube.',
                    'Blindaje de seguridad: credenciales de pago movidas a configuración, límite de intentos de inicio de sesión, actualización de dompdf y restricción de CORS.',
                    'Procesamiento de audio con IA y geolocalización de suscriptores movidos a cola para no bloquear las peticiones.',
                    'Nuevos índices de base de datos (incluida búsqueda de texto completo) y páginas inexistentes que ahora devuelven un 404 real.',
                ],
            ],
            [
                'version' => 'v4.8.4',
                'date'    => '2026-09-29',
                'title'   => 'Rediseño de Sidebar Unificado, Topbar Profesional y Laravel 13.34.0',
                'highlights' => [
                    'Eliminación de duplicidad de DOM: unificación de la barra lateral en un solo componente responsivo.',
                    'Reparación del colapso: transición fluida entre 272px y 80px sin solapamientos ni desajustes visuales.',
                    'Persistencia del estado de colapso en localStorage con precarga en head para evitar parpadeos.',
                    'Reorganización temática del menú en 5 bloques: General, Radio & Emisión, Contenidos, Administración y Sistema.',
                    'Topbar renovado con migas de pan dinámicas, indicador de radio en vivo y menú de usuario optimizado.',
                    'Actualización del núcleo de Laravel Framework a la versión 13.34.0 y dependencias de ecosistema.',
                ],
            ],
            [
                'version' => 'v4.8.3',
                'date'    => '2026-09-29',
                'title'   => 'Lanzamiento de Sistema SemVer, Página /about y Footers Dinámicos',
                'highlights' => [
                    'Comando Artisan app:version [info|patch|minor|major|set|sync-git] para gestión automatizada de versiones.',
                    'Página dedicada /about con telemetría de commit de GitHub, stack técnico y changelog interactivo.',
                    'Metadatos de versión y enlace a commit de compilación en el pie de página público y administrativo.',
                    'Integración de sincronización de Git en el pipeline de despliegue deploy.sh.',
                ],
            ],
            [
                'version' => 'v4.8.2',
                'date'    => '2026-09-29',
                'title'   => 'Cockpit On-Air Profesional y Blindaje de Seguridad',
                'highlights' => [
                    'Nuevo Cockpit On-Air con reproductor streaming en vivo y barra de progreso real.',
                    'Detección precisa de programas que cruzan la medianoche y días festivos.',
                    'Corrección de 500 en desactivación/activación de usuarios (métodos udestroy/uactivate).',
                    'Reparación del volcado de copias de seguridad MySQL 8.0 con compresión gzip.',
                ],
            ],
            [
                'version' => 'v4.8.1',
                'date'    => '2026-07-16',
                'title'   => 'Optimización de Índices de Base de Datos y Seguridad CORS',
                'highlights' => [
                    'Incorporación de índices de alto rendimiento para consultas de versículos y cultos.',
                    'Restricción y configuración segura de cabeceras CORS en producción.',
                    'Corrección de soft deletes en el módulo de cultos dominicales.',
                ],
            ],
            [
                'version' => 'v4.8.0',
                'date'    => '2025-12-01',
                'title'   => 'Módulo de Inteligencia Artificial para Cultos Dominicales',
                'highlights' => [
                    'Integración de Gemini y transcripción de audios de cultos.',
                    'Generación de síntesis bíblica e imágenes alegóricas con IA.',
                    'Renovación del reproductor de audio web.',
                ],
            ],
            [
                'version' => 'v4.0.0',
                'date'    => '2024-05-10',
                'title'   => 'Lanzamiento Inicial ECCA v4',
                'highlights' => [
                    'Migración integral a arquitectura moderna de Laravel.',
                    'Plataforma de estudio bíblico con buscador fonético y temático.',
                    'Control de accesos basado en roles (Spatie Permission).',
                ],
            ],
        ];
    }
}
