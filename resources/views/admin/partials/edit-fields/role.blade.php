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
