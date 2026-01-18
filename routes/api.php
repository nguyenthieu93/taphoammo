<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api;

Route::group(['prefix' => 'v1'], function () {
    Route::prefix('internal')->group(function () {
        Route::post('/deposit-callback', [Api\WalletController::class, 'callbackDepositBankMate']);
        Route::post('/deposit-callback-cryptomus', [Api\WalletController::class, 'callbackCryptoMus']);

    });
});