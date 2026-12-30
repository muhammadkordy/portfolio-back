<?php

use App\Http\Controllers\Api\Admin\ClientController;
use App\Http\Controllers\Api\Admin\MarketPulseController;
use App\Http\Controllers\Api\Admin\MessageController;
use App\Http\Controllers\Api\Admin\ProjectController;
use App\Http\Controllers\Api\Admin\ServiceController;
use App\Http\Controllers\Api\Admin\StatController;
use App\Http\Controllers\Api\Admin\TestimonialController;
use App\Http\Controllers\Api\AssistantController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public API
|--------------------------------------------------------------------------
*/
Route::get('/stats',    [PublicController::class, 'stats']);
Route::get('/services', [PublicController::class, 'services']);
Route::get('/projects', [PublicController::class, 'projects']);
Route::get('/clients',  [PublicController::class, 'clients']);
Route::get('/testimonials', [PublicController::class, 'testimonials']);
Route::get('/market-pulse', [PublicController::class, 'marketPulse']);
Route::post('/contact', [PublicController::class, 'contact']);

// AI assistant "Bawsala", rate-limited per visitor to protect the free Gemini quota.
Route::get('/assistant/status', [AssistantController::class, 'status']);
Route::post('/assistant/chat',  [AssistantController::class, 'chat'])->middleware('throttle:15,1');

/*
|--------------------------------------------------------------------------
| Admin Auth
|--------------------------------------------------------------------------
*/
Route::post('/admin/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Admin (Sanctum protected)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    Route::get('/messages/summary', [MessageController::class, 'summary']);
    Route::apiResource('stats',    StatController::class);
    Route::apiResource('services', ServiceController::class);
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('clients',  ClientController::class);
    Route::apiResource('testimonials', TestimonialController::class);
    Route::apiResource('market-pulses', MarketPulseController::class);
    Route::post('/market-pulses/{marketPulse}/script', [MarketPulseController::class, 'script'])->middleware('throttle:10,1');
    Route::post('/market-pulses/{marketPulse}/audio', [MarketPulseController::class, 'audio'])->middleware('throttle:6,1');
    Route::delete('/market-pulses/{marketPulse}/audio', [MarketPulseController::class, 'removeAudio']);
    Route::apiResource('messages', MessageController::class)->only(['index', 'show', 'update', 'destroy']);
});
