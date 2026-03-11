<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MedecinController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\RendezVousController;
use App\Http\Controllers\Api\SpecialiteController;
use App\Http\Controllers\Api\AssuranceController;
use App\Models\Assurance;
use App\Models\Specialite;
use App\Models\RendezVousModel; // Important pour les stats

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Route utilisateur (authentification)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ==================== MÉDECINS ====================
Route::prefix('medecins')->group(function () {
    Route::get('/', [MedecinController::class, 'index']);
    Route::get('/recherche', [MedecinController::class, 'search']); // Recherche déplacée ici pour la logique
    Route::get('/{id}', [MedecinController::class, 'show']);
    Route::post('/', [MedecinController::class, 'store']);
    Route::put('/{id}', [MedecinController::class, 'update']);
    Route::delete('/{id}', [MedecinController::class, 'destroy']);
});

// ==================== PATIENTS ====================
Route::prefix('patients')->group(function () {
    Route::get('/', [PatientController::class, 'index']);
    Route::get('/recherche', [PatientController::class, 'search']);
    Route::get('/{id}', [PatientController::class, 'show']);
    Route::post('/', [PatientController::class, 'store']);
    Route::put('/{id}', [PatientController::class, 'update']);
    Route::delete('/{id}', [PatientController::class, 'destroy']);
});

// ==================== RENDEZ-VOUS ====================
Route::prefix('rendezvous')->group(function () {
    Route::get('/', [RendezVousController::class, 'index']);
    Route::get('/recherche', [RendezVousController::class, 'search']);
    Route::get('/{id}', [RendezVousController::class, 'show']);
    Route::post('/', [RendezVousController::class, 'store']);
    Route::put('/{id}', [RendezVousController::class, 'update']);
    Route::delete('/{id}', [RendezVousController::class, 'destroy']);
});

// ==================== ASSURANCES ====================
Route::prefix('assurances')->group(function () {
    Route::get('/', [AssuranceController::class, 'index']);
    Route::get('/{id}', [AssuranceController::class, 'show']);
    Route::post('/', [AssuranceController::class, 'store']);
    Route::put('/{id}', [AssuranceController::class, 'update']);
    Route::delete('/{id}', [AssuranceController::class, 'destroy']);
});

// ==================== SPÉCIALITÉS ====================
Route::prefix('specialites')->group(function () {
    Route::get('/', [SpecialiteController::class, 'index']);
    Route::get('/{id}', [SpecialiteController::class, 'show']);
    Route::post('/', [SpecialiteController::class, 'store']);
    Route::put('/{id}', [SpecialiteController::class, 'update']);
    Route::delete('/{id}', [SpecialiteController::class, 'destroy']);
});

// ==================== TABLEAU DE BORD ====================
Route::get('/stats', function () {
    return [
        'medecins_count'    => \App\Models\Medecin::count(),
        'patients_count'    => \App\Models\Patient::count(),
        'rendezvous_count'  => \App\Models\RendezVousModel::count(), // Corrigé ici
        'assurances_count'  => \App\Models\Assurance::count(),
        'specialites_count' => \App\Models\Specialite::count(),
    ];
});

// ==================== ANCIENNES ROUTES DE RECHERCHE (Compatibilité) ====================
// On les laisse si ton front-end utilise déjà ces URLs précises
Route::get('/recherche/medecins', [MedecinController::class, 'search']);
Route::get('/recherche/patients', [PatientController::class, 'search']);
Route::get('/recherche/rendezvous', [RendezVousController::class, 'search']);