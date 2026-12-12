{{-- Modal Universal de Edición --}}
<div id="{{ $modalId }}" class="fixed inset-0 z-50 transition-opacity duration-300"
    style="background-color: rgba(0, 0, 0, 0.5); opacity: 0; visibility: hidden; display: none; top: 0; left: 0; right: 0; bottom: 0;"
    data-modal-container data-section="{{ $sectionType ?? '' }}">
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden flex flex-col transition-all duration-300"
         style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 95%; max-width: 80rem; max-height: 95vh; opacity: 1; z-index: 50;"
         data-modal-content
         onclick="event.stopPropagation()">
        
        {{-- Modal Header --}}
        <div class="flex items-center justify-between px-4 md:px-6 py-4 md:py-5 border-b border-slate-200 dark:border-slate-700 bg-linear-to-r from-amber-400 to-yellow-500">
            <div>
                <h3 class="text-xl font-bold text-slate-900">Editar {{ $sectionTitle ?? 'Elemento' }}</h3>
                <p class="text-sm text-slate-800 mt-1">Actualiza la información del {{ strtolower($sectionTitle ?? 'elemento') }}</p>
            </div>
            <button type="button" 
                    class="inline-flex items-center justify-center w-10 h-10 text-slate-900 hover:text-slate-700 hover:bg-white hover:bg-opacity-20 rounded-lg transition-colors"
                    aria-label="Cerrar modal"
                    onclick="closeEditModal('{{ $modalId }}')">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        {{-- Modal Body --}}
        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="flex-1 flex flex-col overflow-hidden">
            @csrf
            <div class="overflow-y-auto flex-1 px-4 md:px-6 py-4">
                {{-- Indicador de sección (solo si existe) --}}
                @if($sectionType)
                <div class="mb-6 pb-4 border-b border-slate-200 dark:border-slate-700">
                    <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tipo de Contenido</p>
                    <p class="text-sm text-slate-700 dark:text-slate-300 mt-1">{{ $sectionTitle }}</p>
                </div>
                @endif
                {{-- Campos específicos para User --}}
                @if($sectionType === 'user')
                @php
                // Obtener todos los roles para el selector
                $roles = \App\Models\Role::all();
                // Determinar si el usuario está activo (no tiene deleted_at)
                $isActive = !isset($tableM->deleted_at);
                @endphp
                <div class="px-6 py-4 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Nombre completo</label>
                            <input id="name" type="text" name="name" value="{{ $tableM->name ?? '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Correo electrónico</label>
                            <input id="email" type="email" name="email" value="{{ $tableM->email ?? '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                        <div>
                            <label for="role_id" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Rol</label>
                            <select id="role_id" name="role_id" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                <option value="">Seleccionar rol</option>
                                @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ (($tableM->role_id ?? null) == $role->id) || (isset($tableM->roles) && $tableM->roles->contains($role->id)) ? 'selected' : '' }}>{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="status" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Estado</label>
                            <div class="flex items-center h-10">
                                <input id="status" type="checkbox" name="status" value="1" {{ $isActive ? 'checked' : '' }} class="rounded-lg border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-blue-600 focus:ring-blue-600 focus:ring-offset-2">
                                <label for="status" class="ml-2 text-sm text-slate-700 dark:text-slate-300">Usuario activo</label>
                            </div>
                        </div>
                    </div>

                    {{-- Sección de contraseña --}}
                    <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 rounded-lg bg-amber-100 dark:bg-amber-900/20 flex items-center justify-center">
                                <i class="fas fa-key text-amber-600"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Contraseña</h4>
                        </div>
                        <div class="space-y-4">
                            <p class="text-sm text-slate-600 dark:text-slate-400">Deja los campos en blanco si no deseas cambiar la contraseña actual.</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="password" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Nueva contraseña</label>
                                    <input id="password" type="password" name="password" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label for="password_confirmation" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Confirmar contraseña</label>
                                    <input id="password_confirmation" type="password" name="password_confirmation" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Sección de imagen de perfil --}}
                    <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center">
                                <i class="fas fa-image text-blue-600"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Imagen de perfil</h4>
                        </div>
                        <div class="space-y-4">
                            <div class="relative">
                                <input id="image" type="file" name="image" accept="image/*" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-50 dark:file:bg-slate-800 file:text-slate-700 dark:file:text-slate-300 hover:file:bg-slate-100 dark:hover:file:bg-slate-700 cursor-pointer">
                                <label class="absolute inset-0 w-full h-full cursor-pointer" for="image"></label>
                            </div>
                            {{-- Contenedor de vista previa para la sección Verse (igual que el slider) --}}
                            <div class="mt-3">
                                <div class="aspect-video bg-slate-200 dark:bg-slate-700 rounded-lg flex items-center justify-center">
                                    <div id="preview-verse" class="w-full h-full flex items-center justify-center">
                                        @if($tableM->image)
                                        <img src="{{ asset('images/bible/' . $tableM->image) }}" alt="Imagen" class="w-full h-full object-cover rounded-lg">
                                        @else
                                        <i class="fas fa-image text-slate-400 dark:text-slate-500 text-2xl"></i>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if($tableM->image)
                            <div class="flex items-center justify-between p-4 bg-slate-100 dark:bg-slate-800 rounded-lg">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $tableM->image }}</span>
                                <div class="flex items-center space-x-2">
                                    <a href="{{ asset('images/user/' . $tableM->image) }}" target="_blank" class="text-blue-500 hover:text-blue-700 dark:text-blue-400">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                    <button type="button" class="text-blue-500 hover:text-blue-700" data-preview-url="{{ asset('images/user/' . $tableM->image) }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
                {{-- Campos específicos para Role --}}
                @if($sectionType === 'role')
                <div class="px-6 py-4 space-y-6">
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Nombre del rol</label>
                            <input id="name" type="text" name="name" value="{{ $tableM->name ?? '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        </div>

                        {{-- Sección de permisos --}}
                        <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-lg bg-purple-100 dark:bg-purple-900/20 flex items-center justify-center">
                                    <i class="fas fa-key text-purple-600"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Permisos del rol</h4>
                            </div>
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    {{-- Aquí puedes agregar los permisos específicos --}}
                                    <div class="flex items-center">
                                        <input id="perm_news" type="checkbox" name="permissions[]" value="news"
                                            class="rounded-lg border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-blue-600 focus:ring-blue-600"
                                            @if(isset($tableM->permissions) && in_array('news', $tableM->permissions)) checked @endif>
                                        <label for="perm_news" class="ml-2 text-sm text-slate-700 dark:text-slate-300">Gestionar noticias</label>
                                    </div>
                                    <div class="flex items-center">
                                        <input id="perm_users" type="checkbox" name="permissions[]" value="users"
                                            class="rounded-lg border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-blue-600 focus:ring-blue-600"
                                            @if(isset($tableM->permissions) && in_array('users', $tableM->permissions)) checked @endif>
                                        <label for="perm_users" class="ml-2 text-sm text-slate-700 dark:text-slate-300">Gestionar usuarios</label>
                                    </div>
                                    <div class="flex items-center">
                                        <input id="perm_roles" type="checkbox" name="permissions[]" value="roles"
                                            class="rounded-lg border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-blue-600 focus:ring-blue-600"
                                            @if(isset($tableM->permissions) && in_array('roles', $tableM->permissions)) checked @endif>
                                        <label for="perm_roles" class="ml-2 text-sm text-slate-700 dark:text-slate-300">Gestionar roles</label>
                                    </div>
                                    <div class="flex items-center">
                                        <input id="perm_settings" type="checkbox" name="permissions[]" value="settings"
                                            class="rounded-lg border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-blue-600 focus:ring-blue-600"
                                            @if(isset($tableM->permissions) && in_array('settings', $tableM->permissions)) checked @endif>
                                        <label for="perm_settings" class="ml-2 text-sm text-slate-700 dark:text-slate-300">Configuración del sistema</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Estado del rol --}}
                        <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-lg bg-green-100 dark:bg-green-900/20 flex items-center justify-center">
                                    <i class="fas fa-toggle-on text-green-600"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Estado del rol</h4>
                            </div>
                            <div class="flex items-center">
                                <input id="active" type="checkbox" name="active" value="1"
                                    class="rounded-lg border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-blue-600 focus:ring-blue-600"
                                    @if(isset($tableM->active) && $tableM->active) checked @endif>
                                <label for="active" class="ml-2 text-sm text-slate-700 dark:text-slate-300">Rol activo</label>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                {{-- Campos específicos para Worship --}}
