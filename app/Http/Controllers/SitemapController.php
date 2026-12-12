<?php

namespace App\Http\Controllers;

use App\Models\LibraryResource;
use App\Models\News;
use App\Models\Verse;
use App\Models\Worship;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $baseUrl = rtrim(url('/'), '/');
        $cacheKey = 'sitemap.xml:' . md5($baseUrl);

        $xml = Cache::remember($cacheKey, now()->addHour(), function () use ($baseUrl) {
            $urls = [];

            $push = function (string $path, ?string $lastmod = null, string $changefreq = 'weekly', string $priority = '0.7') use (&$urls, $baseUrl) {
                $loc = $path === '/' ? $baseUrl . '/' : $baseUrl . '/' . ltrim($path, '/');
                $urls[$loc] = [
                    'loc'        => $loc,
                    'lastmod'    => $lastmod,
                    'changefreq' => $changefreq,
                    'priority'   => $priority,
                ];
            };

            // Páginas públicas principales
            $push('/', now()->toAtomString(), 'daily', '1.0');
            $push('/en-vivo', null, 'daily', '0.9');
            $push('/worship', null, 'weekly', '0.9');
            $push('/worship-home', null, 'daily', '0.9');
            $push('/biblia', null, 'weekly', '0.9');
            $push('/library', null, 'weekly', '0.9');
            $push('/donate', null, 'monthly', '0.8');
            $push('/programacion', null, 'weekly', '0.8');
            $push('/newsweek', null, 'weekly', '0.7');
            $push('/opinion', null, 'weekly', '0.7');
            $push('/history', null, 'weekly', '0.7');
            $push('/bischool-home', null, 'weekly', '0.7');
            $push('/lumbrera', null, 'monthly', '0.7');
            $push('/mision', null, 'monthly', '0.6');
            $push('/objetivos', null, 'monthly', '0.6');
            $push('/declaracion', null, 'monthly', '0.6');
            $push('/meta', null, 'monthly', '0.6');
            $push('/mensajero', null, 'monthly', '0.6');
            $push('/about', null, 'monthly', '0.5');
            $push('/privacy', null, 'monthly', '0.5');
            $push('/rights', null, 'monthly', '0.5');
            $push('/pqr', null, 'monthly', '0.5');

            try {
                if (Schema::hasTable('worships')) {
                    Worship::whereNull('deleted_at')
                        ->whereNotNull('slug')
                        ->orderByDesc('broadcast')
                        ->limit(500)
                        ->get(['slug', 'updated_at', 'broadcast'])
                        ->each(function (Worship $item) use ($push) {
                            $date = $item->updated_at ?? $item->broadcast;
                            $push('/worship/' . $item->slug, $date?->toAtomString(), 'monthly', '0.8');
                        });
                }
            } catch (\Throwable) {
            }

            try {
                if (Schema::hasTable('library_resources')) {
                    LibraryResource::where('published', true)
                        ->whereNull('deleted_at')
                        ->whereNotNull('slug')
                        ->orderByDesc('published_at')
                        ->limit(500)
                        ->get(['slug', 'updated_at', 'published_at'])
                        ->each(function (LibraryResource $item) use ($push) {
                            $date = $item->updated_at ?? $item->published_at;
                            $push('/library/' . $item->slug, $date?->toAtomString(), 'monthly', '0.8');
                        });
                }
            } catch (\Throwable) {
            }

            try {
                if (Schema::hasTable('news')) {
                    News::whereNull('deleted_at')
                        ->whereNotNull('slug')
                        ->orderByDesc('created_at')
                        ->limit(500)
                        ->get(['slug', 'updated_at', 'created_at'])
                        ->each(function (News $item) use ($push) {
                            $date = $item->updated_at ?? $item->created_at;
                            $push('/showpost/' . $item->slug, $date?->toAtomString(), 'monthly', '0.7');
                        });
                }
            } catch (\Throwable) {
            }

            try {
                if (Schema::hasTable('verses')) {
                    Verse::whereNull('deleted_at')
                        ->whereNotNull('date')
                        ->orderByDesc('date')
                        ->limit(365)
                        ->get(['date', 'updated_at'])
                        ->each(function (Verse $item) use ($push) {
                            $dateStr = $item->date->format('Y-m-d');
                            $lastmod = ($item->updated_at ?? $item->date)->toAtomString();
                            $push('/single-feed/' . $dateStr, $lastmod, 'monthly', '0.6');
                        });
                }
            } catch (\Throwable) {
            }

            $lines = [
                '<?xml version="1.0" encoding="UTF-8"?>',
                '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
            ];

            foreach ($urls as $entry) {
                $lines[] = '  <url>';
                $lines[] = '    <loc>' . htmlspecialchars($entry['loc'], ENT_XML1, 'UTF-8') . '</loc>';
                if (!empty($entry['lastmod'])) {
                    $lines[] = '    <lastmod>' . htmlspecialchars($entry['lastmod'], ENT_XML1, 'UTF-8') . '</lastmod>';
                }
                $lines[] = '    <changefreq>' . $entry['changefreq'] . '</changefreq>';
                $lines[] = '    <priority>' . $entry['priority'] . '</priority>';
                $lines[] = '  </url>';
            }

            $lines[] = '</urlset>';

            return implode("\n", $lines);
        });

        return response($xml, 200, [
            'Content-Type'  => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
