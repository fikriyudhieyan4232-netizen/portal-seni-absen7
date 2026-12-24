<?php

use App\Http\Controllers\ArtworkController;
use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/galeri', [ArtworkController::class, 'index'])->name('artworks.index');
Route::get('/galeri/{artwork:slug}', [ArtworkController::class, 'show'])->name('artworks.show');

Route::get('/pameran', [ExhibitionController::class, 'index'])->name('exhibitions.index');
Route::get('/pameran/{exhibition:slug}', [ExhibitionController::class, 'show'])->name('exhibitions.show');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{news:slug}', [NewsController::class, 'show'])->name('news.show');
