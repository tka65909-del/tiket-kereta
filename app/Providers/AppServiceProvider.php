<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Neon SNI fix: set PGOPTIONS env var before connection is made
        if (env('NEON_ENDPOINT_ID')) {
            putenv('PGOPTIONS=--cluster=' . env('NEON_ENDPOINT_ID'));
            $_ENV['PGOPTIONS'] = '--cluster=' . env('NEON_ENDPOINT_ID');
        }
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}
