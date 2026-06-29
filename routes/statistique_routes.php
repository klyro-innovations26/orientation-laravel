<?php

use App\Http\Controllers\StatisticsController;
use Illuminate\Support\Facades\Route;

// Routes statistiques (souvent admin uniquement)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/statistics/dashboard', [StatisticsController::class, 'dashboard']);
    Route::get('/statistics/detailed', [StatisticsController::class, 'detailedStatistics']);
});