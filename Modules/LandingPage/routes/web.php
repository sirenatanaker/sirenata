<?php

use Illuminate\Support\Facades\Route;
use Modules\LandingPage\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('landingpage.index');
Route::get('/berita', [HomeController::class, 'newsIndex'])->name('landingpage.news.index');
Route::get('/berita/{slug}', [HomeController::class, 'newsShow'])->name('landingpage.news.show');
Route::get('/galeri', [HomeController::class, 'galleryIndex'])->name('landingpage.gallery.index');
