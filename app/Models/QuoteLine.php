<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteLine extends Model
{
    use HasFactory;
    
    protected $table = 'quote_lines';

    protected $primaryKey = 'quote_line_id';

    public $timestamps = false;

    protected $fillable = [
        'quote_id',
        'product_id',
        'quantity',
        'unit_price',
        'description',
        'line_total',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'line_total' => 'decimal:2',
    ];

    public function quote(): BelongsTo
    {
        return $this->belongsTo(
            Quote::class,
            'quote_id',
            'quote_id'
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
    static::saving(function (QuoteLine $line) {
        if (bccomp($line->quantity, '0', 2) <= 0) {
            throw new \InvalidArgumentException(
                'De hoeveelheid moet groter zijn dan nul.'
            );
        }

        if (bccomp($line->unit_price, '0', 2) < 0) {
            throw new \InvalidArgumentException(
                'De verkoopprijs mag niet negatief zijn.'
            );
        }

        $amount = bcmul(
            $line->quantity,
            $line->unit_price,
            4
        );

        $line->line_total = bcadd(
            $amount,
            '0.005',
            2
        );
    });
}
}
