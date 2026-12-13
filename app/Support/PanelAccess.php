<?php

namespace App\Support;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;

class PanelAccess
{
    public static function isSuperAdmin(?Authenticatable $user): bool
    {
        if (! $user) {
            return false;
        }

        if ((int) ($user->role_id ?? 0) === 1) {
            return true;
        }

        if (method_exists($user, 'hasRole')) {
            try {
                if (
                    $user->hasRole('super-admin')
                    || $user->hasRole('superadministrador')
                    || $user->hasRole('super admin')
                    || $user->hasRole('Superadministrador')
                ) {
                    return true;
                }
            } catch (\Throwable) {
            }
        }

        try {
            if (method_exists($user, 'roles')) {
                $roleNames = $user->roles()->pluck('name')->map(fn ($name) => mb_strtolower((string) $name));
                if (
                    $roleNames->contains('super-admin')
                    || $roleNames->contains('superadministrador')
                    || $roleNames->contains('super admin')
                ) {
                    return true;
                }
            }
        } catch (\Throwable) {
        }

        return false;
    }

    /**
     * Evalúa si un usuario autenticado del panel puede acceder a un permiso Spatie.
     *
     * - Superadministrador siempre tiene acceso total.
     * - Si el usuario tiene permisos Spatie asignados (directos o vía rol) y el
     *   permiso existe en tabla `permissions`, se exige `$user->can($permission)`.
     * - Si la tabla/permiso aún no ha sido sembrada o el admin heredado no tiene
     *   permisos Spatie asignados, degrada a permitir para no romper accesos previos.
     */
    public static function can(?Authenticatable $user, string $permission): bool
    {
        if (! $user) {
            return false;
        }

        if (self::isSuperAdmin($user)) {
            return true;
        }

        try {
            if (! Schema::hasTable('permissions') || ! method_exists($user, 'getAllPermissions')) {
                return true;
            }

            if (! Permission::where('name', $permission)->exists()) {
                return true;
            }

            $userPermissions = $user->getAllPermissions();
            $hasRoles = method_exists($user, 'roles') && $user->roles()->exists();

            // Si es un admin heredado sin roles/permisos Spatie aún, conserva acceso de respaldo
            if ($userPermissions->isEmpty() && ! $hasRoles && (int) ($user->role_id ?? 0) === 2) {
                return true;
            }

            return $user->can($permission);
        } catch (\Throwable) {
            return true;
        }
    }
}
