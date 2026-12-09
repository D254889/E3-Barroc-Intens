<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InspectionChecklistItem extends Model
{
    use HasFactory;
    protected $table = 'inspection_checklist_items';

    protected $primaryKey = 'checklist_item_id';

    public $timestamps = false;

    protected $fillable = [
        'description',
        'active',
    ];

    protected $attributes = [
        'active' => true,
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function results(): HasMany
    {
        return $this->hasMany(
            InspectionResult::class,
            'checklist_item_id',
            'checklist_item_id'
        );
    }
}