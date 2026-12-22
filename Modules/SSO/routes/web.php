<?php

use Illuminate\Support\Facades\Route;
use Modules\SSO\Http\Controllers\SuperAdmin\SsoClientController;

Route::prefix('super-admin')
    ->middleware(['auth', 'verified', 'role:super-admin'])
    ->name('super-admin.')
    ->group(function () {
        Route::get('sso-clients', [SsoClientController::class, 'index'])->name('sso-clients.index');
        Route::get('sso-clients/create', [SsoClientController::class, 'create'])->name('sso-clients.create');
        Route::post('sso-clients', [SsoClientController::class, 'store'])->name('sso-clients.store');
        Route::get('sso-clients/{ssoClient}/edit', [SsoClientController::class, 'edit'])->name('sso-clients.edit');
        Route::put('sso-clients/{ssoClient}', [SsoClientController::class, 'update'])->name('sso-clients.update');
        Route::post('sso-clients/{ssoClient}/rotate-secret', [SsoClientController::class, 'rotateSecret'])->name('sso-clients.rotate-secret');
        Route::patch('sso-clients/{ssoClient}/toggle-status', [SsoClientController::class, 'toggleStatus'])->name('sso-clients.toggle-status');
        Route::get('sso-clients/{ssoClient}/roles', [SsoClientController::class, 'roles'])->name('sso-clients.roles');
        Route::post('sso-clients/{ssoClient}/roles', [SsoClientController::class, 'syncUserRoles'])->name('sso-clients.roles.sync');
    });
