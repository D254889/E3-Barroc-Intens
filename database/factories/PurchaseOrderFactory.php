<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseOrderFactory extends Factory
{
    protected $model = PurchaseOrder::class;

    public function definition(): array
    {
        return [
            'order_number' => fake()->unique()->bothify('PO-########'),
            'order_date' => today(),
            'expected_delivery_date' => today()->addDays(7),
            'total_amount' => '500.00',
            'status' => 'ordered',
            'supplier_id' => Supplier::factory(),
            'employee_id' => Employee::factory(),
        ];
    }
}
