<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// WEBSITE KHÁCH HÀNG

Route::get('/', [BookingController::class, 'index'])
    ->name('home');

Route::post('/bookings', [BookingController::class, 'store'])
    ->middleware('throttle:8,1')
    ->name('bookings.store');

// ĐĂNG NHẬP

Route::get('/admin/login', [AuthController::class, 'loginForm'])
    ->name('login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// QUẢN TRỊ

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'can:manage-courts'])
    ->group(function () {

        Route::get('/', [AdminController::class, 'index'])
            ->name('dashboard');

        Route::post('/bookings', [BookingController::class, 'store'])
            ->name('bookings.store');

        Route::patch('/bookings/{booking}', [AdminController::class, 'update'])
            ->name('bookings.update');

        Route::patch('/courts/{court}', [AdminController::class, 'updateCourt'])
            ->name('courts.update');

    });
