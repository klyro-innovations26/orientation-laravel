<?php

use App\Http\Controllers\SectionController;
use Illuminate\Support\Facades\Route;

// Routes protégées (admin conseillé)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/sections', [SectionController::class, 'store']);
    Route::put('/sections/{id}', [SectionController::class, 'update']);
    Route::delete('/sections/{id}', [SectionController::class, 'destroy']);
});