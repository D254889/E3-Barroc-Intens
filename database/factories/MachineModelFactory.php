<?php

namespace Database\Factories;

use App\Models\MachineModel;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class MachineModelFactory extends Factory
{
    protected $model = MachineModel::class;

    public function definition(): array
    {
        return [
            'model_code' => fake()->unique()->bothify('MODEL-######'),
            'has_grinder' => true,
            'maintenance_interval_months' => 6,
            'product_id' => Product::factory()->state(['product_type' => 'machine']),
        ];
    }
}
