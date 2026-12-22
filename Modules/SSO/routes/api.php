<?php

use Illuminate\Support\Facades\Route;
use Modules\SSO\Http\Controllers\Api\SsoProfileController;
use Modules\SSO\Http\Middleware\EnsureSsoAdminOnly;

Route::prefix('sso')
    ->middleware(['auth:sso', EnsureSsoAdminOnly::class])
    ->name('sso.')
    ->group(function () {
        Route::get('admin-profile', [SsoProfileController::class, 'profile'])->name('admin-profile');
    });
