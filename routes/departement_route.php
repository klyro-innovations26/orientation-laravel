<?php

use App\Http\Controllers\DepartmentController;
use Illuminate\Support\Facades\Route;

// Routes protégées (si réservées aux administrateurs)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/departments', [DepartmentController::class, 'store']);
    Route::put('/departments/{id}', [DepartmentController::class, 'update']);
    Route::delete('/departments/{id}', [DepartmentController::class, 'destroy']);
});