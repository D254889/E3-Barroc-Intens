<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MachineModel extends Model
{
    use HasFactory;
    
    protected $table = 'machine_models';

    protected $primaryKey = 'machine_model_id';

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'model_code',
        'has_grinder',
        'maintenance_interval_months',
    ];

    protected $attributes = [
        'has_grinder' => false,
    ];

    protected $casts = [
        'has_grinder' => 'boolean',
        'maintenance_interval_months' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(
            Product::class,
            'product_id',
            'product_id'
        );
    }
    public function machines(): HasMany
    {
        return $this->hasMany(
            Machine::class,
            'machine_model_id',
            'machine_model_id'
        );
    }


}
