<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\StockMovementController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(['api', 'auth:sanctum'])->group(function (): void {
    Route::post('/stock/movements', [StockMovementController::class, 'store'])
        ->name('api.v1.stock.movements.store');
});
