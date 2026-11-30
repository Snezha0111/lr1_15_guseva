<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Auth\Access\Response;
use App\Models\User;
use App\Models\Comment;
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

        Gate::define('manage-comment', function (User $user, Comment $comment) {
            if ($user->role_id == 1) {
                return Response::allow();
            }
            
            if ($user->id === $comment->user_id) {
                return Response::allow();
            }

            return Response::deny('Вы не являетесь автором этого комментария.');
        });

        Gate::policy(Article::class, ArticleControllerPolicy::class);

    }
}
