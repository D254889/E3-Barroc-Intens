<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Inspection;
use App\Models\Machine;
use Illuminate\Database\Eloquent\Factories\Factory;

class InspectionFactory extends Factory
{
    protected $model = Inspection::class;

    public function definition(): array
    {
        return [
            'status' => 'completed',
            'inspection_date' => now(),
            'checklist_completed' => true,
            'approved' => true,
            'machine_id' => Machine::factory(),
            'employee_id' => Employee::factory(),
        ];
    }
}
