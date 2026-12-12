<?php

namespace Tests\Feature;

use App\Models\LibraryResource;
use App\Models\Worship;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapAndSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_xml_returns_valid_xml_with_public_and_dynamic_urls(): void
    {
        $worship = Worship::create([
            'title'     => 'Culto de Esperanza',
            'slug'      => 'culto-de-esperanza',
            'abstract'  => 'Resumen del culto',
            'broadcast' => '2026-12-06',
        ]);

        $resource = LibraryResource::create([
            'title'        => 'Guía de Oración',
            'slug'         => 'guia-de-oracion',
            'type'         => 'document',
            'published'    => true,
            'published_at' => '2026-12-01',
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));

        $content = $response->getContent();
        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $content);
        $this->assertStringContainsString('/donate</loc>', $content);
        $this->assertStringContainsString('/worship/' . $worship->slug . '</loc>', $content);
        $this->assertStringContainsString('/library/' . $resource->slug . '</loc>', $content);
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
}
