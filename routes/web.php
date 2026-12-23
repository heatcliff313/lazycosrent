<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BookingAdminController;
use App\Http\Controllers\Admin\KatalogController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KatalogPublicController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/offline', function () {
    return view('offline');
})->name('offline');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('register.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');

        Route::resource('katalog', KatalogController::class)->except(['show']);

        Route::get('/penyewaan', [BookingAdminController::class, 'index'])
            ->name('penyewaan.index');

        Route::get('/penyewaan/{booking}', [BookingAdminController::class, 'show'])
            ->name('penyewaan.show');

        Route::get('/penyewaan/{booking}/bukti', [BookingAdminController::class, 'bukti'])
            ->name('penyewaan.bukti');

        Route::patch('/penyewaan/{booking}/approve', [BookingAdminController::class, 'approve'])
            ->name('penyewaan.approve');

        Route::patch('/penyewaan/{booking}/reject', [BookingAdminController::class, 'reject'])
            ->name('penyewaan.reject');
    });

Route::get('/katalog', [KatalogPublicController::class, 'index'])
    ->name('katalog.public');
Route::get('/katalog/{id}', [KatalogPublicController::class, 'show'])
    ->name('katalog.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/booking/{katalog}', [BookingController::class, 'create'])
        ->name('booking.create');

    Route::post('/booking/{katalog}', [BookingController::class, 'store'])
        ->name('booking.store');

    Route::get('/booking/{katalog}/blocked-dates', [BookingController::class, 'blockedDates'])
        ->name('booking.blocked-dates');
});

// Route reset password
Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])
    ->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])
    ->middleware('throttle:3,1')
    ->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])
    ->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('password.update');

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::post('/profile/update', [ProfileController::class, 'update'])
        ->name('profile.update');
});
