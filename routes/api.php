<?php

use App\Http\Controllers\Api\AppController;
use Illuminate\Support\Facades\Route;

// The Parla app
// What is on sale, for the public site
Route::get('/plans', fn () => response()->json(['data' => \App\Models\MembershipPlan::where('is_active', true)
    ->orderBy('sort_order')->get(['code', 'name', 'currency', 'price_cents', 'billing_months'])]));

Route::post('/app/activate', [AppController::class, 'activate'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->prefix('app')->group(function () {
    Route::get('/me', [AppController::class, 'me']);
    Route::put('/profile', [AppController::class, 'update']);
    Route::post('/pass', [AppController::class, 'pass']);
    Route::post('/sign-out', [AppController::class, 'signOut']);
});
