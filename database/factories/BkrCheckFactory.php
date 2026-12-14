<?php

namespace Database\Factories;

use App\Models\BkrCheck;
use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class BkrCheckFactory extends Factory
{
    protected $model = BkrCheck::class;

    public function definition(): array
    {
        return [
            'result' => 'positive',
            'remarks' => 'Fictieve controle, geen echte BKR-gegevens',
            'customer_id' => Customer::factory(),
            'employee_id' => Employee::factory(),
        ];
    }
}
