<?php

declare(strict_types=1);

use App\Http\Controllers\Api\McpController;
use App\Http\Controllers\Api\ScreeningController;
use App\Http\Controllers\Api\StockController;
use Illuminate\Support\Facades\Route;

Route::prefix('stocks')->group(function () {
    Route::get('/', [StockController::class, 'index']);
    Route::post('/{symbol}/analyze', [StockController::class, 'analyze']);
    Route::post('/{symbol}/sync', [StockController::class, 'sync']);
    Route::get('/{symbol}/history', [StockController::class, 'history']);
    Route::get('/{symbol}', [StockController::class, 'show']);
});

Route::prefix('screen')->group(function () {
    Route::get('/', [ScreeningController::class, 'index']);
    Route::post('/run', [ScreeningController::class, 'run']);
    Route::post('/{id}/analyze', [ScreeningController::class, 'analyze']);
    Route::get('/{id}', [ScreeningController::class, 'show']);
    Route::post('/criteria', [ScreeningController::class, 'storeCriteria']);
    Route::get('/criteria', [ScreeningController::class, 'listCriteria']);
    Route::get('/criteria/{id}', [ScreeningController::class, 'showCriteria']);
    Route::put('/criteria/{id}', [ScreeningController::class, 'updateCriteria']);
    Route::delete('/criteria/{id}', [ScreeningController::class, 'deleteCriteria']);
});

Route::prefix('mcp')->group(function () {
    Route::get('/tools', [McpController::class, 'tools']);
    Route::post('/execute', [McpController::class, 'execute']);
});
