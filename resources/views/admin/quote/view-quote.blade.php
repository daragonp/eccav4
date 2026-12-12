@extends('layouts.panel')

@section('title', 'Información del versículo diario')

@php
$date = \Carbon\Carbon::parse($quote->date);
$dias = [
'domingo', 'lunes', 'martes', 'miércoles',
'jueves', 'viernes', 'sábado'
];
$meses = [
1 => 'enero', 2 => 'febrero', 3 => 'marzo',
4 => 'abril', 5 => 'mayo', 6 => 'junio',
7 => 'julio', 8 => 'agosto', 9 => 'septiembre',
10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
];
$nombreDia = $dias[$date->dayOfWeek];
$nombreMes = $meses[$date->month];
$textoFecha = ucfirst($nombreDia) . ', ' . $date->day . ' de ' . $nombreMes . ' de ' . $date->year;
@endphp

@section('pageheading', 'Versículo del día - ' . $textoFecha)


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Simple lightbox for the main image
        const imageModal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        const quoteImage = document.getElementById('quoteImage');

        if (quoteImage) {
            quoteImage.addEventListener('click', function() {
                modalImage.src = this.src;
                imageModal.classList.add('open');
            });
        }

        // Close modal on backdrop click or close button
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
                        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Versículo del día</h1>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            ID: {{ $quote->id }} • Fecha: <span class="font-mono text-xs">{{ \Carbon\Carbon::parse($quote->date)->format('d/m/Y') }}</span>
                        </p>
                    </div>
                    <div class="flex-shrink-0">
                        @if ($quote->deleted_at)
                        <span class="chip-brand bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 border-red-300 dark:border-red-700">
                            <i class="fas fa-trash-alt mr-1"></i> Inactivo
                        </span>
                        @else
                        <span class="chip-brand bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 border-green-300 dark:border-green-700">
                            <i class="fas fa-check-circle mr-1"></i> Publicado
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Card de Texto del versículo --}}
        <div class="card">
            <div class="card-body p-6">
                <h2 class="text-lg font-semibold mb-3 text-slate-800 dark:text-slate-200">
                    <i class="fas fa-quote-left mr-2 text-brand-green"></i> Texto del versículo
                </h2>
                @if(!empty($quote->reference))
                <p class="mb-3 text-sm font-medium text-brand-green">
                    <i class="fas fa-bookmark mr-1"></i> {{ $quote->reference }}
                </p>
                @endif
                @if(!empty($quote->verses_refs) && is_array($quote->verses_refs))
                <ul class="mb-3 space-y-1">
                    @foreach($quote->verses_refs as $ref)
                    <li class="text-sm text-slate-600 dark:text-slate-400">
                        <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $ref['pretty'] ?? '' }}</span> — {{ $ref['text'] ?? '' }}
                    </li>
                    @endforeach
                </ul>
                @endif
                @if(!empty($quote->text))
                <p class="text-slate-700 dark:text-slate-300 whitespace-pre-line leading-relaxed">{{ $quote->text }}</p>
                @else
                <div class="rounded-lg bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 p-4 text-amber-800 dark:text-amber-300 text-sm">
                    <i class="fas fa-triangle-exclamation mr-1"></i>
                    Este versículo no tiene texto. Edítalo para completarlo (requerido por la API de la emisora).
                </div>
                @endif
            </div>
        </div>

        {{-- Card de Imagen --}}
        <div class="card">
            <div class="card-body p-6">
                <h2 class="text-lg font-semibold mb-3 text-slate-800 dark:text-slate-200">
                    <i class="fas fa-image mr-2 text-brand-green"></i> Imagen del versículo
                </h2>
                @if($quote->image)
                <div class="flex justify-center">
                    <div class="rounded-lg overflow-hidden bg-slate-100 dark:bg-slate-800 cursor-pointer group max-w-md w-full" id="quoteImage">
                        <img src="{{ asset('images/bible/' . $quote->image) }}"
                            alt="Versículo del día"
                            class="max-h-80 w-auto object-contain transition-transform duration-300 group-hover:scale-105 mx-auto">
                    </div>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 text-center">
                    <i class="fas fa-search-plus mr-1"></i> Haz clic en la imagen para verla en tamaño completo
                </p>
                @else
                <div class="text-center py-8 text-slate-500 dark:text-slate-400">
                    <i class="fas fa-image text-4xl mb-2"></i>
                    <p>No hay imagen disponible</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Card de Documento PDF --}}
        <div class="card">
            <div class="card-body p-6">
                <h2 class="text-lg font-semibold mb-3 text-slate-800 dark:text-slate-200">
                    <i class="fas fa-file-pdf mr-2 text-red-600"></i> Documento PDF
                </h2>
                @if($quote->video)
                <div class="bg-slate-100 dark:bg-slate-800 rounded-lg p-4 text-center">
                    <i class="fas fa-file-pdf text-6xl text-red-500 mb-3"></i>
                    <p class="mb-4 text-slate-700 dark:text-slate-300">Documento adjunto</p>
                    <a href="{{ asset('documents/quote/' . $quote->video) }}"
                        target="_blank"
                        class="btn btn-primary">
                        <i class="fas fa-external-link-alt mr-2"></i> Ver / Descargar PDF
                    </a>
                </div>

                {{-- Opción para vista previa del PDF --}}
                <details class="mt-4">
                    <summary class="cursor-pointer text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-brand-green flex items-center">
                        <i class="fas fa-eye mr-2"></i> Vista previa del documento
                    </summary>
                    <div class="mt-2 border rounded-lg overflow-hidden">
                        <iframe src="{{ asset('/laraview/#../documents/quote/' . $quote->video) }}"
                            width="100%"
                            height="500px"
                            class="border-0">
                        </iframe>
                    </div>
                </details>
                @else
                <div class="text-center py-8 text-slate-500 dark:text-slate-400">
                    <i class="fas fa-file-pdf text-4xl mb-2"></i>
                    <p>No hay documento PDF disponible</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Card de Audio --}}
        <div class="card">
            <div class="card-body p-6">
                <h2 class="text-lg font-semibold mb-3 text-slate-800 dark:text-slate-200">
                    <i class="fas fa-podcast mr-2 text-brand-green"></i> Audio
                </h2>
                @if($quote->audio)
                <div class="bg-slate-100 dark:bg-slate-800 rounded-lg p-4">
                    <audio controls class="w-full">
                        <source src="{{ asset('audio/quote/' . $quote->audio) }}" type="audio/mpeg">
                        Tu navegador no soporta este elemento de audio.
                    </audio>
                </div>
                @else
                <div class="text-center py-8 text-slate-500 dark:text-slate-400">
                    <i class="fas fa-podcast text-4xl mb-2"></i>
                    <p>No hay archivo de audio disponible</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Barra Lateral (Información y Acciones) --}}
    <div class="xl:col-span-1">
        <div class="sticky top-20 space-y-6">
            {{-- Card de Metadatos --}}
            <div class="card">
                <div class="card-body p-6">
                    <h2 class="text-lg font-semibold mb-4 text-slate-800 dark:text-slate-200">
                        <i class="fas fa-info-circle mr-2 text-brand-green"></i> Información
                    </h2>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Fecha:</dt>
                            <dd class="text-sm text-slate-900 dark:text-slate-100">{{ \Carbon\Carbon::parse($quote->date)->format('d/m/Y') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Creado:</dt>
                            <dd class="text-sm text-slate-900 dark:text-slate-100">{{ $quote->created_at->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Actualizado:</dt>
                            <dd class="text-sm text-slate-900 dark:text-slate-100">{{ $quote->updated_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Card de Acciones --}}
            <div class="card">
                <div class="card-body p-6">
                    <h2 class="text-lg font-semibold mb-4 text-slate-800 dark:text-slate-200">
                        <i class="fas fa-tools mr-2 text-brand-green"></i> Acciones
                    </h2>
                    <div class="space-y-3">
                        {{-- Editar --}}
                        <button class="btn btn-info w-full justify-center" data-modal-open="EditModal_{{ $quote->id }}">
                            <i class="fas fa-edit mr-2"></i> Editar Versículo
                        </button>

                        {{-- Activar / Desactivar --}}
                        @if ($quote->deleted_at)
                        <form action="{{ url('activate-quote', $quote->id) }}" method="POST" class="w-full" data-confirm="¿Desea activar este versículo?" data-confirm-tone="primary" data-confirm-label="Activar">
                            @csrf
                            <button type="submit" class="btn btn-success w-full justify-center">
                                <i class="fas fa-toggle-on mr-2"></i> Activar
                            </button>
                        </form>
                        @else
                        <form action="{{ url('delete-quote', $quote->id) }}" method="POST" class="w-full" data-confirm="¿Desea desactivar este versículo?" data-confirm-tone="danger" data-confirm-label="Desactivar">
                            @csrf
                            <button type="submit" class="btn btn-warning w-full justify-center">
                                <i class="fas fa-power-off mr-2"></i> Desactivar
                            </button>
                        </form>
                        @endif

                        {{-- Eliminar --}}
                        <form action="{{ url('realdelete-quote', $quote->id) }}" method="POST" data-confirm="¿Está seguro de que desea eliminar este versículo permanentemente?" data-confirm-tone="danger" data-confirm-label="Eliminar" class="inline w-full">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-full justify-center">
                                <i class="fas fa-trash-alt mr-2"></i> Eliminar Definitivamente
                            </button>
                        </form>

                        <hr class="border-slate-200 dark:border-slate-700">

                        {{-- Regresar --}}
                        <a href="{{ url('show-quote') }}" class="btn btn-secondary w-full justify-center">
                            <i class="fas fa-arrow-left mr-2"></i> Regresar a la Lista
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal para Imagen (Lightbox) --}}
@if($quote->image)
<section id="imageModal" class="tw-modal" aria-modal="true" role="dialog" aria-hidden="true">
    <div class="tw-modal-panel max-w-5xl">
        <div class="tw-modal-header">
            <h3 class="text-lg font-semibold">Versículo del día - {{ \Carbon\Carbon::parse($quote->date)->format('d/m/Y') }}</h3>
            <button data-modal-close class="btn btn-ghost" aria-label="Cerrar">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="tw-modal-body p-0">
            <img id="modalImage" src="" alt="Versículo del día" class="w-full h-auto">
        </div>
    </div>
</section>
@endif

{{-- Modal de Edición --}}
@include('admin.partials.universal-edit-modal', [
'modalId' => 'EditModal_' . $quote->id,
'formAction' => url('update-quote', $quote->id),
'tableM' => $quote,
'sectionType' => 'verse',
'sectionTitle' => 'Versículo',
])
@stop
