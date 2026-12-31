<?php

use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('webhooks')->group(function () {
    Route::post('/midtrans', [WebhookController::class, 'midtrans'])->name('webhooks.midtrans');
    Route::post('/xendit', [WebhookController::class, 'xendit'])->name('webhooks.xendit');
});
