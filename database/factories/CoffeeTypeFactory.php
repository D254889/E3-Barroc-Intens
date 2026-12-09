<?php

namespace Database\Factories;

use App\Models\CoffeeType;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class CoffeeTypeFactory extends Factory
{
    protected $model = CoffeeType::class;

    public function definition(): array
    {
        return [
            'origin' => 'Colombia',
            'roast_description' => 'Medium roast',
            'price_per_kg' => '20.00',
            'product_id' => Product::factory()->state(['product_type' => 'coffee']),
        ];
    }
}
