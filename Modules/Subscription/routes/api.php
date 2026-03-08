<?php

use Illuminate\Support\Facades\Route;
use Modules\Subscription\app\Http\Controllers\StripeWebhookController;

Route::middleware('auth:sanctum')->get('subscription/ping', function () {
    return response()->json(['status' => 'ok']);
});

Route::post('subscription/stripe/webhook', [StripeWebhookController::class, 'handle'])->name('subscription.stripe.webhook');
