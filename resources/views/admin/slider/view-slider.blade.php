@extends('layouts.panel')

@section('title', 'Información del slide')
@section('pageheading', 'Ver información del slide')

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageModal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const modalCaption = document.getElementById('modalCaption');

    document.querySelectorAll('.carousel-image').forEach(img => {
        img.addEventListener('click', function() {
            const targetImg = this.querySelector('img');
            if (!targetImg) return;
            modalImage.src = targetImg.src;
            modalCaption.textContent = targetImg.alt;
            imageModal.classList.add('open');
        });
    });

    if (imageModal) {
        imageModal.addEventListener('click', function(e) {
            if (e.target === imageModal || e.target.closest('[data-modal-close]')) {
                imageModal.classList.remove('open');
            }
        });
    }
});
</script>
@endpush

@section('datatable')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    {{-- Contenido Principal --}}
    <div class="xl:col-span-2 space-y-6">
        {{-- Card de Encabezado --}}
        <div class="card">
            <div class="card-body p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                            {{ $slider->title ?: 'Slide #' . $slider->id }}
                        </h1>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            ID: {{ $slider->id }} • Modo: {{ $slider->is_single ? 'Un solo medio (' . $slider->single_media_type . ')' : 'Dual clásico' }}
                        </p>
                    </div>
                    <div class="flex-shrink-0">
                        @if ($slider->active)
                            <span class="chip-brand bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 border-green-300 dark:border-green-700">
                                <i class="fas fa-check-circle mr-1"></i> Activo
                            </span>
                        @else
                            <span class="chip-brand bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 border-red-300 dark:border-red-700">
                                <i class="fas fa-trash-alt mr-1"></i> Inactivo
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Vista del contenido --}}
        <div class="card">
            <div class="card-body p-6 space-y-4">
                <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-200">
                    <i class="fas fa-images mr-2 text-green-600"></i> Contenido del Slide
                </h2>

                @if ($slider->is_single)
                    @if ($slider->single_media_type === 'text')
                        <div class="rounded-2xl bg-linear-to-br from-[#182811] via-[#2a3d1f] to-emerald-950 text-white p-8 text-center space-y-3">
                            @if($slider->badge)
                                <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-amber-300 text-xs font-bold uppercase">{{ $slider->badge }}</span>
                            @endif
                            <h3 class="text-2xl font-black">{{ $slider->title }}</h3>
                            @if($slider->subtitle)
                                <p class="text-sm text-white/90 max-w-xl mx-auto">{{ $slider->subtitle }}</p>
                            @endif
                            @if($slider->cta_text)
                                <div class="pt-2">
                                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-400 text-slate-950 px-4 py-2 text-xs font-bold">
                                        {{ $slider->cta_text }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    @elseif ($slider->single_media_type === 'video' && $slider->single_media_src)
                        <div class="rounded-xl overflow-hidden bg-black h-72 sm:h-[400px]">
                            <video controls class="w-full h-full object-contain" src="{{ $slider->single_media_src }}"></video>
                        </div>
                    @elseif ($slider->single_media_type === 'youtube' && $slider->single_media_embed_url)
                        <div class="rounded-xl overflow-hidden bg-black h-72 sm:h-[400px]">
                            <iframe src="{{ $slider->single_media_embed_url }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                        </div>
                    @elseif ($slider->single_media_src)
                        <div class="rounded-xl overflow-hidden bg-slate-950 cursor-pointer group carousel-image p-3 flex justify-center" title="Haz clic para ampliar">
                            <img src="{{ $slider->single_media_src }}" alt="{{ $slider->title ?: 'Imagen del slide' }}" class="max-h-[420px] w-auto object-contain rounded-lg transition-transform duration-300 group-hover:scale-[1.02]">
                        </div>
                    @endif

                    @if($slider->single_media_type !== 'text' && ($slider->title || $slider->subtitle || $slider->cta_text))
                        <div class="rounded-xl bg-slate-50 dark:bg-slate-800/70 p-4 border border-slate-200 dark:border-slate-700 space-y-1">
                            @if($slider->badge)
                                <span class="text-xs font-bold uppercase text-amber-600 dark:text-amber-400">{{ $slider->badge }}</span>
                            @endif
                            @if($slider->title)
                                <div class="font-bold text-slate-900 dark:text-white">{{ $slider->title }}</div>
                            @endif
                            @if($slider->subtitle)
                                <p class="text-sm text-slate-600 dark:text-slate-300">{{ $slider->subtitle }}</p>
                            @endif
                            @if($slider->cta_text || $slider->cta_url)
                                <p class="text-xs text-emerald-600 dark:text-emerald-400 pt-1">
                                    Botón: <strong>{{ $slider->cta_text ?: 'Enlace directo' }}</strong> → {{ $slider->cta_url }}
                                </p>
                            @endif
                        </div>
                    @endif
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Media izquierda</h3>
                            @if($slider->image_left)
                                @if($slider->left_media_type === 'image')
                                    <div class="rounded-lg overflow-hidden bg-slate-100 dark:bg-slate-800 cursor-pointer group carousel-image" title="Haz clic para ampliar">
                                        <img src="{{ $slider->left_media_src }}" alt="Imagen izquierda del carrusel" class="w-full h-auto object-contain">
                                    </div>
                                @elseif($slider->left_media_type === 'video')
                                    <div class="rounded-lg overflow-hidden bg-slate-100 dark:bg-slate-800 h-72 sm:h-[360px]">
                                        <video controls class="w-full h-full object-contain" src="{{ $slider->left_media_src }}"></video>
                                    </div>
                                @else
                                    <div class="rounded-lg overflow-hidden bg-slate-100 dark:bg-slate-800 h-72 sm:h-[360px]">
                                        <iframe src="{{ $slider->left_media_embed_url ?? $slider->left_media_src }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                                    </div>
                                @endif
                            @endif
                        </div>
                        <div>
                            <h3 class="text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Media derecha</h3>
                            @if($slider->image_right)
                                @if($slider->right_media_type === 'image')
                                    <div class="rounded-lg overflow-hidden bg-slate-100 dark:bg-slate-800 cursor-pointer group carousel-image" title="Haz clic para ampliar">
                                        <img src="{{ $slider->right_media_src }}" alt="Imagen derecha del carrusel" class="w-full h-auto object-contain">
                                    </div>
                                @elseif($slider->right_media_type === 'video')
                                    <div class="rounded-lg overflow-hidden bg-slate-100 dark:bg-slate-800 h-72 sm:h-[360px]">
                                        <video controls class="w-full h-full object-contain" src="{{ $slider->right_media_src }}"></video>
                                    </div>
                                @else
                                    <div class="rounded-lg overflow-hidden bg-slate-100 dark:bg-slate-800 h-72 sm:h-[360px]">
                                        <iframe src="{{ $slider->right_media_embed_url ?? $slider->right_media_src }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Barra Lateral --}}
    <div class="xl:col-span-1">
        <div class="sticky top-20 space-y-6">
            <div class="card">
                <div class="card-body p-6">
                    <h2 class="text-lg font-semibold mb-4 text-slate-800 dark:text-slate-200">
                        <i class="fas fa-info-circle mr-2 text-green-600"></i> Información
                    </h2>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">ID:</dt>
                            <dd class="text-sm text-slate-900 dark:text-slate-100">{{ $slider->id }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Orden:</dt>
                            <dd class="text-sm text-slate-900 dark:text-slate-100">{{ $slider->sort_order ?? 0 }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Creado:</dt>
                            <dd class="text-sm text-slate-900 dark:text-slate-100">{{ $slider->created_at?->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Actualizado:</dt>
                            <dd class="text-sm text-slate-900 dark:text-slate-100">{{ $slider->updated_at?->format('d/m/Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-6">
                    <h2 class="text-lg font-semibold mb-4 text-slate-800 dark:text-slate-200">
                        <i class="fas fa-tools mr-2 text-green-600"></i> Acciones
                    </h2>
                    <div class="space-y-3">
                        <button type="button" class="btn btn-info w-full justify-center" data-modal-open="EditModal_{{ $slider->id }}">
                            <i class="fas fa-edit mr-2"></i> Editar Slide
                        </button>

                        @if ($slider->active)
                            <form action="{{ url('delete-slider', $slider->id) }}" method="POST" class="w-full" data-confirm="¿Desea desactivar este slide?" data-confirm-tone="danger" data-confirm-label="Desactivar">
                                @csrf
                                <button type="submit" class="btn btn-warning w-full justify-center">
                                    <i class="fas fa-power-off mr-2"></i> Desactivar
                                </button>
                            </form>
                        @else
                            <form action="{{ url('activate-slider', $slider->id) }}" method="POST" class="w-full" data-confirm="¿Desea activar este slide?" data-confirm-tone="primary" data-confirm-label="Activar">
                                @csrf
                                <button type="submit" class="btn btn-success w-full justify-center">
                                    <i class="fas fa-toggle-on mr-2"></i> Activar
                                </button>
                            </form>
                        @endif

                        <form action="{{ url('realdelete-slider', $slider->id) }}" method="POST" data-confirm="¿Está seguro de que desea eliminar este slide permanentemente?" data-confirm-tone="danger" data-confirm-label="Eliminar" class="inline w-full">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-full justify-center">
                                <i class="fas fa-trash-alt mr-2"></i> Eliminar Definitivamente
                            </button>
                        </form>

                        <hr class="border-slate-200 dark:border-slate-700">

                        <a href="{{ url('show-slider') }}" class="btn btn-secondary w-full justify-center">
                            <i class="fas fa-arrow-left mr-2"></i> Regresar a la Lista
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin.partials.universal-edit-modal', [
    'modalId' => 'EditModal_' . $slider->id,
    'formAction' => url('update-slider', $slider->id),
    'tableM' => $slider,
    'sectionType' => 'slider',
    'sectionTitle' => 'Carrusel',
])

<section id="imageModal" class="tw-modal" aria-modal="true" role="dialog" aria-hidden="true">
    <div class="tw-modal-panel max-w-5xl">
        <div class="tw-modal-header">
            <h3 class="text-lg font-semibold">Imagen del slide</h3>
            <button data-modal-close class="btn btn-ghost" aria-label="Cerrar">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="tw-modal-body p-0">
            <img id="modalImage" src="" alt="Imagen del carrusel" class="w-full h-auto">
            <p id="modalCaption" class="text-center p-4 text-slate-600 dark:text-slate-400"></p>
        </div>
    </div>
</section>
@stop
