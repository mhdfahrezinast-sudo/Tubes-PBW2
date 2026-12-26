<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\VehicleController as AdminVehicleController;
use App\Http\Controllers\Admin\OwnerApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DestinationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [DestinationController::class, 'home'])->name('home');
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{slug}', [DestinationController::class, 'detail'])->name('destinations.detail');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/daftar-mitra', [AuthController::class, 'showOwnerRegister'])->name('register.owner');
Route::post('/daftar-mitra', [AuthController::class, 'registerOwner'])->name('register.owner.process');

/*
|--------------------------------------------------------------------------
| Booking tiket (user login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/destinations/{slug}/booking', [BookingController::class, 'create'])->name('bookings.create');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{id}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{id}/pay', [BookingController::class, 'pay'])->name('bookings.pay');
    Route::post('/bookings/{id}/sync', [BookingController::class, 'sync'])->name('bookings.sync');
});

/*
|--------------------------------------------------------------------------
| Area admin dan pemilik wisata
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // dashboard: admin dan pemilik wisata
    Route::middleware('can:kelola-destinasi')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('destinations', AdminDestinationController::class)->except(['show']);
        Route::resource('vehicles', AdminVehicleController::class)->except(['show']);
        Route::get('/orders', [BookingController::class, 'ownerIndex'])->name('orders.index');
    });

    // kategori: khusus admin
    Route::middleware('can:kelola-kategori')->group(function () {
    Route::resource('categories', AdminCategoryController::class)->except(['show']);

    Route::get('/owners', [OwnerApplicationController::class, 'index'])->name('owners.index');
    Route::post('/owners/{user}/approve', [OwnerApplicationController::class, 'approve'])->name('owners.approve');
    Route::post('/owners/{user}/reject', [OwnerApplicationController::class, 'reject'])->name('owners.reject');
});
});