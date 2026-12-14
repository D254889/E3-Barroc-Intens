<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionResult extends Model
{
    use HasFactory;
    
    protected $table = 'inspection_results';

    protected $primaryKey = 'inspection_result_id';

    public $timestamps = false;

    protected $fillable = [
        'inspection_id',
        'checklist_item_id',
        'passed',
        'remarks',
    ];

    protected $casts = [
        'passed' => 'boolean',
    ];

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(
            Inspection::class,
            'inspection_id',
            'inspection_id'
        );
    }

    public function checklistItem(): BelongsTo
    {
        return $this->belongsTo(
            InspectionChecklistItem::class,
            'checklist_item_id',
            'checklist_item_id'
        );
    }
}