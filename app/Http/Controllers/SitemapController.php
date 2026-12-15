<?php

namespace App\Http\Controllers;

use App\Models\LibraryResource;
use App\Models\News;
use App\Models\SpecialEvent;
use App\Models\Verse;
use App\Models\Worship;
use App\Support\YouTube;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $baseUrl = rtrim(url('/'), '/');
        $cacheKey = 'sitemap.xml.v2:' . md5($baseUrl);

        $xml = Cache::remember($cacheKey, now()->addHour(), function () use ($baseUrl) {
            $urls = [];

            $push = function (
                string $path,
                ?string $lastmod = null,
                string $changefreq = 'weekly',
                string $priority = '0.7',
                ?array $video = null
            ) use (&$urls, $baseUrl) {
                $loc = $path === '/' ? $baseUrl . '/' : $baseUrl . '/' . ltrim($path, '/');
                $urls[$loc] = [
                    'loc'        => $loc,
                    'lastmod'    => $lastmod,
                    'changefreq' => $changefreq,
                    'priority'   => $priority,
                    'video'      => $video,
                ];
            };

            $cleanText = static function (?string $text, int $limit): string {
                $plain = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');

                return Str::limit($plain, $limit, '...');
            };

            // Páginas públicas principales
            $push('/', now()->toAtomString(), 'daily', '1.0');
            $push('/en-vivo', null, 'daily', '0.9');
            $push('/eventos', null, 'daily', '0.9');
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
                if (Schema::hasTable('special_events')) {
                    SpecialEvent::where('is_published', true)
                        ->whereNotNull('slug')
                        ->orderByDesc('start_date')
                        ->limit(200)
                        ->get(['slug', 'updated_at', 'created_at'])
                        ->each(function (SpecialEvent $item) use ($push) {
                            $date = $item->updated_at ?? $item->created_at;
                            $push('/eventos/' . $item->slug, $date?->toAtomString(), 'daily', '0.8');
                        });
                }
            } catch (\Throwable) {
            }

            try {
                if (Schema::hasTable('worships')) {
                    Worship::whereNull('deleted_at')
                        ->whereNotNull('slug')
                        ->orderByDesc('broadcast')
                        ->limit(500)
                        ->get(['slug', 'title', 'abstract', 'ai_summary', 'image', 'video', 'urlyt', 'broadcast', 'updated_at'])
                        ->each(function (Worship $item) use ($push, $cleanText) {
                            $date = $item->updated_at ?? $item->broadcast;
                            $videoMeta = null;

                            $ytId = YouTube::extractId($item->urlyt);
                            if ($ytId) {
                                $videoMeta = [
                                    'thumbnail_loc'    => $item->image_url ?: "https://i.ytimg.com/vi/{$ytId}/hqdefault.jpg",
                                    'title'            => $cleanText($item->title, 100),
                                    'description'      => $cleanText($item->ai_summary ?: $item->abstract ?: $item->title, 2000),
                                    'player_loc'       => "https://www.youtube.com/embed/{$ytId}",
                                    'publication_date' => $item->broadcast?->toAtomString(),
                                ];
                            } elseif (! empty($item->video)) {
                                $videoMeta = [
                                    'thumbnail_loc'    => $item->image_url ?: asset('images/logo/logo-og.png'),
                                    'title'            => $cleanText($item->title, 100),
                                    'description'      => $cleanText($item->ai_summary ?: $item->abstract ?: $item->title, 2000),
                                    'content_loc'      => asset('video/worship/' . $item->video),
                                    'publication_date' => $item->broadcast?->toAtomString(),
                                ];
                            }

                            $push('/worship/' . $item->slug, $date?->toAtomString(), 'monthly', '0.8', $videoMeta);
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
                        ->get(['slug', 'title', 'description', 'type', 'cover', 'file', 'external_url', 'published_at', 'updated_at'])
                        ->each(function (LibraryResource $item) use ($push, $cleanText) {
                            $date = $item->updated_at ?? $item->published_at;
                            $videoMeta = null;

                            if ($item->type === 'video') {
                                $thumb = $item->cover_url ?: asset('images/logo/logo-og.png');
                                if ($item->embed_url) {
                                    $videoMeta = [
                                        'thumbnail_loc'    => $thumb,
                                        'title'            => $cleanText($item->title, 100),
                                        'description'      => $cleanText($item->description ?: $item->title, 2000),
                                        'player_loc'       => $item->embed_url,
                                        'publication_date' => $item->published_at?->toAtomString(),
                                    ];
                                } elseif (! $item->is_external && ! empty($item->file) && ! empty($item->file_url)) {
                                    $videoMeta = [
                                        'thumbnail_loc'    => $thumb,
                                        'title'            => $cleanText($item->title, 100),
                                        'description'      => $cleanText($item->description ?: $item->title, 2000),
                                        'content_loc'      => $item->file_url,
                                        'publication_date' => $item->published_at?->toAtomString(),
                                    ];
                                }
                            }

                            $push('/library/' . $item->slug, $date?->toAtomString(), 'monthly', '0.8', $videoMeta);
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
                '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:video="http://www.google.com/schemas/sitemap-video/1.1">',
            ];

            foreach ($urls as $entry) {
                $lines[] = '  <url>';
                $lines[] = '    <loc>' . htmlspecialchars($entry['loc'], ENT_XML1, 'UTF-8') . '</loc>';
                if (!empty($entry['lastmod'])) {
                    $lines[] = '    <lastmod>' . htmlspecialchars($entry['lastmod'], ENT_XML1, 'UTF-8') . '</lastmod>';
                }
                $lines[] = '    <changefreq>' . $entry['changefreq'] . '</changefreq>';
                $lines[] = '    <priority>' . $entry['priority'] . '</priority>';

                if (!empty($entry['video'])) {
                    $v = $entry['video'];
                    $lines[] = '    <video:video>';
                    $lines[] = '      <video:thumbnail_loc>' . htmlspecialchars((string) $v['thumbnail_loc'], ENT_XML1, 'UTF-8') . '</video:thumbnail_loc>';
                    $lines[] = '      <video:title>' . htmlspecialchars((string) $v['title'], ENT_XML1, 'UTF-8') . '</video:title>';
                    $lines[] = '      <video:description>' . htmlspecialchars((string) $v['description'], ENT_XML1, 'UTF-8') . '</video:description>';
                    if (!empty($v['player_loc'])) {
                        $lines[] = '      <video:player_loc>' . htmlspecialchars((string) $v['player_loc'], ENT_XML1, 'UTF-8') . '</video:player_loc>';
                    } elseif (!empty($v['content_loc'])) {
                        $lines[] = '      <video:content_loc>' . htmlspecialchars((string) $v['content_loc'], ENT_XML1, 'UTF-8') . '</video:content_loc>';
                    }
                    if (!empty($v['publication_date'])) {
                        $lines[] = '      <video:publication_date>' . htmlspecialchars((string) $v['publication_date'], ENT_XML1, 'UTF-8') . '</video:publication_date>';
                    }
                    $lines[] = '    </video:video>';
                }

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
