<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
        Gate::define('kelola-kategori', fn ($user) => $user->role === 'admin');
        Gate::define('kelola-destinasi', fn ($user) => in_array($user->role, ['admin', 'pemilik_wisata']));
    }
}
