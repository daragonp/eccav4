<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\LiveStreamService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DashboardLayoutTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $user = new User();
        $user->name = 'Admin Panel';
        $user->email = 'admin_panel_' . uniqid() . '@test.local';
        $user->password = bcrypt('secret');
        $user->image = '';
        $user->role_id = 1;
        $user->save();

        $role = Role::firstOrCreate([
            'name'       => 'administrador',
            'guard_name' => 'web',
        ]);
        $user->assignRole($role);

        return $user->fresh();
    }

    public function test_dashboard_renders_refreshed_sidebar_library_links_and_topbar_controls(): void
    {
        $mock = Mockery::mock(LiveStreamService::class);
        $mock->shouldReceive('isLive')->andReturn(true);
        $mock->shouldReceive('getLiveState')->andReturn([
            'is_live'    => true,
            'platform'   => 'youtube',
            'embed_url'  => null,
            'watch_urls' => [],
            'title'      => null,
            'source'     => 'manual',
        ]);
        $this->app->instance(LiveStreamService::class, $mock);

        $response = $this->actingAs($this->adminUser())->get('/dashboard');

        $response->assertOk()
            ->assertSee('show-library', false)
            ->assertSee('show-library-categories', false)
            ->assertSee('Categorías Biblioteca')
            ->assertSee('openCommandPalette', false)
            ->assertSee('quickCreateBtn', false)
            ->assertSee('panelThemeMenuBtn', false)
            ->assertSee('CULTO EN VIVO')
            ->assertSee('Control de Accesos')
            ->assertSee('confirmActionModal', false)
            ->assertSee('Biblioteca Reciente');
    }

    public function test_topbar_redirects_to_dashboard_and_settings_shows_diagnostics(): void
    {
        $user = $this->adminUser();

        $this->actingAs($user)
            ->get('/topbar')
            ->assertRedirect('/dashboard');

        $this->actingAs($user)
            ->get('/settings')
            ->assertOk()
            ->assertSee('GA4')
            ->assertSee('IndexNow SEO')
            ->assertSee('Bre-B SHA-256');
    }

    public function test_panel_can_middleware_enforces_granular_permissions_and_hides_unauthorized_links(): void
    {
        $editorRole = Role::firstOrCreate([
            'name'       => 'editor',
            'guard_name' => 'web',
        ]);
        $viewNews = Permission::firstOrCreate([
            'name'       => 'view-news',
            'guard_name' => 'web',
        ]);
        $viewUsers = Permission::firstOrCreate([
            'name'       => 'view-users',
            'guard_name' => 'web',
        ]);

        $editorRole->syncPermissions([$viewNews]);

        $editor = new User();
        $editor->name = 'Editor Limitado';
        $editor->email = 'editor_' . uniqid() . '@test.local';
        $editor->password = bcrypt('secret');
        $editor->image = '';
        $editor->role_id = 3;
        $editor->save();
        $editor->assignRole($editorRole);

        $this->actingAs($editor)
            ->get('/show-users')
            ->assertForbidden();

        $this->actingAs($editor)
            ->get('/dashboard')
            ->assertOk()
            ->assertDontSee('route(\'show_users\')', false)
            ->assertDontSee('/show-users', false);

        $editorRole->givePermissionTo($viewUsers);

        $this->actingAs($editor->fresh())
            ->get('/show-users')
            ->assertOk();
    }
}
