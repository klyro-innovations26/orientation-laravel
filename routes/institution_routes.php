<?php

use App\Http\Controllers\InstitutionController;
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::get('/institutions', [InstitutionController::class, 'index']);
Route::get('/institutions/{id}', [InstitutionController::class, 'show']);

// Routes protégées (administrateur)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/institutions', [InstitutionController::class, 'store']);
    Route::put('/institutions/{id}', [InstitutionController::class, 'update']);
    Route::delete('/institutions/{id}', [InstitutionController::class, 'destroy']);
});