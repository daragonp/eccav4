<?php

namespace App\Providers;

use App\Models\LibraryResource;
use App\Models\News;
use App\Models\Verse;
use App\Models\Worship;
use App\Services\IndexNowService;
use App\Services\LiveStreamService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.menu', function ($view) {
            $showLiveTopbarButton = false;

            if (auth()->check()) {
                try {
                    $showLiveTopbarButton = (bool) app(LiveStreamService::class)->isLive();
                } catch (\Throwable) {
                    $showLiveTopbarButton = false;
                }
            }

            $view->with('showLiveTopbarButton', $showLiveTopbarButton);
        });

        $flushSitemapAndNotify = static function (array $urls): void {
            Cache::forget('sitemap.xml.v2:' . md5(rtrim(url('/'), '/')));
            app(IndexNowService::class)->submitUrls($urls);
        };

        Worship::saved(function (Worship $worship) use ($flushSitemapAndNotify) {
            if (! empty($worship->slug)) {
                $flushSitemapAndNotify(['/worship/' . $worship->slug, '/worship']);
            }
        });

        LibraryResource::saved(function (LibraryResource $resource) use ($flushSitemapAndNotify) {
            if ($resource->published && ! empty($resource->slug)) {
                $flushSitemapAndNotify(['/library/' . $resource->slug, '/library']);
            }
        });

        News::saved(function (News $news) use ($flushSitemapAndNotify) {
            if (! empty($news->slug)) {
                $flushSitemapAndNotify(['/showpost/' . $news->slug, '/']);
            }
        });

        Verse::saved(function (Verse $verse) use ($flushSitemapAndNotify) {
            if (! empty($verse->date)) {
                $flushSitemapAndNotify(['/single-feed/' . $verse->date->format('Y-m-d'), '/worship-home']);
            }
        });
    }
}