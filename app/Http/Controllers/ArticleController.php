<?php

namespace App\Http\Controllers;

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

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::latest()->paginate(5);
        return view('article/index', ['articles'=>$articles]);
        // return response()->json($articles, 201);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Article::class);        
        return view('article/create');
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
            // Mail::send(new ArticleMail($article));
            // Mail::to('gsnezhik87@mail.ru')->send(new ArticleMail($article));
            VeryLongJob::dispatch($article);
            event(new NewArticleEvent($article));
            
            $readers = User::where('id', '!=', auth()->id())->get();
            Notification::send($readers, new NewArticleNotification($article));
        }
        return redirect(route('article.index'));
        // return response()->json($result, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Article $article)
    {
        // Логика отметки уведомления (для веба)
        if (auth()->check()) {
            $notification = auth()->user()->unreadNotifications()
            ->where('data->article_id', $article->id)
            ->first();
            if ($notification) $notification->markAsRead();
            }
        return view('article/show', ['article'=>$article]);
            
        // if ($request->wantsJson()) {
        //     return response()->json($article, 201);
        // }

        // Если запрос из браузера - отдаем HTML
        // return view('article.show', compact('article'));

        // return response()->json($article, 201);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        Gate::authorize('update', $article);
        
        return view('article/edit', ['article'=>$article]);
        // return response()->json($article, 201);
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
        // $result = 
        $article->save();
        return redirect(route('article.show', ['article'=>$article->id]));
        // return response()->json($result, 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();
        return redirect()->route('article.index');

        // return response()->json($article->delete(), 201);
    }
}
