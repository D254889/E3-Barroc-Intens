<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\PurchaseStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseOrder extends Model
{
    use HasFactory;
    
    protected $table = 'purchase_orders';

    protected $primaryKey = 'purchase_order_id';

    const UPDATED_AT = null;

    protected $fillable = [
        'supplier_id',
        'employee_id',
        'order_number',
        'order_date',
        'expected_delivery_date',
        'total_amount',
        'status',
    ];

    protected $attributes = [
        'status' => 'draft',
    ];

    protected $casts = [
        'order_date' => 'date',
        'expected_delivery_date' => 'date',
        'total_amount' => 'decimal:2',
        'status' => PurchaseStatus::class,
        'created_at' => 'datetime',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(
            Supplier::class,
            'supplier_id',
            'supplier_id'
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

    public function lines(): HasMany
    {
        return $this->hasMany(
            PurchaseOrderLine::class,
            'purchase_order_id',
            'purchase_order_id'
        );
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(
            PurchaseApproval::class,
            'purchase_order_id',
            'purchase_order_id'
        );
    }
    public function recalculateTotal(): void
    {
        $this->update([
            'total_amount' => $this->lines()->sum('line_total'),
        ]);
    }
}
