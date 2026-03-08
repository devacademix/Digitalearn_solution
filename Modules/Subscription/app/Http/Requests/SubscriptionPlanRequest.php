<?php

namespace Modules\Subscription\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubscriptionPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $planId = $this->route('subscription_plan');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:subscription_plans,slug,' . $planId],
            'description' => ['nullable', 'string'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'yearly_price' => ['nullable', 'numeric', 'min:0'],
            'currency_code' => ['required', 'string', 'max:10'],
            'trial_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'color' => ['nullable', 'string', 'max:30'],
            'badge_text' => ['nullable', 'string', 'max:100'],
            'is_active' => ['required', 'boolean'],
            'is_popular' => ['required', 'boolean'],
            'features' => ['nullable', 'array'],
            'features.*.id' => ['required_with:features', 'integer', 'exists:subscription_features,id'],
            'features.*.is_enabled' => ['nullable', 'boolean'],
            'features.*.is_unlimited' => ['nullable', 'boolean'],
            'features.*.limit_value' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
