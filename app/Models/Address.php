<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    use HasFactory;

    protected $table = 'addresses';

    protected $primaryKey = 'address_id';

    const UPDATED_AT = null;

    protected $fillable = [
        'customer_id',
        'address_type',
        'street',
        'house_number',
        'postal_code',
        'city',
        'country',
        'is_default',
    ];

    protected $attributes = [
        'is_default' => false,
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class,
            'customer_id',
            'customer_id'
        );
    }
    public function deliveries(): HasMany
    {
        return $this->hasMany(
            Delivery::class,
            'delivery_address_id',
            'address_id'
        );
    }

}
