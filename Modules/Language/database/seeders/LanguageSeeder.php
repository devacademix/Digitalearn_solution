<?php

namespace Modules\Language\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Language\app\Models\Language;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Language::updateOrCreate(
            ['name' => 'English'],
            [
                'code' => 'en',
                'is_default' => true,
                'direction' => 'ltr',
            ]
        );

        Language::updateOrCreate(
            ['name' => 'Hindi'],
            [
                'code' => 'hi',
                'is_default' => false,
                'direction' => 'ltr',
            ]
        );

        Language::updateOrCreate(
            ['name' => 'Arabic'],
            [
                'code' => 'ar',
                'is_default' => false,
                'direction' => 'rtl',
            ]
        );
    }
}
