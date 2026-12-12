<?php

namespace Tests\Feature;

use App\Models\Worship;
use App\Services\IndexNowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class IndexNowTest extends TestCase
{
    use RefreshDatabase;

    public function test_key_file_endpoint_serves_configured_key_only(): void
    {
        config(['services.indexnow.key' => 'ad3de8d299a4425990e9d79e9748f527']);

        $this->get('/ad3de8d299a4425990e9d79e9748f527.txt')
            ->assertOk()
            ->assertSee('ad3de8d299a4425990e9d79e9748f527');

        $this->get('/wrongkey123456.txt')->assertNotFound();
    }

    public function test_indexnow_service_sends_valid_payload(): void
    {
        Http::fake([
            'https://api.indexnow.org/indexnow' => Http::response('', 200),
        ]);

        config(['services.indexnow.key' => 'ad3de8d299a4425990e9d79e9748f527']);

        $ok = app(IndexNowService::class)->submitUrls(['/donate', '/worship']);

        $this->assertTrue($ok);

        Http::assertSent(function ($request) {
            $data = $request->data();

            return $request->url() === 'https://api.indexnow.org/indexnow'
                && $data['key'] === 'ad3de8d299a4425990e9d79e9748f527'
                && str_ends_with($data['keyLocation'], '/ad3de8d299a4425990e9d79e9748f527.txt')
                && count($data['urlList']) === 2;
        });
    }

    public function test_publishing_worship_automatically_notifies_indexnow(): void
    {
        Http::fake([
            'https://api.indexnow.org/indexnow' => Http::response('', 202),
        ]);

        config(['services.indexnow.key' => 'ad3de8d299a4425990e9d79e9748f527']);

        Worship::create([
            'title'     => 'Culto IndexNow',
            'slug'      => 'culto-indexnow',
            'abstract'  => 'Mensaje de prueba',
            'broadcast' => '2026-12-11',
        ]);

        Http::assertSent(function ($request) {
            return collect($request->data()['urlList'] ?? [])
                ->contains(fn ($u) => str_ends_with($u, '/worship/culto-indexnow'));
        });
    }
}
