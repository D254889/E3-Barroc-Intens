<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\InvoiceLine;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceLineFactory extends Factory
{
    protected $model = InvoiceLine::class;

    public function definition(): array
    {
        return [
            'description' => 'Maandelijkse huur',
            'quantity' => '1.00',
            'unit_price' => '100.00',
            'vat_percentage' => '21.00',
            'line_total' => '100.00',
            'invoice_id' => Invoice::factory(),
        ];
    }
}
