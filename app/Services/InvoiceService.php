<?php

namespace App\Services;

use App\Enums\ContractStatus;
use App\Enums\InvoiceStatus;
use App\Models\Contract;
use App\Models\Invoice;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    public function createMonthlyInvoice(
        Contract $contract,
        string $invoiceNumber,
        string $invoiceDate,
        string $vatPercentage = '21.00',
        int $paymentTermDays = 30
    ): Invoice {
        return DB::transaction(function () use (
            $contract,
            $invoiceNumber,
            $invoiceDate,
            $vatPercentage,
            $paymentTermDays
        ) {
            $contract = Contract::query()
                ->lockForUpdate()
                ->findOrFail($contract->getKey());

            $date = Carbon::parse($invoiceDate)
                ->startOfDay();

            if ($contract->status !== ContractStatus::ACTIVE) {
                throw new \LogicException(
                    'Het contract moet actief zijn.'
                );
            }

            if ($contract->payment_frequency !== 'monthly') {
                throw new \LogicException(
                    'Dit contract wordt niet maandelijks gefactureerd.'
                );
            }

            if (
                $contract->monthly_amount === null
                || bccomp($contract->monthly_amount, '0', 2) < 0
            ) {
                throw new \LogicException(
                    'Ongeldig maandbedrag.'
                );
            }

            if ($paymentTermDays < 0) {
                throw new \InvalidArgumentException(
                    'Ongeldige betaaltermijn.'
                );
            }

            if (
                $date->lt($contract->start_date)
                || (
                    $contract->end_date
                    && $date->gt($contract->end_date)
                )
            ) {
                throw new \LogicException(
                    'De factuurdatum valt buiten de contractduur.'
                );
            }

            $alreadyInvoiced = $contract->invoices()
                ->where('status', '!=', InvoiceStatus::CANCELLED->value)
                ->whereBetween('invoice_date', [
                    $date->copy()->startOfMonth()->toDateString(),
                    $date->copy()->endOfMonth()->toDateString(),
                ])
                ->exists();

            if ($alreadyInvoiced) {
                throw new \LogicException(
                    'Er bestaat al een factuur voor deze maand.'
                );
            }

            $isFirstInvoice = !$contract->invoices()
                ->where('status', '!=', InvoiceStatus::CANCELLED->value)
                ->exists();

            $invoice = $contract->invoices()->create([
                'invoice_number' => $invoiceNumber,

                'invoice_date' => $date->toDateString(),

                'due_date' => $date->copy()
                    ->addDays($paymentTermDays)
                    ->toDateString(),

                'subtotal' => '0.00',

                'vat_amount' => '0.00',

                'total_amount' => '0.00',

                'status' => InvoiceStatus::DRAFT,
            ]);

            $invoice->lines()->create([
                'description' => 'Maandelijkse lease '
                    . $date->format('Y-m'),

                'quantity' => '1.00',

                'unit_price' => $contract->monthly_amount,

                'vat_percentage' => $vatPercentage,
            ]);

            if (
                $isFirstInvoice
                && bccomp(
                    $contract->installation_cost ?? '0.00',
                    '0.00',
                    2
                ) > 0
            ) {
                $invoice->lines()->create([
                    'description' => 'Eenmalige installatiekosten',

                    'quantity' => '1.00',

                    'unit_price' => $contract->installation_cost,

                    'vat_percentage' => $vatPercentage,
                ]);
            }

            $invoice->recalculateTotals();

            return $invoice->refresh();
        });
    }
}
