<?php

namespace App\Http\Middleware;

use App\Support\PanelAccess;
use Closure;
use Illuminate\Http\Request;

class EnsurePanelPermission
{
    public function handle(Request $request, Closure $next, string $permission)
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'No autorizado.');
        }

        if (! PanelAccess::can($user, $permission)) {
            abort(403, 'No tiene permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}
