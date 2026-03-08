<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Subscription\app\Models\SubscriptionFeature;
use Modules\Subscription\app\Models\SubscriptionPlan;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subscription_plan_features', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(SubscriptionPlan::class, 'plan_id')->constrained('subscription_plans')->cascadeOnDelete();
            $table->foreignIdFor(SubscriptionFeature::class, 'feature_id')->constrained('subscription_features')->cascadeOnDelete();
            $table->unsignedInteger('limit_value')->nullable();
            $table->boolean('is_unlimited')->default(false);
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();

            $table->unique(['plan_id', 'feature_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plan_features');
    }
};
