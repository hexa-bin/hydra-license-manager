<?php

use App\Http\Controllers\Api\LicenseApiController;
use Illuminate\Support\Facades\Route;

// License API endpoints
Route::prefix('license')->group(function () {
    Route::post('/verify', [LicenseApiController::class, 'verify']);
    Route::post('/activate', [LicenseApiController::class, 'activate']);
    Route::post('/deactivate', [LicenseApiController::class, 'deactivate']);
    Route::get('/check', [LicenseApiController::class, 'check']);
});

// Health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'version' => config('app.version', '1.0.0'),
        'timestamp' => now()->toIso8601String(),
    ]);
});
