<?php

namespace App\Providers;

use Illuminate\Session\DatabaseSessionHandler;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Session::extend(
            'database',
            fn ($app) => new class (
                $app['db']->connection(config('session.connection')),
                config('session.table'),
                config('session.lifetime'),
                $app,
            ) extends DatabaseSessionHandler {
                protected function getQuery()
                {
                    return $this->connection->table($this->table);
                }
            },
        );
    }
}
