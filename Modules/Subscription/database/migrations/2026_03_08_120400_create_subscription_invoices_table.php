<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Subscription\app\Models\UserSubscription;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subscription_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(UserSubscription::class, 'user_subscription_id')->constrained('user_subscriptions')->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('currency_code', 10)->default('USD');
            $table->string('status', 30)->default('pending');
            $table->string('gateway_txn_id')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_invoices');
    }
};
