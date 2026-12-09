<?php

namespace Database\Factories;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryFactory extends Factory
{
    protected $model = Inventory::class;

    public function definition(): array
    {
        return [
            'quantity' => 100,
            'minimum_stock' => 10,
            'warehouse_id' => Warehouse::factory(),
            'product_id' => Product::factory(),
        ];
    }
}
