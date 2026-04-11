<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\FingerprintController;

Route::get('/test', function () {
    return response()->json(['status' => 'API OK']);
});

Route::get('/attendances/import-json', [AttendanceController::class, 'importFromJson']);
Route::get('/fingerprint-users', [FingerprintController::class, 'getFingerprintUsers']);
// Route::post('/attendances/store', [AttendanceController::class, 'storeFromFingerprint']);