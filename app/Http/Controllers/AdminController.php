<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use App\Models\User;
use App\Models\Role;
use App\Models\Schedule;
use App\Models\Verse;
use App\Models\Banner;
use App\Models\News;
use App\Models\Worship;
use App\Models\LiveStream;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role as SpatieRole;
use Spatie\Permission\Models\Permission;

class AdminController extends Controller
{
    /**
     * Dashboard principal
     */
    public function index()
    {
        $cacheKey = 'dashboard:stats.v3:' . Auth::id();

        // Cacheamos estadísticas globales y listados recientes
        $dashboardData = Cache::remember($cacheKey, now()->addMinutes(3), function () {
            $libraryTotal = Schema::hasTable('library_resources') ? \App\Models\LibraryResource::count() : 0;
            $libraryPublished = Schema::hasTable('library_resources') ? \App\Models\LibraryResource::where('published', true)->count() : 0;
            $latestLibrary = Schema::hasTable('library_resources')
                ? \App\Models\LibraryResource::with('category:id,name')
                    ->orderByDesc('id')
                    ->take(4)
                    ->get(['id', 'title', 'type', 'category_id', 'published', 'published_at'])
                : collect();

            $donationsPending = Schema::hasTable('donations')
                ? \App\Models\Donation::where('status', 'pending')->count()
                : 0;
            $donationsVerifiedTotal = Schema::hasTable('donations')
                ? (int) \App\Models\Donation::where('status', 'verified')->sum('amount')
                : 0;

            return [
                'stats' => [
                    'users'                    => User::count(),
                    'verses'                   => Verse::count(),
                    'schedules'                => Schedule::count(),
                    'banners'                  => Banner::count(),
                    'news'                     => News::count(),
                    'worships'                 => Worship::count(),
                    'podcasts'                 => \App\Models\Podcast::count(),
                    'library'                  => $libraryTotal,
                    'library_published'        => $libraryPublished,
                    'donations_pending'        => $donationsPending,
                    'donations_verified_total' => $donationsVerifiedTotal,
                ],
                'smartMetrics' => [
                    'worships_pending_ai'   => Worship::where('ai_processed', false)->count(),
                    'worships_processed_ai' => Worship::where('ai_processed', true)->count(),
                    'verses_this_month'     => Verse::whereMonth('date', now()->month)->whereYear('date', now()->year)->count(),
                    'schedules_today'       => Schedule::where('day', now()->dayOfWeekIso)->whereNull('deleted_at')->count(),
                    'php_version'           => PHP_VERSION,
                    'laravel_version'       => app()->version(),
                    'cache_driver'          => strtoupper((string) config('cache.default', 'file')),
                ],
                'latestVerses'   => Verse::orderByDesc('date')
                    ->take(5)
                    ->get(['id', 'date', 'image', 'video']),
                'latestNews'     => News::orderByDesc('created_at')
                    ->take(5)
                    ->get(['id', 'title', 'created_at']),
                'latestWorships' => Worship::orderByDesc('broadcast')
                    ->take(5)
                    ->get(['id', 'title', 'broadcast', 'audio', 'video', 'pdfdoc', 'ai_processed', 'autor']),
                'latestPodcasts' => \App\Models\Podcast::with('category')
                    ->orderByDesc('id')
                    ->take(5)
                    ->get(['id', 'title', 'description', 'audio_file', 'category_id', 'created_at']),
                'latestLibrary'  => $latestLibrary,
            ];
        });

        // El "ahora suena" se obtiene en tiempo real desde el endpoint de WideStream
        // (ver nowPlaying()), consumido por el dashboard vía fetch.
        $dashboardData['streamUrl'] = config('app.stream_url') ?: 'https://widestream.app/radio.aac';
        $dashboardData['streamHls'] = config('app.stream_hls_url') ?: 'https://widestream.app/hls/live.m3u8';
        $dashboardData['streamEmbed'] = config('app.stream_embed_url') ?: 'https://widestream.app/embed/main';
        $dashboardData['liveSetting'] = LiveStream::current();
        $dashboardData['integrations'] = [
            'ga'       => filled(config('services.google_analytics.measurement_id')),
            'indexnow' => filled(config('services.indexnow.key')),
            'breb'     => filled(config('services.breb.qr_sha256')),
            'youtube'  => filled(config('services.youtube.api_key')) && filled(config('services.youtube.channel_id')),
        ];

        return view('admin.dashboard', $dashboardData);
    }

