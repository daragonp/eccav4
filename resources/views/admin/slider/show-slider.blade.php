@php
    $showAddButton = true;
@endphp

@extends('layouts.panel')

@section('title', 'Carrusel de inicio')
@section('pageheading', 'Carrusel')

@section('addbutton', 'Crear slide')
@section('formaction', url('addslider'))

{{-- CAMPOS PARA EL MODAL PARA AGREGAR UN SLIDE DE UN SOLO MEDIO --}}
@section('modalFields')
<input type="hidden" name="layout" value="single">

<div class="space-y-6">
    {{-- Selector de tipo de medio --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label for="media_type" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">
                Tipo de medio <span class="text-red-500">*</span>
            </label>
            <select id="media_type" name="media_type" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-3 py-2.5 text-sm text-slate-900 dark:text-white">
                <option value="image" selected>Imagen</option>
                <option value="text">Texto / Anuncio editorial</option>
                <option value="video">Video (archivo)</option>
                <option value="youtube">YouTube (enlace)</option>
            </select>
        </div>

        <div>
            <label for="theme" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">
                Tema visual (para texto y botón)
            </label>
            <select id="theme" name="theme" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-3 py-2.5 text-sm text-slate-900 dark:text-white">
                <option value="emerald" selected>Verde ECCA (por defecto)</option>
                <option value="gold">Dorado / Ámbar</option>
                <option value="slate">Oscuro elegante</option>
                <option value="sky">Azul / Teal</option>
            </select>
        </div>
    </div>

    {{-- Inputs de medio según selección --}}
    <div id="media-input-image" class="space-y-2">
        <label for="media_image" class="block text-sm font-medium text-slate-700 dark:text-slate-300">
            Imagen del slide <span class="text-red-500">*</span>
        </label>
        <input id="media_image" type="file" name="media_image" accept="image/*"
               class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 dark:file:bg-emerald-900/40 dark:file:text-emerald-200 cursor-pointer rounded-lg border border-slate-300 dark:border-slate-600 p-2">
        <p class="text-xs text-slate-500 dark:text-slate-400">JPG, PNG, GIF, WebP • Máx. 20MB. Se mostrará completa sin recortes.</p>
    </div>

    <div id="media-input-video" class="hidden space-y-2">
        <label for="media_video" class="block text-sm font-medium text-slate-700 dark:text-slate-300">
            Video del slide <span class="text-red-500">*</span>
        </label>
        <input id="media_video" type="file" name="media_video" accept="video/*"
               class="block w-full text-sm text-slate-500 rounded-lg border border-slate-300 dark:border-slate-600 p-2 cursor-pointer">
        <p class="text-xs text-slate-500 dark:text-slate-400">MP4, WebM, MOV, OGG • Máx. 50MB.</p>
    </div>

    <div id="media-input-youtube" class="hidden space-y-2">
        <label for="media_youtube" class="block text-sm font-medium text-slate-700 dark:text-slate-300">
            Enlace de YouTube <span class="text-red-500">*</span>
        </label>
        <input id="media_youtube" name="media_youtube" type="url" placeholder="https://www.youtube.com/watch?v=..."
               class="block w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-3 py-2.5 text-sm text-slate-900 dark:text-white">
    </div>

    {{-- Contenido editorial / leyenda opcional (obligatorio título si es texto) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-slate-200 dark:border-slate-700">
        <div>
            <label for="slide_badge" class="block text-sm font-medium mb-1.5 text-slate-700 dark:text-slate-300">
                Etiqueta / Badge <span class="text-xs text-slate-400">(opcional)</span>
            </label>
            <input id="slide_badge" name="badge" type="text" maxlength="80" placeholder="Ej: Anuncio especial"
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-3 py-2 text-sm text-slate-900 dark:text-white">
        </div>

        <div>
            <label for="slide_sort_order" class="block text-sm font-medium mb-1.5 text-slate-700 dark:text-slate-300">
                Orden de aparición
            </label>
            <input id="slide_sort_order" name="sort_order" type="number" value="0" min="-999" max="9999"
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-3 py-2 text-sm text-slate-900 dark:text-white">
        </div>

        <div class="md:col-span-2">
            <label for="slide_title" class="block text-sm font-medium mb-1.5 text-slate-700 dark:text-slate-300">
                Título <span id="title-required-mark" class="hidden text-red-500">*</span>
                <span id="title-optional-mark" class="text-xs text-slate-400">(opcional para imagen/video)</span>
            </label>
            <input id="slide_title" name="title" type="text" maxlength="255" placeholder="Ej: Intercede, comparte y dona por el Ministerio"
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-3 py-2 text-sm text-slate-900 dark:text-white">
        </div>

        <div class="md:col-span-2">
            <label for="slide_subtitle" class="block text-sm font-medium mb-1.5 text-slate-700 dark:text-slate-300">
                Descripción o mensaje <span class="text-xs text-slate-400">(opcional)</span>
            </label>
            <textarea id="slide_subtitle" name="subtitle" rows="2" maxlength="2000" placeholder="Texto breve que acompaña el slide..."
                      class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-3 py-2 text-sm text-slate-900 dark:text-white"></textarea>
        </div>

        <div>
            <label for="slide_cta_text" class="block text-sm font-medium mb-1.5 text-slate-700 dark:text-slate-300">
                Texto del botón <span class="text-xs text-slate-400">(opcional)</span>
            </label>
            <input id="slide_cta_text" name="cta_text" type="text" maxlength="80" placeholder="Ej: Ir a Donaciones"
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-3 py-2 text-sm text-slate-900 dark:text-white">
        </div>

        <div>
            <label for="slide_cta_url" class="block text-sm font-medium mb-1.5 text-slate-700 dark:text-slate-300">
                Enlace del botón / imagen <span class="text-xs text-slate-400">(opcional)</span>
            </label>
            <input id="slide_cta_url" name="cta_url" type="text" maxlength="500" placeholder="/donate o https://..."
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-3 py-2 text-sm text-slate-900 dark:text-white">
        </div>

        <div class="md:col-span-2">
            <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
                <input type="checkbox" name="active" value="1" checked class="rounded border-slate-300 dark:border-slate-600 text-emerald-600 focus:ring-emerald-500">
                Activar inmediatamente en el Home
            </label>
        </div>
    </div>

    {{-- Vista previa --}}
    <div class="space-y-2">
        <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-300">Vista previa</h4>
        <div class="aspect-video max-h-64 w-full bg-slate-900 rounded-xl overflow-hidden flex items-center justify-center border border-slate-200 dark:border-slate-700">
            <div id="preview-single" class="w-full h-full flex items-center justify-center text-slate-400 text-center p-4">
                <div>
                    <i class="fas fa-image text-3xl mb-2 block"></i>
                    <p class="text-xs">Selecciona un medio o escribe un anuncio para previsualizar</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('datatable')
    {{-- Tarjeta de información --}}
    <div class="card mb-6">
        <div class="card-body p-4">
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white font-semibold shadow-md">
                    <i class="fas fa-images"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900 dark:text-white">Carrusel del Home (Un solo medio)</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                        Administra los slides de la página principal: imágenes, anuncios de texto, videos locales o enlaces de YouTube con botones de llamada a la acción.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Buscador --}}
    <form method="GET" action="{{ url()->current() }}" class="flex flex-col sm:flex-row gap-2 mb-4">
        <div class="relative flex-1">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Buscar slide por ID, título o etiqueta..."
                class="w-full rounded border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-10 py-2 text-sm text-slate-900 dark:text-white"
            >
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
            </div>
        </div>
        <button type="submit" class="btn btn-secondary">Buscar</button>
        @if(request('search'))
            <a href="{{ url()->current() }}" class="btn btn-ghost">Limpiar</a>
        @endif
    </form>

    {{-- Tarjeta de la tabla --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-wrap">
                <table class="w-full table-stack">
                    <thead class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900 dark:text-white">Slide</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900 dark:text-white">Tipo</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900 dark:text-white">Estado</th>
                            <th class="px-4 py-3 text-center text-sm font-semibold text-slate-900 dark:text-white">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @forelse ($sliders as $slider)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                <td data-label="Slide" class="px-4 py-3 text-sm">
                                    <div class="flex items-center gap-3">
                                        @if ($slider->is_single)
                                            @if ($slider->single_media_type === 'image' && $slider->single_media_src)
                                                <img src="{{ $slider->single_media_src }}" alt="{{ $slider->title ?? 'Slide' }}" class="w-24 h-14 rounded-lg object-cover bg-slate-900 shrink-0 shadow-xs">
                                            @elseif ($slider->single_media_type === 'video' && $slider->single_media_src)
                                                <div class="w-24 h-14 rounded-lg overflow-hidden bg-slate-900 shrink-0">
                                                    <video muted playsinline class="w-full h-full object-cover">
                                                        <source src="{{ $slider->single_media_src }}" type="{{ $slider->single_media_mime ?? 'video/mp4' }}">
                                                    </video>
                                                </div>
                                            @elseif ($slider->single_media_type === 'youtube')
                                                <div class="w-24 h-14 rounded-lg bg-red-600/90 text-white flex items-center justify-center shrink-0">
                                                    <i class="fab fa-youtube text-xl"></i>
                                                </div>
                                            @else
                                                <div class="w-24 h-14 rounded-lg bg-linear-to-br from-emerald-700 to-emerald-950 text-white flex items-center justify-center shrink-0">
                                                    <i class="fa-solid fa-align-center text-lg"></i>
                                                </div>
                                            @endif
                                        @else
                                            <div class="flex gap-1 shrink-0">
                                                @if ($slider->left_media_type === 'youtube')
                                                    <div class="w-12 h-14 rounded-lg bg-red-600 text-white flex items-center justify-center"><i class="fab fa-youtube"></i></div>
                                                @elseif ($slider->left_media_type === 'video')
                                                    <div class="w-12 h-14 rounded-lg bg-slate-900 text-white flex items-center justify-center"><i class="fas fa-film"></i></div>
                                                @elseif ($slider->left_media_src)
                                                    <img src="{{ $slider->left_media_src }}" alt="Izquierda" class="w-12 h-14 rounded-lg object-cover">
                                                @endif

                                                @if ($slider->right_media_type === 'youtube')
                                                    <div class="w-12 h-14 rounded-lg bg-red-600 text-white flex items-center justify-center"><i class="fab fa-youtube"></i></div>
                                                @elseif ($slider->right_media_type === 'video')
                                                    <div class="w-12 h-14 rounded-lg bg-slate-900 text-white flex items-center justify-center"><i class="fas fa-film"></i></div>
                                                @elseif ($slider->right_media_src)
                                                    <img src="{{ $slider->right_media_src }}" alt="Derecha" class="w-12 h-14 rounded-lg object-cover">
                                                @endif
                                            </div>
                                        @endif

                                        <div class="min-w-0 flex-1">
                                            <div class="font-semibold text-slate-900 dark:text-white text-sm truncate">
                                                {{ $slider->title ?: 'Slide #' . $slider->id }}
                                            </div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400 truncate">
                                                ID: {{ $slider->id }}
                                                @if($slider->badge) • {{ $slider->badge }} @endif
                                                @if($slider->cta_url) • Enlace: {{ $slider->cta_url }} @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Tipo" class="px-4 py-3 text-sm">
                                    @if ($slider->is_single)
                                        @switch($slider->single_media_type)
                                            @case('text')
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300">
                                                    <i class="fa-solid fa-font"></i> Texto
                                                </span>
                                                @break
                                            @case('video')
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300">
                                                    <i class="fa-solid fa-film"></i> Video
                                                </span>
                                                @break
                                            @case('youtube')
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                                    <i class="fa-brands fa-youtube"></i> YouTube
                                                </span>
                                                @break
                                            @default
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                                    <i class="fa-solid fa-image"></i> Imagen
                                                </span>
                                        @endswitch
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                            <i class="fa-solid fa-table-columns"></i> Dual (clásico)
                                        </span>
                                    @endif
                                </td>
                                <td data-label="Estado" class="px-4 py-3 text-sm">
                                    @if ($slider->active)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-700 shadow-sm">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Activo
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-rose-100 text-rose-800 dark:bg-rose-900/30 dark:text-rose-300 border border-rose-200 dark:border-rose-700 shadow-sm">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                            </svg>
                                            Inactivo
                                        </span>
                                    @endif
                                </td>
                                <td class="cell-actions px-4 py-3 text-sm text-center">
                                    @include('admin.partials.actions', [
                                        'id'           => $slider->id,
                                        'view'         => url('view-slider', $slider->id),
                                        'activate'     => url('activate-slider', $slider->id),
                                        'softdelete'   => url('delete-slider', $slider->id),
                                        'realdelete'   => url('realdelete-slider', $slider->id),
                                        'formAction'   => url('update-slider', $slider->id),
                                        'tableM'       => $slider,
                                        'sectionType'  => 'slider',
                                        'sectionTitle' => 'Carrusel',
                                    ])
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-12 text-center text-slate-500 dark:text-slate-400">
                                    <i class="fas fa-images text-5xl mb-4 opacity-50 block"></i>
                                    <p class="font-medium">No se encontraron slides del carrusel</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($sliders->hasPages())
        <div class="p-4 border-t border-slate-200 dark:border-slate-700">
            {{ $sliders->links() }}
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mediaType = document.getElementById('media_type');
            const boxImage = document.getElementById('media-input-image');
            const boxVideo = document.getElementById('media-input-video');
            const boxYoutube = document.getElementById('media-input-youtube');
            const inputImage = document.getElementById('media_image');
            const inputVideo = document.getElementById('media_video');
            const inputYoutube = document.getElementById('media_youtube');
            const titleInput = document.getElementById('slide_title');
            const subtitleInput = document.getElementById('slide_subtitle');
            const badgeInput = document.getElementById('slide_badge');
            const titleReqMark = document.getElementById('title-required-mark');
            const titleOptMark = document.getElementById('title-optional-mark');
            const preview = document.getElementById('preview-single');

            if (!mediaType) return;

            function parseYouTubeId(url) {
                if (!url) return null;
                const match = url.match(/(?:youtube(?:-nocookie)?\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|embed|shorts)\/|.*[?&]v=)|youtu\.be\/)([A-Za-z0-9_-]{11})/);
                return match ? match[1] : null;
            }

            function renderTextPreview() {
                const title = (titleInput.value || 'Título del anuncio').trim();
                const sub = (subtitleInput.value || 'Mensaje descriptivo del slide...').trim();
                const badge = badgeInput.value.trim();
                preview.innerHTML = `
                    <div class="w-full h-full bg-linear-to-br from-[#182811] via-[#2a3d1f] to-emerald-950 text-white flex flex-col items-center justify-center p-6 text-center">
                        ${badge ? `<span class="px-3 py-0.5 rounded-full bg-white/15 text-amber-300 text-[11px] font-bold uppercase mb-2">${badge}</span>` : ''}
                        <div class="text-lg font-black leading-tight">${title}</div>
                        <p class="text-xs text-white/80 mt-2 max-w-md line-clamp-3">${sub}</p>
                    </div>
                `;
            }

            function syncType() {
                const val = mediaType.value;
                boxImage.classList.toggle('hidden', val !== 'image');
                boxVideo.classList.toggle('hidden', val !== 'video');
                boxYoutube.classList.toggle('hidden', val !== 'youtube');

                if (titleReqMark && titleOptMark) {
                    titleReqMark.classList.toggle('hidden', val !== 'text');
                    titleOptMark.classList.toggle('hidden', val === 'text');
                }
                if (titleInput) {
                    titleInput.required = (val === 'text');
                }

                if (val === 'text') {
                    renderTextPreview();
                } else {
                    preview.innerHTML = `<div class="text-slate-400 text-center"><i class="fas fa-photo-film text-3xl mb-2 block"></i><p class="text-xs">Selecciona el archivo o enlace</p></div>`;
                }
            }

            mediaType.addEventListener('change', syncType);
            syncType();

            [titleInput, subtitleInput, badgeInput].forEach(el => {
                if (el) el.addEventListener('input', () => {
                    if (mediaType.value === 'text') renderTextPreview();
                });
            });

            if (inputImage) {
                inputImage.addEventListener('change', function() {
                    const file = this.files && this.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="max-w-full max-h-full object-contain">`;
                    };
                    reader.readAsDataURL(file);
                });
            }

            if (inputVideo) {
                inputVideo.addEventListener('change', function() {
                    const file = this.files && this.files[0];
                    if (!file) return;
                    const url = URL.createObjectURL(file);
                    preview.innerHTML = `<video controls class="w-full h-full object-contain"><source src="${url}"></video>`;
                });
            }

            if (inputYoutube) {
                inputYoutube.addEventListener('input', function() {
                    const id = parseYouTubeId(this.value.trim());
                    if (!id) {
                        preview.innerHTML = `<div class="text-slate-400 text-center"><i class="fab fa-youtube text-3xl mb-2 block"></i><p class="text-xs">Introduce un enlace válido de YouTube</p></div>`;
                        return;
                    }
                    preview.innerHTML = `<iframe src="https://www.youtube.com/embed/${id}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>`;
                });
            }
        });
    </script>
@endpush
