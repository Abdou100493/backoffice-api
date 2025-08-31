<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\VendeurController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Ici se trouvent toutes les routes accessibles via l’API
| Elles sont automatiquement préfixées par /api grâce au RouteServiceProvider.
| Exemple : http://localhost:8000/api/users
*/

Route::get('/ping', function () {
    return response()->json(['message' => 'pong']);
});

/**
 * Users Routes
 */
Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index']);     // Liste des utilisateurs
    Route::post('/', [UserController::class, 'store']);    // Créer un utilisateur
    Route::get('{id}', [UserController::class, 'show']);   // Voir un utilisateur
    Route::put('{id}', [UserController::class, 'update']); // Modifier un utilisateur
    Route::delete('{id}', [UserController::class, 'destroy']); // Supprimer un utilisateur
});

Route::apiResource('clients', ClientController::class);
Route::apiResource('vendeurs', VendeurController::class);
