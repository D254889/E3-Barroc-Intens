<?php

namespace App\Console\Commands;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Illuminate\Console\Command;

class UpdateInvoiceStatuses extends Command
{
    protected $signature = 'invoices:update-statuses';

    protected $description =
        'Werk de betaalstatussen van facturen bij';

    public function handle(): int
    {
        $count = 0;

        Invoice::whereIn('status', [
            InvoiceStatus::SENT->value,
            InvoiceStatus::PARTIALLY_PAID->value,
            InvoiceStatus::OVERDUE->value,
            InvoiceStatus::PAID->value,
        ])->chunkById(
            100,
            function ($invoices) use (&$count) {
                foreach ($invoices as $invoice) {
                    $invoice->refreshPaymentStatus();

                    $count++;
                }
            },
            'invoice_id'
        );

        $this->info(
            "{$count} facturen gecontroleerd."
        );

        return self::SUCCESS;
    }
}
