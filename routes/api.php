<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\GoogleAuthController;
use App\Http\Controllers\Api\GoogleDriveTestController;
use App\Http\Controllers\Api\AIController;
use App\Http\Controllers\Api\AuthController;

// Public auth routes
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('user', function (Request $request) {
        return $request->user();
    });

    // Auth
    Route::post('logout', [AuthController::class, 'logout']);

    // Tasks
    Route::apiResource('tasks', TaskController::class);
    
    // Documents
    Route::post('tasks/{task}/documents', [DocumentController::class, 'upload']);
    Route::delete('documents/{document}', [DocumentController::class, 'destroy']);
    
    // AI
    Route::post('generate-description', [AIController::class, 'generateDescription']);
    
    // Google Drive
    Route::get('google/auth-url', [GoogleAuthController::class, 'getAuthUrl']);
    Route::post('google/callback', [GoogleAuthController::class, 'handleCallback']);
    Route::post('google/save-tokens', [GoogleAuthController::class, 'saveTokens']);
    Route::post('google/disconnect', [GoogleAuthController::class, 'disconnect']);
    Route::get('google/status', [GoogleAuthController::class, 'status']);
    Route::get('google/test', [GoogleDriveTestController::class, 'testConnection']);
});

// Google OAuth callback (outside auth middleware)
Route::get('auth/google/callback', [GoogleAuthController::class, 'handleCallback']);
Route::post('auth/google/callback', [GoogleAuthController::class, 'handleCallback']);
