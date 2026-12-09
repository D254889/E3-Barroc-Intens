<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentReminder extends Model
{
    use HasFactory;
    
    protected $table = 'payment_reminders';

    protected $primaryKey = 'reminder_id';

    public $timestamps = false;

    protected $fillable = [
        'invoice_id',
        'sent_date',
        'reminder_type',
        'status',
    ];

    protected $casts = [
        'sent_date' => 'datetime',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(
            Invoice::class,
            'invoice_id',
            'invoice_id'
        );
    }
}
