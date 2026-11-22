<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Auth\Access\Response;
use App\Models\User;
use App\Models\Article;
use App\Policies\ArticleControllerPolicy;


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
        Paginator::useBootstrap();

        Gate::define('article', function(User $user){
            if ($user->role_id == 1) {
                return Response::allow();
            }
            return Response::deny('Вы не являетесь модератором');
        });

        Gate::policy(Article::class, ArticleControllerPolicy::class);

    }
}
