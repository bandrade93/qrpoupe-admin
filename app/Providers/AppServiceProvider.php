<?php

namespace App\Providers;

use App\Auth\AdminUserProvider;
use App\Hashing\FlexibleBcryptHasher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('hash', fn () => new FlexibleBcryptHasher());
    }

    public function boot(): void
    {
        Auth::provider('admin_users', function ($app, array $config) {
            return new AdminUserProvider($app['hash'], $config['model']);
        });
    }
}
