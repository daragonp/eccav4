<?php

namespace App\Providers;

use App\Services\LiveStreamService;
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
    }
}