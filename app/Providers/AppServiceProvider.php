<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\User;
use App\Policies\PostPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

//     protected $policies = [
//     Post::class => PostPolicy::class,
// ];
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
        //Register Policies
        Gate::policy(Post::class,PostPolicy::class);

        // Gates 
        Gate::define('create-post', function(User $user) {
            return $user->role === 'admin' || $user->role === 'editor';
        });
    }
}
