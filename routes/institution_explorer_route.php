<?php

use App\Http\Controllers\InstitutionExplorerController;
use Illuminate\Support\Facades\Route;

// Exploration publique (pas besoin d’auth)
Route::get('/explorer/institutions', [InstitutionExplorerController::class, 'index']);
Route::get('/explorer/institutions/{id}', [InstitutionExplorerController::class, 'show']);
Route::get('/explorer/universities', [InstitutionExplorerController::class, 'universities']);
Route::get('/explorer/institutes', [InstitutionExplorerController::class, 'institutes']);

// Recherche & filtres
Route::get('/explorer/search', [InstitutionExplorerController::class, 'smartSearch']);

Route::get('/explorer/filter/faculty/{facultyId}', [InstitutionExplorerController::class, 'filterByFaculty']);
Route::get('/explorer/filter/section/{sectionId}', [InstitutionExplorerController::class, 'filterBySection']);
Route::get('/explorer/filter/department/{departmentId}', [InstitutionExplorerController::class, 'filterByDepartment']);
Route::get('/explorer/filter/filiere/{filiereId}', [InstitutionExplorerController::class, 'filterByFiliere']);

Route::get('/explorer/advanced-search', [InstitutionExplorerController::class, 'advancedSearch']);