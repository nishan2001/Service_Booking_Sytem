<?php

use App\Http\Controllers\authController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\providerdashboardController;
use App\Http\Controllers\userdashboardController;
use App\Http\Controllers\welcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [welcomeController::class, 'index']);

Route::get('/login', [authController::class, 'showLogin'])->name('login');
Route::post('/login', [authController::class, 'login']);
Route::post('/logout', [authController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [dashboardController::class, 'index'])
    ->name('admin.dashboard');
});
 
Route::middleware(['auth', 'role:provider'])->group(function () {
    Route::get('/provider/dashboard', [providerdashboardController::class, 'index'])
    ->name('provider.providerdashboard');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [userdashboardController::class, 'index'])
    ->name('user.userdashboard');
});
