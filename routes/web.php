<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;

Route::get('/', [BlogController::class, 'index'])->name('index');

Route::get('/blog_list', [BlogController::class, 'blog_list'])->name('blog_list');
Route::get('/blog/create', [BlogController::class, 'blog_create'])->name('blog_create');
Route::post('/blog/store', [BlogController::class, 'blog_store'])->name('blog_store');

Route::get('/blogs/{id}/edit', [BlogController::class, 'blog_edit'])->name('blog_edit');
Route::put('/blogs/{id}', [BlogController::class, 'blog_update'])->name('blog_update');

Route::delete('/blogs/{id}', [BlogController::class, 'blog_destroy'])->name('blog_destroy');
