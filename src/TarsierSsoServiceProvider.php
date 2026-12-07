<?php

namespace TarsierSso;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use TarsierSso\Console\ClientCommand;
use TarsierSso\Console\InstallCommand;
use TarsierSso\Console\UserCommand;

class TarsierSsoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/tarsier.php', 'tarsier');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'tarsier');

        if (config('tarsier.routes.enabled', true) && ! Route::has('oauth.authorize')) {
            $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
            $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        }

        if ($this->app->runningInConsole()) {
            if (! file_exists(database_path('migrations/2026_12_06_000001_create_sso_clients_table.php'))) {
                $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
            }

            $this->publishes([
                __DIR__.'/../config/tarsier.php' => config_path('tarsier.php'),
            ], 'tarsier-config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'tarsier-migrations');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/tarsier'),
            ], 'tarsier-views');

            $this->publishes([
                __DIR__.'/../resources/dist' => public_path('vendor/tarsier-sso'),
            ], 'tarsier-assets');

            $this->commands([
                InstallCommand::class,
                ClientCommand::class,
                UserCommand::class,
            ]);
        }
    }
}
