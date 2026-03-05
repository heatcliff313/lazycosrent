<?php
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\BookingAdminController;
Route::get('/', function () {
    return view('home');
});
// use App\Http\Controllers\KatalogController;

// Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
// Route::get('/katalog/{id}', [KatalogController::class, 'show'])->name('katalog.show');

use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');


Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');

});

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

    use App\Http\Controllers\Admin\KatalogController;

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function ()
     {
Route::resource('katalog', KatalogController::class);    
Route::get('/penyewaan', [BookingAdminController::class, 'index'])
            ->name('penyewaan.index');

        Route::get('/penyewaan/{booking}', [BookingAdminController::class, 'show'])
            ->name('penyewaan.show');

        Route::patch('/penyewaan/{booking}/approve', 
            [BookingAdminController::class, 'approve'])
            ->name('penyewaan.approve');

        Route::patch('/penyewaan/{booking}/reject', 
            [BookingAdminController::class, 'reject'])
            ->name('penyewaan.reject');

});

use App\Http\Controllers\KatalogPublicController;

Route::get('/katalog', [KatalogPublicController::class, 'index'])
    ->name('katalog.public');
Route::get('/katalog/{id}', [KatalogPublicController::class, 'show'])
    ->name('katalog.show');

Route::middleware(['auth'])->group(function () {

    Route::get('/booking/{katalog}', [BookingController::class, 'create'])
        ->name('booking.create');

    Route::post('/booking/{katalog}', [BookingController::class, 'store'])
        ->name('booking.store');
        Route::get('/booking/{katalog}/blocked-dates', 
    [BookingController::class, 'blockedDates']);

});

// route untuk resert password

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])
    ->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])
    ->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'store'])
    ->name('password.update');

// profile controler
use App\Http\Controllers\ProfileController;

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class,'index'])
        ->name('profile.index');

    Route::post('/profile/update', [ProfileController::class,'update'])
        ->name('profile.update');

});