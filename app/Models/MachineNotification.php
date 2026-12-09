<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MachineNotification extends Model
{
    use HasFactory;
    
    protected $table = 'machine_notifications';

    protected $primaryKey = 'notification_id';

    const UPDATED_AT = null;

    protected $fillable = [
        'machine_id',
        'notification_type',
        'message',
        'processed_at',
        'status',
    ];

    protected $attributes = [
        'status' => 'new',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    public function machine(): BelongsTo
    {
        return $this->belongsTo(
            Machine::class,
            'machine_id',
            'machine_id'
        );
    }
}