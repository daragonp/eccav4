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
