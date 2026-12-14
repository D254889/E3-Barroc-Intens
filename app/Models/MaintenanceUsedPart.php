<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceUsedPart extends Model
{
    use HasFactory;
    
    protected $table = 'maintenance_used_parts';

    protected $primaryKey = 'used_part_id';

    const UPDATED_AT = null;

    protected $fillable = [
        'ticket_id',
        'inspection_id',
        'spare_part_id',
        'quantity',
        'remarks',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'created_at' => 'datetime',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(
            ServiceTicket::class,
            'ticket_id',
            'ticket_id'
        );
    }

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(
            Inspection::class,
            'inspection_id',
            'inspection_id'
        );
    }

    public function sparePart(): BelongsTo
    {
        return $this->belongsTo(
            SparePart::class,
            'spare_part_id',
            'spare_part_id'
        );
    }
}