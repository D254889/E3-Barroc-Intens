<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\Machine;
use App\Models\MachineContract;
use Illuminate\Database\Eloquent\Factories\Factory;

class MachineContractFactory extends Factory
{
    protected $model = MachineContract::class;

    public function definition(): array
    {
        return [
            'start_date' => today()->startOfMonth(),
            'end_date' => today()->startOfMonth()->addMonths(12)->subDay(),
            'machine_id' => Machine::factory(),
            'contract_id' => Contract::factory(),
        ];
    }
}
