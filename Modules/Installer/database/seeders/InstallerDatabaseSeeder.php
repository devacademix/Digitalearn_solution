<?php

namespace Modules\Installer\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Installer\app\Models\Configuration;

class InstallerDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Configuration::updateOrCreate(
            ['config' => 'setup_complete'],
            ['value' => 1]
        );

        Configuration::updateOrCreate(
            ['config' => 'setup_stage'],
            ['value' => 5]
        );
    }
}
