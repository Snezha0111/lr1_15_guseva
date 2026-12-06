<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;


// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::resource('article', ArticleController::class)->middleware('auth:sanctum');
// Route::get('/article/{article}', [ArticleController::class, 'show']);

// // Auth
// Route::get('/auth/create', [AuthController::class, 'create']);
// Route::post('/auth/signUp', [AuthController::class, 'signUp']);
// Route::get('/auth/login', [AuthController::class, 'login'])->name('login');
// Route::post('/auth/signIn', [AuthController::class, 'customLogin']);
// Route::get('/auth/logout', [AuthController::class, 'logout']);

// // Комментарии
// Route::middleware('auth:sanctum')->group(function () {
//     Route::get('/articles/{article}/comments', [CommentController::class, 'index']);
//     Route::post('/articles/{article}/comments', [CommentController::class, 'store']);
//     Route::put('/comments/{comment}', [CommentController::class, 'update']);
//     Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);
// });