<?php

namespace Database\Factories;

use App\Models\Inventory;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockMovementFactory extends Factory
{
    protected $model = StockMovement::class;

    public function definition(): array
    {
        return [
            'movement_type' => 'stock_in',
            'quantity' => 100,
            'description' => 'Beginvoorraad',
            'inventory_id' => Inventory::factory(),
        ];
    }
}
