<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\DeliveryStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Delivery extends Model
{
    use HasFactory;
    
    protected $table = 'deliveries';

    protected $primaryKey = 'delivery_id';

    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'delivery_number',
        'delivery_date',
        'status',
        'delivery_address_id',
        'tracking_number',
        'notes',
    ];

    protected $casts = [
        'delivery_date' => 'datetime',
        'status' => DeliveryStatus::class,
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class,
            'customer_id',
            'customer_id'
        );
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(
            Address::class,
            'delivery_address_id',
            'address_id'
        );
    }

    public function lines(): HasMany
    {
        return $this->hasMany(
            DeliveryLine::class,
            'delivery_id',
            'delivery_id'
        );
    }
    public function refreshDeliveryStatus(): void
    {
        if ($this->status === DeliveryStatus::CANCELLED) {
            return;
        }

        $ordered = $this->lines()->sum('quantity');
        $delivered = $this->lines()->sum('delivered_quantity');

        if ($ordered > 0 && $delivered >= $ordered) {
            $this->update([
                'status' => DeliveryStatus::DELIVERED,
            ]);
        } elseif ($delivered > 0) {
            $this->update([
                'status' => DeliveryStatus::PARTIALLY_DELIVERED,
            ]);
        }
    }

    public function machines(): HasMany
    {
        return $this->hasMany(
            Machine::class,
            'delivery_id',
            'delivery_id'
        );
    }
        public function coffeeShipments(): HasMany
    {
        return $this->hasMany(
            CoffeeShipment::class,
            'delivery_id',
            'delivery_id'
        );
    }


}