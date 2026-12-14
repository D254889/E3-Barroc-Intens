<?php

namespace Database\Factories;

use App\Models\Delivery;
use App\Models\DeliveryLine;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeliveryLineFactory extends Factory
{
    protected $model = DeliveryLine::class;

    public function definition(): array
    {
        return [
            'quantity' => 1,
            'delivered_quantity' => 1,
            'delivery_id' => Delivery::factory(),
            'product_id' => Product::factory(),
        ];
    }
}
