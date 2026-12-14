<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceSignature extends Model
{
    use HasFactory;
    
    protected $table = 'maintenance_signatures';

    protected $primaryKey = 'maintenance_signature_id';

    public $timestamps = false;

    protected $fillable = [
        'ticket_id',
        'inspection_id',
        'signer_name',
        'signature_data',
        'signed_at',
    ];

    protected $casts = [
        'signed_at' => 'datetime',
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
}