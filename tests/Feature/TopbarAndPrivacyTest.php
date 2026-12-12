<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\LiveStreamService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class TopbarAndPrivacyTest extends TestCase
{
    use RefreshDatabase;

    private function regularUser(): User
    {
        $user = new User();
        $user->name = 'Miembro ECCA';
        $user->email = 'member_' . uniqid() . '@test.local';
        $user->password = bcrypt('secret');
        $user->image = '';
        $user->save();

        return $user->fresh();
    }

    private function mockLiveStatus(bool $isLive): void
    {
        $mock = Mockery::mock(LiveStreamService::class);
        $mock->shouldReceive('isLive')->andReturn($isLive);
        $mock->shouldReceive('getLiveState')->andReturn([
            'is_live'    => $isLive,
            'platform'   => 'youtube',
            'embed_url'  => $isLive ? 'https://www.youtube.com/embed/ABCDEF12345?autoplay=1' : null,
            'watch_urls' => ['youtube' => null, 'facebook' => null, 'tiktok' => null, 'x' => null, 'instagram' => null],
            'title'      => $isLive ? 'Culto en Vivo' : null,
            'source'     => $isLive ? 'youtube_api' : 'window',
        ]);
        $this->app->instance(LiveStreamService::class, $mock);
    }

    public function test_topbar_hides_live_button_when_guest_even_if_live(): void
    {
        $this->mockLiveStatus(true);

        $response = $this->get('/privacy');

        $response->assertOk();
        $response->assertDontSee('aria-label="Ir a transmisión En Vivo"', false);
    }

    public function test_topbar_hides_live_button_for_logged_in_user_when_not_live(): void
    {
        $this->mockLiveStatus(false);

        $response = $this->actingAs($this->regularUser())->get('/privacy');

        $response->assertOk();
        $response->assertDontSee('aria-label="Ir a transmisión En Vivo"', false);
    }

    public function test_topbar_shows_highlighted_live_button_only_when_logged_in_and_live(): void
    {
        $this->mockLiveStatus(true);

        $response = $this->actingAs($this->regularUser())->get('/privacy');

        $response->assertOk();
        $response->assertSee('aria-label="Ir a transmisión En Vivo"', false);
        $response->assertSee('from-rose-600 via-red-600 to-rose-500', false);
    }

    public function test_privacy_pages_render_clean_modern_policy_without_broken_pdf_or_placeholders(): void
    {
        foreach (['/privacy', '/legal/privacy'] as $uri) {
            $response = $this->get($uri);

            $response->assertOk()
                ->assertSee('Política de Privacidad y Tratamiento de Datos')
                ->assertSee('Compromiso de protección de datos')
                ->assertSee('radio@emancipacioncristianaafro.org')
                ->assertDontSee('EccaPTDPv1.pdf')
                ->assertDontSee('XXXX-XXXX');
        }
    }
}
