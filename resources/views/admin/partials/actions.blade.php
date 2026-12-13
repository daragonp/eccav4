@php
  // Requeridos para el modal de edición
  $modalId     = $modalId     ?? ('EditModal_'.$id);
  $formAction  = $formAction  ?? '#';
  $editPartial = $editPartial ?? null;
  $sectionType = $sectionType ?? 'news';
  $sectionTitle= $sectionTitle?? 'Elemento';

  // Lógica inteligente para determinar si está activo (soporta active de DB y SoftDeletes)
  // El flag opcional $activeAxis fuerza el eje de estado:
  //   'trashed' -> siempre SoftDeletes (deleted_at), nunca una columna de publicación.
  //   'auto' (por defecto) -> comportamiento histórico (active si existe, si no deleted_at).
  $activeAxis = $activeAxis ?? 'auto';
  $isActive = true;
  if (isset($tableM)) {
      if ($activeAxis === 'trashed') {
          $isActive = is_null($tableM->deleted_at ?? null);
      } elseif (isset($tableM->active)) {
          $isActive = (bool)$tableM->active;
      } elseif (array_key_exists('deleted_at', $tableM->getAttributes()) || isset($tableM->deleted_at)) {
          $isActive = is_null($tableM->deleted_at);
      }
  }
@endphp

<div class="flex items-center justify-center gap-1.5">

  {{-- Ver --}}
  @if(isset($view) && $view !== '#' && !empty($view))
  <a href="{{ $view }}"
     class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/30 transition-all duration-200 group"
     title="Ver detalles">
    <i class="fa-solid fa-eye text-sm group-hover:scale-110 transition-transform"></i>
  </a>
  <span class="text-slate-300 dark:text-slate-700">|</span>
  @endif

  {{-- Editar (Carga Dinámica y Bajo Demanda) --}}
  <button type="button"
          onclick="openDynamicEditModal('{{ $sectionType }}', '{{ $id }}')"
          class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 dark:bg-amber-900/20 dark:text-amber-400 dark:hover:bg-amber-900/30 transition-all duration-200 group"
          title="Editar">
    <i class="fa-solid fa-pen-to-square text-sm group-hover:scale-110 transition-transform"></i>
  </button>

  {{-- Activar / Desactivar --}}
  @if(isset($activate) && isset($softdelete) && empty($disableSelfActions))
    <span class="text-slate-300 dark:text-slate-700">|</span>
    @if (!$isActive)
      <form action="{{ $activate }}" method="POST" data-confirm="¿Desea activar este elemento?" data-confirm-tone="primary" data-confirm-label="Activar" class="inline">
        @csrf
        <button type="submit"
           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400 dark:hover:bg-emerald-900/30 transition-all duration-200 group"
           title="Activar elemento">
          <i class="fa-solid fa-toggle-off text-sm group-hover:scale-110 transition-transform"></i>
        </button>
      </form>
    @else
      <form action="{{ $softdelete }}" method="POST" data-confirm="¿Desea desactivar este elemento?" data-confirm-tone="danger" data-confirm-label="Desactivar" class="inline">
        @csrf
        <button type="submit"
           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 dark:bg-amber-900/20 dark:text-amber-400 dark:hover:bg-amber-900/30 transition-all duration-200 group"
           title="Desactivar elemento">
          <i class="fa-solid fa-toggle-on text-sm group-hover:scale-110 transition-transform"></i>
        </button>
      </form>
    @endif
  @endif

  {{-- Eliminar Definitivo (para inactivos o cuando allowActiveRealDelete está activo) --}}
  @if(isset($realdelete) && empty($disableSelfActions) && (!$isActive || !empty($allowActiveRealDelete)))
    <span class="text-slate-300 dark:text-slate-700">|</span>
    <form action="{{ $realdelete }}" method="POST" data-confirm="¿Está seguro de eliminar PERMANENTEMENTE este elemento? Esta acción no se puede deshacer." data-confirm-tone="danger" data-confirm-label="Eliminar definitivamente" class="inline">
      @csrf
      @method('DELETE')
      <button type="submit"
         class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/30 transition-all duration-200 group"
         title="Eliminar permanentemente">
        <i class="fa-solid fa-trash-can text-sm group-hover:scale-110 transition-transform"></i>
      </button>
    </form>
  {{-- Eliminar directo (para recursos estándar sin softdeletes) --}}
  @elseif(isset($delete))
    <span class="text-slate-300 dark:text-slate-700">|</span>
    <form action="{{ $delete }}" method="POST" data-confirm="¿Está seguro de eliminar este elemento?" data-confirm-tone="danger" data-confirm-label="Eliminar" class="inline">
      @csrf
      <button type="submit"
         class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/30 transition-all duration-200 group"
         title="Eliminar elemento">
        <i class="fa-solid fa-trash text-sm group-hover:scale-110 transition-transform"></i>
      </button>
    </form>
  @endif

  {{-- Botón de reprocesar con IA --}}
  @if(isset($reprocess) && isset($tableM->audio) && $tableM->audio && !$tableM->ai_processed)
    <span class="text-slate-300 dark:text-slate-700">|</span>
    <a href="{{ $reprocess }}" 
       class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 dark:bg-indigo-900/20 dark:text-indigo-400 dark:hover:bg-indigo-900/30 transition-all duration-200 group" 
       title="Procesar con IA">
        <i class="fas fa-robot text-sm group-hover:scale-110 transition-transform"></i>
    </a>
  @endif
</div>
