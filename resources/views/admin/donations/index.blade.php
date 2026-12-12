@php
    $showAddButton = \App\Support\PanelAccess::can(auth()->user(), 'manage-donations');
@endphp

@extends('layouts.panel')

@section('title', 'Donaciones y Bre-B')
@section('pageheading', 'Donaciones y Bre-B')

@section('addbutton', 'Registrar aporte')
@section('formaction', route('admin.donations.store'))
@section('modalTitle', 'Registrar donación manual o Bre-B')

@section('modalFields')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="manual_donor_name" class="block text-sm font-medium mb-1">Nombre del donante o familia *</label>
            <input id="manual_donor_name" type="text" name="name" maxlength="64" required
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2">
        </div>
        <div>
            <label for="manual_donor_amount" class="block text-sm font-medium mb-1">Monto (COP) *</label>
            <input id="manual_donor_amount" type="number" name="amount" min="100" step="100" required
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2">
        </div>
        <div>
            <label for="manual_donor_method" class="block text-sm font-medium mb-1">Método *</label>
            <select id="manual_donor_method" name="method"
                    class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2">
                <option value="breb" selected>Bre-B / QR</option>
                <option value="manual">Efectivo / Consignación directa</option>
            </select>
        </div>
        <div>
            <label for="manual_donor_status" class="block text-sm font-medium mb-1">Estado inicial *</label>
            <select id="manual_donor_status" name="status"
                    class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2">
                <option value="verified" selected>Verificada (conciliada)</option>
                <option value="pending">Pendiente de verificación</option>
            </select>
        </div>
        <div>
            <label for="manual_receipt_code" class="block text-sm font-medium mb-1">Comprobante / aprobación</label>
            <input id="manual_receipt_code" type="text" name="receipt_code" maxlength="64" placeholder="Ej. BreB-8812"
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2">
        </div>
        <div>
            <label for="manual_donor_phone" class="block text-sm font-medium mb-1">Teléfono</label>
            <input id="manual_donor_phone" type="text" name="phone" maxlength="20"
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2">
        </div>
        <div class="md:col-span-2">
            <label for="manual_donor_email" class="block text-sm font-medium mb-1">Correo electrónico</label>
            <input id="manual_donor_email" type="email" name="email" maxlength="64"
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2">
        </div>
        <div class="md:col-span-2">
            <label for="manual_donor_message" class="block text-sm font-medium mb-1">Petición de oración o comentario del donante</label>
            <textarea id="manual_donor_message" name="message" rows="2" maxlength="500"
                      class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2"></textarea>
        </div>
        <div class="md:col-span-2">
            <label for="manual_admin_notes" class="block text-sm font-medium mb-1">Notas internas de tesorería</label>
            <textarea id="manual_admin_notes" name="admin_notes" rows="2" maxlength="1000"
                      class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2"></textarea>
        </div>
    </div>
@endsection

@section('datatable')
@php
    $canManageDonations = \App\Support\PanelAccess::can(auth()->user(), 'manage-donations');
    $qrVerified = !empty($brebQr['verified']) && !empty($brebQr['data_uri']);
    $qrTampered = !empty($brebQr['tampered']);
    $campaignPreviewUrl = asset(ltrim((string) ($campaign->campaign_image ?: 'images/donate/bre-b-emancipacion.jpg'), '/'));
@endphp

