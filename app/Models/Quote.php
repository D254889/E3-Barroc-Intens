<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\QuoteStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quote extends Model
{
    use HasFactory;
    
    protected $table = 'quotes';

    protected $primaryKey = 'quote_id';

    const UPDATED_AT = null;

    protected $fillable = [
        'customer_id',
        'intake_id',
        'employee_id',
        'quote_number',
        'quote_date',
        'valid_until',
        'subtotal',
        'vat_amount',
        'total_amount',
        'status',
    ];

    protected $casts = [
        'quote_date' => 'date',
        'valid_until' => 'date',
        'subtotal' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'status' => QuoteStatus::class,
        'created_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class,
            'customer_id',
            'customer_id'
        );
    }

    public function intakeForm(): BelongsTo
    {
        return $this->belongsTo(
            IntakeForm::class,
            'intake_id',
            'intake_id'
        );
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'employee_id',
            'employee_id'
        );
    }

    public function lines(): HasMany
    {
        return $this->hasMany(
            QuoteLine::class,
            'quote_id',
            'quote_id'
        );
    }

public function recalculateTotals(string $vatRate): void
{
    if (
        !is_numeric($vatRate)
        || bccomp($vatRate, '0', 2) < 0
        || bccomp($vatRate, '100', 2) > 0
    ) {
        throw new \InvalidArgumentException(
            'Ongeldig btw-percentage.'
        );
    }

    $subtotal = (string) $this->lines()
        ->sum('line_total');

    $vatMultiplier = bcdiv(
        $vatRate,
        '100',
        4
    );

    $rawVat = bcmul(
        $subtotal,
        $vatMultiplier,
        6
    );

    $vatAmount = bcadd(
        $rawVat,
        '0.005',
        2
    );

    $totalAmount = bcadd(
        $subtotal,
        $vatAmount,
        2
    );

    $this->update([
        'subtotal' => $subtotal,
        'vat_amount' => $vatAmount,
        'total_amount' => $totalAmount,
    ]);
}

public function recalculateMixedVatTotals(
    array $vatRates
): void {
    $subtotal = '0.00';
    $vatAmount = '0.00';

    foreach ($this->lines()->get() as $line) {
        $rate = (string) (
            $vatRates[$line->quote_line_id]
            ?? throw new \InvalidArgumentException(
                'Btw-percentage ontbreekt.'
            )
        );

        if (
            !is_numeric($rate)
            || bccomp($rate, '0', 2) < 0
            || bccomp($rate, '100', 2) > 0
        ) {
            throw new \InvalidArgumentException(
                'Ongeldig btw-percentage.'
            );
        }

        $subtotal = bcadd(
            $subtotal,
            $line->line_total,
            2
        );

        $multiplier = bcdiv($rate, '100', 4);

        $rawVat = bcmul(
            $line->line_total,
            $multiplier,
            6
        );

        $lineVat = bcadd($rawVat, '0.005', 2);

        $vatAmount = bcadd(
            $vatAmount,
            $lineVat,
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

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class, 'quote_id');
    }
}
