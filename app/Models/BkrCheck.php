<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class BkrCheck extends Model
{
    use HasFactory;
    
    protected $table = 'bkr_checks';

    protected $primaryKey = 'bkr_check_id';

    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'employee_id',
        'check_date',
        'result',
        'remarks',
        'reference_number',
    ];

    protected $casts = [
        'check_date' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class,
            'customer_id',
            'customer_id'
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

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class, 'bkr_check_id');
    }
}
