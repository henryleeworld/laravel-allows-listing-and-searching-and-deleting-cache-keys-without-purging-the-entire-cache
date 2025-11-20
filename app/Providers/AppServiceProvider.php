<?php

namespace App\Providers;

use Abr4xas\CacheUiLaravel\KeyAwareFileStore;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /*
        Cache::extend('key-aware-file', function ($app, $config) {
            return Cache::repository(new KeyAwareFileStore(
                $app['files'],
                $config['path'],
                $config['file_permission'] ?? null
            ));
        });
        */
    }
}
