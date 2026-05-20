<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use Illuminate\Support\Facades\View;
use App\Models\Post;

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
        // Cek apakah user punya role admin
        Gate::define('admin', function ($user) {
            return $user->hasRole('admin');
        });

        // Cek apakah user punya role writer atau admin (karena admin pasti bisa nulis juga)
        Gate::define('write-post', function ($user) {
            return $user->hasAnyRole(['admin', 'writer']);
        });

        View::share('recent_posts', Post::latest()->take(5)->get());
    }
}
