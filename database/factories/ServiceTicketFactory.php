<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Machine;
use App\Models\ServiceTicket;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceTicketFactory extends Factory
{
    protected $model = ServiceTicket::class;

    public function definition(): array
    {
        return [
            'initial_report' => 'Machine geeft storing',
            'fault_code' => 'TEST-01',
            'problem_description' => 'Waterfilter controleren',
            'machine_id' => Machine::factory(),
            'customer_id' => fn (array $attributes) => Machine::findOrFail($attributes['machine_id'])->customer_id,
        ];
    }
}
