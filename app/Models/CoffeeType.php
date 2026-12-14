<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class CoffeeType extends Model
{
    use HasFactory;  
    
    protected $table = 'coffee_types';

    protected $primaryKey = 'coffee_type_id';

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'origin',
        'roast_description',
        'price_per_kg',
    ];

    protected $casts = [
        'price_per_kg' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(
            Product::class,
            'product_id',
            'product_id'
        );
    }

    public function intakeForms(): HasMany
    {
        return $this->hasMany(
            IntakeForm::class,
            'preferred_coffee_id',
            'coffee_type_id'
        );
    }
    public function coffeeShipments(): HasMany
    {
        return $this->hasMany(
            CoffeeShipment::class,
            'coffee_type_id',
            'coffee_type_id'
        );
    }


}

