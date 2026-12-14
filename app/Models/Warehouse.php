<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warehouse extends Model
{
    use HasFactory;
    
    protected $table = 'warehouses';

    protected $primaryKey = 'warehouse_id';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'location',
        'active',
    ];

    protected $attributes = [
        'active' => true,
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function inventories(): HasMany
    {
        return $this->hasMany(
            Inventory::class,
            'warehouse_id',
            'warehouse_id'
        );
    }
}
