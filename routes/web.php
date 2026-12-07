<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;

Route::resource('article', ArticleController::class)->middleware(['auth:sanctum', 'log.view']);
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('article.webShow')->middleware('auth');
// Route::group(['prefix' => '/article', 'middleware' => 'auth'], function(){
//     Route::get('', [ArticleController::class, 'index']);
//     Route::get('/create', [ArticleController::class, 'create']);
//     Route::get('/store', [ArticleController::class, 'store']);
// });

// Auth
Route::get('/auth/create', [AuthController::class, 'create']);
Route::post('/auth/signUp', [AuthController::class, 'signUp']);
Route::get('/auth/login', [AuthController::class, 'login'])->name('login');
Route::post('/auth/signIn', [AuthController::class, 'customLogin']);
Route::get('/auth/logout', [AuthController::class, 'logout']);
// главная
Route::get('/', [MainController::class, 'index']);
Route::get('/gallery/{full_image}', [MainController::class, 'show']);
// Route::get('/article/show', [ArticleController::class, 'index']);


// комментарии
Route::middleware('auth')->group(function () {
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // панель модератора
    Route::get('/moderation', [CommentController::class, 'moderationIndex'])->name('comments.moderation');
    
    // принять/отклонить
    Route::post('/moderation/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
    Route::delete('/moderation/{comment}/reject', [CommentController::class, 'reject'])->name('comments.reject');
});

Route::get('/about', function () {
    return view('main/about');
});

Route::get('/contact', function () {
    $contact = [
        'name' => 'Политех',
        'adres' => 'Большая Семеновская',
        'phone' => '8 (495) 423-2333',
        'email' => '@mospolytech.ru'
    ];
    return view('main/contact', ['contact' => $contact]);
});
