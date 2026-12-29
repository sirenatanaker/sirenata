<?php

use Illuminate\Support\Facades\Route;
use Modules\Permission\Http\Controllers\PermissionController;


// Route CRUD Permission ditutup sementara (disembunyikan dari sidebar Super Admin).
// Modul tetap dipertahankan karena Model Permission & Enum StackHolder masih digunakan modul Auth, Roles, dan User.
// Route::prefix('super-admin')->middleware(['auth', 'role:super-admin'])->name('super-admin.')->group(function () {
//     Route::resource('permissions', PermissionController::class);
// });
