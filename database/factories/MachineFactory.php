<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Machine;
use App\Models\MachineModel;
use Illuminate\Database\Eloquent\Factories\Factory;

class MachineFactory extends Factory
{
    protected $model = Machine::class;

    public function definition(): array
    {
        return [
            'serial_number' => fake()->unique()->bothify('SN-########'),
            'installation_date' => today(),
            'status' => 'active',
            'machine_model_id' => MachineModel::factory(),
            'customer_id' => Customer::factory(),
        ];
    }
}
