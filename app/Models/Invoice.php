<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory;
    
    protected $table = 'invoices';

    protected $primaryKey = 'invoice_id';

    const UPDATED_AT = null;

    protected $fillable = [
        'contract_id',
        'invoice_number',
        'invoice_date',
        'due_date',
        'subtotal',
        'vat_amount',
        'total_amount',
        'status',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'status' => InvoiceStatus::class,
        'created_at' => 'datetime',
    ];

    public function contract(): BelongsTo
    {
        return $this->belongsTo(
            Contract::class,
            'contract_id',
            'contract_id'
        );
    }

    public function lines(): HasMany
    {
        return $this->hasMany(
            InvoiceLine::class,
            'invoice_id',
            'invoice_id'
        );
    }

    public function payments(): HasMany
    {
        return $this->hasMany(
            Payment::class,
            'invoice_id',
            'invoice_id'
        );
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(
            PaymentReminder::class,
            'invoice_id',
            'invoice_id'
        );
    }


    public function recalculateTotals(): void
    {
        if ($this->status !== InvoiceStatus::DRAFT) {
            throw new \LogicException(
                'Alleen conceptfacturen mogen worden herberekend.'
            );
        }

        $subtotal = '0.00';
        $vatAmount = '0.00';

        foreach ($this->lines()->get() as $line) {
            $subtotal = bcadd(
                $subtotal,
                $line->line_total,
                2
            );

            $vatAmount = bcadd(
                $vatAmount,
                $line->vatAmount(),
                2
            );
        }

        $this->update([
            'subtotal' => $subtotal,

            'vat_amount' => $vatAmount,

            'total_amount' => bcadd(
                $subtotal,
                $vatAmount,
                2
            ),
        ]);
    }


    public function paidAmount(): string
    {
        $amount = $this->payments()
            ->where(
                'status',
                PaymentStatus::COMPLETED->value
            )
            ->sum('amount');

        return bcadd(
            (string) $amount,
            '0.00',
            2
        );
    }

    public function outstandingAmount(): string
    {
        $outstanding = bcsub(
            $this->total_amount,
            $this->paidAmount(),
            2
        );

        return bccomp($outstanding, '0.00', 2) < 0
            ? '0.00'
            : $outstanding;
    }


    public function overpaidAmount(): string
    {
        $overpaid = bcsub(
            $this->paidAmount(),
            $this->total_amount,
            2
        );

        return bccomp($overpaid, '0.00', 2) > 0
            ? $overpaid
            : '0.00';
    }

    public function refreshPaymentStatus(): void
    {
        $this->refresh();

        if (in_array($this->status, [
            InvoiceStatus::DRAFT,
            InvoiceStatus::CANCELLED,
        ], true)) {
            return;
        }

        $paid = $this->paidAmount();

        if (bccomp($paid, $this->total_amount, 2) >= 0) {
            $status = InvoiceStatus::PAID;
        } elseif ($this->due_date->lt(today())) {
            $status = InvoiceStatus::OVERDUE;
        } elseif (bccomp($paid, '0.00', 2) > 0) {
            $status = InvoiceStatus::PARTIALLY_PAID;
        } else {
            $status = InvoiceStatus::SENT;
        }

        $this->update([
            'status' => $status,
        ]);
    }


}
