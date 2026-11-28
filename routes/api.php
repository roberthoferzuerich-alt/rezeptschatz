<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\RecipeController;
use App\Http\Controllers\Api\V1\SyncController;
use App\Http\Controllers\Api\V1\TagController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API V1 Routes
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->group(function () {
    // Öffentliche Authentifizierung
    Route::post('/auth/login', [AuthController::class, 'login']);

    // App-Versionspruefung fuer automatisches Update-Banner in der Flutter-App
    Route::get('/app-version', function () {
        return response()->json([
            'success' => true,
            'data' => [
                'latest_version' => '1.1.5',
                'build_number' => 7,
                'download_url' => url('/download'),
                'apk_url' => url('/download/apk'),
                'release_notes' => '2-Wege-Sync, Auto-Sync, Koch-Timer, Bildschirm-Wachhalte-Modus, Teilen & Kamera-Scan.',
            ],
        ]);
    });

    // Geschützte Endpunkte (Laravel Sanctum Token)
    Route::middleware('auth:sanctum')->group(function () {
        // Authentifizierung & Benutzerinfo
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/password', [AuthController::class, 'changePassword']);

        // Synchronisation (Push & Pull)
        Route::post('/sync/push', [SyncController::class, 'push']);
        Route::get('/sync/pull', [SyncController::class, 'pull']);

        // Rezepte
        Route::get('/recipes', [RecipeController::class, 'index']);
        Route::post('/recipes', [RecipeController::class, 'store']);
        Route::get('/recipes/{recipe}', [RecipeController::class, 'show']);
        Route::put('/recipes/{recipe}', [RecipeController::class, 'update']);
        Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy']);
        Route::post('/recipes/{recipe}/favorite', [RecipeController::class, 'toggleFavorite']);

        // Geschützte Bildverwaltung
        Route::post('/recipes/{recipe}/image', [RecipeController::class, 'uploadImage']);
        Route::get('/recipes/{recipe}/image', [RecipeController::class, 'getImage']);

        // Kategorien
        Route::get('/categories', [CategoryController::class, 'index']);
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

        // Schlagwörter / Tags
        Route::get('/tags', [TagController::class, 'index']);
        Route::post('/tags', [TagController::class, 'store']);
        Route::put('/tags/{tag}', [TagController::class, 'update']);
        Route::delete('/tags/{tag}', [TagController::class, 'destroy']);
    });
});
