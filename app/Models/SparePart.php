<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SparePart extends Model
{
    use HasFactory;
    
    protected $table = 'spare_parts';

    protected $primaryKey = 'spare_part_id';

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'part_description',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(
            Product::class,
            'product_id',
            'product_id'
        );
    }
        public function maintenanceUsedParts(): HasMany
    {
        return $this->hasMany(
            MaintenanceUsedPart::class,
            'spare_part_id',
            'spare_part_id'
        );
    }

}
