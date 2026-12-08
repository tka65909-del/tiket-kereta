<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use App\Database\NeonConnector;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Override connector pgsql dengan NeonConnector
        $this->app->bind('db.connector.pgsql', function () {
            return new NeonConnector();
        });
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}
