<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;

Route::get('/HiiAlien', function () {
    return ('globogpognog "faggot" ggargblobpnop');
});

Route::get('/', [PageController::class, 'home']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/posts', [PostController::class, 'postIndex']);
Route::get('/posts/create', [PostController::class, 'postCreate']);
Route::post('/posts', [PostController::class, 'postStore']);