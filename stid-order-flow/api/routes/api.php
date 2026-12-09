<?php

use Illuminate\Support\Facades\Route;

// API uniquement (ADR-STID-001). Aucune route web.
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'app' => 'stid-order-flow-api']);
});