@if($sectionType === 'worship')
<div class="px-6 py-4 space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="title" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Título</label>
            <input id="title" type="text" name="title" value="{{ $tableM->title ?? '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
        </div>
        <div>
            <label for="autor" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Autor</label>
            <input id="autor" type="text" name="autor" value="{{ $tableM->autor ?? '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
        </div>
        <div>
            <label for="broadcast" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Fecha de emisión</label>
            <input id="broadcast" type="date" name="broadcast" value="{{ !empty($tableM->broadcast) ? (\Carbon\Carbon::parse($tableM->broadcast)->format('Y-m-d')) : '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
        </div>
        <div>
            <label for="badge" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Etiqueta</label>
            <input id="badge" type="text" name="badge" value="{{ $tableM->badge ?? '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
        </div>
        <div class="md:col-span-2">
            <label for="abstract" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Descripción</label>
            <textarea id="abstract" name="abstract" rows="3" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>{{ $tableM->abstract ?? '' }}</textarea>
        </div>
    </div>
    
    {{-- Sección de archivos --}}
    <div class="space-y-6">
        {{-- PDF --}}
        <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 rounded-lg bg-red-100 dark:bg-red-900/20 flex items-center justify-center">
                    <i class="fas fa-file-pdf text-red-600"></i>
                </div>
                <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Documento PDF</h4>
            </div>
            <div class="space-y-4">
                <div class="relative">
                    <input id="pdfdoc" type="file" name="pdfdoc" accept=".pdf" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-50 dark:file:bg-slate-800 file:text-slate-700 dark:file:text-slate-300 hover:file:bg-slate-100 dark:hover:file:bg-slate-700 cursor-pointer">
                    <label class="absolute inset-0 w-full h-full cursor-pointer" for="pdfdoc"></label>
                </div>
                @if($tableM->pdfdoc)
                <div class="flex items-center justify-between p-4 bg-slate-100 dark:bg-slate-800 rounded-lg">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $tableM->pdfdoc }}</span>
                    <div class="flex items-center space-x-2">
                        <a href="{{ asset('documents/worship/' . $tableM->pdfdoc) }}" target="_blank" class="text-green-600 hover:text-green-800 dark:text-green-400">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                        <button type="button" class="text-blue-500 hover:text-blue-700" data-preview-url="{{ asset('documents/worship/' . $tableM->pdfdoc) }}">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Imagen --}}
        <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center">
                    <i class="fas fa-image text-blue-600"></i>
                </div>
                <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Imagen</h4>
            </div>
            <div class="space-y-4">
                <div class="relative">
                    <input id="image" type="file" name="image" accept="image/*" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-50 dark:file:bg-slate-800 file:text-slate-700 dark:file:text-slate-300 hover:file:bg-slate-100 dark:hover:file:bg-slate-700 cursor-pointer">
                    <label class="absolute inset-0 w-full h-full cursor-pointer" for="image"></label>
                </div>
                @if($tableM->ai_image)
                <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                    <p class="text-sm text-blue-800 dark:text-blue-300">
                        <i class="fas fa-robot mr-1"></i> Imagen generada por IA: {{ $tableM->ai_image }}
                    </p>
                </div>
                @endif
                @if($tableM->image)
                <div class="flex items-center justify-between p-4 bg-slate-100 dark:bg-slate-800 rounded-lg">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $tableM->image }}</span>
                    <div class="flex items-center space-x-2">
                        <a href="{{ asset('images/worship/' . $tableM->image) }}" target="_blank" class="text-blue-500 hover:text-blue-700 dark:text-blue-400">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                        <button type="button" class="text-blue-500 hover:text-blue-700" data-preview-url="{{ asset('images/worship/' . $tableM->image) }}">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Audio --}}
        <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 rounded-lg bg-green-100 dark:bg-green-900/20 flex items-center justify-center">
                    <i class="fas fa-volume-up text-green-600"></i>
                </div>
                <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Audio</h4>
            </div>
            <div class="space-y-4">
                <div class="relative">
                    <input id="audio" type="file" name="audio" accept="audio/*" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-50 dark:file:bg-slate-800 file:text-slate-700 dark:file:text-slate-300 hover:file:bg-slate-100 dark:hover:file:bg-slate-700 cursor-pointer">
                    <label class="absolute inset-0 w-full h-full cursor-pointer" for="audio"></label>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400">Al cambiar el audio, se volverá a procesar con IA</p>
                @if($tableM->audio)
                <div class="p-4 bg-slate-100 dark:bg-slate-800 rounded-lg">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $tableM->audio }}</span>
                        <a href="{{ asset('audio/worship/' . $tableM->audio) }}" target="_blank" class="text-green-600 hover:text-green-800 dark:text-green-400">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                    <audio controls class="w-full">
                        <source src="{{ asset('audio/worship/' . $tableM->audio) }}" type="audio/mpeg">
                        Tu navegador no soporta este elemento de audio.
                    </audio>
                    @if($tableM->ai_processed)
                    <div class="mt-2 p-2 bg-blue-50 dark:bg-blue-900/20 rounded">
                        <p class="text-xs text-blue-800 dark:text-blue-300">
                            <i class="fas fa-robot mr-1"></i> Procesado con IA
                        </p>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>

        {{-- Video --}}
        <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 rounded-lg bg-purple-100 dark:bg-purple-900/20 flex items-center justify-center">
                    <i class="fas fa-video text-purple-600"></i>
                </div>
                <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Video</h4>
            </div>
            <div class="space-y-4">
                <div class="relative">
                    <input id="video" type="file" name="video" accept="video/*" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-50 dark:file:bg-slate-800 file:text-slate-700 dark:file:text-slate-300 hover:file:bg-slate-100 dark:hover:file:bg-slate-700 cursor-pointer">
                    <label class="absolute inset-0 w-full h-full cursor-pointer" for="video"></label>
                </div>
                @if($tableM->video)
                <div class="p-4 bg-slate-100 dark:bg-slate-800 rounded-lg">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $tableM->video }}</span>
                        <a href="{{ asset('video/worship/' . $tableM->video) }}" target="_blank" class="text-green-600 hover:text-green-800 dark:text-green-400">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                    <video controls class="w-full">
                        <source src="{{ asset('video/worship/' . $tableM->video) }}" type="video/mp4">
                        Tu navegador no soporta este elemento de video.
                    </video>
                </div>
                @endif
            </div>
        </div>

        {{-- Resumen de IA --}}
        @if($tableM->ai_summary)
        <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center">
                    <i class="fas fa-robot text-blue-600"></i>
                </div>
                <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Resumen generado por IA</h4>
            </div>
            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                <p class="text-sm text-slate-700 dark:text-slate-300">{{ $tableM->ai_summary }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endif
                {{-- Campos específicos para News --}}
                @if($sectionType === 'news')
                <div class="px-6 py-4 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="category" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Categoría</label>
                            <select id="category" name="category" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="1" {{ ($tableM->category ?? 1) == 1 ? 'selected' : '' }}>Mensaje de la semana</option>
                                <option value="2" {{ ($tableM->category ?? 1) == 2 ? 'selected' : '' }}>Mirada afro</option>
                            </select>
                        </div>
                        <div>
                            <label for="broadcast" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Fecha de emisión</label>
                            <input id="broadcast" type="date" name="broadcast" value="{{ !empty($tableM->broadcast) ? (\Carbon\Carbon::parse($tableM->broadcast)->format('Y-m-d')) : '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    {{-- Sección de archivos --}}
                    <div class="space-y-6">
                        {{-- PDF --}}
                        <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-lg bg-red-100 dark:bg-red-900/20 flex items-center justify-center">
                                    <i class="fas fa-file-pdf text-red-600"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Documento PDF</h4>
                            </div>
                            <div class="space-y-4">
                                <div class="relative">
                                    <input id="pdfdoc" type="file" name="pdfdoc" accept=".pdf" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-50 dark:file:bg-slate-800 file:text-slate-700 dark:file:text-slate-300 hover:file:bg-slate-100 dark:hover:file:bg-slate-700 cursor-pointer">
                                    <label class="absolute inset-0 w-full h-full cursor-pointer" for="pdfdoc"></label>
                                </div>
                                @if($tableM->pdfdoc)
                                <div class="flex items-center justify-between p-4 bg-slate-100 dark:bg-slate-800 rounded-lg">
                                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $tableM->pdfdoc }}</span>
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ asset('documents/news/' . $tableM->pdfdoc) }}" target="_blank" class="text-green-600 hover:text-green-800 dark:text-green-400">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                        <button type="button" class="text-blue-500 hover:text-blue-700" data-preview-url="{{ asset('documents/news/' . $tableM->pdfdoc) }}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Imagen --}}
                        <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center">
                                    <i class="fas fa-image text-blue-600"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Imagen</h4>
                            </div>
                            <div class="space-y-4">
                                <div class="relative">
                                    <input id="image" type="file" name="image" accept="image/*" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-50 dark:file:bg-slate-800 file:text-slate-700 dark:file:text-slate-300 hover:file:bg-slate-100 dark:hover:file:bg-slate-700 cursor-pointer">
                                    <label class="absolute inset-0 w-full h-full cursor-pointer" for="image"></label>
                                </div>
                                @if($tableM->image)
                                <div class="flex items-center justify-between p-4 bg-slate-100 dark:bg-slate-800 rounded-lg">
                                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $tableM->image }}</span>
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ asset('images/news/' . $tableM->image) }}" target="_blank" class="text-blue-500 hover:text-blue-700 dark:text-blue-400">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                        <button type="button" class="text-blue-500 hover:text-blue-700" data-preview-url="{{ asset('images/news/' . $tableM->image) }}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Audio --}}
                        <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-lg bg-green-100 dark:bg-green-900/20 flex items-center justify-center">
                                    <i class="fas fa-volume-up text-green-600"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Audio</h4>
                            </div>
                            <div class="space-y-4">
                                <div class="relative">
                                    <input id="audio" type="file" name="audio" accept="audio/*" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-50 dark:file:bg-slate-800 file:text-slate-700 dark:file:text-slate-300 hover:file:bg-slate-100 dark:hover:file:bg-slate-700 cursor-pointer">
                                    <label class="absolute inset-0 w-full h-full cursor-pointer" for="audio"></label>
                                </div>
                                @if($tableM->audio)
                                <div class="p-4 bg-slate-100 dark:bg-slate-800 rounded-lg">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $tableM->audio }}</span>
                                        <a href="{{ asset('audio/news/' . $tableM->audio) }}" target="_blank" class="text-green-600 hover:text-green-800 dark:text-green-400">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    </div>
                                    <audio controls class="w-full">
                                        <source src="{{ asset('audio/news/' . $tableM->audio) }}" type="audio/mpeg">
                                        Tu navegador no soporta este elemento de audio.
                                    </audio>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Campos específicos para Verse --}}
                @if($sectionType === 'verse')
                <div class="px-6 py-4 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="verse_text" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Texto del versículo</label>
                            <textarea id="verse_text" name="text" rows="4" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>{{ $tableM->text }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            {{-- Selector + carrito compartido; rehidrata desde verses_refs guardado. --}}
                            @include('admin.quote._verse-cart', ['textFieldId' => 'verse_text', 'initialRefs' => $tableM->verses_refs ?? []])
                        </div>
                        <div>
                            <label for="date" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Fecha</label>
                            <input id="date" type="date" name="date" value="{{ !empty($tableM->date) ? (\Carbon\Carbon::parse($tableM->date)->format('Y-m-d')) : '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                    </div>
                    {{-- Sección de archivos --}}
                    <div class="space-y-6">
                        {{-- Imagen --}}
                        <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center">
                                    <i class="fas fa-image text-blue-600"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Imagen</h4>
                            </div>
                            <div class="space-y-4">
                                <div class="relative">
                                    <input id="image" type="file" name="image" accept="image/*" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-50 dark:file:bg-slate-800 file:text-slate-700 dark:file:text-slate-300 hover:file:bg-slate-100 dark:hover:file:bg-slate-700 cursor-pointer">
                                    <label class="absolute inset-0 w-full h-full cursor-pointer" for="image"></label>
                                </div>
                                @if($tableM->image)
                                <div class="flex items-center justify-between p-4 bg-slate-100 dark:bg-slate-800 rounded-lg">
                                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $tableM->image }}</span>
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ asset('images/bible/' . $tableM->image) }}" target="_blank" class="text-blue-500 hover:text-blue-700 dark:text-blue-400">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                        <button type="button" class="text-blue-500 hover:text-blue-700" data-preview-url="{{ asset('images/bible/' . $tableM->image) }}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Video/PDF --}}
                        <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-lg bg-red-100 dark:bg-red-900/20 flex items-center justify-center">
                                    <i class="fas fa-file-pdf text-red-600"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Documento PDF</h4>
                            </div>
                            <div class="space-y-4">
                                <div class="relative">
                                    <input id="video" type="file" name="video" accept=".pdf" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-50 dark:file:bg-slate-800 file:text-slate-700 dark:file:text-slate-300 hover:file:bg-slate-100 dark:hover:file:bg-slate-700 cursor-pointer">
                                    <label class="absolute inset-0 w-full h-full cursor-pointer" for="video"></label>
                                </div>
                                @if($tableM->video)
                                <div class="flex items-center justify-between p-4 bg-slate-100 dark:bg-slate-800 rounded-lg">
                                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $tableM->video }}</span>
                                    <a href="{{ asset('documents/quote/' . $tableM->video) }}" target="_blank" class="text-green-600 hover:text-green-800 dark:text-green-400">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Audio --}}
                        <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-lg bg-green-100 dark:bg-green-900/20 flex items-center justify-center">
                                    <i class="fas fa-volume-up text-green-600"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Audio</h4>
                            </div>
                            <div class="space-y-4">
                                <div class="relative">
                                    <input id="audio" type="file" name="audio" accept="audio/*" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-50 dark:file:bg-slate-800 file:text-slate-700 dark:file:text-slate-300 hover:file:bg-slate-100 dark:hover:file:bg-slate-700 cursor-pointer">
                                    <label class="absolute inset-0 w-full h-full cursor-pointer" for="audio"></label>
                                </div>
                                @if($tableM->audio)
                                <div class="p-4 bg-slate-100 dark:bg-slate-800 rounded-lg">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $tableM->audio }}</span>
                                        <a href="{{ asset('audio/quote/' . $tableM->audio) }}" target="_blank" class="text-green-600 hover:text-green-800 dark:text-green-400">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    </div>
                                    <audio controls class="w-full">
                                        <source src="{{ asset('audio/quote/' . $tableM->audio) }}" type="audio/mpeg">
                                        Tu navegador no soporta este elemento de audio.
                                    </audio>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Campos específicos para Schedule --}}
                @if($sectionType === 'schedule')
                <div class="px-6 py-4 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Nombre del programa</label>
                            <input id="name" type="text" name="name" value="{{ $tableM->name ?? '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                        <div>
                            <label for="host" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Director(a)</label>
                            <input id="host" type="text" name="host" value="{{ $tableM->host ?? '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                        <div>
                            <label for="start" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Hora de inicio</label>
                            <input id="start" type="time" name="start" value="{{ !empty($tableM->start) ? (\Carbon\Carbon::parse($tableM->start)->format('H:i')) : '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                        <div>
                            <label for="end" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Hora de finalización</label>
                            <input id="end" type="time" name="end" value="{{ !empty($tableM->end) ? (\Carbon\Carbon::parse($tableM->end)->format('H:i')) : '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                        <div class="md:col-span-2">
                            <label for="about" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Descripción</label>
                            <textarea id="about" name="about" rows="3" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ $tableM->about ?? '' }}</textarea>
                        </div>
                    </div>

                    {{-- Sección de días de emisión --}}
                    <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center">
                                <i class="fas fa-calendar-week text-blue-600"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Días de emisión</h4>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            @php
                            $daysSelected = isset($tableM) ?
                            \App\Models\Schedule::where('emission_key', $tableM->emission_key)->pluck('day')->toArray() :
                            [];
                            $dias = [
                            1 => 'Lunes',
                            2 => 'Martes',
                            3 => 'Miércoles',
                            4 => 'Jueves',
                            5 => 'Viernes',
                            6 => 'Sábado',
                            7 => 'Domingo',
                            ];
                            @endphp
                            @foreach ($dias as $num => $nombre)
                            <div class="flex items-center">
                                <input id="day{{ $num }}" type="checkbox" name="day[]" value="{{ $num }}"
                                    class="rounded-lg border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-green-600 focus:ring-green-600 focus:ring-offset-2 focus:ring-offset-green-500"
                                    @if (in_array($num, $daysSelected)) checked @endif>
                                <label for="day{{ $num }}" class="ml-2 text-sm text-slate-700 dark:text-slate-300">{{ $nombre }}</label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Sección de imagen --}}
                    <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center">
                                <i class="fas fa-image text-blue-600"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-slate-900 dark:text-white">Imagen del Programa</h4>
                        </div>
                        <div class="space-y-4">
                            <div class="relative">
                                <input id="image" type="file" name="image" accept="image/*" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <label class="absolute inset-0 w-full h-full cursor-pointer" for="image"></label>
                            </div>
                            @if($tableM->image)
                            <div class="flex items-center justify-between p-4 bg-slate-100 dark:bg-slate-800 rounded-lg">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $tableM->image }}</span>
                                <div class="flex items-center space-x-2">
                                    <a href="{{ asset('images/schedule/' . $tableM->image) }}" target="_blank" class="text-green-600 hover:text-green-800 dark:text-green-400">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                    <button type="button" class="text-blue-500 hover:text-blue-700" data-preview-url="{{ asset('images/schedule/' . $tableM->image) }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                {{-- Campos específicos para Slider --}}
                @if($sectionType === 'slider')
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
                @endif

                {{-- Campos específicos para Podcast --}}
                @if($sectionType === 'podcast')
                @php
                    $allCategories = \App\Models\Category::all();
                @endphp
                <div class="px-6 py-4 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Título del Episodio</label>
                            <input id="name" type="text" name="name" value="{{ $tableM->title ?? '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>
                        </div>
                        <div>
                            <label for="category" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Serie / Categoría</label>
                            <select id="category" name="category" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>
                                @foreach($allCategories as $cat)
                                    <option value="{{ $cat->id }}" {{ (($tableM->category_id ?? null) == $cat->id) ? 'selected' : '' }}>
                                        {{ $cat->name }} {{ $cat->subcategory ? '('.$cat->subcategory.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Descripción del Episodio</label>
                            <textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>{{ $tableM->description ?? '' }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label for="audio" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Archivo de Audio (Dejar vacío para conservar el actual)</label>
                            <input id="audio" type="file" name="audio" accept="audio/*" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 dark:file:bg-emerald-950 file:text-emerald-700 dark:file:text-emerald-300 hover:file:bg-emerald-100 cursor-pointer">
                            @if(!empty($tableM->audio_file))
                            <div class="mt-3 p-3 bg-slate-100 dark:bg-slate-800/80 rounded-lg border border-slate-200 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-2 min-w-0">
                                    <i class="fa-solid fa-file-audio text-emerald-500 text-lg"></i>
                                    <span class="text-xs font-medium text-slate-700 dark:text-slate-300 truncate">{{ $tableM->audio_file }}</span>
                                </div>
                                <audio controls class="h-8 max-w-full sm:max-w-xs">
                                    <source src="{{ asset('audio/podcast/' . $tableM->audio_file) }}">
                                </audio>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                {{-- Campos específicos para Category --}}
                @if($sectionType === 'category')
                <div class="px-6 py-4 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Nombre de la Categoría / Serie</label>
                            <input id="name" type="text" name="name" value="{{ $tableM->name ?? '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>
                        </div>
                        <div>
                            <label for="subcategory" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Subcategoría / Etiqueta Corta</label>
                            <input id="subcategory" type="text" name="subcategory" value="{{ $tableM->subcategory ?? '' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Descripción</label>
                            <textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>{{ $tableM->description ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Campos específicos para Biblioteca --}}
                @if($sectionType === 'library')
                @php
                    $cats = \App\Models\LibraryCategory::orderBy('name')->get();
                    $mediaMode = $tableM->is_external ? 'enlace' : 'archivo'; // modo actual inferido
                @endphp
                <div id="library-edit-fields" class="px-6 py-4 space-y-6">
                    {{-- Hidden para reabrir el modal de edición correcto tras fallo de validación --}}
                    <input type="hidden" name="_library_edit_id" value="{{ $tableM->id }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- 1. Título --}}
                        <div>
                            <label for="library_title" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Título</label>
                            <input id="library_title" type="text" name="title" value="{{ $tableM->title }}" required
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                        {{-- 2. Autor --}}
                        <div>
                            <label for="library_author" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Autor</label>
                            <input id="library_author" type="text" name="author" value="{{ $tableM->author }}"
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                        {{-- 3. Categoría --}}
                        <div>
                            <label for="library_category_id" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Categoría</label>
                            <select id="library_category_id" name="category_id"
                                    class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="">Sin categoría</option>
                                @foreach($cats as $cat)
                                    <option value="{{ $cat->id }}" {{ (int) $tableM->category_id === (int) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- 4. Fecha de publicación --}}
                        <div>
                            <label for="library_published_at" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Fecha de publicación</label>
                            <input id="library_published_at" type="date" name="published_at" value="{{ optional($tableM->published_at)->format('Y-m-d') }}"
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                        {{-- 5. Descripción --}}
                        <div class="md:col-span-2">
                            <label for="library_description" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Descripción</label>
                            <textarea id="library_description" name="description" rows="3"
                                      class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ $tableM->description }}</textarea>
                        </div>
                        {{-- 6. Tipo --}}
                        <div>
                            <label for="library_type" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Tipo de recurso</label>
                            <select id="library_type" name="type"
                                    class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="libro" {{ $tableM->type === 'libro' ? 'selected' : '' }}>Libro</option>
                                <option value="video" {{ $tableM->type === 'video' ? 'selected' : '' }}>Video</option>
                                <option value="audio" {{ $tableM->type === 'audio' ? 'selected' : '' }}>Audio</option>
                            </select>
                        </div>
                        {{-- 7. Modo del medio --}}
                        <div>
                            <label for="library_media_mode" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Origen del medio</label>
                            <select id="library_media_mode" name="media_mode"
                                    class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="archivo" {{ $mediaMode === 'archivo' ? 'selected' : '' }}>Archivo subido</option>
                                <option value="enlace" {{ $mediaMode === 'enlace' ? 'selected' : '' }}>Enlace externo</option>
                            </select>
                        </div>
                        {{-- 7a. Input archivo --}}
                        <div data-media-input="archivo" class="md:col-span-2 {{ $mediaMode === 'archivo' ? '' : 'hidden' }}">
                            <label for="library_file" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Archivo (vacío = conservar el actual)</label>
                            <input id="library_file" type="file" name="file"
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 cursor-pointer">
                            @if($tableM->file)
                            <div class="mt-2 flex items-center justify-between p-3 bg-slate-100 dark:bg-slate-800 rounded-lg">
                                <span class="text-xs font-medium text-slate-600 dark:text-slate-400 truncate">Actual: {{ $tableM->file }}</span>
                                <a href="{{ $tableM->file_url }}" target="_blank" class="text-blue-500 hover:text-blue-700 dark:text-blue-400 ml-2">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                            @endif
                        </div>
                        {{-- 7b. Input enlace --}}
                        <div data-media-input="enlace" class="md:col-span-2 {{ $mediaMode === 'enlace' ? '' : 'hidden' }}">
                            <label for="library_external_url" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Enlace externo</label>
                            <input id="library_external_url" type="url" name="external_url" value="{{ $tableM->external_url }}" placeholder="https://..."
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100">
                        </div>
                        {{-- 8. Portada --}}
                        <div class="md:col-span-2">
                            <label for="library_cover" class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Portada (vacío = conservar la actual)</label>
                            <input id="library_cover" type="file" name="cover" accept="image/*"
                                   class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-slate-900 dark:text-slate-100 cursor-pointer">
                            @if($tableM->cover_url)
                            <div class="mt-2">
                                <img src="{{ $tableM->cover_url }}" alt="Portada actual" class="h-20 w-20 object-cover rounded-lg ring-1 ring-slate-200 dark:ring-slate-700">
                            </div>
                            @endif
                        </div>
                        {{-- 9. Publicado --}}
                        <div class="md:col-span-2">
                            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300">
                                <input id="library_published" type="checkbox" name="published" value="1" {{ $tableM->published ? 'checked' : '' }}
                                       class="rounded border-slate-300 dark:border-slate-700 text-emerald-600 focus:ring-emerald-500">
                                Publicado (visible al público)
                            </label>
                        </div>
                        {{-- 10. Aviso de tamaño --}}
                        <div class="md:col-span-2">
                            <p class="text-xs text-amber-600 dark:text-amber-400">
                                <i class="fas fa-triangle-exclamation mr-1"></i>
                                Tamaño máximo de archivo: ~100 MB (102400 KB). No suba archivos que superen ese límite.
                            </p>
                        </div>
                    </div>
                </div>

                <script>
                (function () {
                    // Alterna inputs de medio (archivo vs enlace) y ajusta accept según el tipo.
                    var typeSel   = document.getElementById('library_type');
                    var modeSel   = document.getElementById('library_media_mode');
                    var fileInput = document.getElementById('library_file');
                    if (!typeSel || !modeSel) return;

                    var urlInput  = document.getElementById('library_external_url');

                    function syncMode() {
                        ['archivo', 'enlace'].forEach(function (kind) {
                            var box = document.querySelector('#library-edit-fields [data-media-input="' + kind + '"]');
                            if (box) box.classList.toggle('hidden', modeSel.value !== kind);
                        });
                        // Refuerzo cliente: solo el input de medio visible es 'required',
                        // y solo cuando el contenedor marca data-require-media="1" (modo CREAR).
                        var requireMedia = (document.getElementById('library-edit-fields')
                                            && document.getElementById('library-edit-fields').dataset.requireMedia === '1');
                        if (fileInput) fileInput.required = requireMedia && modeSel.value === 'archivo';
                        if (urlInput)  urlInput.required  = requireMedia && modeSel.value === 'enlace';
                    }
                    function syncAccept() {
                        if (!fileInput) return;
                        var map = { libro: '.pdf', video: 'video/*', audio: 'audio/*' };
                        fileInput.setAttribute('accept', map[typeSel.value] || '*/*');
                    }
                    typeSel.addEventListener('change', syncAccept);
                    modeSel.addEventListener('change', syncMode);
                    syncMode(); syncAccept(); // estado inicial inmediato (patrón slider)
                })();
                </script>
                @endif
            </div>

            {{-- Modal Footer --}}
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900">
                <button type="button"
                        class="px-5 py-2.5 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
                        onclick="closeEditModal('{{ $modalId }}')">
                    <i class="fa-solid fa-times mr-2"></i>Cancelar
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg text-sm font-semibold text-slate-900 bg-linear-to-r from-amber-400 to-yellow-500 hover:from-amber-500 hover:to-yellow-600 dark:from-amber-500 dark:to-yellow-600 dark:hover:from-amber-600 dark:hover:to-yellow-700 transition-all shadow-md hover:shadow-lg">
                    <i class="fa-solid fa-check mr-2"></i>Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal para vista previa de imagen --}}
