<?php

use App\Http\Controllers\BasicController;
use Illuminate\Support\Facades\Route;
use illuminate\Support\Facades\Request;

Route::get('/', [BasicController::class, 'index'])->name('home');

Route::get('/about-us', [BasicController::class, 'about'])->name('about');

Route::get('/contact', [BasicController::class, 'contact'])->name('contact');

Route::post('/contact', [BasicController::class, 'submit'])->name('contact.post');