<?php
use App\Http\Controllers\PostController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;



Route::get('/', [PostController::class,'index'])->name('main');

Route::get('/sub', [PostController::class,'subPost']);

Route::get('/token', [PostController::class,'token']);

Route::post('/create_post', [PostController::class,'create']);

Route::post('/like', [FollowController::class,'like']);

Route::get('/post11', [PostController::class,'show']);

Route::get('/follows', [FollowController::class,'index']);

Route::get('/users', [UserController::class,'index']);

Route::get('/following', [UserController::class,'following']);

Route::post('/hashtag', [PostController::class,'byHashtag']);

Route::post('/mention', [PostController::class,'byMention']);