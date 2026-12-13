{{-- Modal Universal de Edición (campos modulares en admin/partials/edit-fields/) --}}
<div id="{{ $modalId }}" class="fixed inset-0 z-50 transition-opacity duration-300"
    style="background-color: rgba(0, 0, 0, 0.55); opacity: 0; visibility: hidden; display: none; top: 0; left: 0; right: 0; bottom: 0;"
    data-modal-container data-section="{{ $sectionType ?? '' }}">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl overflow-hidden flex flex-col transition-all duration-300 border border-slate-200 dark:border-slate-700"
         style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 95%; max-width: 80rem; max-height: 95vh; opacity: 1; z-index: 50;"
         data-modal-content
         onclick="event.stopPropagation()">

        {{-- Cabecera --}}
        <div class="flex items-center justify-between px-4 md:px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-linear-to-r from-[#0E6826] via-emerald-800 to-[#3a542b] text-white">
            <div>
                <h3 class="text-lg sm:text-xl font-bold text-white">Editar {{ $sectionTitle ?? 'Elemento' }}</h3>
                <p class="text-xs sm:text-sm text-emerald-100/90 mt-0.5">Actualiza la información del {{ mb_strtolower($sectionTitle ?? 'elemento') }}</p>
            </div>
            <button type="button"
                    class="inline-flex items-center justify-center w-9 h-9 text-white/90 hover:text-white hover:bg-white/15 rounded-xl transition-colors cursor-pointer"
                    aria-label="Cerrar modal"
                    onclick="closeEditModal('{{ $modalId }}')">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        {{-- Cuerpo + Formulario --}}
        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="flex-1 flex flex-col overflow-hidden">
            @csrf
            <div class="overflow-y-auto flex-1 px-4 md:px-6 py-4">
                @if($sectionType)
                    <div class="mb-5 pb-3 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Módulo</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">{{ $sectionTitle }}</span>
                    </div>
                    @includeIf('admin.partials.edit-fields.' . $sectionType)
                @endif
            </div>

            {{-- Pie --}}
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900">
                <button type="button"
                        class="px-4 py-2 rounded-xl text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-200/70 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                        onclick="closeEditModal('{{ $modalId }}')">
                    <i class="fa-solid fa-xmark mr-1.5"></i>Cancelar
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition-all shadow-sm hover:shadow-md cursor-pointer">
                    <i class="fa-solid fa-check mr-1.5"></i>Guardar cambios
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal para vista previa de imagen --}}
<div id="imagePreviewModal" class="fixed inset-0 z-50 transition-opacity duration-300"
     style="background-color: rgba(0, 0, 0, 0.75); opacity: 0; visibility: hidden; display: none; top: 0; left: 0; right: 0; bottom: 0;"
     data-modal-container
     onclick="if(event.target === this) closeImagePreview()">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl overflow-hidden flex flex-col border border-slate-200 dark:border-slate-700"
         style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 95%; max-width: 56rem; max-height: 75vh; z-index: 50;"
         data-modal-content
         onclick="event.stopPropagation()">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-900 text-white">
            <h3 class="text-base font-bold">Vista Previa de Imagen</h3>
            <button type="button"
                    class="inline-flex items-center justify-center w-9 h-9 text-white/80 hover:text-white hover:bg-white/10 rounded-xl transition-colors cursor-pointer"
                    onclick="closeImagePreview()">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <div class="p-6 flex items-center justify-center bg-slate-50 dark:bg-slate-900" style="max-height: 65vh;">
            <img id="previewImage" src="" alt="Vista previa" class="max-w-full max-h-full object-contain rounded-lg">
        </div>
    </div>
</div>
