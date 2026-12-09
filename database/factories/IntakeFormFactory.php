<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\IntakeForm;
use Illuminate\Database\Eloquent\Factories\Factory;

class IntakeFormFactory extends Factory
{
    protected $model = IntakeForm::class;

    public function definition(): array
    {
        return [
            'requirements' => 'Een koffiemachine op kantoor',
            'expected_machine_quantity' => 1,
            'status' => 'completed',
            'customer_id' => Customer::factory(),
            'employee_id' => Employee::factory(),
        ];
    }
}
