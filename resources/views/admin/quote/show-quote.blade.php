@php $showAddButton = true; @endphp

@extends('layouts.panel')

@section('title', 'Versículos del día')
@section('pageheading', 'Palabra de vida')

@section('addbutton', 'Agregar')
@section('formaction', url('addverse'))

{{-- CAMPOS DEL MODAL PARA AGREGAR UN REGISTRO --}}
@section('modalFields')
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
      @php
        // Repoblar el carrito desde old('verses_refs') para que un fallo de validación al crear
        // (p.ej. falta la imagen) no pierda la selección al recargar el modal.
        $decodedOldRefs = json_decode(old('verses_refs', ''), true);
        $initialRefsCreate = is_array($decodedOldRefs) ? $decodedOldRefs : [];
      @endphp
      @include('admin.quote._verse-cart', ['textFieldId' => 'textInput', 'initialRefs' => $initialRefsCreate])
    </div>
    <div class="md:col-span-2">
      <label for="textInput" class="block text-sm mb-1 font-medium text-slate-700 dark:text-slate-300">Texto del versículo <span class="text-xs font-normal text-slate-400">(se completa automáticamente al elegir arriba)</span></label>
      <textarea id="textInput" name="text" rows="4" required
                placeholder="Al seleccionar Libro, Capítulo y Versículo arriba se llenará automáticamente, o escribe aquí manualmente..."
                class="w-full rounded border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2">{{ old('text') }}</textarea>
    </div>
    <div>
      <label for="dateInput" class="block text-sm mb-1">Fecha</label>
      <input id="dateInput" type="date" name="date" required
             class="w-full rounded border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2">
    </div>
    <div>
      <label for="pdfInput" class="block text-sm mb-1">Documento PDF</label>
      <input id="pdfInput" type="file" name="video" accept=".pdf"
             class="w-full rounded border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2">
    </div>
    <div class="md:col-span-2">
      <label for="imageInput" class="block text-sm mb-1">Imagen</label>
      <input id="imageInput" type="file" name="image" accept="image/*"
             class="w-full rounded border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2">
    </div>
    <div class="md:col-span-2">
      <label for="audioInput" class="block text-sm mb-1">Audio</label>
      <input id="audioInput" type="file" name="audio" accept="audio/*"
             class="w-full rounded border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2">
    </div>
  </div>
@endsection

@section('datatable')
  {{-- Buscador --}}
  <x-admin.search-bar placeholder="Buscar palabra de vida por fecha o nombre de imagen..." />

  {{-- Tarjeta de la tabla --}}
  <div class="card">
    <div class="card-body p-0">
      <div class="table-wrap">
        <table class="w-full table-stack">
          <thead class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
            <tr>
              <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900 dark:text-white">Fecha</th>
              <th class="px-4 py-3 text-center text-sm font-semibold text-slate-900 dark:text-white">Imagen</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900 dark:text-white">Documento</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900 dark:text-white">Audio</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900 dark:text-white">Estado</th>
              <th class="px-4 py-3 text-center text-sm font-semibold text-slate-900 dark:text-white">Acciones</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
            @forelse ($verses as $verse)
              @php
                $formattedDate = '';
                if (!empty($verse->date)) {
                    $dt = is_object($verse->date) && method_exists($verse->date, 'format')
                        ? $verse->date
                        : \Carbon\Carbon::parse($verse->date);
                    $formattedDate = $dt->format('d/m/Y');
                }
              @endphp
              <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                <td data-label="Fecha" class="px-4 py-3 text-sm font-medium text-slate-900 dark:text-white">{{ $formattedDate }}</td>
                <td data-label="Imagen" class="px-4 py-3 text-sm text-center">
                  @if ($verse->image_url)
                    <a href="{{ $verse->image_url }}" target="_blank" class="inline-flex">
                      <img src="{{ $verse->image_url }}" alt="Versículo" class="h-10 w-10 object-cover rounded-xl ring-1 ring-slate-200 dark:ring-slate-700 shadow-xs">
                    </a>
                  @else
                    <span class="text-slate-400 text-xs"><i class="fa-solid fa-image-slash"></i></span>
                  @endif
                </td>
                <td data-label="Documento" class="px-4 py-3 text-sm">
                  @if ($verse->pdf_url)
                    <a href="{{ $verse->pdf_url }}" target="_blank" class="btn btn-sm btn-ghost text-red-600 dark:text-red-400 inline-flex items-center gap-1.5 font-medium">
                      <i class="fa-solid fa-file-pdf text-red-500"></i> Ver PDF
                    </a>
                  @else
                    <span class="text-slate-400 text-xs inline-flex items-center gap-1"><i class="fa-solid fa-file-excel"></i> Sin doc</span>
                  @endif
                </td>
                <td data-label="Audio" class="px-4 py-3 text-sm">
                  @if ($verse->audio_url)
                    <audio controls class="w-44 h-8 max-w-full">
                      <source src="{{ $verse->audio_url }}">
                    </audio>
                  @else
                    <span class="text-slate-400 text-xs inline-flex items-center gap-1"><i class="fa-solid fa-volume-xmark"></i> Sin audio</span>
                  @endif
                </td>
                <td data-label="Estado" class="px-4 py-3 text-sm">
                  @if ($verse->deleted_at)
                    <span class="chip-brand bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 border-red-300 dark:border-red-700"><i class="fa-solid fa-ban mr-1"></i> Inactivo</span>
                  @else
                    <span class="chip-brand bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 border-green-300 dark:border-green-700"><i class="fa-solid fa-check mr-1"></i> Activo</span>
                  @endif
                </td>
                <td class="cell-actions px-4 py-3 text-sm text-center">
                  @include('admin.partials.actions', [
                      'id'           => $verse->id,
                      'view'         => url("view-quote", $verse->id),
                      'activate'     => url("activate-quote", $verse->id),
                      'softdelete'   => url("delete-quote", $verse->id),
                      'realdelete'   => url("realdelete-quote", $verse->id),
                      'formAction'   => url("update-quote", $verse->id),
                      'tableM'       => $verse,
                      'sectionType'  => 'verse',
                      'sectionTitle' => 'Palabra de vida',
                  ])
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-4 py-12 text-center text-slate-500 dark:text-slate-400">
                  <i class="fa-solid fa-book-bible text-4xl mb-3 text-slate-300 dark:text-slate-600 block"></i>
                  <p class="font-medium">No se encontraron versículos</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  @if ($verses->hasPages())
    <div class="p-4 border-t border-slate-200 dark:border-slate-700">
      {{ $verses->links() }}
    </div>
  @endif
@endsection