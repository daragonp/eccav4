<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\LiveStreamService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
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
            ->assertSee('Control de Accesos');
    }
}
