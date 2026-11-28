<?php

use Illuminate\Support\Facades\Route;
use ErpZen\CinetPay\Http\Controllers\CinetPaySettingsController;
use ErpZen\CinetPay\Http\Controllers\CinetPayController;

Route::middleware('web')->group(function () {
    

    // Plan Payment Routes
    Route::post('/payment/cinetpay', [CinetPayController::class, 'planPayWithCinetPay'])->name('payment.cinetpay.store')->middleware('auth');
    Route::get('/payment/cinetpay/status', [CinetPayController::class, 'planGetCinetPayStatus'])->name('payment.cinetpay.status')->middleware('auth');
});

Route::middleware(['web', 'auth', 'verified', 'PlanModuleCheck:CinetPay'])->group(function () {
    // Settings    
    Route::post('/settings/cinetpay', [CinetPaySettingsController::class, 'update'])->name('cinetpay.settings.update');
});
