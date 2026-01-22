<?php

namespace GreeLogix\ApiResponseFormatter;

use Illuminate\Support\ServiceProvider;

class ApiResponseFormatterServiceProvider extends ServiceProvider
{
    /**
     * Register any package services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/gl-api-response-formatter.php',
            'gl-api-response-formatter'
        );

        // Bind ApiResponseManager as singleton
        $this->app->singleton(ApiResponseManager::class, function ($app) {
            return new ApiResponseManager();
        });
    }

    /**
     * Bootstrap any package services.
     *
     * @return void
     */
    public function boot(): void
    {
        // Publish config file
        $this->publishes([
            __DIR__.'/../config/gl-api-response-formatter.php' => config_path('gl-api-response-formatter.php'),
        ], 'gl-api-response-formatter-config');
    }
}

