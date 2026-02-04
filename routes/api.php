<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\ScreenController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/stores', [StoreController::class, 'index']);
    Route::post('/stores', [StoreController::class, 'store']);

    Route::get('/screens', [ScreenController::class, 'index']);
    Route::post('/screens', [ScreenController::class, 'store']);
    Route::post('/screens/{screen}/rotate-token', [ScreenController::class, 'rotateToken']);

    Route::get('/campaigns', [CampaignController::class, 'index']);
    Route::post('/campaigns', [CampaignController::class, 'store']);
    Route::post('/campaigns/{campaign}/attach-screens', [CampaignController::class, 'attachScreens']);
    Route::post('/campaigns/{campaign}/status', [CampaignController::class, 'updateStatus']);

    Route::post('/assets/upload', [AssetController::class, 'upload']);
    Route::get('/campaigns/{campaign}/assets', [AssetController::class, 'index']);
});

Route::get('/player/playlist', [PlayerController::class, 'playlist']);
Route::post('/player/heartbeat', [PlayerController::class, 'heartbeat']);
Route::post('/player/impression', [PlayerController::class, 'impression']);
