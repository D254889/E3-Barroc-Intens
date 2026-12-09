<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employees';

    protected $primaryKey = 'employee_id';

    protected $fillable = [
        'department_id',
        'manager_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'job_title',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(
            Department::class,
            'department_id',
            'department_id'
        );
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'manager_id',
            'employee_id'
        );
    }

    public function subordinates(): HasMany
    {
        return $this->hasMany(
            Employee::class,
            'manager_id',
            'employee_id'
        );
    }
    public function crmNotes(): HasMany
    {
        return $this->hasMany(
            CrmNote::class,
            'employee_id',
            'employee_id'
        );
    }
    public function stockMovements(): HasMany
    {
        return $this->hasMany(
            StockMovement::class,
            'employee_id',
            'employee_id'
        );
    }
    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(
            PurchaseOrder::class,
            'employee_id',
            'employee_id'
        );
    }

    public function purchaseApprovals(): HasMany
    {
        return $this->hasMany(
            PurchaseApproval::class,
            'employee_id',
            'employee_id'
        );
    }


    public function intakeForms(): HasMany
    {
        return $this->hasMany(
            IntakeForm::class,
            'employee_id',
            'employee_id'
        );
    }

    public function bkrChecks(): HasMany
    {
        return $this->hasMany(
            BkrCheck::class,
            'employee_id',
            'employee_id'
        );
    }
    public function assignedSchedules(): HasMany
    {
        return $this->hasMany(
            MaintenanceSchedule::class,
            'employee_id',
            'employee_id'
        );
    }

    public function plannedSchedules(): HasMany
    {
        return $this->hasMany(
            MaintenanceSchedule::class,
            'planner_id',
            'employee_id'
        );
    }
    public function reportedTickets(): HasMany
    {
        return $this->hasMany(
            ServiceTicket::class,
            'reported_by_employee_id',
            'employee_id'
        );
    }
    public function inspections(): HasMany
    {
        return $this->hasMany(
            Inspection::class,
            'employee_id',
            'employee_id'
        );
    }
        public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class, 'employee_id');
    }


}

