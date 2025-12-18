<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Jobs\IngestFhirPatients;
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware('auth:api')->group(function () {
    Route::get('/ingest-patients', function() {
    IngestFhirPatients::dispatch();
    return response()->json(['message' => 'FHIR ingestion started']);
    });
    Route::get('/me', fn () => auth()->user());
});

//role based routes can be added here
// Route::middleware(['auth:api', 'role:admin'])->group(function () {
//     Route::get('/admin/dashboard', fn () => 'Admin Access');
// });

//permission based routes can be added here
// Route::middleware(['auth:api', 'permission:view-reports'])->group(function () {
//    Route::get('/reports', fn () => 'Reports Access');
// });
