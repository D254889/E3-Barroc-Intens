<?php

namespace Database\Factories;

use App\Models\Inspection;
use App\Models\InspectionChecklistItem;
use App\Models\InspectionResult;
use Illuminate\Database\Eloquent\Factories\Factory;

class InspectionResultFactory extends Factory
{
    protected $model = InspectionResult::class;

    public function definition(): array
    {
        return [
            'passed' => true,
            'remarks' => 'Geen lekkage',
            'inspection_id' => Inspection::factory(),
            'checklist_item_id' => InspectionChecklistItem::factory(),
        ];
    }
}
