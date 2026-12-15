<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\FingerprintController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin/login');

Route::middleware(['auth'])->group(function () {
    Route::get('/attendances/import-json', [AttendanceController::class, 'importFromJson'])
        ->name('attendance.import-json');

    Route::get('/sync-users', [FingerprintController::class, 'syncUsers'])
        ->name('fingerprint.sync-users');

    Route::get('/sync-logs', [FingerprintController::class, 'syncLogs'])
        ->name('fingerprint.sync-logs');

    Route::get('/attendance/export/pdf/{month}', [AttendanceController::class, 'exportMonthlyPdf'])
        ->name('attendance.pdf');
});
