@extends('layouts.panel')

@section('title', 'Usuarios')
@section('pageheading', 'Usuarios')

{{-- Botón crear (abre el modal base del layout) --}}
@section('addbutton')
  <i class="fa-solid fa-plus-circle"></i> Nuevo usuario
@endsection

{{-- Modal de creación --}}
@section('modalTitle','Crear nuevo usuario')
@section('formaction', url('/adduser'))
@section('modalFields')
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
      <label for="name" class="block text-sm font-medium mb-1">Nombre completo</label>
      <input id="name" name="name" type="text" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2" placeholder="Juan Pérez" required>
    </div>
    <div>
      <label for="email" class="block text-sm font-medium mb-1">Correo electrónico</label>
      <input id="email" name="email" type="email" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2" placeholder="correo@ejemplo.com" required>
    </div>
    <div>
      <label for="password" class="block text-sm font-medium mb-1">Contraseña</label>
      <input id="password" name="password" type="password" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2" required>
    </div>
    <div>
      <label for="password_confirmation" class="block text-sm font-medium mb-1">Confirmar contraseña</label>
      <input id="password_confirmation" name="password_confirmation" type="password" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2" required>
    </div>
    <div>
      <label for="role_id" class="block text-sm font-medium mb-1">Rol</label>
      <select id="role_id" name="role_id" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2" required>
        <option value="">Seleccionar rol</option>
        @if(isset($roles))
          @foreach($roles as $role)
            <option value="{{ $role->id }}">{{ $role->name }}</option>
          @endforeach
        @endif
      </select>
    </div>
    <div>
      <label for="status" class="block text-sm font-medium mb-1">Estado</label>
      <select id="status" name="status" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2">
        <option value="1">Activo</option>
        <option value="0">Inactivo</option>
      </select>
    </div>
  </div>
@endsection

