<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceLine extends Model
{
    use HasFactory;
    
    protected $table = 'invoice_lines';

    protected $primaryKey = 'invoice_line_id';

    public $timestamps = false;

    protected $fillable = [
        'invoice_id',
        'product_id',
        'description',
        'quantity',
        'unit_price',
        'vat_percentage',
        'line_total',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'vat_percentage' => 'decimal:2',
        'line_total' => 'decimal:2',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(
            Invoice::class,
            'invoice_id',
            'invoice_id'
        );
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(
            Product::class,
            'product_id',
            'product_id'
        );
    }


    protected static function booted(): void
    {
        static::saving(function (InvoiceLine $line) {
            if (
                $line->quantity === null
                || bccomp($line->quantity, '0', 2) <= 0
            ) {
                throw new \InvalidArgumentException(
                    'De hoeveelheid moet groter zijn dan nul.'
                );
            }

            if (
                $line->unit_price === null
                || bccomp($line->unit_price, '0', 2) < 0
            ) {
                throw new \InvalidArgumentException(
                    'Ongeldige eenheidsprijs.'
                );
            }

            if (
                $line->vat_percentage !== null
                && (
                    bccomp($line->vat_percentage, '0', 2) < 0
                    || bccomp($line->vat_percentage, '100', 2) > 0
                )
            ) {
                throw new \InvalidArgumentException(
                    'Ongeldig btw-percentage.'
                );
            }

            $rawTotal = bcmul(
                $line->quantity,
                $line->unit_price,
                4
            );

            $line->line_total = bcadd(
                $rawTotal,
                '0.005',
                2
            );
        });
    }

    public function vatAmount(): string
    {
        if ($this->vat_percentage === null) {
            throw new \LogicException(
                'Het btw-percentage is niet ingevuld.'
            );
        }

        $multiplier = bcdiv(
            $this->vat_percentage,
            '100',
            4
        );

        $rawVat = bcmul(
            $this->line_total,
            $multiplier,
            6
        );

        return bcadd(
            $rawVat,
            '0.005',
            2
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



}
