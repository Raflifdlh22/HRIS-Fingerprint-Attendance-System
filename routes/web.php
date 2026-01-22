<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', function () {
    return redirect('/admin/login');
})->name('login');

// Dashboard route (akan redirect ke filament)
Route::get('/dashboard', function () {
    return redirect('/admin');
})->middleware(['auth'])->name('dashboard');

// Employee self-service (jika ada)
Route::get('/attendance', [HomeController::class, 'attendance'])->name('attendance.self');
Route::get('/attendance/check-in', [HomeController::class, 'checkIn'])->name('attendance.check-in');
Route::get('/attendance/check-out', [HomeController::class, 'checkOut'])->name('attendance.check-out');