<div id="imagePreviewModal" class="fixed inset-0 z-50 transition-opacity duration-300"
     style="background-color: rgba(0, 0, 0, 0.7); opacity: 0; visibility: hidden; display: none; top: 0; left: 0; right: 0; bottom: 0;"
     data-modal-container
     onclick="if(event.target === this) closeImagePreview()">
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden flex flex-col"
         style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 95%; max-width: 56rem; max-height: 70vh; z-index: 50;"
         data-modal-content
         onclick="event.stopPropagation()">
        <div class="flex items-center justify-between px-6 py-5 border-b border-slate-200 dark:border-slate-700 bg-linear-to-r from-amber-400 to-yellow-500">
            <h3 class="text-lg font-semibold text-slate-900">Vista Previa de Imagen</h3>
            <button type="button"
                    class="inline-flex items-center justify-center w-10 h-10 text-slate-900 hover:text-slate-700 hover:bg-white hover:bg-opacity-20 rounded-lg transition-colors"
                    onclick="closeImagePreview()">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <div class="p-6 flex items-center justify-center bg-slate-50 dark:bg-slate-900" style="max-height: 70vh;">
            <img id="previewImage" src="" alt="Vista previa" class="max-w-full max-h-full object-contain rounded-lg">
        </div>
    </div>
