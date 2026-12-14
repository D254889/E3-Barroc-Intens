<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class AddressFactory extends Factory
{
    protected $model = Address::class;

    public function definition(): array
    {
        return [
            'address_type' => 'delivery',
            'street' => fake()->streetName(),
            'house_number' => '12',
            'postal_code' => '1234 AB',
            'city' => 'Bergen op Zoom',
            'country' => 'Nederland',
            'is_default' => true,
            'customer_id' => Customer::factory(),
        ];
    }
}
