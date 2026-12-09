<?php

namespace Database\Factories;

use App\Models\InspectionChecklistItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class InspectionChecklistItemFactory extends Factory
{
    protected $model = InspectionChecklistItem::class;

    public function definition(): array
    {
        return [
            'description' => 'Controle op lekkages',
        ];
    }
}
