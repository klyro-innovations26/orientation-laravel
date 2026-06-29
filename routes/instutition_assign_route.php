<?php

use App\Http\Controllers\InstitutionAssignmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {

    // Gestion des facultés
    Route::post('/institutions/assign-faculty', [InstitutionAssignmentController::class, 'assignFaculty']);
    Route::delete('/institutions/remove-faculty', [InstitutionAssignmentController::class, 'removeFaculty']);

    // Gestion des sections
    Route::post('/institutions/assign-section', [InstitutionAssignmentController::class, 'assignSection']);
    Route::delete('/institutions/remove-section', [InstitutionAssignmentController::class, 'removeSection']);

    // Consultation
    Route::get('/institutions/{institutionId}/faculties', [InstitutionAssignmentController::class, 'faculties']);
    Route::get('/institutions/{institutionId}/sections', [InstitutionAssignmentController::class, 'sections']);
});