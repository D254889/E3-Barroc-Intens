<?php

namespace Database\Factories;

use App\Models\CoffeeShipment;
use App\Models\CoffeeType;
use App\Models\Contract;
use Illuminate\Database\Eloquent\Factories\Factory;

class CoffeeShipmentFactory extends Factory
{
    protected $model = CoffeeShipment::class;

    public function definition(): array
    {
        return [
            'quantity_kg' => '10.00',
            'status' => 'planned',
            'contract_id' => Contract::factory(),
            'coffee_type_id' => CoffeeType::factory(),
        ];
    }
}
