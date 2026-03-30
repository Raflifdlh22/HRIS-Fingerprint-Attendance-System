<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;

Route::get('/test', function () {
    return response()->json(['status' => 'API OK']);
});

Route::get('/attendances/import-json', [AttendanceController::class, 'importFromJson']);
// Route::post('/attendances/store', [AttendanceController::class, 'storeFromFingerprint']);