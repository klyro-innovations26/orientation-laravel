<?php

use App\Http\Controllers\FiliereController;
use Illuminate\Support\Facades\Route;

// Routes protégées
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/filieres', [FiliereController::class, 'index']);
    Route::post('/filieres', [FiliereController::class, 'store']);
    Route::put('/filieres/{id}', [FiliereController::class, 'update']);
    Route::delete('/filieres/{id}', [FiliereController::class, 'destroy']);
});