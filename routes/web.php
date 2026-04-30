<?php

use App\Http\Controllers\VisanetTestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('https://www.lagranjavilla.com');
});

// Rutas de test de Visanet (solo entorno local)
if (app()->environment('local')) {
    Route::get('/visanet/test', [VisanetTestController::class, 'index'])->name('visanet.test.index');
    Route::post('/visanet/test', [VisanetTestController::class, 'create'])->name('visanet.test.create');
    Route::post('/visanet/test/response', [VisanetTestController::class, 'response'])->name('visanet.test.response');
}
Route::get('/checkout/{orderId}', [VisanetTestController::class, 'checkoutByOrder'])
    ->whereNumber('orderId')
    ->middleware('throttle:payment-checkout')
    ->name('visanet.order.checkout');
Route::post('/checkout/{orderId}/finalize', [VisanetTestController::class, 'finalizeOrder'])
    ->whereNumber('orderId')
    ->middleware('throttle:payment-checkout')
    ->name('visanet.order.finalize');

