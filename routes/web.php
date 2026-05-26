<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\FingerprintController;

Route::redirect('/', '/admin/login');



Route::get('/attendances/import-json', [App\Http\Controllers\AttendanceController::class, 'importFromJson']);
Route::get('/fingerprint-users', [FingerprintController::class, 'getFingerprintUsers']);
Route::get('/sync-users', [FingerprintController::class, 'syncUsers']);
Route::get('/sync-logs', [FingerprintController::class, 'syncLogs']);
