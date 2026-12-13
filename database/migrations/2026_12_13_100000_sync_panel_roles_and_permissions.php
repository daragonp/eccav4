<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('permissions') || ! Schema::hasTable('roles')) {
            return;
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $allPermissions = [
            // Cultos Dominicales
            'view-worships', 'create-worships', 'edit-worships', 'activate-worships', 'deactivate-worships', 'delete-worships',
            // Horarios Radio & Festivos
            'view-schedules', 'create-schedules', 'edit-schedules', 'activate-schedules', 'deactivate-schedules', 'delete-schedules',
            // Culto en Vivo
            'manage-live',
            // Podcasts y Categorías de Audio
            'view-podcasts', 'create-podcasts', 'edit-podcasts', 'delete-podcasts',
            'view-categories', 'create-categories', 'edit-categories', 'delete-categories',
            // Biblioteca
            'view-library', 'create-library', 'edit-library', 'delete-library',
            // Palabra de Vida
            'view-verses', 'create-verses', 'edit-verses', 'activate-verses', 'deactivate-verses', 'delete-verses',
            // Noticias / Mirada Afro
            'view-news', 'create-news', 'edit-news', 'activate-news', 'deactivate-news', 'delete-news',
            // Banner Carrusel (Sliders)
            'view-sliders', 'create-sliders', 'edit-sliders', 'activate-sliders', 'deactivate-sliders', 'delete-sliders',
            // Donaciones & Bre-B
            'view-donations', 'manage-donations',
            // Usuarios
            'view-users', 'create-users', 'edit-users', 'activate-users', 'deactivate-users', 'delete-users',
            // Roles & Permisos
            'view-roles', 'create-roles', 'edit-roles', 'activate-roles', 'deactivate-roles', 'delete-roles',
            // Claves API
            'manage-api-clients',
        ];

        foreach ($allPermissions as $permName) {
            Permission::firstOrCreate([
                'name'       => $permName,
                'guard_name' => 'web',
            ]);
        }

        $superRole = Role::firstOrCreate(['name' => 'Superadministrador', 'guard_name' => 'web']);
        $superRole->syncPermissions(Permission::where('guard_name', 'web')->pluck('name')->all());

        $adminRole = Role::firstOrCreate(['name' => 'Administrador', 'guard_name' => 'web']);
        $adminPermissions = array_values(array_diff($allPermissions, [
            'view-roles', 'create-roles', 'edit-roles', 'activate-roles', 'deactivate-roles', 'delete-roles',
            'manage-api-clients',
        ]));
        $adminRole->syncPermissions($adminPermissions);

        $editorRole = Role::firstOrCreate(['name' => 'Editor', 'guard_name' => 'web']);
        $editorRole->syncPermissions([
            'view-worships', 'create-worships', 'edit-worships', 'activate-worships', 'deactivate-worships',
            'view-schedules', 'create-schedules', 'edit-schedules', 'activate-schedules', 'deactivate-schedules',
            'manage-live',
            'view-podcasts', 'create-podcasts', 'edit-podcasts',
            'view-categories', 'create-categories', 'edit-categories',
            'view-library', 'create-library', 'edit-library',
            'view-verses', 'create-verses', 'edit-verses', 'activate-verses', 'deactivate-verses',
            'view-news', 'create-news', 'edit-news', 'activate-news', 'deactivate-news',
            'view-sliders', 'create-sliders', 'edit-sliders', 'activate-sliders', 'deactivate-sliders',
        ]);

        Role::firstOrCreate(['name' => 'Invitado', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Lector', 'guard_name' => 'web']);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        // Conservador: no destruimos roles ni permisos en rollback.
    }
};
