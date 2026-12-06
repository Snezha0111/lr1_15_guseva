<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $comments = Comment::latest()->get();
        return view('comments.index', compact('comments'));

        // $comments = $article->comments()->with('user:id,name')->latest()->get();
        // return response()->json($comments, 200);
    }

    public function moderationIndex()
    {
        if (auth()->user()->role_id != 1) {
            abort(403, 'Доступ запрещен.');
        }

        $comments = Comment::where('is_approved', false)->with(['user', 'article'])->latest()->get();

        return view('comments.moderation', compact('comments'));
    }

    // Принять комментарий
    public function approve(Comment $comment)
    {
        if (auth()->user()->role_id != 1) abort(403);

        $comment->update(['is_approved' => true]);

        return back()->with('success', 'Комментарий одобрен.');
    }

    // Отклонить комментарий (удалить его)
    public function reject(Comment $comment)
    {
        if (auth()->user()->role_id != 1) abort(403);

        $comment->delete();

        return back()->with('success', 'Комментарий отклонен и удален.');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Article $article)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $comment = $article->comments()->create([
            'body' => $request->body,
            'user_id' => auth()->id(),
            'is_approved' => false, 
        ]);

        return back()->with('success', 'Комментарий отправлен на модерацию!');
        
        // $comment->load('user:id,name');

        // return response()->json([
        //     'message' => 'Комментарий добавлен',
        //     'comment' => $comment
        // ], 201); 
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $comment)
    {
        Gate::authorize('manage-comment', $comment);
        return view('comments.edit', compact('comment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        Gate::authorize('manage-comment', $comment);

        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $comment->update([
            'body' => $request->body,
        ]);

        return redirect()->route('article.show', $comment->article_id)
                         ->with('success', 'Комментарий обновлен!');
    
        // return response()->json([
        //     'message' => 'Комментарий обновлен',
        //     'comment' => $comment
        // ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy(Comment $comment)
    {
        // if (auth()->user()->role?->role !== 'moderator') {
        //     abort(403, 'У вас нет прав на удаление комментария.');
        // }
        Gate::authorize('manage-comment', $comment);
        $comment->delete();
        return back()->with('success', 'Комментарий удален!');
        // return response()->json([
        //     'message' => 'Комментарий удален'
        // ], 200);
    }
}