<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Database\Connection;
use App\Database\NeonConnector;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register custom Neon PostgreSQL connector
        $this->app->bind('db.connector.pgsql', function () {
            return new NeonConnector();
        });

        // Tambahkan neon_endpoint ke config koneksi pgsql
        $endpointId = env('NEON_ENDPOINT_ID');
        if ($endpointId) {
            config(['database.connections.pgsql.neon_endpoint' => $endpointId]);
        }
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}
