<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\PublicPostController; 

// ================= POSTS =================
Route::prefix('posts')->group(function () {
    Route::post('/', [PostController::class, 'createPost']);
    Route::get('/{id}', [PostController::class, 'getPostById']); 
    Route::put('/{id}/tag/{tagId}', [PostController::class, 'addTag']);
});

// ================= COMMENTS =================
Route::prefix('comments')->group(function () {
    Route::post('/', [CommentController::class, 'createComment']); 
});

// ================= TAGS =================
Route::prefix('tags')->group(function () {
    Route::post('/', [TagController::class, 'createTag']);
});

// ================= BOOKS =================
Route::prefix('books')->group(function () {
    Route::get('/', [BookController::class, 'getAll']);       
    Route::get('/{id}', [BookController::class, 'getOne']);   
    Route::post('/', [BookController::class, 'create']);      
    Route::put('/{id}', [BookController::class, 'update']);   
    Route::delete('/{id}', [BookController::class, 'delete']); 
});

// ================= FILTER =================
Route::get('/filterByParam/{author}/{year}', [BookController::class, 'filterBooksByParam'])
    ->middleware('validate.year');

Route::get('/filterByQuery', [BookController::class, 'filterBooksByQuery'])
    ->middleware('validate.year');

// ================= PUBLIC API (JSONPLACEHOLDER) =================
Route::get('/public-posts', [PublicPostController::class, 'getAllPosts']);