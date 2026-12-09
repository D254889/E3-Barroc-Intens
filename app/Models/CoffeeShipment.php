<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\ShipmentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoffeeShipment extends Model
{
    use HasFactory;    
    
    protected $table = 'coffee_shipments';

    protected $primaryKey = 'shipment_id';

    public $timestamps = false;

    protected $fillable = [
        'contract_id',
        'machine_id',
        'coffee_type_id',
        'quantity_kg',
        'shipment_date',
        'status',
        'delivery_id',
    ];

    protected $attributes = [
        'status' => 'planned',
    ];

    protected $casts = [
        'quantity_kg' => 'decimal:2',
        'shipment_date' => 'datetime',
        'status' => ShipmentStatus::class,
    ];

    public function contract(): BelongsTo
    {
        return $this->belongsTo(
            Contract::class,
            'contract_id',
            'contract_id'
        );
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(
            Machine::class,
            'machine_id',
            'machine_id'
        );
    }

    public function coffeeType(): BelongsTo
    {
        return $this->belongsTo(
            CoffeeType::class,
            'coffee_type_id',
            'coffee_type_id'
        );
    }

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(
            Delivery::class,
            'delivery_id',
            'delivery_id'
        );
    }
}