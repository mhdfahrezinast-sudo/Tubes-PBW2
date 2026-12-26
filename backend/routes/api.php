<?php

use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DestinationController;
use App\Http\Controllers\Api\MidtransPaymentController;
use App\Http\Controllers\Api\VehicleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Webhook Midtrans (publik, tanpa api.key)
|--------------------------------------------------------------------------
| Midtrans tidak mengirim header X-API-KEY. Keamanannya berasal dari
| verifikasi signature_key di dalam controller.
*/
Route::post('midtrans/notification', [MidtransPaymentController::class, 'handleNotification']);

/*
|--------------------------------------------------------------------------
| Endpoint internal (wajib api.key, dipanggil dari Frontend)
|--------------------------------------------------------------------------
*/
Route::middleware('api.key')->group(function () {

    // Kategori dan destinasi
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('destinations', DestinationController::class);

    // Kendaraan rental
    Route::get('destinations/{destinationId}/vehicles', [VehicleController::class, 'byDestination']);
    Route::apiResource('vehicles', VehicleController::class);

    // Booking tiket
    Route::get('bookings', [BookingController::class, 'index']);
    Route::get('bookings/{id}', [BookingController::class, 'show']);
    Route::post('bookings', [BookingController::class, 'store']);
    Route::get('owner/bookings', [BookingController::class, 'ownerIndex']);

    // Pembayaran booking (Midtrans)
    Route::post('bookings/{id}/pay', [MidtransPaymentController::class, 'pay']);
    Route::post('bookings/{id}/sync-payment', [MidtransPaymentController::class, 'sync']);
    
});