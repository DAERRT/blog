<?php

use App\Http\Controllers\BasicController;
use App\Http\Controllers\PostsController;
use Illuminate\Support\Facades\Route;
use illuminate\Support\Facades\Request;

Route::get('/', [BasicController::class, 'index'])->name('home');

Route::get('/about-us', [BasicController::class, 'about'])->name('about');

Route::get('/contact', [BasicController::class, 'contact'])->name('contact');

Route::post('/contact', [BasicController::class, 'submit'])->name('contact.post');

Route::get('/posts', [PostsController::class, 'index'])->name('posts');

Route::get('/posts/{id}', [PostsController::class, 'post'])->name('post');

Route::post('/posts/{id}', [PostsController::class,'delete'])->name('post.delete');

Route::get('/posts/create', [PostsController::class,'viewCreate'])->name('create');

Route::post('/posts/create', [PostsController::class,'create'])->name('createPost');

Route::get('posts/{id}/edit', [PostsController::class,'edit'])->name('post.edit');

Route::post('posts/{id}/edit', [PostsController::class,'editPost'])->name('post.edit.post');