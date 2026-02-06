<?php

namespace ecw\dashboard\Providers;

use Illuminate\Support\ServiceProvider;

class SshDashboardServiceProvider extends ServiceProvider
{

    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->app['view']->addLocation(__DIR__ . '/../resources/views');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'dashboard');
        $this->publishes([
            __DIR__.'/../database/seeders' => database_path('seeders/ecw/dashboard'),
        ], 'seeders');
        $this->publishes([
            __DIR__ . '/../tests' => base_path('tests/ecw/dashboard'),
        ], 'tests');
    }

   
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/backup.php', 'backup');
    }
}