<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Quote;
use App\Models\QuoteLine;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuoteLineFactory extends Factory
{
    protected $model = QuoteLine::class;

    public function definition(): array
    {
        return [
            'quantity' => '1.00',
            'unit_price' => '100.00',
            'line_total' => '100.00',
            'description' => 'Testproduct',
            'quote_id' => Quote::factory(),
            'product_id' => Product::factory(),
        ];
    }
}
