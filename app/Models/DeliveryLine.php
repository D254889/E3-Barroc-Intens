<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryLine extends Model
{
    use HasFactory;
    
    protected $table = 'delivery_lines';

    protected $primaryKey = 'delivery_line_id';

    public $timestamps = false;

    protected $fillable = [
        'delivery_id',
        'product_id',
        'quantity',
        'delivered_quantity',
    ];

    protected $attributes = [
        'delivered_quantity' => 0,
    ];

    protected $casts = [
        'quantity' => 'integer',
        'delivered_quantity' => 'integer',
    ];

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(
            Delivery::class,
            'delivery_id',
            'delivery_id'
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
}