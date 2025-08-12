<?php

namespace App\Providers;

use App\Services\SleeperApiService;
use Illuminate\Support\ServiceProvider;

class SleeperApiServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(SleeperApiService::class, function ($app) {
            return new SleeperApiService();
        });
        
        $this->app->alias(SleeperApiService::class, 'sleeper.api');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
} 