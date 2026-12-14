<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContractFactory extends Factory
{
    protected $model = Contract::class;

    public function definition(): array
    {
        return [
            'contract_number' => fake()->unique()->bothify('CON-########'),
            'start_date' => today()->startOfMonth(),
            'end_date' => today()->startOfMonth()->addMonths(12)->subDay(),
            'contract_duration_months' => 12,
            'payment_frequency' => 'monthly',
            'notice_period_months' => 1,
            'monthly_amount' => '100.00',
            'installation_cost' => '0.00',
            'status' => 'active',
            'signed_at' => now(),
            'customer_id' => Customer::factory(),
        ];
    }
}
