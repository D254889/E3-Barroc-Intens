<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Machine;
use App\Models\MaintenanceSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaintenanceScheduleFactory extends Factory
{
    protected $model = MaintenanceSchedule::class;

    public function definition(): array
    {
        return [
            'schedule_type' => 'maintenance',
            'scheduled_start' => now()->addDay()->setTime(10, 0),
            'scheduled_end' => now()->addDay()->setTime(12, 0),
            'machine_id' => Machine::factory(),
            'planner_id' => Employee::factory(),
        ];
    }
}
