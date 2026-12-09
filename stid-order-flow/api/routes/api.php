<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyController;
use Illuminate\Support\Facades\Route;

// API uniquement (ADR-STID-001). Aucune route web. Refus par défaut : tout ce qui n'est pas listé
// ici, ou n'est pas sous auth:sanctum, est refusé.
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'app' => 'stid-order-flow-api']);
});

Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::get('/companies', [CompanyController::class, 'index']);
    Route::get('/companies/{company}/sites', [CompanyController::class, 'sites']);

    Route::middleware('active.company')->group(function () {
        Route::get('/active-company/sites', [CompanyController::class, 'activeSites']);
    });
});
