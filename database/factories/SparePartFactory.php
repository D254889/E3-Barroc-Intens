<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\SparePart;
use Illuminate\Database\Eloquent\Factories\Factory;

class SparePartFactory extends Factory
{
    protected $model = SparePart::class;

    public function definition(): array
    {
        return [
            'part_description' => 'Waterfilter',
            'product_id' => Product::factory()->state(['product_type' => 'spare_part']),
        ];
    }
}