    /**
     * Proxy del endpoint "ahora suena" de WideStream.
     *
     * Llama al API de WideStream server-side con la clave almacenada en
     * config('services.widestream.api_key') para no exponerla al navegador,
     * y devuelve un JSON combinado con la PISTA en emisión (/now-playing) y
     * el PROGRAMA actual en vivo (/program). Se cachea 10 segundos para no
     * saturar el servicio ante refrescos frecuentes.
     *
     * Estructura devuelta (campos de pista en la raíz para retrocompatibilidad):
     *   playing, title, artist, album, duration, elapsed_seconds, source, category,
     *   program => { name, host_name, host_role, theme, description,
     *                start_time, end_time, is_live, image_url }
     */
    public function nowPlaying()
    {
        $apiKey = (string) config('services.widestream.api_key');
        $apiBase = rtrim((string) config('services.widestream.api_base', 'https://widestream.app/api/v1'), '/');

        if ($apiKey === '') {
            return response()->json([
                'playing' => false,
                'error'   => 'WideStream API key no configurada.',
            ], 200);
        }

        $data = Cache::remember('widestream:now_playing', now()->addSeconds(10), function () use ($apiKey, $apiBase) {
            $http = \Illuminate\Support\Facades\Http::withToken($apiKey)
                ->timeout(5)
                ->acceptJson();

            // 1) Pista actual en emisión (/now-playing).
            $track = ['playing' => false];
            try {
                $resp = $http->get($apiBase . '/now-playing');
                if ($resp->successful()) {
                    $track = $resp->json() ?: ['playing' => false];
                } else {
                    $track['error'] = 'Respuesta no exitosa de WideStream (now-playing).';
                }
            } catch (\Throwable $e) {
                $track['error'] = 'No se pudo contactar a WideStream (now-playing).';
            }

            // 2) Programa actual en vivo (/program -> current). Si falla, la
            //    pista se devuelve igual; el programa simplemente no se muestra.
            $program = null;
            try {
                $resp = $http->get($apiBase . '/program');
                if ($resp->successful()) {
                    $current = (array) ($resp->json('current') ?? []);
                    if (!empty($current)) {
                        $program = [
                            'name'        => $current['name'] ?? null,
                            'host_name'   => $current['host_name'] ?? null,
                            'host_role'   => $current['host_role'] ?? null,
                            'theme'       => $current['theme'] ?? null,
                            'description' => $current['description'] ?? null,
                            'start_time'  => $current['start_time'] ?? null,
                            'end_time'    => $current['end_time'] ?? null,
                            'is_live'     => (bool) ($current['is_live'] ?? false),
                            'image_url'   => $current['image_url'] ?? null,
                        ];
                    }
                }
            } catch (\Throwable $e) {
                // Silencioso: el programa es complementario a la pista.
            }

            $track['program'] = $program;

            return $track;
        });

        return response()->json($data, 200);
    }

    /**
     * Perfil del usuario autenticado
     */
    public function profile()
    {
        // Usar Auth::user() en vez de auth()->user()
        // calma a Intelephense y es equivalente en Laravel.
        $user = Auth::user()?->loadMissing('roles');

        if ($user) {
            return view('admin.profile', compact('user'));
        }

        // Vista de login con notación correcta tipo Blade
        return view('auth.login');
    }

    /**
     * Actualiza el perfil del usuario autenticado.
     */
    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'birthdate' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (Schema::hasColumn('users', 'phone')) {
            $user->phone = $validated['phone'] ?? null;
        }
        if (Schema::hasColumn('users', 'birthdate')) {
            $user->birthdate = $validated['birthdate'] ?? null;
        }

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $image = $request->file('image');
            $directory = public_path('images/users');

            if (!is_dir($directory)) {
                @mkdir($directory, 0775, true);
            }

            $newImageName = 'user_' . Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
            $image->move($directory, $newImageName);

            if (!empty($user->image) && str_starts_with($user->image, 'user_')) {
                $oldImagePath = $directory . DIRECTORY_SEPARATOR . $user->image;
                if (is_file($oldImagePath)) {
                    @unlink($oldImagePath);
                }
            }