@section('datatable')
  {{-- Tarjeta de información --}}
  <x-admin.page-header
      title="Usuarios del Sistema"
      subtitle='Administra las cuentas de usuario del sistema. Usa el botón "Nuevo usuario" para crear nuevas cuentas o las acciones por fila para ver, editar o eliminar usuarios existentes.'
      icon="fas fa-users" />

  {{-- Buscador --}}
  <x-admin.search-bar placeholder="Buscar usuarios por nombre o correo electrónico..." />

  {{-- Barra de selección y eliminación múltiple --}}
  <div id="bulkUsersToolbar" class="mb-3 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 px-4 py-3 flex flex-wrap items-center justify-between gap-3 shadow-2xs">
    <div class="flex flex-wrap items-center gap-2 text-xs">
      <span class="inline-flex items-center gap-1.5 font-bold text-slate-700 dark:text-slate-200">
        <i class="fa-solid fa-check-double text-[#0E6826]"></i>
        <span id="selectedUsersCount">0</span> seleccionada(s)
      </span>
      <button type="button" id="selectUnverifiedUsersBtn"
              class="rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 dark:bg-amber-900/40 dark:text-amber-200 px-2.5 py-1 font-bold transition cursor-pointer">
        Seleccionar pendientes sin validar
      </button>
      <button type="button" id="clearSelectedUsersBtn" class="hidden rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 px-2.5 py-1 font-semibold transition cursor-pointer">
        Deseleccionar
      </button>
    </div>

    <form id="bulkDeleteUsersForm"
          action="{{ route('admin.users.bulk_delete') }}"
          method="POST"
          data-confirm="¿Eliminar PERMANENTEMENTE todas las cuentas seleccionadas? Esta acción no se puede deshacer."
          data-confirm-tone="danger"
          data-confirm-label="Eliminar seleccionadas">
      @csrf
      <div id="bulkDeleteHiddenInputs"></div>
      <button type="submit" id="bulkDeleteUsersBtn" disabled
              class="inline-flex items-center gap-2 rounded-xl bg-red-600 hover:bg-red-700 disabled:bg-slate-300 dark:disabled:bg-slate-700 text-white disabled:text-slate-500 font-bold px-3.5 py-2 text-xs transition cursor-pointer disabled:cursor-not-allowed">
        <i class="fa-solid fa-trash-can"></i>
        <span>Eliminar seleccionadas</span>
      </button>
    </form>
  </div>

  {{-- Tarjeta de la tabla --}}
  <div class="card">
    <div class="card-body p-0">
      <div class="table-wrap">
        <table class="w-full table-stack">
          <thead class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
            <tr>
              <th class="px-4 py-3 text-center w-10">
                <input type="checkbox" id="selectAllUsersCheckbox"
                       class="rounded border-slate-300 text-[#0E6826] focus:ring-[#0E6826] cursor-pointer"
                       title="Seleccionar todas las cuentas eliminables de esta página">
              </th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900 dark:text-white">Avatar</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900 dark:text-white">Nombre completo</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900 dark:text-white">Correo electrónico</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900 dark:text-white">Rol</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900 dark:text-white">Estado</th>
              <th class="px-4 py-3 text-center text-sm font-semibold text-slate-900 dark:text-white">Acciones</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
            @forelse ($users as $user)
              @php
                // Initials for avatar
                $initials = '';
                if (!empty($user->name)) {
                    $nameParts = explode(' ', $user->name);
                    foreach ($nameParts as $part) {
                        if (!empty($part)) {
                            $initials .= strtoupper(substr($part, 0, 1));
                            if (strlen($initials) >= 2) break;
                        }
                    }
                }
                if (empty($initials)) {
                    $initials = 'U';
                }

                // Roles
                $role = $user->roles->first();
                $isSelfUser = ((int) $user->id === (int) auth()->id());
              @endphp
              <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors {{ $isSelfUser ? 'bg-emerald-50/40 dark:bg-emerald-950/20' : '' }}">
                <td data-label="Seleccionar" class="px-4 py-3 text-center">
                  @if ($isSelfUser)
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400" title="No puedes eliminar tu propia cuenta en sesión">
                      <i class="fa-solid fa-lock text-[10px]"></i>
                    </span>
                  @else
                    <input type="checkbox"
                           value="{{ $user->id }}"
                           data-unverified="{{ !$user->email_verified_at && !$user->deleted_at ? '1' : '0' }}"
                           class="user-select-cb rounded border-slate-300 text-[#0E6826] focus:ring-[#0E6826] cursor-pointer"
                           aria-label="Seleccionar a {{ $user->name }}">
                  @endif
                </td>
                <td data-label="Avatar" class="px-4 py-3 text-sm">
                  @if (empty($user->image))
                    <div class="w-10 h-10 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-slate-600 dark:text-slate-300 font-semibold">
                      {{ $initials }}
                    </div>
                  @else
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-full object-cover ring-1 ring-slate-200 dark:ring-slate-800">
                  @endif
                </td>
                <td data-label="Nombre" class="px-4 py-3 text-sm font-medium text-slate-900 dark:text-white">
                  <div class="flex flex-wrap items-center gap-1.5">
                    <span>{{ $user->name }}</span>
                    @if ($isSelfUser)
                      <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#0E6826]/10 text-[#0E6826] dark:bg-[#0E6826]/30 dark:text-[#FFDA65]">Tu cuenta</span>
                    @endif
                  </div>
                </td>
                <td data-label="Correo" class="px-4 py-3 text-sm text-slate-600 dark:text-slate-300 break-all">{{ $user->email }}</td>
                <td data-label="Rol" class="px-4 py-3 text-sm">
                  @if ($role)
                    <span class="chip-brand bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300 border-blue-300 dark:border-blue-700">
                      {{ $role->name }}
                    </span>
                  @else
                    <span class="text-slate-500 dark:text-slate-400">Sin rol</span>
                  @endif
                </td>
                <td data-label="Estado" class="px-4 py-3 text-sm">
                  @if ($user->deleted_at)
                    <span class="chip-brand bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 border-red-300 dark:border-red-700"><i class="fas fa-ban mr-1"></i> Inactivo</span>
                  @elseif (!$user->email_verified_at)
                    <div class="flex flex-wrap items-center gap-1.5">
                      <span class="chip-brand bg-amber-100 text-amber-900 dark:bg-amber-900/30 dark:text-amber-300 border-amber-300 dark:border-amber-700">
                        <i class="fas fa-envelope-open-text mr-1"></i> Pendiente correo
                      </span>
                      <form action="{{ route('admin.users.resend_verification', $user->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white px-2.5 py-0.5 text-[11px] font-bold transition cursor-pointer"
                                title="Resetear enlaces vencidos y reenviar enlace de activación">
                          <i class="fas fa-paper-plane"></i> Reenviar enlace
                        </button>
                      </form>
                    </div>
                  @else
                    <span class="chip-brand bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 border-green-300 dark:border-green-700"><i class="fas fa-check-circle mr-1"></i> Validada</span>
                  @endif
                </td>
                <td class="cell-actions px-4 py-3 text-sm text-center">
                  @include('admin.partials.actions', [
                      'id'                    => $user->id,
                      'view'                  => url("view-user/{$user->id}"),
                      'activate'              => $isSelfUser ? null : url("activate-user/{$user->id}"),
                      'softdelete'            => $isSelfUser ? null : url("delete-user/{$user->id}"),
                      'realdelete'            => $isSelfUser ? null : url("realdelete-user/{$user->id}"),
                      'allowActiveRealDelete' => ! $isSelfUser,
                      'disableSelfActions'    => $isSelfUser,
                      'formAction'            => url("update-user/{$user->id}"),
                      'tableM'                => $user,
                      'sectionType'           => 'user',
                      'sectionTitle'          => 'Usuario',
                  ])
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="px-4 py-12 text-center text-slate-500 dark:text-slate-400">
                  <i class="fas fa-users text-5xl mb-4 opacity-50 block"></i>
                  <p class="font-medium">No se encontraron usuarios</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  @if ($users->hasPages())
    <div class="p-4 border-t border-slate-200 dark:border-slate-700">
      {{ $users->links() }}
    </div>
  @endif

  <script>
  (function () {
    function initBulkUsersTable() {
      const selectAll = document.getElementById('selectAllUsersCheckbox');
      const countEl = document.getElementById('selectedUsersCount');
      const deleteBtn = document.getElementById('bulkDeleteUsersBtn');
      const clearBtn = document.getElementById('clearSelectedUsersBtn');
      const unverifiedBtn = document.getElementById('selectUnverifiedUsersBtn');
      const hiddenWrap = document.getElementById('bulkDeleteHiddenInputs');

      if (!selectAll || selectAll.dataset.bound === '1') return;
      selectAll.dataset.bound = '1';

      const getCheckboxes = () => Array.from(document.querySelectorAll('.user-select-cb'));

      const syncBulkState = () => {
        const boxes = getCheckboxes();
        const checked = boxes.filter(cb => cb.checked);

        if (countEl) countEl.textContent = String(checked.length);
        if (deleteBtn) deleteBtn.disabled = checked.length === 0;
        if (clearBtn) clearBtn.classList.toggle('hidden', checked.length === 0);

        selectAll.checked = boxes.length > 0 && checked.length === boxes.length;
        selectAll.indeterminate = checked.length > 0 && checked.length < boxes.length;

        if (hiddenWrap) {
          hiddenWrap.innerHTML = '';
          checked.forEach((cb) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'user_ids[]';
            input.value = cb.value;
            hiddenWrap.appendChild(input);
          });
        }
      };

      selectAll.addEventListener('change', () => {
        const target = selectAll.checked;
        getCheckboxes().forEach((cb) => { cb.checked = target; });
        syncBulkState();
      });

      document.addEventListener('change', (e) => {
        if (e.target && e.target.classList && e.target.classList.contains('user-select-cb')) {
          syncBulkState();
        }
      });

      if (clearBtn) {
        clearBtn.addEventListener('click', () => {
          getCheckboxes().forEach((cb) => { cb.checked = false; });
          syncBulkState();
        });
      }

      if (unverifiedBtn) {
        unverifiedBtn.addEventListener('click', () => {
          getCheckboxes().forEach((cb) => {
            if (cb.dataset.unverified === '1') cb.checked = true;
          });
          syncBulkState();
        });
      }

      syncBulkState();
    }

    if (document.readyState !== 'loading') {
      initBulkUsersTable();
    }
    document.addEventListener('DOMContentLoaded', initBulkUsersTable);
    document.addEventListener('turbo:load', initBulkUsersTable);
  })();
  </script>
@endsection