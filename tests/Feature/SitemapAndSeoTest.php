<?php

namespace Tests\Feature;

use App\Models\LibraryResource;
use App\Models\Worship;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapAndSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_xml_returns_valid_xml_with_video_and_dynamic_urls(): void
    {
        $worship = Worship::create([
            'title'     => 'Culto de Esperanza',
            'slug'      => 'culto-de-esperanza',
            'abstract'  => 'Resumen del culto dominical',
            'urlyt'     => 'https://www.youtube.com/watch?v=ABCDEF12345',
            'broadcast' => '2026-12-06',
        ]);

        $resource = LibraryResource::create([
            'title'        => 'Estudio en Video',
            'slug'         => 'estudio-en-video',
            'type'         => 'video',
            'external_url' => 'https://youtu.be/ZYXWVU98765',
            'published'    => true,
            'published_at' => '2026-12-01',
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));

        $content = $response->getContent();
        $this->assertStringContainsString('xmlns:video="http://www.google.com/schemas/sitemap-video/1.1"', $content);
        $this->assertStringContainsString('/donate</loc>', $content);
        $this->assertStringContainsString('/worship/' . $worship->slug . '</loc>', $content);
        $this->assertStringContainsString('/library/' . $resource->slug . '</loc>', $content);
        $this->assertStringContainsString('https://www.youtube.com/embed/ABCDEF12345', $content);
        $this->assertStringContainsString('https://www.youtube.com/embed/ZYXWVU98765', $content);
        $this->assertNotFalse(@simplexml_load_string($content));
    }

    public function test_public_pages_render_open_graph_canonical_and_schema_json_ld(): void
    {
        $response = $this->get('/donate');

        $response->assertOk()
            ->assertSee('<meta name="description"', false)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('<meta property="og:title"', false)
            ->assertSee('<meta property="og:description"', false)
            ->assertSee('<meta property="og:image"', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image"', false)
            ->assertSee('images/donate/bre-b-emancipacion-og.jpg', false)
            ->assertSee('property="og:image:width" content="1024"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('RadioStation', false);
    }

    public function test_worship_detail_renders_video_audio_and_article_schema(): void
    {
        $worship = Worship::create([
            'title'     => 'Culto Schema Rich',
            'slug'      => 'culto-schema-rich',
            'abstract'  => 'Palabra de aliento para la iglesia.',
            'urlyt'     => 'https://www.youtube.com/watch?v=ABCDEF12345',
            'audio'     => 'sermon.mp3',
            'broadcast' => '2026-12-06',
        ]);

        $response = $this->get('/worship/' . $worship->slug);

        $response->assertOk()
            ->assertSee('"VideoObject"', false)
            ->assertSee('"AudioObject"', false)
            ->assertSee('"Article"', false)
            ->assertSee('youtube.com/embed/ABCDEF12345', false)
            ->assertSee('audio/worship/sermon.mp3', false);
    }

    public function test_google_analytics_renders_only_when_valid_id_is_configured(): void
    {
        config(['services.google_analytics.measurement_id' => null]);
        $this->get('/donate')
            ->assertOk()
            ->assertDontSee('googletagmanager.com/gtag/js', false)
            ->assertDontSee('googletagmanager.com/gtm.js', false);

        config(['services.google_analytics.measurement_id' => 'G-TEST123456']);
        $this->get('/donate')->assertOk()->assertSee('googletagmanager.com/gtag/js?id=G-TEST123456', false);

        config(['services.google_analytics.measurement_id' => 'GTM-5V4N6P8Q']);
        $this->get('/donate')->assertOk()->assertSee('googletagmanager.com/gtm.js?id=GTM-5V4N6P8Q', false);
    }
}
