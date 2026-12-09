<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderLine;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseOrderLineFactory extends Factory
{
    protected $model = PurchaseOrderLine::class;

    public function definition(): array
    {
        return [
            'quantity' => 10,
            'received_quantity' => 0,
            'unit_price' => '50.00',
            'line_total' => '500.00',
            'purchase_order_id' => PurchaseOrder::factory(),
            'product_id' => Product::factory(),
        ];
    }
}
