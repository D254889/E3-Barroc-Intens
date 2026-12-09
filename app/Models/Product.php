<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\ProductType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;
    
    protected $table = 'products';

    protected $primaryKey = 'product_id';

    protected $fillable = [
        'sku',
        'name',
        'description',
        'product_type',
        'purchase_price',
        'sales_price',
        'active',
    ];

    protected $attributes = [
        'active' => true,
    ];

    protected $casts = [
        'product_type' => ProductType::class,
        'purchase_price' => 'decimal:2',
        'sales_price' => 'decimal:2',
        'active' => 'boolean',
    ];

    public function machineModel(): HasOne
    {
        return $this->hasOne(
            MachineModel::class,
            'product_id',
            'product_id'
        );
    }

    public function coffeeType(): HasOne
    {
        return $this->hasOne(
            CoffeeType::class,
            'product_id',
            'product_id'
        );
    }

    public function sparePart(): HasOne
    {
        return $this->hasOne(
            SparePart::class,
            'product_id',
            'product_id'
        );
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(
            Inventory::class,
            'product_id',
            'product_id'
        );
    }
    public function purchaseOrderLines(): HasMany
    {
        return $this->hasMany(
            PurchaseOrderLine::class,
            'product_id',
            'product_id'
        );
    }
        public function invoiceLines(): HasMany
    {
        return $this->hasMany(
            InvoiceLine::class,
            'product_id',
            'product_id'
        );
    }

        public function deliveryLines(): HasMany
    {
        return $this->hasMany(
            DeliveryLine::class,
            'product_id',
            'product_id'
        );
    }
        public function quoteLines(): HasMany
    {
        return $this->hasMany(QuoteLine::class, 'product_id');
    }

}
