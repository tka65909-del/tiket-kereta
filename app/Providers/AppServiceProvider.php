<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Neon SNI fix: inject endpoint ID via PGOPTIONS
        $endpointId = env('NEON_ENDPOINT_ID');
        if ($endpointId) {
            $existing = getenv('PGOPTIONS') ?: '';
            $endpoint = 'endpoint=' . $endpointId;
            // Append ke PGOPTIONS yang sudah ada jika perlu
            $newOptions = trim($existing . ' --' . $endpoint);
            putenv('PGOPTIONS=' . $newOptions);
            $_ENV['PGOPTIONS']    = $newOptions;
            $_SERVER['PGOPTIONS'] = $newOptions;
        }
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}
