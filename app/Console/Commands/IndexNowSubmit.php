<?php

namespace App\Console\Commands;

use App\Models\LibraryResource;
use App\Models\News;
use App\Models\Verse;
use App\Models\Worship;
use App\Services\IndexNowService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class IndexNowSubmit extends Command
{
    protected $signature = 'indexnow:submit
                            {urls?* : Rutas o URLs específicas a notificar (ej: / /donate)}
                            {--all : Enviar páginas principales y registros públicos del sitio}';

    protected $description = 'Envía URLs públicas del sitio al protocolo IndexNow (Bing, DuckDuckGo, etc.)';

    public function handle(IndexNowService $indexNow): int
    {
        $key = trim((string) config('services.indexnow.key'));
        if ($key === '') {
            $this->error('INDEXNOW_KEY no está configurada en .env / config/services.php.');

            return self::FAILURE;
        }

        $urls = array_values(array_filter((array) $this->argument('urls')));

        if ($this->option('all') || empty($urls)) {
            $urls = array_merge($urls, [
                '/',
                '/en-vivo',
                '/worship',
                '/worship-home',
                '/biblia',
                '/library',
                '/donate',
                '/programacion',
                '/newsweek',
                '/opinion',
                '/history',
                '/bischool-home',
                '/lumbrera',
                '/mision',
                '/objetivos',
                '/declaracion',
                '/meta',
                '/mensajero',
                '/about',
                '/privacy',
                '/rights',
                '/pqr',
            ]);

            if ($this->option('all')) {
                if (Schema::hasTable('worships')) {
                    foreach (
                        Worship::whereNull('deleted_at')
                            ->whereNotNull('slug')
                            ->orderByDesc('broadcast')
                            ->limit(250)
                            ->pluck('slug') as $slug
                    ) {
                        $urls[] = '/worship/' . $slug;
                    }
                }

                if (Schema::hasTable('library_resources')) {
                    foreach (
                        LibraryResource::where('published', true)
                            ->whereNull('deleted_at')
                            ->whereNotNull('slug')
                            ->orderByDesc('published_at')
                            ->limit(250)
                            ->pluck('slug') as $slug
                    ) {
                        $urls[] = '/library/' . $slug;
                    }
                }

                if (Schema::hasTable('news')) {
                    foreach (
                        News::whereNull('deleted_at')
                            ->whereNotNull('slug')
                            ->orderByDesc('created_at')
                            ->limit(250)
                            ->pluck('slug') as $slug
                    ) {
                        $urls[] = '/showpost/' . $slug;
                    }
                }

                if (Schema::hasTable('verses')) {
                    foreach (
                        Verse::whereNull('deleted_at')
                            ->whereNotNull('date')
                            ->orderByDesc('date')
                            ->limit(180)
                            ->get(['date']) as $verse
                    ) {
                        $urls[] = '/single-feed/' . $verse->date->format('Y-m-d');
                    }
                }
            }
        }

        $urls = array_values(array_unique($urls));
        $this->info('Enviando ' . count($urls) . ' URL(s) a IndexNow...');

        if (! $indexNow->submitUrls($urls)) {
            $this->error('IndexNow devolvió un error o no pudo completarse el envío. Revisa storage/logs/laravel.log.');

            return self::FAILURE;
        }

        $this->info('Notificación enviada correctamente a IndexNow.');

        return self::SUCCESS;
    }
}
