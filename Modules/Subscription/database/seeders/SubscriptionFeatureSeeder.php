<?php

namespace Modules\Subscription\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Subscription\app\Models\SubscriptionFeature;

class SubscriptionFeatureSeeder extends Seeder
{
    public function run(): void
    {
        $features = [
            ['code' => 'training_sessions', 'name' => 'Training Sessions / month', 'unit' => 'sessions', 'default_limit' => 2, 'sort_order' => 1],
            ['code' => 'resume_review', 'name' => 'Resume Review / month', 'unit' => 'reviews', 'default_limit' => 1, 'sort_order' => 2],
            ['code' => 'linkedin_optimization', 'name' => 'LinkedIn Optimization', 'unit' => null, 'default_limit' => null, 'sort_order' => 3],
            ['code' => 'job_application_support', 'name' => 'Job Application Support', 'unit' => null, 'default_limit' => null, 'sort_order' => 4],
            ['code' => 'community_access', 'name' => 'Community Access', 'unit' => null, 'default_limit' => null, 'sort_order' => 5],
            ['code' => 'mock_interviews', 'name' => 'Mock Interviews / month', 'unit' => 'sessions', 'default_limit' => 2, 'sort_order' => 6],
            ['code' => 'career_mentor', 'name' => 'Personalized Career Mentor', 'unit' => null, 'default_limit' => null, 'sort_order' => 7],
            ['code' => 'priority_support', 'name' => 'Priority Support', 'unit' => null, 'default_limit' => null, 'sort_order' => 8],
        ];

        foreach ($features as $feature) {
            SubscriptionFeature::updateOrCreate(
                ['code' => $feature['code']],
                [
                    'name' => $feature['name'],
                    'description' => null,
                    'unit' => $feature['unit'],
                    'default_limit' => $feature['default_limit'],
                    'sort_order' => $feature['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
