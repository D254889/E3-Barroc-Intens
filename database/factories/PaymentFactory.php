<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'amount' => '50.00',
            'payment_method' => 'bank_transfer',
            'status' => 'completed',
            'payment_date' => now(),
            'invoice_id' => Invoice::factory(),
        ];
    }
}
