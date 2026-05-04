<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\IssueController;

Route::prefix('v1')->group(function () {
    // Health check
    Route::get('/health', [IssueController::class, 'health']);

    // Issue CRUD endpoints
    Route::apiResource('issues', IssueController::class);

    // Additional endpoints
    Route::get('/issues-stats', [IssueController::class, 'stats'])->name('issues.stats');
});
