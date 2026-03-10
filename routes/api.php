<?php

use App\Http\Controllers\Api\AlertController;
use App\Http\Controllers\Api\ResponderLocationController;
use App\Http\Controllers\EmergencyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| These routes are prefixed with /api automatically by Laravel
| No authentication required for dashboard live map
*/

// ── Alerts / Emergencies API ───────────────────────────────────────────────
Route::get('/alerts', [AlertController::class, 'index']);
Route::post('/alerts', [AlertController::class, 'store']);
Route::get('/alerts/{id}', [AlertController::class, 'show']);

// ── Responder Locations API (Live Map) ─────────────────────────────────────
Route::get('/responders/locations', [ResponderLocationController::class, 'index']);
Route::get('/responders/available', [ResponderLocationController::class, 'available']);

// ── Additional Emergency Helpers ───────────────────────────────────────────
Route::get('/emergencies/stats', [\App\Http\Controllers\EmergencyController::class, 'getStats']);
Route::get('/emergencies/critical', [\App\Http\Controllers\EmergencyController::class, 'getCritical']);
Route::get('/emergencies/search', [\App\Http\Controllers\EmergencyController::class, 'search']);
Route::get('/emergencies/status/{status}', [\App\Http\Controllers\EmergencyController::class, 'getByStatus']);
Route::get('/emergencies/type/{type}', [\App\Http\Controllers\EmergencyController::class, 'getByType']);

// ── Live reports endpoint (for dashboard polling or Flutter dual-write fallback) ──
Route::get('/firebase-reports', [EmergencyController::class, 'apiIndex']);

// ── Accept reports posted directly from Flutter (optional dual-write) ─────
Route::post('/alerts', function (\Illuminate\Http\Request $request) {
    // Store to your local DB if needed, or just return OK
    \App\Models\Alert::create([
        'title'       => $request->title,
        'type'        => $request->type,
        'severity'    => $request->severity ?? 'high',
        'status'      => $request->status ?? 'active',
        'location'    => $request->location,
        'description' => $request->description,
        'latitude'    => $request->latitude,
        'longitude'   => $request->longitude,
        'reported_at' => now(),
    ]);
    return response()->json(['success' => true]);
});