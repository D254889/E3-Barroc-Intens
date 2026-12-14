<?php

namespace Database\Factories;

use App\Models\Machine;
use App\Models\MachineNotification;
use Illuminate\Database\Eloquent\Factories\Factory;

class MachineNotificationFactory extends Factory
{
    protected $model = MachineNotification::class;

    public function definition(): array
    {
        return [
            'notification_type' => 'maintenance',
            'message' => 'Onderhoud gewenst',
            'machine_id' => Machine::factory(),
        ];
    }
}
