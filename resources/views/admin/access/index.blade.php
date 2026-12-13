@extends('layouts.panel')

@section('title', 'Control de Accesos · Panel ECCA')
@section('pageheading', 'Control de Accesos')

@section('content')
<div class="space-y-5">

    {{-- Cabecera descriptiva --}}
    <section class="rounded-2xl bg-gradient-to-br from-[#094A1B] via-[#0E6826] to-[#117A2E] text-white p-5 sm:p-6 shadow-md border border-[#0E6826]/30">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-bold tracking-wide uppercase text-[#FFDA65]">
                    <i class="fa-solid fa-user-lock"></i>
                    <span>Seguridad &amp; Spatie Permissions</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                    Control de Accesos por Usuario
                </h2>
                <p class="text-xs sm:text-sm text-emerald-100/90 max-w-2xl">
                    Selecciona un usuario de la lista para inspeccionar al instante qué permisos hereda de su rol y cuáles tiene asignados de forma directa. Puedes cambiar sus roles o añadirle permisos puntuales sin afectar a otros usuarios.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ url('show-roles') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-[#FFDA65] hover:bg-[#F5C842] text-slate-950 shadow-sm transition">
                    <i class="fa-solid fa-user-shield"></i>
                    <span>Gestionar Roles Base</span>
                </a>
                <a href="{{ url('show-users') }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-semibold bg-white/15 hover:bg-white/25 text-white border border-white/25 transition">
                    <i class="fa-solid fa-users"></i>
                    <span>Ver Usuarios</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Alertas de estado / error / prueba --}}
    @if ($errors->any())
        <div class="rounded-2xl border border-rose-300 dark:border-rose-800 bg-rose-50 dark:bg-rose-950/60 px-4 py-3 text-rose-800 dark:text-rose-200 text-xs sm:text-sm flex items-start gap-3">
            <i class="fa-solid fa-circle-exclamation mt-0.5 text-rose-600 dark:text-rose-400"></i>
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="rounded-2xl border border-emerald-300 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/60 px-4 py-3 text-emerald-900 dark:text-emerald-200 text-xs sm:text-sm flex items-center gap-3 shadow-xs">
            <i class="fa-solid fa-circle-check text-[#0E6826] dark:text-emerald-400 text-base shrink-0"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('permission_test'))
        @php
            $testResult = session('permission_test');
        @endphp
        <div class="rounded-2xl border px-4 py-3 text-xs sm:text-sm flex items-center justify-between gap-3 {{ $testResult['granted'] ? 'border-emerald-300 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-900 dark:text-emerald-200' : 'border-amber-300 dark:border-amber-800 bg-amber-50 dark:bg-amber-950/50 text-amber-950 dark:text-amber-200' }}">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid {{ $testResult['granted'] ? 'fa-shield-check text-[#0E6826] dark:text-emerald-400' : 'fa-shield-xmark text-amber-600 dark:text-amber-400' }} text-base"></i>
                <span>
                    Prueba en vivo para <strong>{{ $testResult['user_name'] ?? ('Usuario #' . $testResult['user_id']) }}</strong> sobre
                    <code class="px-1.5 py-0.5 rounded bg-black/10 dark:bg-white/10 font-mono text-xs">{{ $testResult['permission_name'] }}</code>:
                </span>
            </div>
            <span class="px-2.5 py-1 rounded-full text-xs font-extrabold uppercase tracking-wide {{ $testResult['granted'] ? 'bg-[#0E6826] text-white' : 'bg-rose-600 text-white' }}">
                {{ $testResult['granted'] ? 'Permitido' : 'Denegado' }}
            </span>
        </div>
    @endif

    @if (empty($usersPayload))
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-10 text-center space-y-2">
            <div class="w-12 h-12 mx-auto rounded-2xl bg-emerald-50 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-400 flex items-center justify-center text-xl">
                <i class="fa-solid fa-users-slash"></i>
            </div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">No hay usuarios editables</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 max-w-md mx-auto">
                Tu cuenta actual y las cuentas con rol Superadministrador no se muestran aquí para evitar bloqueos accidentales.
            </p>
        </div>
    @else
        {{-- Layout principal: Lista de usuarios a la izquierda + Editor de permisos a la derecha --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            {{-- COLUMNA IZQUIERDA: SELECTOR DE USUARIO --}}
            <aside class="lg:col-span-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-slate-200 dark:border-slate-800 space-y-3 bg-slate-50/70 dark:bg-slate-900/80">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-users-gear text-[#0E6826] dark:text-emerald-400"></i>
                            <span>Usuarios</span>
                        </h3>
                        <span id="userListVisibleCount" class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-300">
                            {{ count($usersPayload) }}
                        </span>
                    </div>

                    {{-- Buscador de usuarios --}}
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass text-xs text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input id="accessUserSearch"
                               type="search"
                               placeholder="Buscar nombre, correo o rol…"
                               class="w-full pl-8 pr-3 py-2 rounded-xl text-xs bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0E6826]/30 focus:border-[#0E6826]">
                    </div>

                    {{-- Filtros de tipo de usuario --}}
                    <div class="flex flex-wrap gap-1.5" role="group" aria-label="Filtrar usuarios">
                        <button type="button" data-user-filter="all"
                                class="user-filter-pill px-2.5 py-1 rounded-lg text-[11px] font-bold transition cursor-pointer bg-[#0E6826] text-white">
                            Todos
                        </button>
                        <button type="button" data-user-filter="panel"
                                class="user-filter-pill px-2.5 py-1 rounded-lg text-[11px] font-bold transition cursor-pointer bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700">
                            Panel / Staff
                        </button>
                        <button type="button" data-user-filter="readers"
                                class="user-filter-pill px-2.5 py-1 rounded-lg text-[11px] font-bold transition cursor-pointer bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700">
                            Lectores / Otros
                        </button>
                    </div>
                </div>

                <div id="accessUserList" class="p-2.5 space-y-1.5 max-h-[650px] overflow-y-auto">
                    @foreach ($usersPayload as $u)
                        @php
                            $initial = mb_strtoupper(mb_substr($u['name'], 0, 1)) ?: 'U';
                            $isSelected = (int) $u['id'] === (int) $selectedUserId;
                        @endphp
                        <button type="button"
                                data-user-btn
                                data-user-id="{{ $u['id'] }}"
                                data-user-panel="{{ $u['is_panel'] ? '1' : '0' }}"
                                data-user-search="{{ mb_strtolower($u['name'] . ' ' . $u['email'] . ' ' . implode(' ', $u['role_names'])) }}"
                                class="w-full text-left p-3 rounded-xl border transition flex items-start gap-3 cursor-pointer {{ $isSelected ? 'border-[#0E6826] bg-emerald-50/80 dark:bg-emerald-950/40 ring-2 ring-[#0E6826]/20' : 'border-slate-200/80 dark:border-slate-800 hover:border-emerald-400/70 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
                            <div class="w-9 h-9 rounded-xl shrink-0 flex items-center justify-center font-extrabold text-xs {{ $u['is_panel'] ? 'bg-[#0E6826] text-[#FFDA65]' : 'bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-200' }}">
                                {{ $initial }}
                            </div>
                            <div class="min-w-0 flex-1 space-y-1">
                                <div class="flex items-center justify-between gap-1.5">
                                    <span class="font-bold text-xs text-slate-900 dark:text-white truncate">{{ $u['name'] }}</span>
                                    @if ($u['verified'])
                                        <i class="fa-solid fa-circle-check text-[11px] text-[#0E6826] dark:text-emerald-400 shrink-0" title="Correo verificado"></i>
                                    @else
                                        <i class="fa-regular fa-clock text-[11px] text-amber-500 shrink-0" title="Sin verificar correo"></i>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ $u['email'] }}</div>
                                <div class="flex flex-wrap items-center gap-1 pt-0.5">
                                    @forelse ($u['role_names'] as $rName)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 dark:bg-emerald-950/80 text-[#0E6826] dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800/70">
                                            {{ $rName }}
                                        </span>
                                    @empty
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400">
                                            Sin rol
                                        </span>
                                    @endforelse
                                    <span data-user-perm-count="{{ $u['id'] }}"
                                          class="ml-auto text-[10px] font-mono font-bold text-slate-500 dark:text-slate-400">
                                        {{ count($u['effective_permission_ids']) }} perm.
                                    </span>
                                </div>
                            </div>
                        </button>
                    @endforeach
                    <div id="accessUserEmpty" class="hidden py-8 px-4 text-center text-xs text-slate-500 dark:text-slate-400">
                        No hay usuarios que coincidan con el filtro actual.
                    </div>
                </div>
            </aside>

            {{-- COLUMNA DERECHA: INSPECTOR Y EDITOR DEL USUARIO SELECCIONADO --}}
            <div class="lg:col-span-8 space-y-5">

                {{-- Tarjeta resumen del usuario seleccionado --}}
                <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 sm:p-5 shadow-xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-200 dark:border-slate-800">
                        <div class="flex items-center gap-3 min-w-0">
                            <div id="selectedUserAvatar" class="w-11 h-11 rounded-2xl bg-[#0E6826] text-[#FFDA65] flex items-center justify-center font-extrabold text-base shrink-0 shadow-xs">
                                U
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 id="selectedUserName" class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white truncate">
                                        Selecciona un usuario
                                    </h3>
                                    <span id="selectedUserVerifiedBadge" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold"></span>
                                </div>
                                <p id="selectedUserEmail" class="text-xs text-slate-500 dark:text-slate-400 truncate"></p>
                            </div>
                        </div>

                        <div id="selectedUserRoleBadges" class="flex flex-wrap items-center gap-1.5"></div>
                    </div>

                    {{-- Métricas en vivo de permisos --}}
                    <div class="grid grid-cols-3 gap-2.5">
                        <div class="rounded-xl border border-emerald-200 dark:border-emerald-900/70 bg-emerald-50/70 dark:bg-emerald-950/30 p-3">
                            <div class="text-[11px] font-semibold text-emerald-800 dark:text-emerald-300">Total efectivos</div>
                            <div class="mt-0.5 flex items-baseline gap-1">
                                <span id="statTotalEffective" class="text-lg sm:text-xl font-extrabold text-[#0E6826] dark:text-emerald-300">0</span>
                                <span class="text-[11px] text-emerald-700/70 dark:text-emerald-400/70">/ {{ $permissions->count() }}</span>
                            </div>
                        </div>
                        <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 p-3">
                            <div class="text-[11px] font-semibold text-slate-600 dark:text-slate-300">Heredados por rol</div>
                            <div id="statInheritedCount" class="mt-0.5 text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white">0</div>
                        </div>
                        <div class="rounded-xl border border-amber-300/80 dark:border-amber-800/70 bg-amber-50/80 dark:bg-amber-950/30 p-3">
                            <div class="text-[11px] font-semibold text-amber-900 dark:text-amber-300">Directos asignados</div>
                            <div id="statDirectCount" class="mt-0.5 text-lg sm:text-xl font-extrabold text-[#9A6B00] dark:text-[#FFDA65]">0</div>
                        </div>
                    </div>
                </section>

                {{-- Formulario principal de roles + permisos directos --}}
                <form id="accessUpdateForm" method="POST" action="{{ route('access.control.update', ['user' => $selectedUserId]) }}" class="space-y-5">
                    @csrf

                    {{-- SECCIÓN 1: ROLES DEL USUARIO --}}
                    <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 sm:p-5 shadow-xs space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                                    <i class="fa-solid fa-id-badge text-[#0E6826] dark:text-emerald-400"></i>
                                    <span>1. Roles asignados</span>
                                </h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    Al marcar o desmarcar un rol, la matriz inferior actualiza automáticamente los permisos heredados.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach ($roles as $role)
                                @php
                                    $roleHint = match (mb_strtolower($role->name)) {
                                        'administrador' => 'Gestión integral de contenidos, usuarios y donaciones',
                                        'editor' => 'Publicación y edición de contenidos sin borrados ni configuración crítica',
                                        'invitado' => 'Acceso restringido o de consulta sin permisos de edición',
                                        'lector' => 'Usuario lector externo (Mis Versículos / Sitio público)',
                                        default => 'Rol personalizado',
                                    };
                                @endphp
                                <label data-role-card
                                       class="flex items-start gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-[#0E6826]/60 bg-slate-50/50 dark:bg-slate-950/40 cursor-pointer transition">
                                    <input type="checkbox"
                                           name="roles[]"
                                           value="{{ $role->id }}"
                                           data-role-checkbox
                                           class="mt-0.5 w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-[#0E6826] focus:ring-[#0E6826]">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-xs font-extrabold text-slate-900 dark:text-white">{{ $role->name }}</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-300">
                                                {{ $role->permissions->count() }} perm.
                                            </span>
                                        </div>
                                        <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400 leading-snug">
                                            {{ $roleHint }}
                                        </p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </section>

                    {{-- SECCIÓN 2: PERMISOS POR MÓDULO (HEREDADOS + DIRECTOS) --}}
                    <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 sm:p-5 shadow-xs space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                                    <i class="fa-solid fa-key text-[#C69214] dark:text-[#FFDA65]"></i>
                                    <span>2. Permisos actuales y asignación directa</span>
                                </h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    Los permisos con insignia <span class="font-semibold text-[#0E6826] dark:text-emerald-400">Por rol</span> ya están concedidos por el rol. Marca las casillas para conceder o mantener permisos <span class="font-semibold text-[#9A6B00] dark:text-[#FFDA65]">Directos</span> adicionales.
                                </p>
                            </div>
                            <button type="button" id="clearDirectPermissionsBtn"
                                    class="self-start sm:self-auto inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
                                <i class="fa-solid fa-eraser"></i>
                                <span>Limpiar directos</span>
                            </button>
                        </div>

                        {{-- Barra de búsqueda y filtro de permisos --}}
                        <div class="flex flex-col sm:flex-row gap-2.5">
                            <div class="relative flex-1">
                                <i class="fa-solid fa-filter text-xs text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input id="accessPermSearch"
                                       type="search"
                                       placeholder="Filtrar permisos por nombre o módulo (ej. donaciones, delete, live)…"
                                       class="w-full pl-8 pr-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0E6826]/30 focus:border-[#0E6826]">
                            </div>
                            <div class="flex flex-wrap gap-1.5" role="group" aria-label="Filtrar estado de permisos">
                                <button type="button" data-perm-filter="all"
                                        class="perm-filter-pill px-2.5 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer bg-[#0E6826] text-white">
                                    Todos
                                </button>
                                <button type="button" data-perm-filter="active"
                                        class="perm-filter-pill px-2.5 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700">
                                    Activos
                                </button>
                                <button type="button" data-perm-filter="direct"
                                        class="perm-filter-pill px-2.5 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700">
                                    Solo directos
                                </button>
                                <button type="button" data-perm-filter="missing"
                                        class="perm-filter-pill px-2.5 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700">
                                    Sin acceso
                                </button>
                            </div>
                        </div>

                        {{-- Módulos de permisos --}}
                        <div id="accessPermissionModules" class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                            @foreach ($permissionModules as $module)
                                <div data-module-card="{{ $module['key'] }}"
                                     class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-950/40 p-3.5 space-y-2.5">
                                    <div class="flex items-center justify-between gap-2 pb-2 border-b border-slate-200/80 dark:border-slate-800">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="w-7 h-7 rounded-lg bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-300 flex items-center justify-center text-xs shrink-0">
                                                <i class="fa-solid {{ $module['icon'] }}"></i>
                                            </span>
                                            <span class="text-xs font-extrabold text-slate-900 dark:text-white truncate">{{ $module['label'] }}</span>
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <span data-module-counter="{{ $module['key'] }}"
                                                  class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-slate-200/80 dark:bg-slate-800 text-slate-700 dark:text-slate-300">
                                                0/{{ count($module['permissions']) }}
                                            </span>
                                            <button type="button"
                                                    data-module-toggle="{{ $module['key'] }}"
                                                    title="Alternar todos los permisos directos de este módulo"
                                                    class="px-2 py-0.5 rounded-lg text-[10px] font-bold border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:border-[#0E6826] hover:text-[#0E6826] dark:hover:text-emerald-300 transition cursor-pointer">
                                                Directos
                                            </button>
                                        </div>
                                    </div>

                                    <div class="space-y-1.5">
                                        @foreach ($module['permissions'] as $perm)
                                            <label data-perm-item
                                                   data-perm-id="{{ $perm['id'] }}"
                                                   data-perm-module="{{ $module['key'] }}"
                                                   data-perm-search="{{ mb_strtolower($perm['label'] . ' ' . $perm['name'] . ' ' . $module['label']) }}"
                                                   class="flex items-center justify-between gap-2 p-2 rounded-xl border border-slate-200/70 dark:border-slate-800/80 bg-white dark:bg-slate-900 hover:border-[#0E6826]/50 transition cursor-pointer">
                                                <div class="flex items-center gap-2.5 min-w-0">
                                                    <input type="checkbox"
                                                           name="permissions[]"
                                                           value="{{ $perm['id'] }}"
                                                           data-perm-checkbox="{{ $perm['id'] }}"
                                                           class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-[#C69214] focus:ring-[#C69214] shrink-0">
                                                    <div class="min-w-0">
                                                        <div class="text-xs font-semibold text-slate-800 dark:text-slate-100 truncate">
                                                            {{ $perm['label'] }}
                                                        </div>
                                                        <div class="text-[10px] font-mono text-slate-400 dark:text-slate-500 truncate">
                                                            {{ $perm['name'] }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div data-perm-badges="{{ $perm['id'] }}" class="flex flex-wrap items-center justify-end gap-1 shrink-0"></div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div id="accessPermEmpty" class="hidden py-8 text-center text-xs text-slate-500 dark:text-slate-400">
                            No se encontraron permisos con ese criterio de búsqueda o filtro.
                        </div>
                    </section>

                    {{-- Barra de guardado --}}
                    <div class="sticky bottom-3 z-20 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md p-3.5 sm:px-5 shadow-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="flex items-center gap-2.5 text-xs">
                            <span id="unsavedIndicator" class="hidden inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-100 dark:bg-amber-950/80 text-amber-900 dark:text-[#FFDA65] font-bold border border-amber-300 dark:border-amber-800">
                                <span class="w-2 h-2 rounded-full bg-[#C69214] animate-pulse"></span>
                                <span>Cambios sin guardar</span>
                            </span>
                            <span id="savedIndicator" class="inline-flex items-center gap-1.5 text-slate-500 dark:text-slate-400">
                                <i class="fa-solid fa-circle-info text-[#0E6826] dark:text-emerald-400"></i>
                                <span>Mostrando configuración actual en base de datos.</span>
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 justify-end">
                            <button type="button" id="resetUserAccessBtn"
                                    class="px-3.5 py-2 rounded-xl text-xs font-semibold border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
                                Restablecer
                            </button>
                            <button type="submit" id="saveUserAccessBtn"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-extrabold bg-[#0E6826] hover:bg-[#094A1B] text-white shadow-sm transition cursor-pointer">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span id="saveUserAccessLabel">Guardar accesos</span>
                            </button>
                        </div>
                    </div>
                </form>

                {{-- SECCIÓN 3: PROBADOR DE PERMISOS EN VIVO (SERVIDOR) --}}
                <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 sm:p-5 shadow-xs">
                    <form id="accessTestForm" method="POST" action="{{ route('access.control.test', ['user' => $selectedUserId]) }}" class="flex flex-col sm:flex-row sm:items-end gap-3">
                        @csrf
                        <div class="flex-1 space-y-1">
                            <label for="testPermissionSelect" class="block text-xs font-bold text-slate-800 dark:text-slate-200">
                                Verificar permiso real en servidor para <span id="testUserNameInline" class="text-[#0E6826] dark:text-emerald-400">el usuario seleccionado</span>
                            </label>
                            <select id="testPermissionSelect" name="permission_id"
                                    class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-[#0E6826]/30 focus:border-[#0E6826]">
                                @foreach ($permissionModules as $module)
                                    <optgroup label="{{ $module['label'] }}">
                                        @foreach ($module['permissions'] as $perm)
                                            <option value="{{ $perm['id'] }}">{{ $perm['label'] }} ({{ $perm['name'] }})</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold bg-[#FFDA65] hover:bg-[#F5C842] text-slate-950 shadow-xs transition cursor-pointer shrink-0">
                            <i class="fa-solid fa-vial-circle-check"></i>
                            <span>Probar permiso</span>
                        </button>
                    </form>
                </section>

            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
(() => {
    const usersData = @json($usersPayload);
    const rolesData = @json($rolesPayload);
    const initialSelectedId = @json((int) $selectedUserId);
    const baseActionUrl = @json(url('access-control/users'));

    if (!Array.isArray(usersData) || usersData.length === 0) {
        return;
    }

    function initAccessControlCockpit() {
        const userMap = new Map(usersData.map(u => [Number(u.id), u]));
        const roleMap = new Map(rolesData.map(r => [Number(r.id), r]));

        let currentUserId = userMap.has(initialSelectedId) ? initialSelectedId : Number(usersData[0].id);
        let currentUserFilter = 'all';
        let currentPermFilter = 'all';

        const userSearchInput = document.getElementById('accessUserSearch');
        const userListVisibleCount = document.getElementById('userListVisibleCount');
        const userEmptyEl = document.getElementById('accessUserEmpty');
        const userButtons = Array.from(document.querySelectorAll('[data-user-btn]'));
        const userFilterPills = Array.from(document.querySelectorAll('[data-user-filter]'));

        const roleCheckboxes = Array.from(document.querySelectorAll('[data-role-checkbox]'));
        const permCheckboxes = Array.from(document.querySelectorAll('[data-perm-checkbox]'));
        const permItems = Array.from(document.querySelectorAll('[data-perm-item]'));
        const moduleCards = Array.from(document.querySelectorAll('[data-module-card]'));
        const permSearchInput = document.getElementById('accessPermSearch');
        const permFilterPills = Array.from(document.querySelectorAll('[data-perm-filter]'));
        const permEmptyEl = document.getElementById('accessPermEmpty');

        const updateForm = document.getElementById('accessUpdateForm');
        const testForm = document.getElementById('accessTestForm');

        const selectedUserAvatar = document.getElementById('selectedUserAvatar');
        const selectedUserName = document.getElementById('selectedUserName');
        const selectedUserEmail = document.getElementById('selectedUserEmail');
        const selectedUserVerifiedBadge = document.getElementById('selectedUserVerifiedBadge');
        const selectedUserRoleBadges = document.getElementById('selectedUserRoleBadges');
        const testUserNameInline = document.getElementById('testUserNameInline');
        const saveUserAccessLabel = document.getElementById('saveUserAccessLabel');

        const statTotalEffective = document.getElementById('statTotalEffective');
        const statInheritedCount = document.getElementById('statInheritedCount');
        const statDirectCount = document.getElementById('statDirectCount');

        const unsavedIndicator = document.getElementById('unsavedIndicator');
        const savedIndicator = document.getElementById('savedIndicator');
        const clearDirectBtn = document.getElementById('clearDirectPermissionsBtn');
        const resetBtn = document.getElementById('resetUserAccessBtn');

        function setEq(a, b) {
            if (a.size !== b.size) return false;
            for (const item of a) {
                if (!b.has(item)) return false;
            }
            return true;
        }

        function getSelectedRoleIds() {
            return roleCheckboxes.filter(cb => cb.checked).map(cb => Number(cb.value));
        }

        function getSelectedDirectPermissionIds() {
            return permCheckboxes.filter(cb => cb.checked).map(cb => Number(cb.value));
        }

        function computeInheritedByPermission(roleIds) {
            const inherited = new Map();
            for (const roleId of roleIds) {
                const role = roleMap.get(Number(roleId));
                if (!role) continue;
                for (const permId of (role.permission_ids || [])) {
                    const id = Number(permId);
                    if (!inherited.has(id)) inherited.set(id, []);
                    inherited.get(id).push(role.name);
                }
            }
            return inherited;
        }

        function renderBadgeSpan(text, styleClass) {
            const span = document.createElement('span');
            span.className = styleClass;
            span.textContent = text;
            return span;
        }

        function updateLiveState() {
            const user = userMap.get(currentUserId);
            if (!user) return;

            const selectedRoles = getSelectedRoleIds();
            const selectedDirectSet = new Set(getSelectedDirectPermissionIds());
            const inheritedMap = computeInheritedByPermission(selectedRoles);

            const effectiveSet = new Set([...inheritedMap.keys(), ...selectedDirectSet]);

            statTotalEffective.textContent = String(effectiveSet.size);
            statInheritedCount.textContent = String(inheritedMap.size);
            statDirectCount.textContent = String(selectedDirectSet.size);

            // Actualizar chips de roles en cabecera
            selectedUserRoleBadges.innerHTML = '';
            if (selectedRoles.length === 0) {
                selectedUserRoleBadges.appendChild(
                    renderBadgeSpan('Sin rol asignado', 'px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400')
                );
            } else {
                for (const roleId of selectedRoles) {
                    const role = roleMap.get(roleId);
                    if (!role) continue;
                    selectedUserRoleBadges.appendChild(
                        renderBadgeSpan(role.name, 'px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#0E6826] text-white')
                    );
                }
            }

            // Actualizar estado visual de cada tarjeta de rol
            for (const cb of roleCheckboxes) {
                const card = cb.closest('[data-role-card]');
                if (!card) continue;
                card.classList.toggle('border-[#0E6826]', cb.checked);
                card.classList.toggle('bg-emerald-50/70', cb.checked);
                card.classList.toggle('dark:bg-emerald-950/30', cb.checked);
            }

            // Actualizar filas de permisos y contadores por módulo
            const moduleTotals = new Map();
            const moduleActives = new Map();

            for (const item of permItems) {
                const permId = Number(item.dataset.permId);
                const moduleKey = item.dataset.permModule;
                const roleNames = inheritedMap.get(permId) || [];
                const isInherited = roleNames.length > 0;
                const isDirect = selectedDirectSet.has(permId);
                const isActive = isInherited || isDirect;

                moduleTotals.set(moduleKey, (moduleTotals.get(moduleKey) || 0) + 1);
                if (isActive) {
                    moduleActives.set(moduleKey, (moduleActives.get(moduleKey) || 0) + 1);
                }

                item.dataset.isActive = isActive ? '1' : '0';
                item.dataset.isDirect = isDirect ? '1' : '0';

                // Resaltar fila según origen
                item.classList.remove(
                    'border-emerald-300', 'dark:border-emerald-800', 'bg-emerald-50/50', 'dark:bg-emerald-950/20',
                    'border-amber-300', 'dark:border-amber-700', 'bg-amber-50/60', 'dark:bg-amber-950/20',
                    'border-slate-200/70', 'dark:border-slate-800/80', 'bg-white', 'dark:bg-slate-900'
                );

                if (isDirect && !isInherited) {
                    item.classList.add('border-amber-300', 'dark:border-amber-700', 'bg-amber-50/60', 'dark:bg-amber-950/20');
                } else if (isActive) {
                    item.classList.add('border-emerald-300', 'dark:border-emerald-800', 'bg-emerald-50/50', 'dark:bg-emerald-950/20');
                } else {
                    item.classList.add('border-slate-200/70', 'dark:border-slate-800/80', 'bg-white', 'dark:bg-slate-900');
                }

                const badgeHost = item.querySelector('[data-perm-badges]');
                if (badgeHost) {
                    badgeHost.innerHTML = '';
                    if (isInherited) {
                        badgeHost.appendChild(
                            renderBadgeSpan(
                                'Por rol: ' + roleNames.join(', '),
                                'px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800'
                            )
                        );
                    }
                    if (isDirect) {
                        badgeHost.appendChild(
                            renderBadgeSpan(
                                'Directo',
                                'px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#FFDA65] text-slate-950'
                            )
                        );
                    }
                    if (!isInherited && !isDirect) {
                        badgeHost.appendChild(
                            renderBadgeSpan(
                                'Sin acceso',
                                'px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500'
                            )
                        );
                    }
                }
            }

            for (const card of moduleCards) {
                const key = card.dataset.moduleCard;
                const counter = card.querySelector('[data-module-counter]');
                if (counter) {
                    const active = moduleActives.get(key) || 0;
                    const total = moduleTotals.get(key) || 0;
                    counter.textContent = `${active}/${total}`;
                    counter.classList.toggle('bg-emerald-100', active > 0);
                    counter.classList.toggle('text-[#0E6826]', active > 0);
                    counter.classList.toggle('dark:bg-emerald-950', active > 0);
                    counter.classList.toggle('dark:text-emerald-300', active > 0);
                }
            }

            // Indicador de cambios sin guardar
            const originalRoleSet = new Set((user.role_ids || []).map(Number));
            const originalDirectSet = new Set((user.direct_permission_ids || []).map(Number));
            const hasChanges = !setEq(new Set(selectedRoles), originalRoleSet) || !setEq(selectedDirectSet, originalDirectSet);

            unsavedIndicator.classList.toggle('hidden', !hasChanges);
            savedIndicator.classList.toggle('hidden', hasChanges);

            applyPermFilters();
        }

        function selectUser(userId, syncUrl = true) {
            const user = userMap.get(Number(userId));
            if (!user) return;
            currentUserId = Number(user.id);

            // Actualizar URL sin recargar para mantener selección
            if (syncUrl && window.history && typeof window.history.replaceState === 'function') {
                const url = new URL(window.location.href);
                url.searchParams.set('user_id', String(currentUserId));
                window.history.replaceState({}, '', url.toString());
            }

            // Marcar botón activo en la columna izquierda
            for (const btn of userButtons) {
                const isActive = Number(btn.dataset.userId) === currentUserId;
                btn.classList.toggle('border-[#0E6826]', isActive);
                btn.classList.toggle('bg-emerald-50/80', isActive);
                btn.classList.toggle('dark:bg-emerald-950/40', isActive);
                btn.classList.toggle('ring-2', isActive);
                btn.classList.toggle('ring-[#0E6826]/20', isActive);
                btn.classList.toggle('border-slate-200/80', !isActive);
                btn.classList.toggle('dark:border-slate-800', !isActive);
            }

            // Cabecera del usuario seleccionado
            selectedUserAvatar.textContent = (user.name || 'U').trim().charAt(0).toUpperCase() || 'U';
            selectedUserName.textContent = user.name || '';
            selectedUserEmail.textContent = user.email || '';
            testUserNameInline.textContent = user.name || 'este usuario';
            saveUserAccessLabel.textContent = 'Guardar accesos de ' + (user.name || '').split(' ')[0];

            selectedUserVerifiedBadge.className = user.verified
                ? 'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-950 text-[#0E6826] dark:text-emerald-300'
                : 'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 dark:bg-amber-950 text-amber-900 dark:text-[#FFDA65]';
            selectedUserVerifiedBadge.textContent = user.verified ? 'Verificado' : 'Pendiente';

            // Actualizar acciones de los formularios
            updateForm.action = `${baseActionUrl}/${currentUserId}`;
            testForm.action = `${baseActionUrl}/${currentUserId}/test`;

            // Cargar roles y permisos directos reales del usuario en los checkboxes
            const userRoleIds = new Set((user.role_ids || []).map(Number));
            const userDirectIds = new Set((user.direct_permission_ids || []).map(Number));

            for (const cb of roleCheckboxes) {
                cb.checked = userRoleIds.has(Number(cb.value));
            }
            for (const cb of permCheckboxes) {
                cb.checked = userDirectIds.has(Number(cb.value));
            }

            updateLiveState();
        }

        function applyUserFilters() {
            const query = (userSearchInput?.value || '').trim().toLowerCase();
            let visible = 0;

            for (const btn of userButtons) {
                const isPanel = btn.dataset.userPanel === '1';
                const haystack = btn.dataset.userSearch || '';

                const matchesType =
                    currentUserFilter === 'all' ||
                    (currentUserFilter === 'panel' && isPanel) ||
                    (currentUserFilter === 'readers' && !isPanel);
                const matchesSearch = query === '' || haystack.includes(query);

                const show = matchesType && matchesSearch;
                btn.classList.toggle('hidden', !show);
                if (show) visible++;
            }

            if (userListVisibleCount) userListVisibleCount.textContent = String(visible);
            if (userEmptyEl) userEmptyEl.classList.toggle('hidden', visible > 0);
        }

        function applyPermFilters() {
            const query = (permSearchInput?.value || '').trim().toLowerCase();
            let totalVisiblePerms = 0;

            for (const card of moduleCards) {
                const items = Array.from(card.querySelectorAll('[data-perm-item]'));
                let cardVisible = 0;

                for (const item of items) {
                    const haystack = item.dataset.permSearch || '';
                    const isActive = item.dataset.isActive === '1';
                    const isDirect = item.dataset.isDirect === '1';

                    const matchesFilter =
                        currentPermFilter === 'all' ||
                        (currentPermFilter === 'active' && isActive) ||
                        (currentPermFilter === 'direct' && isDirect) ||
                        (currentPermFilter === 'missing' && !isActive);

                    const matchesSearch = query === '' || haystack.includes(query);
                    const show = matchesFilter && matchesSearch;

                    item.classList.toggle('hidden', !show);
                    if (show) {
                        cardVisible++;
                        totalVisiblePerms++;
                    }
                }

                card.classList.toggle('hidden', cardVisible === 0);
            }

            if (permEmptyEl) {
                permEmptyEl.classList.toggle('hidden', totalVisiblePerms > 0);
            }
        }

        // Listeners: selección de usuario
        for (const btn of userButtons) {
            btn.addEventListener('click', () => selectUser(Number(btn.dataset.userId), true));
        }

        // Listeners: filtros de usuarios
        if (userSearchInput) {
            userSearchInput.addEventListener('input', applyUserFilters);
        }
        for (const pill of userFilterPills) {
            pill.addEventListener('click', () => {
                currentUserFilter = pill.dataset.userFilter || 'all';
                for (const p of userFilterPills) {
                    const active = p === pill;
                    p.className = active
                        ? 'user-filter-pill px-2.5 py-1 rounded-lg text-[11px] font-bold transition cursor-pointer bg-[#0E6826] text-white'
                        : 'user-filter-pill px-2.5 py-1 rounded-lg text-[11px] font-bold transition cursor-pointer bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700';
                }
                applyUserFilters();
            });
        }

        // Listeners: checkboxes de roles y permisos directos
        for (const cb of roleCheckboxes) {
            cb.addEventListener('change', updateLiveState);
        }
        for (const cb of permCheckboxes) {
            cb.addEventListener('change', updateLiveState);
        }

        // Listeners: filtros de permisos
        if (permSearchInput) {
            permSearchInput.addEventListener('input', applyPermFilters);
        }
        for (const pill of permFilterPills) {
            pill.addEventListener('click', () => {
                currentPermFilter = pill.dataset.permFilter || 'all';
                for (const p of permFilterPills) {
                    const active = p === pill;
                    p.className = active
                        ? 'perm-filter-pill px-2.5 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer bg-[#0E6826] text-white'
                        : 'perm-filter-pill px-2.5 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700';
                }
                applyPermFilters();
            });
        }

        // Botones por módulo para alternar permisos directos
        for (const toggleBtn of document.querySelectorAll('[data-module-toggle]')) {
            toggleBtn.addEventListener('click', () => {
                const key = toggleBtn.dataset.moduleToggle;
                const card = document.querySelector(`[data-module-card="${key}"]`);
                if (!card) return;
                const cbs = Array.from(card.querySelectorAll('[data-perm-checkbox]'));
                const allChecked = cbs.length > 0 && cbs.every(cb => cb.checked);
                for (const cb of cbs) {
                    cb.checked = !allChecked;
                }
                updateLiveState();
            });
        }

        if (clearDirectBtn) {
            clearDirectBtn.addEventListener('click', () => {
                for (const cb of permCheckboxes) {
                    cb.checked = false;
                }
                updateLiveState();
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', () => selectUser(currentUserId, false));
        }

        // Inicialización inmediata
        applyUserFilters();
        selectUser(currentUserId, false);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAccessControlCockpit, { once: true });
    } else {
        initAccessControlCockpit();
    }
})();
</script>
@endpush
