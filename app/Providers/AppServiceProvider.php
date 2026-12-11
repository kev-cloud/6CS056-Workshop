<?php

namespace App\Providers;

use App\Session\ArraySessionHandler;
use App\Session\FileSessionHandler;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        Gate::define('manage-course', function (User $user, Course $course): bool {
            return $user->role === 'admin' || $user->id === $course->user_id;
        });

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
