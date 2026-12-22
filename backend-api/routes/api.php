<?php

use App\Http\Controllers\RecetteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// Récupérer toutes les recettes
Route::get('/recettes', [RecetteController::class, 'index']);

// Ajouter une nouvelle recette
Route::post('/recettes', [RecetteController::class, 'store']);

// Récupérer une recette par son ID
Route::get('/recettes/{id}', [RecetteController::class, 'show']);

// Modifier une recette
Route::put('/recettes/{id}', [RecetteController::class, 'update']);

// Supprimer une recette
Route::delete('/recettes/{id}', [RecetteController::class, 'destroy']);
