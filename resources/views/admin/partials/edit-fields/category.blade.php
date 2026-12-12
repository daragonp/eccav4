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
