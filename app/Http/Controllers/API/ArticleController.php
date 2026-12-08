<?php

namespace App\Http\Controllers\API;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use App\Mail\ArticleMail;
use App\Jobs\VeryLongJob;
use App\Events\NewArticleEvent;
use App\Models\User; 
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewArticleNotification;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\Controller;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $articles = Article::latest()->paginate(5);
        // return response()->json($articles, 201);
        $page = $request->input('page', 1);
        $cacheKey = 'articles_page_' . $page;

        $articles = Cache::remember($cacheKey, 3600, function () use ($page) {
            return Article::latest()->forPage($page, 5)->get();
        });

        $articles = new \Illuminate\Pagination\LengthAwarePaginator(
            $articles,
            Article::count(),
            5,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return response()->json($articles, 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Article::class);
        
        $request->validate([
            'datePublic'=> 'required',
            'title'=>'required',
            'shortDesc'=>'required',
            'desc'=>'required'
        ]);
        
        $article = new Article; 
        $article->datePublic = $request->datePublic;
        $article->title = $request->title;
        $article->shortDesc = $request->shortDesc;
        $article->desc = $request->desc;
        $result = $article->save();
        if($result){
            VeryLongJob::dispatch($article);
            event(new NewArticleEvent($article));
            
            $readers = User::where('id', '!=', auth()->id())->get();
            Notification::send($readers, new NewArticleNotification($article));
            for ($i = 1; $i <= 10; $i++) {
                Cache::forget('articles_page_' . $i);
            }
        }

        return response()->json([
            'message' => 'Статья создана',
            'article' => $article,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Article $article)
    {
        // логика отметки уведомления
        if (auth()->check()) {
            $notification = auth()->user()->unreadNotifications()
            ->where('data->article_id', $article->id)
            ->first();
            if ($notification) $notification->markAsRead();
        }
        
        $cacheKey = 'article_' . $article->id;

        // кэшируем навсегда
        $articleWithComments = Cache::rememberForever($cacheKey, function () use ($article) {
            return $article->load(['comments' => function ($query) {
                $query->where('is_approved', true)->with('user');
            }]);
        });

        return response()->json($articleWithComments, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        Gate::authorize('update', $article);
        
        $request->validate([
            'datePublic'=> 'required',
            'title'=>'required',
            'desc'=>'required'
        ]);

        $article->datePublic = $request->datePublic;
        $article->title = $request->title;
        $article->shortDesc = $request->shortDesc;
        $article->desc = $request->desc;
        $result = $article->save();
        Cache::flush();

        return response()->json([
            'message' => 'Статья обновлена',
            'article' => $article,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();
        Cache::flush();

        return response()->json(['message' => 'Статья удалена'], 200);
    }
}
