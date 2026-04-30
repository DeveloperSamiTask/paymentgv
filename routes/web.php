<?php

use App\Http\Controllers\VisanetTestController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', [VisanetTestController::class, 'index'])->name('visanet.test.index');
Route::post('/visanet/test', [VisanetTestController::class, 'create'])->name('visanet.test.create');
Route::post('/visanet/test/response', [VisanetTestController::class, 'response'])->name('visanet.test.response');
Route::get('/checkout/{orderId}', [VisanetTestController::class, 'checkoutByOrder'])
    ->whereNumber('orderId')
    ->middleware('throttle:payment-checkout')
    ->name('visanet.order.checkout');
Route::post('/checkout/{orderId}/finalize', [VisanetTestController::class, 'finalizeOrder'])
    ->whereNumber('orderId')
    ->middleware('throttle:payment-checkout')
    ->name('visanet.order.finalize');

// ⚠️ RUTA TEMPORAL DE PRUEBA - ELIMINAR EN PRODUCCIÓN
Route::get('/test-mail/{email}', function (string $email) {
    try {
        Mail::raw('✅ Correo de prueba desde PaymentGV - La Granja Villa. Si recibes esto, el SMTP está funcionando correctamente.', function ($message) use ($email) {
            $message->to($email)->subject('Prueba de correo - PaymentGV');
        });
        return response()->json([
            'status' => 'ok',
            'message' => "Correo enviado a {$email}",
            'mailer' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
        ], 500);
    }
})->name('test.mail');
