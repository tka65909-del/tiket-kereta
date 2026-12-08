<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Override pgsql connection untuk Neon SNI endpoint
        if (env('VERCEL') && env('DB_CONNECTION') === 'pgsql') {
            config(['database.connections.pgsql.options' => [
                \PDO::ATTR_EMULATE_PREPARES => true,
            ]]);

            // Neon butuh endpoint ID via DSN options
            $endpointId = env('NEON_ENDPOINT_ID', 'ep-nameless-glitter-bivxhfcb');
            config(['database.connections.pgsql.dsn' => sprintf(
                'pgsql:host=%s;port=%s;dbname=%s;sslmode=require;options=endpoint=%s',
                env('DB_HOST'),
                env('DB_PORT', '5432'),
                env('DB_DATABASE'),
                $endpointId
            )]);
        }
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}
