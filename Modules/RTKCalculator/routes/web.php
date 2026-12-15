<?php

use Illuminate\Support\Facades\Route;
use Modules\RTKCalculator\Http\Controllers\RtkCalculationController;
use Modules\RTKCalculator\Http\Controllers\RtkCollaborationController;
use Modules\RTKCalculator\Http\Controllers\RtkWorkspaceController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('user/rtk-calculator')
        ->middleware(['role:user'])
        ->name('user.rtk-calculator.')
        ->group(function () {
            Route::get('sandbox', [RtkWorkspaceController::class, 'sandbox'])->name('sandbox');
            Route::get('proyek/{projectId}', [RtkWorkspaceController::class, 'project'])->name('project');
        });

    Route::prefix('api/rtk-calculator')
        ->name('api.rtk-calculator.')
        ->group(function () {
            Route::post('calculate', [RtkCalculationController::class, 'calculate'])->name('calculate');
            Route::post('trend', [RtkCalculationController::class, 'trend'])->name('trend');
            Route::post('crosstab', [RtkCalculationController::class, 'crosstab'])->name('crosstab');

            Route::post('projects/{projectId}/save', [RtkCollaborationController::class, 'save'])->name('projects.save');
            Route::get('projects/{projectId}/sync', [RtkCollaborationController::class, 'sync'])->name('projects.sync');
            Route::get('projects/{projectId}/comments', [RtkCollaborationController::class, 'comments'])->name('projects.comments.index');
            Route::post('projects/{projectId}/comments', [RtkCollaborationController::class, 'storeComment'])->name('projects.comments.store');
            Route::patch('projects/{projectId}/comments/{commentId}/resolve', [RtkCollaborationController::class, 'resolveComment'])->name('projects.comments.resolve');
            Route::delete('projects/{projectId}/comments/{commentId}', [RtkCollaborationController::class, 'deleteComment'])->name('projects.comments.delete');
        });
});
