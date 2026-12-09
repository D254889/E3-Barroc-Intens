<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\PaymentReminder;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentReminderFactory extends Factory
{
    protected $model = PaymentReminder::class;

    public function definition(): array
    {
        return [
            'reminder_type' => 'first',
            'status' => 'draft',
            'invoice_id' => Invoice::factory(),
        ];
    }
}
