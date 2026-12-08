<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Di Vercel, hanya /tmp yang writable — arahkan storage ke sana
        if (isset($_SERVER['VERCEL']) || getenv('VERCEL')) {
            $this->app->useStoragePath('/tmp/storage');
            $this->app->useBootstrapPath('/tmp/bootstrap');
        }
    }

    public function boot(): void
    {
        //
    }
}
