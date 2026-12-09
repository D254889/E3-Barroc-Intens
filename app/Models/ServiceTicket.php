<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceTicket extends Model
{
    use HasFactory;
    
    protected $table = 'service_tickets';

    protected $primaryKey = 'ticket_id';

    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'machine_id',
        'schedule_id',
        'reported_by_contact_id',
        'reported_by_employee_id',
        'initial_report',
        'reported_at',
        'fault_code',
        'problem_description',
        'resolved',
        'incident_description',
        'follow_up_agreements',
        'completed_at',
        'status',
    ];

    protected $attributes = [
        'resolved' => false,
        'status' => 'open',
    ];

    protected $casts = [
        'reported_at' => 'datetime',
        'completed_at' => 'datetime',
        'resolved' => 'boolean',
        'status' => TicketStatus::class,
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class,
            'customer_id',
            'customer_id'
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

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(
            MaintenanceSchedule::class,
            'schedule_id',
            'schedule_id'
        );
    }

    public function reportedByContact(): BelongsTo
    {
        return $this->belongsTo(
            Contact::class,
            'reported_by_contact_id',
            'contact_id'
        );
    }

    public function reportedByEmployee(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'reported_by_employee_id',
            'employee_id'
        );
    }

    public function usedParts(): HasMany
{
    return $this->hasMany(
        MaintenanceUsedPart::class,
        'ticket_id',
        'ticket_id'
    );
}
    public function signatures(): HasMany
    {
        return $this->hasMany(
            MaintenanceSignature::class,
            'ticket_id',
            'ticket_id'
        );
    }
}