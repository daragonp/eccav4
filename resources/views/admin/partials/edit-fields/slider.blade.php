                @if($tableM->is_single)
                @php
                    $singleType = $tableM->single_media_type ?? 'image';
                    $singleYoutube = $singleType === 'youtube' ? $tableM->media : '';
                @endphp
                <div class="px-6 py-4 space-y-6" id="slider-single-edit-fields">
                    <input type="hidden" name="layout" value="single">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="edit_media_type" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Tipo de medio</label>
                            <select id="edit_media_type" name="media_type" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100">
                                <option value="image"   {{ $singleType === 'image'   ? 'selected' : '' }}>Imagen</option>
                                <option value="text"    {{ $singleType === 'text'    ? 'selected' : '' }}>Texto / Anuncio editorial</option>
                                <option value="video"   {{ $singleType === 'video'   ? 'selected' : '' }}>Video (archivo)</option>
                                <option value="youtube" {{ $singleType === 'youtube' ? 'selected' : '' }}>YouTube (enlace)</option>
                            </select>
                        </div>

                        <div>
                            <label for="edit_theme" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Tema visual</label>
                            <select id="edit_theme" name="theme" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100">
                                <option value="emerald" {{ ($tableM->theme ?? 'emerald') === 'emerald' ? 'selected' : '' }}>Verde ECCA</option>
                                <option value="gold"    {{ ($tableM->theme ?? '') === 'gold'    ? 'selected' : '' }}>Dorado / Ámbar</option>
                                <option value="slate"   {{ ($tableM->theme ?? '') === 'slate'   ? 'selected' : '' }}>Oscuro elegante</option>
                                <option value="sky"     {{ ($tableM->theme ?? '') === 'sky'     ? 'selected' : '' }}>Azul / Teal</option>
                            </select>
                        </div>

                        <div data-single-input="image" class="md:col-span-2 {{ $singleType === 'image' ? '' : 'hidden' }}">
                            <label for="edit_media_image" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Nueva imagen (dejar vacío para conservar la actual)</label>
                            <input id="edit_media_image" type="file" name="media_image" accept="image/*"
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 cursor-pointer">
                            @if($tableM->single_media_src && $singleType === 'image')
                                <div class="mt-2">
                                    <img src="{{ $tableM->single_media_src }}" alt="Actual" class="max-h-40 rounded-lg object-contain bg-slate-900 p-1">
                                </div>
                            @endif
                        </div>

                        <div data-single-input="video" class="md:col-span-2 {{ $singleType === 'video' ? '' : 'hidden' }}">
                            <label for="edit_media_video" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Nuevo video (dejar vacío para conservar el actual)</label>
                            <input id="edit_media_video" type="file" name="media_video" accept="video/*"
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 cursor-pointer">
                        </div>

                        <div data-single-input="youtube" class="md:col-span-2 {{ $singleType === 'youtube' ? '' : 'hidden' }}">
                            <label for="edit_media_youtube" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Enlace de YouTube</label>
                            <input id="edit_media_youtube" name="media_youtube" type="url" value="{{ $singleYoutube }}" placeholder="https://www.youtube.com/watch?v=..."
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100">
                        </div>

                        <div>
                            <label for="edit_badge" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Etiqueta / Badge</label>
                            <input id="edit_badge" type="text" name="badge" maxlength="80" value="{{ $tableM->badge ?? '' }}"
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100">
                        </div>

                        <div>
                            <label for="edit_sort_order" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Orden de aparición</label>
                            <input id="edit_sort_order" type="number" name="sort_order" value="{{ $tableM->sort_order ?? 0 }}" min="-999" max="9999"
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100">
                        </div>

                        <div class="md:col-span-2">
                            <label for="edit_title" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Título</label>
                            <input id="edit_title" type="text" name="title" maxlength="255" value="{{ $tableM->title ?? '' }}"
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100">
                        </div>

                        <div class="md:col-span-2">
                            <label for="edit_subtitle" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Descripción o mensaje</label>
                            <textarea id="edit_subtitle" name="subtitle" rows="3" maxlength="2000"
                                      class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100">{{ $tableM->subtitle ?? '' }}</textarea>
                        </div>

                        <div>
                            <label for="edit_cta_text" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Texto del botón (opcional)</label>
                            <input id="edit_cta_text" type="text" name="cta_text" maxlength="80" value="{{ $tableM->cta_text ?? '' }}"
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100">
                        </div>

                        <div>
                            <label for="edit_cta_url" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Enlace del botón / imagen (opcional)</label>
                            <input id="edit_cta_url" type="text" name="cta_url" maxlength="500" value="{{ $tableM->cta_url ?? '' }}"
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100">
                        </div>
                    </div>
                </div>

                <script>
                (function() {
                    var sel = document.getElementById('edit_media_type');
                    if (!sel) return;
                    function syncSingle() {
                        ['image', 'video', 'youtube'].forEach(function(kind) {
                            var box = document.querySelector('#slider-single-edit-fields [data-single-input="' + kind + '"]');
                            if (box) box.classList.toggle('hidden', sel.value !== kind);
                        });
                    }
                    sel.addEventListener('change', syncSingle);
                    syncSingle();
                })();
                </script>
                @else
                @php
                    // Detectar el tipo actual de cada lado para preseleccionar el selector
                    $leftTypeCurrent  = $tableM->left_media_type ?? 'image';   // image | video | youtube
                    $rightTypeCurrent = $tableM->right_media_type ?? 'image';
                    // Para YouTube el valor guardado es la URL completa; para imagen/video es el nombre de archivo
                    $leftYoutube  = $leftTypeCurrent  === 'youtube' ? $tableM->image_left  : '';
                    $rightYoutube = $rightTypeCurrent === 'youtube' ? $tableM->image_right : '';
                @endphp
                <div class="px-6 py-4 space-y-6" id="slider-edit-fields">
                    <input type="hidden" name="layout" value="dual">
                    <p class="text-sm text-slate-600 dark:text-slate-400">
                        Deja un lado sin cambios para conservar su contenido actual. Elige el tipo de medio y proporciona el nuevo archivo o enlace solo si deseas reemplazarlo.
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- ===================== LADO IZQUIERDO ===================== --}}
                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Medio izquierda</label>

                            <select id="left_type" name="left_type" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100">
                                <option value="image"   {{ $leftTypeCurrent === 'image'   ? 'selected' : '' }}>Imagen (archivo)</option>
                                <option value="video"   {{ $leftTypeCurrent === 'video'   ? 'selected' : '' }}>Video (archivo)</option>
                                <option value="youtube" {{ $leftTypeCurrent === 'youtube' ? 'selected' : '' }}>YouTube (enlace)</option>
                            </select>

                            {{-- Input imagen --}}
                            <div data-left-input="image" class="{{ $leftTypeCurrent === 'image' ? '' : 'hidden' }}">
                                <input id="image_left" type="file" name="image_left" accept="image/*"
                                    class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-50 dark:file:bg-slate-800 file:text-slate-700 dark:file:text-slate-300 hover:file:bg-slate-100 dark:hover:file:bg-slate-700 cursor-pointer">
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">JPG, PNG, GIF, WebP • Máx. 20MB</p>
                            </div>
                            {{-- Input video --}}
                            <div data-left-input="video" class="{{ $leftTypeCurrent === 'video' ? '' : 'hidden' }}">
                                <input id="video_left" type="file" name="video_left" accept="video/*"
                                    class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 cursor-pointer">
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">MP4, WebM, MOV, OGG • Máx. 50MB</p>
                            </div>
                            {{-- Input YouTube --}}
                            <div data-left-input="youtube" class="{{ $leftTypeCurrent === 'youtube' ? '' : 'hidden' }}">
                                <input id="youtube_left" name="youtube_left" type="url" value="{{ $leftYoutube }}" placeholder="https://www.youtube.com/watch?v=..."
                                    class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100">
                            </div>

                            {{-- Medio actual --}}
                            @if($tableM->image_left)
                            <div class="flex items-center justify-between p-3 bg-slate-100 dark:bg-slate-800 rounded-lg">
                                <span class="text-xs font-medium text-slate-600 dark:text-slate-400 truncate">Actual: {{ $tableM->image_left }}</span>
                                @if($tableM->left_media_src)
                                <a href="{{ $tableM->left_media_src }}" target="_blank" class="text-blue-500 hover:text-blue-700 dark:text-blue-400 ml-2">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                                @endif
                            </div>
                            @endif
                        </div>

                        {{-- ===================== LADO DERECHO ===================== --}}
                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Medio derecha</label>

                            <select id="right_type" name="right_type" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100">
                                <option value="image"   {{ $rightTypeCurrent === 'image'   ? 'selected' : '' }}>Imagen (archivo)</option>
                                <option value="video"   {{ $rightTypeCurrent === 'video'   ? 'selected' : '' }}>Video (archivo)</option>
                                <option value="youtube" {{ $rightTypeCurrent === 'youtube' ? 'selected' : '' }}>YouTube (enlace)</option>
                            </select>

                            {{-- Input imagen --}}
                            <div data-right-input="image" class="{{ $rightTypeCurrent === 'image' ? '' : 'hidden' }}">
                                <input id="image_right" type="file" name="image_right" accept="image/*"
                                    class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-50 dark:file:bg-slate-800 file:text-slate-700 dark:file:text-slate-300 hover:file:bg-slate-100 dark:hover:file:bg-slate-700 cursor-pointer">
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">JPG, PNG, GIF, WebP • Máx. 20MB</p>
                            </div>
                            {{-- Input video --}}
                            <div data-right-input="video" class="{{ $rightTypeCurrent === 'video' ? '' : 'hidden' }}">
                                <input id="video_right" type="file" name="video_right" accept="video/*"
                                    class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 cursor-pointer">
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">MP4, WebM, MOV, OGG • Máx. 50MB</p>
                            </div>
                            {{-- Input YouTube --}}
                            <div data-right-input="youtube" class="{{ $rightTypeCurrent === 'youtube' ? '' : 'hidden' }}">
                                <input id="youtube_right" name="youtube_right" type="url" value="{{ $rightYoutube }}" placeholder="https://www.youtube.com/watch?v=..."
                                    class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100">
                            </div>

                            {{-- Medio actual --}}
                            @if($tableM->image_right)
                            <div class="flex items-center justify-between p-3 bg-slate-100 dark:bg-slate-800 rounded-lg">
                                <span class="text-xs font-medium text-slate-600 dark:text-slate-400 truncate">Actual: {{ $tableM->image_right }}</span>
                                @if($tableM->right_media_src)
                                <a href="{{ $tableM->right_media_src }}" target="_blank" class="text-blue-500 hover:text-blue-700 dark:text-blue-400 ml-2">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- Vista previa del carrusel --}}
                    <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center">
                                <i class="fas fa-images text-blue-600"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Vista previa del carrusel</h4>
                        </div>
                        <div class="bg-slate-100 dark:bg-slate-800 rounded-lg p-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="aspect-video bg-slate-200 dark:bg-slate-700 rounded-lg flex items-center justify-center overflow-hidden">
                                    <div id="preview-left" class="w-full h-full flex items-center justify-center">
                                        @if($leftTypeCurrent === 'youtube' && $tableM->left_media_embed_url)
                                        <iframe src="{{ $tableM->left_media_embed_url }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                                        @elseif($leftTypeCurrent === 'video' && $tableM->left_media_src)
                                        <video controls class="w-full h-full object-cover"><source src="{{ $tableM->left_media_src }}" type="{{ $tableM->left_media_mime ?? 'video/mp4' }}"></video>
                                        @elseif($tableM->left_media_src)
                                        <img src="{{ $tableM->left_media_src }}" alt="Izquierda" class="w-full h-full object-cover rounded-lg">
                                        @else
                                        <i class="fas fa-image text-slate-400 dark:text-slate-500 text-2xl"></i>
                                        @endif
                                    </div>
                                </div>
                                <div class="aspect-video bg-slate-200 dark:bg-slate-700 rounded-lg flex items-center justify-center overflow-hidden">
                                    <div id="preview-right" class="w-full h-full flex items-center justify-center">
                                        @if($rightTypeCurrent === 'youtube' && $tableM->right_media_embed_url)
                                        <iframe src="{{ $tableM->right_media_embed_url }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                                        @elseif($rightTypeCurrent === 'video' && $tableM->right_media_src)
                                        <video controls class="w-full h-full object-cover"><source src="{{ $tableM->right_media_src }}" type="{{ $tableM->right_media_mime ?? 'video/mp4' }}"></video>
                                        @elseif($tableM->right_media_src)
                                        <img src="{{ $tableM->right_media_src }}" alt="Derecha" class="w-full h-full object-cover rounded-lg">
                                        @else
                                        <i class="fas fa-image text-slate-400 dark:text-slate-500 text-2xl"></i>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                (function() {
                    // Alterna los inputs visibles según el tipo elegido en el modal de edición del slider.
                    function wireSide(side) {
                        var select = document.getElementById(side + '_type');
                        if (!select) return;
                        function sync() {
                            ['image', 'video', 'youtube'].forEach(function(kind) {
                                var box = document.querySelector('[data-' + side + '-input="' + kind + '"]');
                                if (box) box.classList.toggle('hidden', select.value !== kind);
                            });
                        }
                        select.addEventListener('change', sync);
                        sync();
                    }
                    // El modal se inyecta de forma dinámica; esperar al DOM si hace falta.
                    if (document.getElementById('left_type')) {
                        wireSide('left');
                        wireSide('right');
                    } else {
                        document.addEventListener('DOMContentLoaded', function() {
                            wireSide('left');
                            wireSide('right');
                        });
                    }
                })();
                </script>
                @endif
