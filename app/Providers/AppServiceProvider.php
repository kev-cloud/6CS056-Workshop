<?php

namespace App\Providers;

use App\Session\ArraySessionHandler;
use App\Session\FileSessionHandler;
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
        $this->app->make('session')->extend('file', function ($app) {
            return new FileSessionHandler(
                $app['files'],
                $app['config']['session.files'],
                $app['config']['session.lifetime'],
            );
        });

        $this->app->make('session')->extend('array', function ($app) {
            return new ArraySessionHandler($app['config']['session.lifetime']);
        });
    }
}
