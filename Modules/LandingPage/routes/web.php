<?php

use Illuminate\Support\Facades\Route;
use Modules\LandingPage\Http\Controllers\HomeController;
use Modules\LandingPage\Http\Controllers\SuperAdmin\GalleryController as SuperAdminGalleryController;
use Modules\LandingPage\Http\Controllers\SuperAdmin\NewsController as SuperAdminNewsController;

Route::get('/', [HomeController::class, 'index'])->name('landingpage.index');
Route::get('/berita', [HomeController::class, 'newsIndex'])->name('landingpage.news.index');
Route::get('/berita/{slug}', [HomeController::class, 'newsShow'])->name('landingpage.news.show');
Route::get('/galeri', [HomeController::class, 'galleryIndex'])->name('landingpage.gallery.index');

/*
|--------------------------------------------------------------------------
| Manajemen Konten Landing Page (Super Admin — Opsi 1)
|--------------------------------------------------------------------------
*/
Route::prefix('super-admin')
    ->middleware(['auth', 'verified', 'role:super-admin'])
    ->name('super-admin.')
    ->group(function () {
        // Berita & Informasi (dengan sistem Draft, Tanggal Manual, & Teks Editor)
        Route::post('berita/upload-image', [SuperAdminNewsController::class, 'uploadEditorImage'])
            ->name('news.upload-image');
        Route::patch('berita/{news}/toggle-status', [SuperAdminNewsController::class, 'toggleStatus'])
            ->name('news.toggle-status');
        Route::resource('berita', SuperAdminNewsController::class)
            ->parameters(['berita' => 'news'])
            ->except(['show'])
            ->names('news');

        // Galeri Kegiatan (Video Utama + Koleksi Foto)
        Route::get('galeri', [SuperAdminGalleryController::class, 'index'])->name('gallery.index');
        Route::post('galeri/video', [SuperAdminGalleryController::class, 'updateVideo'])->name('gallery.video.update');
        Route::post('galeri/photos', [SuperAdminGalleryController::class, 'storePhoto'])->name('gallery.photos.store');
        Route::put('galeri/photos/{photo}', [SuperAdminGalleryController::class, 'updatePhoto'])->name('gallery.photos.update');
        Route::patch('galeri/photos/{photo}/toggle-status', [SuperAdminGalleryController::class, 'togglePhotoStatus'])->name('gallery.photos.toggle-status');
        Route::delete('galeri/photos/{photo}', [SuperAdminGalleryController::class, 'destroyPhoto'])->name('gallery.photos.destroy');
    });
