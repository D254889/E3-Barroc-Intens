<?php

namespace Database\Factories;

use App\Models\CrmNote;
use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class CrmNoteFactory extends Factory
{
    protected $model = CrmNote::class;

    public function definition(): array
    {
        return [
            'note' => 'Klant vraagt informatie over koffieautomaten.',
            'interaction_type' => 'phone',
            'customer_id' => Customer::factory(),
            'employee_id' => Employee::factory(),
        ];
    }
}
