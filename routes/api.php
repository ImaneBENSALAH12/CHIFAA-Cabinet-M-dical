<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\MedecinController;
use App\Http\Controllers\RendezVousController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Patients
Route::get('/patients', [PatientController::class, 'index']);
Route::post('/patients', [PatientController::class, 'store']);
Route::get('/patients/{id}', [PatientController::class, 'show']);
Route::put('/patients/{id}', [PatientController::class, 'update']);
Route::delete('/patients/{id}', [PatientController::class, 'destroy']);

// Médecins
Route::get('/medecins', [MedecinController::class, 'index']);
Route::post('/medecins', [MedecinController::class, 'store']);
Route::get('/medecins/{id}', [MedecinController::class, 'show']);
Route::put('/medecins/{id}', [MedecinController::class, 'update']);
Route::delete('/medecins/{id}', [MedecinController::class, 'destroy']);

// Rendez-vous
Route::get('/rendezvous', [RendezVousController::class, 'index']);
Route::post('/rendezvous', [RendezVousController::class, 'store']);
Route::get('/rendezvous/{id}', [RendezVousController::class, 'show']);
Route::put('/rendezvous/{id}', [RendezVousController::class, 'update']);
Route::delete('/rendezvous/{id}', [RendezVousController::class, 'destroy']);