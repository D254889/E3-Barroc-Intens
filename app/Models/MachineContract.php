<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MachineContract extends Model
{
    use HasFactory;
    
    protected $table = 'machine_contracts';

    protected $primaryKey = 'machine_contract_id';

    const UPDATED_AT = null;

    protected $fillable = [
        'machine_id',
        'contract_id',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'created_at' => 'datetime',
    ];

    public function machine(): BelongsTo
    {
        return $this->belongsTo(
            Machine::class,
            'machine_id',
            'machine_id'
        );
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(
            Contract::class,
            'contract_id',
            'contract_id'
        );
    }
}