<?php

namespace App\Providers;

use App\Models\Post;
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
        //
        // para criação de posts
        Gate::define('post.create', function (User $user) {
            return $user->role === 'normal_user' || $user->role === 'admin';
        });

        // gate para delete post
        Gate::define('post.delete', function (User $user, $post) {
            return $user->id === $post->user_id || $user->role === 'admin';
        });
    }
}
