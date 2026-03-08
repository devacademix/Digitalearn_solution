<?php

namespace Modules\CertificateBuilder\database\seeders;

use Illuminate\Database\Seeder;

class CertificateBuilderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $certificate_builder_items = [
            [
                'id' => 1,
                'element_id' => 'title',
                'x_position' => '326.99993896484375',
                'y_position' => '208',
                'created_at' => null,
                'updated_at' => '2024-05-16 05:00:14',
            ],
            [
                'id' => 2,
                'element_id' => 'sub_title',
                'x_position' => '377.00006103515625',
                'y_position' => '249',
                'created_at' => null,
                'updated_at' => '2024-05-16 10:05:19',
            ],
            [
                'id' => 3,
                'element_id' => 'description',
                'x_position' => '25',
                'y_position' => '306',
                'created_at' => null,
                'updated_at' => '2024-05-16 10:45:02',
            ],
            [
                'id' => 4,
                'element_id' => 'signature',
                'x_position' => '401',
                'y_position' => '412.99998474121094',
                'created_at' => null,
                'updated_at' => '2024-05-16 10:14:05',
            ],
        ];

        foreach ($certificate_builder_items as $item) {
            \DB::table('certificate_builder_items')->updateOrInsert(
                ['id' => $item['id']],
                [
                    'element_id' => $item['element_id'],
                    'x_position' => $item['x_position'],
                    'y_position' => $item['y_position'],
                    'created_at' => $item['created_at'],
                    'updated_at' => $item['updated_at'],
                ]
            );
        }
    }
}
