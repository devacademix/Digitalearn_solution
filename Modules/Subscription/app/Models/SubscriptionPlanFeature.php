<?php

namespace Modules\Subscription\app\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class SubscriptionPlanFeature extends Pivot
{
    protected $table = 'subscription_plan_features';

    protected $guarded = ['id'];

    protected $casts = [
        'is_unlimited' => 'boolean',
        'is_enabled' => 'boolean',
        'limit_value' => 'integer',
    ];
}
