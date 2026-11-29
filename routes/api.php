<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// расскомментировать в 11
// Route::resource('article', ArticleController::class)->middleware('auth:sanctum');

// Auth
// раскомментировать в 11
// Route::get('/auth/create', [AuthController::class, 'create']);
// Route::post('/auth/signUp', [AuthController::class, 'signUp']);
// Route::get('/auth/login', [AuthController::class, 'login'])->name('login');
// Route::post('/auth/signIn', [AuthController::class, 'customLogin']);
// Route::get('/auth/logout', [AuthController::class, 'logout']);