            $user->image = $newImageName;
        }

        $user->save();

        return redirect()
            ->back()
            ->with('profile_updated', 'Perfil actualizado correctamente.');
    }

    /**
     * Formulario "crear usuario"
     */
    public function user()
    {
        $roles = Role::all();
        return view('admin.new-user', compact('roles'));
    }

    /**
     * Guardar nuevo usuario
     */
    public function ustore(Request $request)
    {
        $roleId = $request->input('role_id') ?? $request->input('select');

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role_id'  => ['nullable', 'exists:roles,id'],
            'select'   => ['nullable', 'exists:roles,id'],
        ]);

        $user = new User();
        $user->name     = $validated['name'];
        $user->email    = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->image    = 'human.png';
        $user->save();

        if ($roleId) {
            $role = Role::find($roleId);
            if ($role) {
                $user->syncRoles([$role->name]);
            }
        }

        if ($request->input('status') === '0') {
            $user->delete();
        }

        return redirect()
            ->back()
            ->with('success', 'El usuario ha sido creado exitosamente.');
    }

    /**
     * Tabla nativa de usuarios
     */
    public function ushow(Request $request)
    {
        $query = User::withTrashed()->with('roles');

        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderByDesc('id')->paginate(25)->withQueryString();
        $roles = Role::orderBy('name')->get();

        return view('admin.user.show-user', compact('users', 'roles'));
    }

    /**
     * Ver un usuario individual
     */
    public function uview($id)
    {
        $user = User::withTrashed()->with('roles')->findOrFail($id);
        return view('admin.user.view-user', compact('user'));
    }

    /**
     * Actualizar usuario existente
     */
    public function uedit($id, Request $request)
    {
        $user = User::withTrashed()->findOrFail($id);

        $validated = $request->validate([
            'role_id'  => ['nullable', 'exists:roles,id'],
            'select'   => ['nullable', 'exists:roles,id'],
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user->name  = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        $roleId = $validated['role_id'] ?? $validated['select'] ?? null;
        if (!empty($roleId)) {
            $role = Role::find($roleId);
            if ($role) {
                $user->syncRoles([$role->name]);
            }
        }

        // Manejo de estado activo / inactivo
        if ($request->has('status')) {
            $status = $request->input('status');
            $shouldBeActive = ($status === '1' || $status === 1 || $status === 'on' || $status === true);

            if ($shouldBeActive && $user->trashed()) {
                $user->restore();
            } elseif (!$shouldBeActive && !$user->trashed()) {
                if ((int)$id === (int)auth()->id()) {
                    return redirect()->back()->with('error', 'No puedes desactivar tu propia cuenta en sesión.');
                }
                $user->delete();
            }
        }

        return redirect()
            ->back()
            ->with('success', 'Los datos del usuario han sido actualizados exitosamente.');
    }

    /**
     * Eliminar usuario definitivamente (forceDelete)
     */
    public function udelete($id)
    {
        if ((int)$id === (int)auth()->id()) {
            return redirect()->back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        $user = User::withTrashed()->findOrFail($id);

        if ($this->isSuperAdminUser($user)) {
            $superAdminsCount = User::whereHas('roles', function($q) {
                $q->where('name', 'like', '%superadmin%')
                  ->orWhere('name', 'like', '%super administrador%')
                  ->orWhere('name', 'like', '%superadministrador%');
            })->count();

            if ($superAdminsCount <= 1) {
                return redirect()->back()->with('error', 'No es posible eliminar al único Superadministrador del sistema.');
            }
        }

        $user->forceDelete();

        return redirect()
            ->back()
            ->with('mensaje', 'El usuario ha sido eliminado definitivamente');
    }

    /**
     * Eliminación masiva permanente de múltiples usuarios seleccionados (protege al usuario actual y al único Superadmin)
     */
    public function ubulkDelete(Request $request)
    {
        $validated = $request->validate([
            'user_ids'   => ['required', 'array', 'min:1'],
            'user_ids.*' => ['integer'],
        ], [
            'user_ids.required' => 'Selecciona al menos una cuenta para eliminar.',
            'user_ids.min'      => 'Selecciona al menos una cuenta para eliminar.',
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['user_ids'])));
        $currentId = (int) auth()->id();

        $deleted = 0;
        $skippedSelf = false;
        $skippedSuperAdmin = false;

        foreach ($ids as $id) {
            if ($id === $currentId) {
                $skippedSelf = true;
                continue;
            }

            $user = User::withTrashed()->find($id);
            if (! $user) {
                continue;
            }

            if ($this->isSuperAdminUser($user)) {
                $superAdminsCount = User::whereHas('roles', function ($q) {
                    $q->where('name', 'like', '%superadmin%')
                      ->orWhere('name', 'like', '%super administrador%')
                      ->orWhere('name', 'like', '%superadministrador%');
                })->count();

                if ($superAdminsCount <= 1) {
                    $skippedSuperAdmin = true;
                    continue;
                }
            }

            $user->forceDelete();
            $deleted++;
        }

        if ($deleted === 0) {
            $reason = $skippedSelf
                ? 'No puedes eliminar tu propia cuenta en sesión.'
                : ($skippedSuperAdmin ? 'No es posible eliminar al único Superadministrador del sistema.' : 'No se eliminó ninguna cuenta.');

            return redirect()->back()->with('error', $reason);
        }

        $msg = "Se eliminaron permanentemente {$deleted} cuenta(s).";
        if ($skippedSelf || $skippedSuperAdmin) {
            $msg .= ' Se omitió tu propia cuenta o el único Superadministrador por seguridad.';
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Resetea el enlace de activación anterior y reenvía uno nuevo al correo del usuario.
     */
    public function uresendVerification($id, \App\Services\AccountAuthService $accountAuth)
    {
        $user = User::withTrashed()->findOrFail($id);

        if ($user->deleted_at !== null) {
            return redirect()->back()->with('error', 'No se puede enviar activación a una cuenta desactivada.');
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->back()->with('success', "La cuenta {$user->email} ya estaba verificada.");
        }

        $accountAuth->issueVerificationLink($user, true);

        return redirect()
            ->back()
            ->with('success', "Se generó un nuevo enlace de activación para {$user->email} y los enlaces anteriores quedaron invalidados.");
    }

    /**
     * Desactivar usuario (soft delete)
     */
    public function udestroy($id)
    {
        if ((int)$id === (int)auth()->id()) {
            return redirect()->back()->with('error', 'No puedes desactivar tu propia cuenta en sesión.');
        }

        $user = User::findOrFail($id);

        if ($this->isSuperAdminUser($user)) {
            $superAdminsCount = User::whereNull('deleted_at')->whereHas('roles', function($q) {
                $q->where('name', 'like', '%superadmin%')
                  ->orWhere('name', 'like', '%super administrador%')
                  ->orWhere('name', 'like', '%superadministrador%');
            })->count();

            if ($superAdminsCount <= 1) {
                return redirect()->back()->with('error', 'No es posible desactivar al único Superadministrador activo.');
            }
        }

        $user->delete();

        return redirect()
            ->back()
            ->with('success', 'El usuario ha sido desactivado del sistema.');
    }

    /**
     * Reactivar usuario desactivado (restore)
     */
    public function uactivate($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();

        return redirect()
            ->back()
            ->with('success', 'El usuario ha sido reactivado en el sistema.');
    }

    /**
     * Alias retrocompatible para udestroy
     */
    public function destroy($id)
    {
        return $this->udestroy($id);
    }

    /**
     * Alias retrocompatible para uactivate
     */
    public function activate($id)
    {
        return $this->uactivate($id);
    }

    /**
     * Vista topbar (parece UI auxiliar)
     */
    public function center()
    {
        return redirect()->to('/dashboard');
    }

    /**
     * Vista para gestión de accesos (solo superadmin).
     */
    public function accessControl(Request $request)
    {
        $columns = ['id', 'name', 'email', 'email_verified_at', 'created_at'];
        if (Schema::hasColumn('users', 'role_id')) {
            $columns[] = 'role_id';
        }

        $users = User::query()
            ->with(['roles:id,name', 'permissions:id,name'])
            ->orderBy('name')
            ->get($columns)
            ->reject(fn (User $user) => $user->id === (int) Auth::id() || $this->isSuperAdminUser($user))
            ->values();

        $roles = SpatieRole::query()
            ->with('permissions:id,name')
            ->orderBy('name')
            ->get(['id', 'name'])
            ->reject(fn (SpatieRole $role) => mb_strtolower($role->name) === 'superadministrador')
            ->values();

        $permissions = Permission::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        $moduleMeta = [
            'worships' => ['label' => 'Cultos Dominicales', 'icon' => 'fa-church', 'order' => 1],
            'schedules' => ['label' => 'Programación Radio', 'icon' => 'fa-calendar-week', 'order' => 2],
            'live' => ['label' => 'Culto en Vivo', 'icon' => 'fa-tower-broadcast', 'order' => 3],
            'podcasts' => ['label' => 'Podcasts', 'icon' => 'fa-podcast', 'order' => 4],
            'categories' => ['label' => 'Categorías de Podcasts', 'icon' => 'fa-tags', 'order' => 5],
            'library' => ['label' => 'Biblioteca Digital', 'icon' => 'fa-book-open', 'order' => 6],
            'verses' => ['label' => 'Palabra de Vida', 'icon' => 'fa-book-bible', 'order' => 7],
            'news' => ['label' => 'Noticias y Mirada Afro', 'icon' => 'fa-newspaper', 'order' => 8],
            'sliders' => ['label' => 'Banner Carrusel', 'icon' => 'fa-images', 'order' => 9],
            'donations' => ['label' => 'Donaciones & Bre-B', 'icon' => 'fa-hand-holding-heart', 'order' => 10],
            'users' => ['label' => 'Usuarios', 'icon' => 'fa-users', 'order' => 11],
            'roles' => ['label' => 'Roles y Permisos', 'icon' => 'fa-user-shield', 'order' => 12],
            'api' => ['label' => 'API y Clientes', 'icon' => 'fa-key', 'order' => 13],
            'other' => ['label' => 'Otros Permisos', 'icon' => 'fa-sliders', 'order' => 99],
        ];

        $actionLabels = [
            'view' => 'Ver',
            'create' => 'Crear',
            'edit' => 'Editar',
            'delete' => 'Eliminar',
            'activate' => 'Activar',
            'deactivate' => 'Desactivar',
            'manage' => 'Gestionar',
        ];

        $permissionModules = [];
        foreach ($permissions as $permission) {
            $slug = (string) $permission->name;
            $moduleKey = 'other';
            $actionLabel = $slug;

            if ($slug === 'manage-api-clients') {
                $moduleKey = 'api';
                $actionLabel = 'Gestionar Clientes API';
            } elseif ($slug === 'manage-live') {
                $moduleKey = 'live';
                $actionLabel = 'Gestionar Culto en Vivo';
            } elseif (str_contains($slug, '-')) {
                [$action, $target] = explode('-', $slug, 2);
                if (isset($moduleMeta[$target])) {
                    $moduleKey = $target;
                }
                $actionText = $actionLabels[$action] ?? ucfirst($action);
                $targetText = $moduleMeta[$moduleKey]['label'] ?? ucfirst(str_replace('-', ' ', $target));
                $actionLabel = trim($actionText . ' · ' . $targetText);
            }

            if (!isset($permissionModules[$moduleKey])) {
                $permissionModules[$moduleKey] = [
                    'key' => $moduleKey,
                    'label' => $moduleMeta[$moduleKey]['label'],
                    'icon' => $moduleMeta[$moduleKey]['icon'],
                    'order' => $moduleMeta[$moduleKey]['order'],
                    'permissions' => [],
                ];
            }

            $permissionModules[$moduleKey]['permissions'][] = [
                'id' => (int) $permission->id,
                'name' => $slug,
                'label' => $actionLabel,
            ];
        }

        uasort($permissionModules, fn (array $a, array $b) => $a['order'] <=> $b['order']);
        $permissionModules = array_values($permissionModules);

        $rolesPayload = $roles->map(fn (SpatieRole $role) => [
            'id' => (int) $role->id,
            'name' => (string) $role->name,
            'permission_ids' => $role->permissions->pluck('id')->map(fn ($id) => (int) $id)->values()->all(),
        ])->values()->all();

        $usersPayload = $users->map(function (User $user) {
            $roleNames = $user->roles->pluck('name')->values()->all();
            $isPanelUser = $user->roles->contains(
                fn ($r) => in_array(mb_strtolower((string) $r->name), ['administrador', 'editor'], true)
            ) || ((int) ($user->role_id ?? 0) === 2);

            return [
                'id' => (int) $user->id,
                'name' => (string) $user->name,
                'email' => (string) $user->email,
                'verified' => !is_null($user->email_verified_at),
                'is_panel' => $isPanelUser,
                'role_ids' => $user->roles->pluck('id')->map(fn ($id) => (int) $id)->values()->all(),
                'role_names' => $roleNames,
                'direct_permission_ids' => $user->permissions->pluck('id')->map(fn ($id) => (int) $id)->values()->all(),
                'effective_permission_ids' => $user->getAllPermissions()->pluck('id')->map(fn ($id) => (int) $id)->values()->all(),
            ];
        })->values()->all();

        $requestedUserId = $request->integer('user_id') ?: (int) session('selected_user_id', 0);
        $validUserIds = array_column($usersPayload, 'id');
        if ($requestedUserId > 0 && in_array($requestedUserId, $validUserIds, true)) {
            $selectedUserId = $requestedUserId;
        } else {
            $panelFirst = collect($usersPayload)->firstWhere('is_panel', true);
            $selectedUserId = $panelFirst['id'] ?? ($usersPayload[0]['id'] ?? 0);
        }

        return view('admin.access.index', compact(
            'users',
            'roles',
            'permissions',
            'permissionModules',
            'rolesPayload',
            'usersPayload',
            'selectedUserId'
        ));
    }

    /**
     * Asigna roles y permisos directos a un usuario (solo superadmin).
     */
    public function updateUserAccess(Request $request, User $user)
    {
        if ($this->isSuperAdminUser($user)) {
            return redirect()
                ->route('access.control')
                ->withErrors(['access_control' => 'No está permitido modificar los accesos del superadministrador.']);
        }

        $validated = $request->validate([
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:roles,id'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $roleIds = array_map('intval', $validated['roles'] ?? []);
        $permissionIds = array_map('intval', $validated['permissions'] ?? []);

        $allowedRoles = SpatieRole::query()
            ->whereIn('id', $roleIds)
            ->get(['id', 'name'])
            ->reject(fn (SpatieRole $role) => mb_strtolower($role->name) === 'superadministrador')
            ->values();

        $allowedRoleIds = $allowedRoles->pluck('id')->map(fn ($id) => (int) $id)->all();
        $roleNames = $allowedRoles->pluck('name')->all();

        $permissionNames = Permission::query()
            ->whereIn('id', $permissionIds)
            ->pluck('name')
            ->all();

        $user->syncRoles($roleNames);
        $user->syncPermissions($permissionNames);

        if (!empty($allowedRoleIds) && Schema::hasColumn('users', 'role_id')) {
            $user->role_id = $allowedRoleIds[0];
            $user->save();
        }

        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('access.control', ['user_id' => $user->id])
            ->with('selected_user_id', $user->id)
            ->with('success', 'Accesos actualizados para ' . $user->name . ' (' . count($roleNames) . ' rol(es) y ' . count($permissionNames) . ' permiso(s) directo(s)).');
    }

    /**
     * Prueba si un permiso está concedido para un usuario.
     */
    public function testUserPermission(Request $request, User $user)
    {
        $validated = $request->validate([
            'permission_id' => ['required', 'integer', 'exists:permissions,id'],
        ]);

        $permission = Permission::query()->findOrFail((int) $validated['permission_id']);
        $granted = \App\Support\PanelAccess::can($user, (string) $permission->name);

        return redirect()
            ->route('access.control', ['user_id' => $user->id])
            ->with('selected_user_id', $user->id)
            ->with('permission_test', [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'permission_name' => $permission->name,
                'granted' => $granted,
            ]);
    }

    /**
     * Vista de configuración del panel con diagnóstico del sistema.
     */
    public function settings()
    {
        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug'),
            'app_url' => config('app.url'),
            'db_connection' => config('database.default'),
            'cache_driver' => config('cache.default'),
            'queue_connection' => config('queue.default'),
            'session_driver' => config('session.driver'),
            'app_version' => app(\App\Services\VersionService::class)->getVersion(),
            'provider' => 'WideStream (widestream.app)',
            'station_url' => config('app.stream_station_url', 'https://widestream.app/'),
            'stream_url' => config('app.stream_url', 'https://widestream.app/radio.aac'),
            'stream_hls' => config('app.stream_hls_url', 'https://widestream.app/hls/live.m3u8'),
            'stream_embed' => config('app.stream_embed_url', 'https://widestream.app/embed/main'),
            'domains' => array_values(array_unique(array_filter([
                parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'tezbrillante.org',
                'tezbrillante.org',
                'emancipacioncristianaafro.org',
            ]))),
            'integrations' => [
                'ga_configured'         => filled(config('services.google_analytics.measurement_id')),
                'indexnow_configured'   => filled(config('services.indexnow.key')),
                'youtube_configured'    => filled(config('services.youtube.api_key')) && filled(config('services.youtube.channel_id')),
                'widestream_configured' => filled(config('services.widestream.api_key')),
                'breb_configured'       => filled(config('services.breb.qr_sha256')),
            ],
        ];

        return view('admin.settings', compact('systemInfo'));
    }

    /**
     * Retorna el HTML del modal universal de edición para un elemento específico.
     */
    public function getEditModal($type, $id)
    {
        $model = null;
        $title = '';

        switch ($type) {
            case 'user':
                $model = User::findOrFail($id);
                $title = 'Usuario';
                break;
            case 'role':
                $model = Role::findOrFail($id);
                $title = 'Rol';
                break;
            case 'worship':
                $model = \App\Models\Worship::withTrashed()->findOrFail($id);
                $title = 'Culto Dominical';
                break;
            case 'verse':
                $model = Verse::withTrashed()->findOrFail($id);
                $title = 'Palabra de vida';
                break;
            case 'slider':
                $model = Banner::findOrFail($id);
                $title = 'Banner Carrusel';
                break;
            case 'news':
                $model = News::withTrashed()->findOrFail($id);
                $title = 'Mensaje de la semana';
                break;
            case 'podcast':
                $model = \App\Models\Podcast::findOrFail($id);
                $title = 'PodCast';
                break;
            case 'category':
                $model = \App\Models\Category::findOrFail($id);
                $title = 'Categoría de Podcast';
                break;
            case 'schedule':
                $model = Schedule::withTrashed()->findOrFail($id);
                $title = 'Programación';
                break;
            case 'library':
                $model = \App\Models\LibraryResource::withTrashed()->findOrFail($id);
                $title = 'Recurso de Biblioteca';
                break;
        }

        if (!$model) {
            return response('No se encontró el elemento', 404);
        }

        $formAction = '';
        switch ($type) {
            case 'user': $formAction = url("update-user/{$id}"); break;
            case 'role': $formAction = url("updaterole/{$id}"); break;
            case 'worship': $formAction = url("update-worship/{$id}"); break;
            case 'verse': $formAction = url("update-quote/{$id}"); break;
            case 'slider': $formAction = url("update-slider/{$id}"); break;
            case 'news': $formAction = url("update-news/{$id}"); break;
            case 'podcast': $formAction = url("updatepodcast/{$id}"); break;
            case 'category': $formAction = url("updatecategory/{$id}"); break;
            case 'schedule': $formAction = url("update-schedule/{$id}"); break;
            case 'library': $formAction = url("update-library/{$id}"); break;
        }

        return view('admin.partials.universal-edit-modal', [
            'modalId' => 'EditModal_' . $id,
            'formAction' => $formAction,
            'tableM' => $model,
            'sectionType' => $type,
            'sectionTitle' => $title,
        ]);
    }

    private function isSuperAdminUser(User $user): bool
    {
        if (isset($user->role_id) && (int) $user->role_id === 1) {
            return true;
        }

        $roleNames = collect($user->roles ?? [])
            ->pluck('name')
            ->map(fn ($name) => mb_strtolower((string) $name));

        return $roleNames->contains('superadministrador')
            || $roleNames->contains('super-admin')
            || $roleNames->contains('super admin');
    }

    /**
     * Muestra la vista de sugerencias.
     */
    public function suggestions()
    {
        return view('admin.suggestions');
    }

    /**
     * Guarda la sugerencia recibida (simulada por log y redirigida con éxito).
     */
    public function storeSuggestion(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'in:sugerencia,error,comentario,otro'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        // Registrar la sugerencia en los logs del sistema para auditoría
        \Illuminate\Support\Facades\Log::info('Nueva sugerencia recibida', [
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'user_email' => \Illuminate\Support\Facades\Auth::user()->email,
            'type' => $validated['type'],
            'message' => $validated['message'],
        ]);

        return redirect()
            ->back()
            ->with('success', '¡Gracias por su sugerencia! Ha sido recibida correctamente por el equipo de administración.');
    }
}
