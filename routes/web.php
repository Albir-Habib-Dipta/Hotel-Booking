<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Bookings
    Route::get('/booking/create',              [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/booking',                    [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/my-bookings',                 [BookingController::class, 'myBookings'])->name('bookings.my');
    Route::patch('/booking/{booking}/cancel',  [BookingController::class, 'cancel'])->name('bookings.cancel');
});