</div>

<script>
// Gestión del modal de edición
window.openEditModal = function(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'block';
        // Forzar reflow para que se aplique el display antes de cambiar opacity
        void modal.offsetWidth;
        modal.style.opacity = '1';
        modal.style.visibility = 'visible';
        document.body.style.overflow = 'hidden';
    }
};

window.closeEditModal = function(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.opacity = '0';
        modal.style.visibility = 'hidden';
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }, 300);
    }
};

// Gestión del modal de vista previa
window.showImagePreview = function(imageUrl) {
    const modal = document.getElementById('imagePreviewModal');
    const img = document.getElementById('previewImage');
    if (modal && img) {
        img.src = imageUrl;
        modal.style.display = 'block';
        void modal.offsetWidth;
        modal.style.opacity = '1';
        modal.style.visibility = 'visible';
        document.body.style.overflow = 'hidden';
    }
};

window.closeImagePreview = function() {
    const modal = document.getElementById('imagePreviewModal');
    if (modal) {
        modal.style.opacity = '0';
        modal.style.visibility = 'hidden';
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }, 300);
    }
};

// Inicialización
document.addEventListener('DOMContentLoaded', function() {
    // Cerrar modal con Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const editModal = document.querySelector('[data-modal-container]:not(.hidden)');
            if (editModal && editModal.id === '{{ $modalId }}') {
                closeEditModal('{{ $modalId }}');
            }
            const previewModal = document.getElementById('imagePreviewModal');
            if (previewModal && !previewModal.classList.contains('hidden')) {
                closeImagePreview();
            }
        }
    });

    // Cerrar modal al hacer click en el fondo
    document.getElementById('{{ $modalId }}').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal('{{ $modalId }}');
        }
    });

    // Delegación para botones de vista previa
    document.body.addEventListener('click', function(e) {
        const previewBtn = e.target.closest('[data-preview-url]');
        if (previewBtn) {
            e.preventDefault();
            const url = previewBtn.getAttribute('data-preview-url');
            if (url) showImagePreview(url);
        }
    });

    // Vista previa en tiempo real para inputs de tipo file dentro de ESTE modal
    // Se agregan miniaturas locales (.local-image-preview) junto al input y al hacer clic abren la vista previa grande
    (function() {
    const modalEl = document.getElementById('{{ $modalId }}');
    if (!modalEl) return;
    // Leer tipo de sección desde el atributo data-section (evita insertar Blade en JS)
    const __SECTION_TYPE = modalEl.getAttribute('data-section') || '';

        const fileInputs = modalEl.querySelectorAll('input[type="file"]');
        fileInputs.forEach(function(input) {
            input.addEventListener('change', function(e) {
                const file = e.target.files && e.target.files[0];
                // buscar contenedor de preview local existente dentro del mismo bloque
                let previewContainer = input.closest('.relative') || input.parentElement;
                if (!previewContainer) previewContainer = input.parentElement;

                let localPreview = previewContainer.querySelector('.local-image-preview');
                if (!file) {
                    if (localPreview) localPreview.remove();
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(evt) {
                    const src = evt.target.result;
                    // Si estamos en la sección Verse, actualizar el contenedor #preview-verse como hace el slider
                    if (typeof __SECTION_TYPE !== 'undefined' && __SECTION_TYPE === 'verse' && input.id === 'image') {
                        const previewVerse = document.getElementById('preview-verse');
                        if (previewVerse) {
                            previewVerse.innerHTML = `<img src="${src}" alt="Imagen" class="w-full h-full object-cover rounded-lg">`;
                            const imgV = previewVerse.querySelector('img');
                            if (imgV) imgV.addEventListener('click', function() { if (window.showImagePreview) window.showImagePreview(src); });
                        }
                        return;
                    }

                    if (!localPreview) {
                        localPreview = document.createElement('div');
                        localPreview.className = 'local-image-preview mt-3';
                        // estilo responsivo y click to open
                        localPreview.innerHTML = `<img src="${src}" alt="Vista previa" class="max-w-full max-h-40 object-cover rounded-lg cursor-pointer">`;
                        previewContainer.appendChild(localPreview);
                    } else {
                        localPreview.innerHTML = `<img src="${src}" alt="Vista previa" class="max-w-full max-h-40 object-cover rounded-lg cursor-pointer">`;
                    }

                    const img = localPreview.querySelector('img');
                    if (img) {
                        img.addEventListener('click', function() {
                            // abrir vista previa grande (usar la modal existente)
                            if (window.showImagePreview) window.showImagePreview(src);
                        });
                    }
                };
                reader.readAsDataURL(file);
            });
        });
    })();
});
</script>