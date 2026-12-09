<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\InspectionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inspection extends Model
{
    use HasFactory;
    
    protected $table = 'inspections';

    protected $primaryKey = 'inspection_id';

    public $timestamps = false;

    protected $fillable = [
        'machine_id',
        'schedule_id',
        'employee_id',
        'inspection_date',
        'status',
        'checklist_completed',
        'approved',
        'remarks',
        'next_inspection_date',
    ];

    protected $attributes = [
        'status' => 'planned',
        'checklist_completed' => false,
    ];

    protected $casts = [
        'inspection_date' => 'datetime',
        'status' => InspectionStatus::class,
        'checklist_completed' => 'boolean',
        'approved' => 'boolean',
        'next_inspection_date' => 'date',
    ];

    public function machine(): BelongsTo
    {
        return $this->belongsTo(
            Machine::class,
            'machine_id',
            'machine_id'
        );
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(
            MaintenanceSchedule::class,
            'schedule_id',
            'schedule_id'
        );
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'employee_id',
            'employee_id'
        );
    }

    public function results(): HasMany
    {
        return $this->hasMany(
            InspectionResult::class,
            'inspection_id',
            'inspection_id'
        );
    }
    public function usedParts(): HasMany
    {
        return $this->hasMany(
            MaintenanceUsedPart::class,
            'inspection_id',
            'inspection_id'
        );
    }

    public function signatures(): HasMany
    {
        return $this->hasMany(
            MaintenanceSignature::class,
            'inspection_id',
            'inspection_id'
        );
    }
}