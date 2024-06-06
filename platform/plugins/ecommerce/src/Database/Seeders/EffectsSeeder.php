<?php

namespace Botble\Ecommerce\Database\Seeders;

use Botble\Base\Supports\BaseSeeder;
use Botble\Ecommerce\Models\ProductEffects;

class EffectsSeeder extends BaseSeeder
{
    public function run(): void
    {
        ProductEffects::query()->truncate();

        $currencies = [
            [
                'name' => 'Happy',
                'description' => 'Happy Description',
                'status' => 'published',
            ],
            [
                'name' => 'Balanced',
                'description' => 'Balanced Description',
                'status' => 'published',
            ],
            [
                'name' => 'Focused',
                'description' => 'Focused Description',
                'status' => 'published',
            ],
            [
                'name' => 'Relaxed',
                'description' => 'Relaxed Description',
                'status' => 'published',
            ],
            [
                'name' => 'Euphoric',
                'description' => 'Euphoric Description',
                'status' => 'published',
            ],
        ];

        foreach ($currencies as $currency) {
            ProductEffects::query()->create($currency);
        }
    }
}
