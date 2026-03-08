<?php

use Illuminate\Support\Facades\Route;
use Modules\Subscription\app\Http\Controllers\Frontend\SubscriptionController;
use Modules\Subscription\app\Http\Controllers\Admin\SubscriptionFeatureController;
use Modules\Subscription\app\Http\Controllers\Admin\SubscriptionPlanController;

Route::middleware(['auth:admin', 'translation'])
    ->name('admin.')
    ->prefix('admin')
    ->group(function () {
        Route::resource('subscription-plans', SubscriptionPlanController::class)->except(['show'])->names('subscription-plans');
        Route::put('subscription-plans/status-update/{id}', [SubscriptionPlanController::class, 'statusUpdate'])->name('subscription-plans.status-update');

        Route::resource('subscription-features', SubscriptionFeatureController::class)->except(['show'])->names('subscription-features');
        Route::put('subscription-features/status-update/{id}', [SubscriptionFeatureController::class, 'statusUpdate'])->name('subscription-features.status-update');
    });

Route::controller(SubscriptionController::class)->group(function () {
    Route::get('subscription/plans', 'pricing')->name('subscription.pricing');
    Route::get('subscription/success', 'success')->middleware(['auth', 'verified'])->name('subscription.success');
    Route::post('subscription/subscribe/stripe', 'subscribeStripe')->middleware(['auth', 'verified'])->name('subscription.subscribe.stripe');
    Route::post('subscription/subscribe/paypal', 'subscribePaypal')->middleware(['auth', 'verified'])->name('subscription.subscribe.paypal');
    Route::get('subscription/subscribe/paypal/success', 'paypalSuccess')->middleware(['auth', 'verified'])->name('subscription.paypal.success');
    Route::post('subscription/subscribe/razorpay', 'subscribeRazorpay')->middleware(['auth', 'verified'])->name('subscription.subscribe.razorpay');
    Route::post('subscription/subscribe/razorpay/success', 'razorpaySuccess')->middleware(['auth', 'verified'])->name('subscription.razorpay.success');
    Route::get('student/subscription', 'mySubscription')->middleware(['auth', 'verified'])->name('student.subscription');
    Route::post('student/subscription/cancel', 'cancel')->middleware(['auth', 'verified'])->name('student.subscription.cancel');
});
