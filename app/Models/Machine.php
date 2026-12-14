<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\MachineStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Machine extends Model
{
    use HasFactory;
    
    protected $table = 'machines';

    protected $primaryKey = 'machine_id';

    protected $fillable = [
        'machine_model_id',
        'customer_id',
        'serial_number',
        'delivery_id',
        'installation_date',
        'status',
        'active',
    ];

    protected $attributes = [
        'status' => 'active',
        'active' => true,
    ];

    protected $casts = [
        'installation_date' => 'date',
        'status' => MachineStatus::class,
        'active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function machineModel(): BelongsTo
    {
        return $this->belongsTo(
            MachineModel::class,
            'machine_model_id',
            'machine_model_id'
        );
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class,
            'customer_id',
            'customer_id'
        );
    }

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(
            Delivery::class,
            'delivery_id',
            'delivery_id'
        );
    }
    public function machineContracts(): HasMany
    {
        return $this->hasMany(
            MachineContract::class,
            'machine_id',
            'machine_id'
        );
    }

    public function contracts(): BelongsToMany
    {
        return $this->belongsToMany(
            Contract::class,
            'machine_contracts',
            'machine_id',
            'contract_id'
        )->withPivot([
            'machine_contract_id',
            'start_date',
            'end_date',
            'created_at',
        ]);
    }
    public function coffeeShipments(): HasMany
    {
        return $this->hasMany(
            CoffeeShipment::class,
            'machine_id',
            'machine_id'
        );
    }
    public function notifications(): HasMany
    {
        return $this->hasMany(
            MachineNotification::class,
            'machine_id',
            'machine_id'
        );
    }
    public function maintenanceSchedules(): HasMany
    {
        return $this->hasMany(
            MaintenanceSchedule::class,
            'machine_id',
            'machine_id'
        );
    }
    public function serviceTickets(): HasMany
    {
        return $this->hasMany(
            ServiceTicket::class,
            'machine_id',
            'machine_id'
        );
    }
        public function inspections(): HasMany
    {
        return $this->hasMany(
            Inspection::class,
            'machine_id',
            'machine_id'
        );
    }
    
}