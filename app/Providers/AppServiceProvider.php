<?php

namespace App\Providers;

use App\Models\LibraryResource;
use App\Models\News;
use App\Models\SpecialEvent;
use App\Models\Verse;
use App\Models\Worship;
use App\Services\IndexNowService;
use App\Services\LiveStreamService;
use App\Services\SpecialEventService;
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
            $liveTopbarHref = url('en-vivo');
            $liveTopbarTitle = 'Ir a transmisión En Vivo';
            $liveTopbarActive = request()->is('en-vivo');

            try {
                $liveSpecial = app(SpecialEventService::class)->resolveLiveEvent();
                if ($liveSpecial !== null) {
                    $ev = $liveSpecial['event'];
                    $showLiveTopbarButton = true;
                    $liveTopbarHref = route('events.show', $ev->slug);
                    $liveTopbarTitle = 'En vivo ahora: ' . $ev->title;
                    $liveTopbarActive = request()->is('eventos/' . $ev->slug);
                } elseif (auth()->check() && app(LiveStreamService::class)->isLive()) {
                    $showLiveTopbarButton = true;
                }
            } catch (\Throwable) {
                $showLiveTopbarButton = false;
            }

            $view->with([
                'showLiveTopbarButton' => $showLiveTopbarButton,
                'liveTopbarHref' => $liveTopbarHref,
                'liveTopbarTitle' => $liveTopbarTitle,
                'liveTopbarActive' => $liveTopbarActive,
            ]);
        });

        View::composer('partials.event-curtains', function ($view) {
            $activeEventAd = null;
            try {
                $activeEventAd = app(SpecialEventService::class)->resolveActiveAd();
            } catch (\Throwable) {
                $activeEventAd = null;
            }
            $view->with('activeEventAd', $activeEventAd);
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

        SpecialEvent::saved(function (SpecialEvent $event) use ($flushSitemapAndNotify) {
            app(SpecialEventService::class)->forgetCache();
            if ($event->is_published && ! empty($event->slug)) {
                $flushSitemapAndNotify(['/eventos/' . $event->slug, '/eventos']);
            }
        });

        SpecialEvent::deleted(function () {
            app(SpecialEventService::class)->forgetCache();
            Cache::forget('sitemap.xml.v2:' . md5(rtrim(url('/'), '/')));
        });
    }
}