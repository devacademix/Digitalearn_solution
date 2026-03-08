<?php

namespace Modules\Subscription\database\seeders;

use Illuminate\Database\Seeder;

class SubscriptionDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SubscriptionFeatureSeeder::class,
            SubscriptionPlanSeeder::class,
        ]);
    }
}
