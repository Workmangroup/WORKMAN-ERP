<?php

use App\Http\Controllers\Api\AuthController;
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
});
