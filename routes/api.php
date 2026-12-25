<?php

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    /**
     * بررسی سلامت سرویس API
     */
    Route::get('/health', function (): JsonResponse {
        return response()->json([
            'status' => 'ok',
            'app' => config('app.name'),
            'timestamp' => now()->toIso8601String(),
        ]);
    })->name('health');

    Route::middleware('auth:sanctum')->group(function (): void {
        /**
         * اطلاعات کاربر احراز هویت‌شده
         */
        Route::get('/user', function (Request $request) {
            return $request->user();
        })->name('user');
    });
});