<div class="space-y-6">

    {{-- Cabecera del módulo --}}
    <x-admin.page-header
        title="Gestión de Donaciones y Bre-B"
        description="Concilia aportes reportados, supervisa la integridad criptográfica SHA-256 del QR Bre-B y personaliza la campaña pública en /donate."
        icon="fa-solid fa-hand-holding-heart"
    >
        <x-slot:actions>
            <a href="{{ route('admin.donations.export', request()->only(['q', 'method', 'status'])) }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                <i class="fa-solid fa-file-csv text-emerald-600"></i>
                <span>Exportar CSV</span>
            </a>
            <a href="{{ route('donate') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 px-3.5 py-2 text-xs font-bold shadow-xs transition">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Ver /donate</span>
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Mensajes flash --}}
    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/40 px-4 py-3 text-sm text-emerald-800 dark:text-emerald-200 flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-950/40 px-4 py-3 text-sm text-rose-800 dark:text-rose-200">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- KPIs financieros y operativos --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="card">
            <div class="card-body p-4 flex items-center justify-between gap-3">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Recaudado verificado</div>
                    <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">
                        ${{ number_format($kpis['verified_total'], 0, ',', '.') }}
                    </div>
                    <div class="text-xs text-emerald-600 dark:text-emerald-400 mt-1">{{ $kpis['verified_count'] }} aportes conciliados</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-circle-dollar-to-slot text-lg"></i>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4 flex items-center justify-between gap-3">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Este mes</div>
                    <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">
                        ${{ number_format($kpis['month_total'], 0, ',', '.') }}
                    </div>
                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Verificados mes actual</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-blue-100 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4 flex items-center justify-between gap-3">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Pendientes por conciliar</div>
                    <div class="text-2xl font-black {{ $kpis['pending_count'] > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-slate-900 dark:text-white' }} mt-1">
                        {{ $kpis['pending_count'] }}
                    </div>
                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Esperando validación</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-hourglass-half text-lg"></i>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4 flex items-center justify-between gap-3">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Canales registrados</div>
                    <div class="text-xl font-black text-slate-900 dark:text-white mt-1">
                        {{ $kpis['breb_count'] }} <span class="text-xs font-semibold text-emerald-600">Bre-B</span>
                        <span class="text-slate-300 dark:text-slate-600 mx-1">/</span>
                        {{ $kpis['payu_count'] }} <span class="text-xs font-semibold text-indigo-600">PayU</span>
                    </div>
                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">PayU en .env: {{ $payuReady ? 'Configurado' : 'Inactivo' }}</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-violet-100 dark:bg-violet-950/60 text-violet-700 dark:text-violet-300 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-qrcode text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Fila 2: Monitor Criptográfico Bre-B (solo lectura) + Campaña /donate --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

        {{-- 1. Monitor Criptográfico Bre-B (Solo Lectura) --}}
        <div class="xl:col-span-5 card">
            <div class="card-body p-5 space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">
                            <i class="fa-solid fa-shield-halved"></i>
                            Monitor de Seguridad (Solo lectura)
                        </span>
                        <h3 class="text-base font-extrabold text-slate-900 dark:text-white mt-0.5">
                            Integridad QR Bre-B
                        </h3>
                    </div>

                    @if ($qrVerified)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300">
                            <i class="fa-solid fa-lock"></i> Verificado SHA-256
                        </span>
                    @elseif ($qrTampered)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 dark:bg-rose-950/70 dark:text-rose-300">
                            <i class="fa-solid fa-triangle-exclamation"></i> Alerta SHA-256
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300">
                            <i class="fa-solid fa-clock"></i> QR sin fijar
                        </span>
                    @endif
                </div>

                @if ($qrVerified)
                    <div class="flex flex-col sm:flex-row items-center gap-4 rounded-2xl bg-slate-50 dark:bg-slate-800/70 p-4 border border-slate-200/80 dark:border-slate-700/70">
                        <div class="bg-white p-2 rounded-xl shadow-xs shrink-0">
                            <img src="{{ $brebQr['data_uri'] }}" alt="QR Bre-B Verificado" class="w-24 h-24 object-contain">
                        </div>
                        <div class="space-y-1 text-xs min-w-0">
                            <div class="font-bold text-slate-900 dark:text-white">Llave oficial: <span class="font-mono text-emerald-700 dark:text-emerald-300">{{ $brebConfig['key'] }}</span></div>
                            <div class="text-slate-600 dark:text-slate-300 truncate">Titular: {{ $brebConfig['holder'] }}</div>
                            <div class="text-slate-500 dark:text-slate-400 font-mono truncate" title="{{ $brebQr['sha256'] }}">
                                SHA-256: {{ substr((string) $brebQr['sha256'], 0, 20) }}…
                            </div>
                        </div>
                    </div>
                @elseif ($qrTampered)
                    <div class="rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 p-4 text-xs text-rose-800 dark:text-rose-200 space-y-1">
                        <div class="font-bold">El archivo QR no coincide con BREB_QR_SHA256 o falta en disco.</div>
                        <p>El servidor bloqueó automáticamente la visualización del QR en <code class="font-mono">/donate</code> para prevenir suplantaciones. Verifica <code class="font-mono">public/{{ $brebConfig['qr_image_path'] ?: 'images/donate/breb-qr-oficial.png' }}</code> vía SSH.</p>
                    </div>
                @else
                    <div class="rounded-2xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200/80 dark:border-slate-700/70 p-4 text-xs text-slate-600 dark:text-slate-300 space-y-2">
                        <div><strong>Llave activa:</strong> <span class="font-mono text-emerald-700 dark:text-emerald-300">{{ $brebConfig['key'] }}</span> ({{ $brebConfig['holder'] }})</div>
                        <p>Aún no has fijado un código QR oficial en el entorno del servidor.</p>
                    </div>
                @endif

                <div class="rounded-xl bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/50 p-3.5 text-xs text-amber-900 dark:text-amber-200 space-y-1.5">
                    <div class="font-bold flex items-center gap-1.5">
                        <i class="fa-solid fa-shield-keyhole"></i>
                        Protección antifraude activa
                    </div>
                    <p class="leading-relaxed">
                        Para impedir que un atacante cambie la llave o el código QR si comprometiera una cuenta web, estos datos solo se configuran en <code class="font-mono">.env</code> ejecutando en el servidor:
                    </p>
                    <code class="block rounded-lg bg-slate-900 text-emerald-300 px-3 py-2 font-mono text-[11px] overflow-x-auto">
                        php artisan breb:pin images/donate/breb-qr-oficial.png --write
                    </code>
                </div>
            </div>
        </div>

        {{-- 2. Personalización de Campaña Pública (/donate) --}}
        <div class="xl:col-span-7 card">
            <div class="card-body p-5 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">
                            <i class="fa-solid fa-sliders"></i>
                            Página pública /donate
                        </span>
                        <h3 class="text-base font-extrabold text-slate-900 dark:text-white mt-0.5">
                            Mensajes, Promesa Bíblica e Imagen de Campaña
                        </h3>
                    </div>
                </div>

                <form action="{{ route('admin.donations.campaign') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="hero_badge" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Insignia superior</label>
                            <input id="hero_badge" name="hero_badge" type="text" maxlength="120" required
                                   value="{{ old('hero_badge', $campaign->hero_badge) }}"
                                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label for="verse_reference" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Cita bíblica</label>
                            <input id="verse_reference" name="verse_reference" type="text" maxlength="120" required
                                   value="{{ old('verse_reference', $campaign->verse_reference) }}"
                                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label for="hero_title" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Título principal de invitación</label>
                            <input id="hero_title" name="hero_title" type="text" maxlength="255" required
                                   value="{{ old('hero_title', $campaign->hero_title) }}"
                                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label for="hero_description" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Mensaje invitando a donar para compartir</label>
                            <textarea id="hero_description" name="hero_description" rows="2" maxlength="2000" required
                                      class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-sm">{{ old('hero_description', $campaign->hero_description) }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label for="verse_text" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Texto del versículo</label>
                            <textarea id="verse_text" name="verse_text" rows="2" maxlength="1000" required
                                      class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-sm">{{ old('verse_text', $campaign->verse_text) }}</textarea>
                        </div>

                        {{-- Imagen promocional (no altera el QR bancario) --}}
                        <div class="md:col-span-2 flex flex-col sm:flex-row sm:items-center gap-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 p-3 border border-slate-200/80 dark:border-slate-700/70">
                            <img src="{{ $campaignPreviewUrl }}" alt="Imagen promocional actual" class="w-28 h-16 rounded-lg object-cover border border-slate-200 dark:border-slate-700 shrink-0">
                            <div class="flex-1 space-y-2">
                                <label for="campaign_image_file" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                                    Imagen promocional de campaña (JPG/PNG/WEBP, máx. 4 MB)
                                </label>
                                <input id="campaign_image_file" name="campaign_image_file" type="file" accept="image/*"
                                       class="block w-full text-xs text-slate-600 dark:text-slate-300">
                                <label class="inline-flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400 cursor-pointer">
                                    <input type="checkbox" name="reset_campaign_image" value="1" class="rounded border-slate-300 text-emerald-600">
                                    <span>Restaurar imagen oficial Bre-B por defecto</span>
                                </label>
                            </div>
                        </div>

                        {{-- Toggles de formularios en /donate --}}
                        <div class="md:col-span-2 flex flex-wrap gap-5 pt-1">
                            <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-200 cursor-pointer">
                                <input type="checkbox" name="show_report_form" value="1"
                                       {{ $campaign->show_report_form ? 'checked' : '' }}
                                       class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                <span>Mostrar formulario de reporte de comprobante Bre-B</span>
                            </label>

                            <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-200 cursor-pointer {{ !$payuReady ? 'opacity-60' : '' }}">
                                <input type="checkbox" name="show_payu_form" value="1"
                                       {{ $campaign->show_payu_form ? 'checked' : '' }}
                                       class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span>Habilitar pasarela PayU en /donate {{ !$payuReady ? '(requiere claves .env)' : '' }}</span>
                            </label>
                        </div>
                    </div>

                    @if ($canManageDonations)
                        <div class="flex justify-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span>Guardar campaña pública</span>
                            </button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

    {{-- Fila 3: Historial y Conciliación --}}
    <div class="card">
        <div class="card-body p-5 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Historial y Conciliación de Aportes</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Verifica los aportes reportados por Bre-B o registra ofrendas recibidas manualmente.</p>
                </div>

                <form method="GET" action="{{ route('admin.donations.index') }}" class="flex flex-wrap items-center gap-2">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Buscar donante, referencia, comprobante…"
                           class="w-56 sm:w-64 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-1.5 text-sm">

                    <select name="method" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-1.5 text-sm">
                        <option value="">Todos los métodos</option>
                        @foreach(\App\Models\Donation::METHODS as $key => $label)
                            <option value="{{ $key }}" {{ $method === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>

                    <select name="status" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-1.5 text-sm">
                        <option value="">Todos los estados</option>
                        @foreach(\App\Models\Donation::STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="rounded-xl bg-slate-800 hover:bg-slate-900 dark:bg-emerald-700 dark:hover:bg-emerald-600 text-white px-3.5 py-1.5 text-sm font-semibold transition cursor-pointer">
                        Filtrar
                    </button>

                    @if ($q !== '' || $method !== '' || $status !== '')
                        <a href="{{ route('admin.donations.index') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 px-3 py-1.5 text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                            Limpiar
                        </a>
                    @endif
                </form>
            </div>

            <div class="table-wrap">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-slate-800 text-left text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            <th class="py-2.5 pr-4">Referencia</th>
                            <th class="py-2.5 pr-4">Donante</th>
                            <th class="py-2.5 pr-4">Método</th>
                            <th class="py-2.5 pr-4">Monto COP</th>
                            <th class="py-2.5 pr-4">Estado</th>
                            <th class="py-2.5 pr-4">Oración / Notas</th>
                            <th class="py-2.5 pr-4">Fecha</th>
                            @if ($canManageDonations)
                                <th class="py-2.5 text-right">Conciliación</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                        @forelse ($donations as $item)
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 align-top">
                                <td class="py-3 pr-4">
                                    <div class="font-mono font-bold text-xs text-slate-900 dark:text-white">{{ $item->reference }}</div>
                                    @if ($item->receipt_code)
                                        <div class="text-[11px] text-emerald-700 dark:text-emerald-300 font-mono">Comp: {{ $item->receipt_code }}</div>
                                    @endif
                                </td>
                                <td class="py-3 pr-4">
                                    <div class="font-semibold text-slate-900 dark:text-white">{{ $item->name }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400">
                                        {{ $item->email ?: 'Sin correo' }}
                                        @if ($item->phone) &bull; {{ $item->phone }} @endif
                                    </div>
                                </td>
                                <td class="py-3 pr-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                        {{ $item->method === 'breb' ? 'bg-amber-100 text-amber-900 dark:bg-amber-950/60 dark:text-amber-300' : ($item->method === 'payu' ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950/60 dark:text-indigo-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300') }}">
                                        {{ $item->method_label }}
                                    </span>
                                </td>
                                <td class="py-3 pr-4 font-bold text-slate-900 dark:text-white whitespace-nowrap">
                                    ${{ number_format((int) $item->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3 pr-4">
                                    @if ($item->status === 'verified')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                                            <i class="fa-solid fa-check"></i> Verificada
                                        </span>
                                    @elseif ($item->status === 'rejected')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300">
                                            <i class="fa-solid fa-xmark"></i> Descartada
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300">
                                            <i class="fa-solid fa-clock"></i> Pendiente
                                        </span>
                                    @endif
                                    @if ($item->verifier)
                                        <div class="text-[11px] text-slate-400 mt-0.5">Por {{ $item->verifier->name }}</div>
                                    @endif
                                </td>
                                <td class="py-3 pr-4 max-w-xs text-xs text-slate-600 dark:text-slate-300">
                                    @if ($item->message)
                                        <p class="line-clamp-2">{{ $item->message }}</p>
                                    @endif
                                    @if ($item->admin_notes)
                                        <p class="mt-1 text-[11px] italic text-slate-400">Nota: {{ $item->admin_notes }}</p>
                                    @endif
                                    @if (!$item->message && !$item->admin_notes)
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="py-3 pr-4 text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                    {{ $item->created_at?->format('d/m/Y H:i') ?? '—' }}
                                </td>
                                @if ($canManageDonations)
                                    <td class="py-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            @if ($item->status !== 'verified')
                                                <form action="{{ route('admin.donations.status', $item->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="status" value="verified">
                                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition cursor-pointer" title="Marcar como verificada">
                                                        <i class="fa-solid fa-check"></i> Verificar
                                                    </button>
                                                </form>
                                            @endif
                                            @if ($item->status !== 'rejected')
                                                <form action="{{ route('admin.donations.status', $item->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="px-2 py-1 rounded-lg bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs transition cursor-pointer" title="Descartar registro">
                                                        <i class="fa-solid fa-ban"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.donations.destroy', $item->id) }}" method="POST" class="inline"
                                                  data-confirm="¿Eliminar permanentemente el registro {{ $item->reference }}?"
                                                  data-confirm-tone="danger"
                                                  data-confirm-label="Eliminar">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1 rounded-lg bg-rose-100 hover:bg-rose-200 dark:bg-rose-950/60 dark:hover:bg-rose-900 text-rose-700 dark:text-rose-300 text-xs transition cursor-pointer" title="Eliminar registro">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $canManageDonations ? 8 : 7 }}" class="py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                    No hay donaciones registradas con los filtros actuales.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($donations instanceof \Illuminate\Pagination\AbstractPaginator && $donations->hasPages())
                <div class="pt-3">
                    {{ $donations->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
