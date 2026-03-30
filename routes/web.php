<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/attendances/import-json', [App\Http\Controllers\AttendanceController::class, 'importFromJson']);
