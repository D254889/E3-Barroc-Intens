<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\ScheduleStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceSchedule extends Model
{
    use HasFactory;
    
    protected $table = 'maintenance_schedules';

    protected $primaryKey = 'schedule_id';

    public $timestamps = false;

    protected $fillable = [
        'machine_id',
        'employee_id',
        'planner_id',
        'schedule_type',
        'scheduled_start',
        'scheduled_end',
        'status',
        'description',
    ];

    protected $attributes = [
        'status' => 'planned',
    ];

    protected $casts = [
        'scheduled_start' => 'datetime',
        'scheduled_end' => 'datetime',
        'status' => ScheduleStatus::class,
    ];

    public function machine(): BelongsTo
    {
        return $this->belongsTo(
            Machine::class,
            'machine_id',
            'machine_id'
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

    public function planner(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'planner_id',
            'employee_id'
        );
    }
    public function serviceTickets(): HasMany
    {
        return $this->hasMany(
            ServiceTicket::class,
            'schedule_id',
            'schedule_id'
        );
    }
        public function inspections(): HasMany
    {
        return $this->hasMany(
            Inspection::class,
            'schedule_id',
            'schedule_id'
        );
    }
}