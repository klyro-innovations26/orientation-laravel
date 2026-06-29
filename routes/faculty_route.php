<?php

use App\Http\Controllers\FacultyController;
use Illuminate\Support\Facades\Route;

// Routes protégées
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/faculties', [FacultyController::class, 'store']);
    Route::put('/faculties/{id}', [FacultyController::class, 'update']);
    Route::delete('/faculties/{id}', [FacultyController::class, 'destroy']);
});