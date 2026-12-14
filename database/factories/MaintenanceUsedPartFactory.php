<?php

namespace Database\Factories;

use App\Models\MaintenanceUsedPart;
use App\Models\ServiceTicket;
use App\Models\SparePart;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaintenanceUsedPartFactory extends Factory
{
    protected $model = MaintenanceUsedPart::class;

    public function definition(): array
    {
        return [
            'quantity' => 1,
            'remarks' => 'Testfilter vervangen',
            'spare_part_id' => SparePart::factory(),
            'ticket_id' => ServiceTicket::factory(),
        ];
    }
}
