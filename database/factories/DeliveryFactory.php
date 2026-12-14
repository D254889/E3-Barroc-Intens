<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Delivery;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeliveryFactory extends Factory
{
    protected $model = Delivery::class;

    public function definition(): array
    {
        return [
            'delivery_number' => fake()->unique()->bothify('DEL-########'),
            'delivery_date' => now(),
            'status' => 'delivered',
            'customer_id' => Customer::factory(),
        ];
    }
}
