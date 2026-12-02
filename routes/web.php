<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PageController;

// public page
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{blog:slug}', [PageController::class, 'blogDetail'])->name('blog.detail');
Route::post('/blog/{blog:slug}/comments', [PageController::class, 'storeComment'])->name('blog.comments.store');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// CRUD
Route::resource('manage/portfolios', PortfolioController::class)->except(['show']);
Route::resource('manage/blogs', BlogController::class)->except(['show']);