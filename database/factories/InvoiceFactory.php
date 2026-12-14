<?php

namespace Database\Factories;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'invoice_number' => fake()->unique()->bothify('FAC-########'),
            'invoice_date' => today(),
            'due_date' => today()->addDays(30),
            'subtotal' => '100.00',
            'vat_amount' => '21.00',
            'total_amount' => '121.00',
            'status' => 'partially_paid',
        ];
    }
}
