<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Quote;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuoteFactory extends Factory
{
    protected $model = Quote::class;

    public function definition(): array
    {
        return [
            'quote_number' => fake()->unique()->bothify('OFF-########'),
            'quote_date' => today(),
            'valid_until' => today()->addDays(30),
            'subtotal' => '100.00',
            'vat_amount' => '21.00',
            'total_amount' => '121.00',
            'status' => 'accepted',
            'customer_id' => Customer::factory(),
            'employee_id' => Employee::factory(),
        ];
    }
}
