<?php

namespace Modules\Subscription\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Subscription\app\Models\SubscriptionFeature;
use Modules\Subscription\app\Models\SubscriptionPlan;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'slug' => 'starter',
                'name' => 'Starter',
                'description' => 'Starter plan for early career learners.',
                'monthly_price' => 9,
                'yearly_price' => 90,
                'currency_code' => 'USD',
                'trial_days' => 7,
                'sort_order' => 1,
                'color' => '#2fa36b',
                'is_popular' => false,
                'features' => [
                    'training_sessions' => ['is_enabled' => 1, 'is_unlimited' => 0, 'limit_value' => 2],
                    'resume_review' => ['is_enabled' => 1, 'is_unlimited' => 0, 'limit_value' => 1],
                    'linkedin_optimization' => ['is_enabled' => 1, 'is_unlimited' => 1, 'limit_value' => null],
                    'job_application_support' => ['is_enabled' => 1, 'is_unlimited' => 1, 'limit_value' => null],
                    'community_access' => ['is_enabled' => 1, 'is_unlimited' => 1, 'limit_value' => null],
                ],
            ],
            [
                'slug' => 'professional',
                'name' => 'Professional',
                'description' => 'Best for regular upskilling and interview prep.',
                'monthly_price' => 19,
                'yearly_price' => 190,
                'currency_code' => 'USD',
                'trial_days' => 7,
                'sort_order' => 2,
                'color' => '#3c7be5',
                'is_popular' => true,
                'features' => [
                    'training_sessions' => ['is_enabled' => 1, 'is_unlimited' => 0, 'limit_value' => 6],
                    'resume_review' => ['is_enabled' => 1, 'is_unlimited' => 0, 'limit_value' => 3],
                    'linkedin_optimization' => ['is_enabled' => 1, 'is_unlimited' => 1, 'limit_value' => null],
                    'job_application_support' => ['is_enabled' => 1, 'is_unlimited' => 1, 'limit_value' => null],
                    'community_access' => ['is_enabled' => 1, 'is_unlimited' => 1, 'limit_value' => null],
                    'mock_interviews' => ['is_enabled' => 1, 'is_unlimited' => 0, 'limit_value' => 2],
                ],
            ],
            [
                'slug' => 'career-accelerator',
                'name' => 'Career Accelerator',
                'description' => 'Premium plan with mentor and priority support.',
                'monthly_price' => 39,
                'yearly_price' => 390,
                'currency_code' => 'USD',
                'trial_days' => 7,
                'sort_order' => 3,
                'color' => '#5d51e5',
                'is_popular' => false,
                'features' => [
                    'training_sessions' => ['is_enabled' => 1, 'is_unlimited' => 1, 'limit_value' => null],
                    'resume_review' => ['is_enabled' => 1, 'is_unlimited' => 1, 'limit_value' => null],
                    'linkedin_optimization' => ['is_enabled' => 1, 'is_unlimited' => 1, 'limit_value' => null],
                    'job_application_support' => ['is_enabled' => 1, 'is_unlimited' => 1, 'limit_value' => null],
                    'community_access' => ['is_enabled' => 1, 'is_unlimited' => 1, 'limit_value' => null],
                    'mock_interviews' => ['is_enabled' => 1, 'is_unlimited' => 0, 'limit_value' => 4],
                    'career_mentor' => ['is_enabled' => 1, 'is_unlimited' => 1, 'limit_value' => null],
                    'priority_support' => ['is_enabled' => 1, 'is_unlimited' => 1, 'limit_value' => null],
                ],
            ],
        ];

        foreach ($plans as $item) {
            $plan = SubscriptionPlan::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'monthly_price' => $item['monthly_price'],
                    'yearly_price' => $item['yearly_price'],
                    'currency_code' => $item['currency_code'],
                    'trial_days' => $item['trial_days'],
                    'sort_order' => $item['sort_order'],
                    'color' => $item['color'],
                    'badge_text' => $item['is_popular'] ? 'Most Popular' : null,
                    'is_active' => true,
                    'is_popular' => $item['is_popular'],
                ]
            );

            $syncData = [];
            foreach ($item['features'] as $code => $meta) {
                $feature = SubscriptionFeature::where('code', $code)->first();
                if (!$feature) {
                    continue;
                }

                $syncData[$feature->id] = [
                    'is_enabled' => $meta['is_enabled'],
                    'is_unlimited' => $meta['is_unlimited'],
                    'limit_value' => $meta['limit_value'],
                ];
            }

            $plan->features()->sync($syncData);
        }
    }
}
