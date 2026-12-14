<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\ApprovalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseApproval extends Model
{
    use HasFactory;
    
    protected $table = 'purchase_approvals';

    protected $primaryKey = 'approval_id';

    public $timestamps = false;

    protected $fillable = [
        'purchase_order_id',
        'employee_id',
        'approval_date',
        'status',
        'comments',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    protected $casts = [
        'approval_date' => 'datetime',
        'status' => ApprovalStatus::class,
    ];

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(
            PurchaseOrder::class,
            'purchase_order_id',
            'purchase_order_id'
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
}
