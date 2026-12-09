<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\PurchaseApproval;
use App\Models\PurchaseOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseApprovalFactory extends Factory
{
    protected $model = PurchaseApproval::class;

    public function definition(): array
    {
        return [
            'status' => 'approved',
            'approval_date' => now(),
            'comments' => 'Testgoedkeuring',
            'purchase_order_id' => PurchaseOrder::factory(),
            'employee_id' => Employee::factory(),
        ];
    }
}
