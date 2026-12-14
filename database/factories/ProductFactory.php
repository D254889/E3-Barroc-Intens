<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'sku' => fake()->unique()->bothify('TEST-########'),
            'name' => 'Testproduct',
            'product_type' => 'accessory',
            'purchase_price' => '50.00',
            'sales_price' => '100.00',
        ];
    }
}
