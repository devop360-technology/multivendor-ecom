<?php

namespace Botble\Ecommerce\Database\Seeders;

use Botble\Base\Supports\BaseSeeder;
use Botble\Ecommerce\Models\Genetics;

class GeneticsSeeder extends BaseSeeder
{
    public function run(): void
    {
        Genetics::query()->truncate();

        $currencies = [
            [
                'name' => 'Hybrid',
                'description' => 'HYBRID Description',
                'status' => 'published',
            ],
            [
                'name' => 'SATIVA',
                'description' => 'SATIVA Description',
                'status' => 'published',
            ],
            [
                'name' => 'INDICA',
                'description' => 'INDICA Description',
                'status' => 'published',
            ],
        ];

        foreach ($currencies as $currency) {
            Genetics::query()->create($currency);
        }
    }
}
