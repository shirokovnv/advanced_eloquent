<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;

class DemoTwoSeeder extends Seeder
{
    public function run(): void
    {
        $organizations = [
            [
                'id' => 1,
                'name' => 'OTUS'
            ],
            [
                'id' => 2,
                'name' => 'Yandex'
            ],
            [
                'id' => 3,
                'name' => '2GIS'
            ]
        ];

        Organization::query()->insert($organizations);
    }
}
