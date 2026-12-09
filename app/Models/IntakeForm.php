<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntakeForm extends Model
{
    use HasFactory;
    
    protected $table = 'intake_forms';

    protected $primaryKey = 'intake_id';

    const UPDATED_AT = null;

    protected $fillable = [
        'customer_id',
        'contact_id',
        'employee_id',
        'requirements',
        'expected_machine_quantity',
        'preferred_coffee_id',
        'status',
    ];

    protected $casts = [
        'expected_machine_quantity' => 'integer',
        'created_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class,
            'customer_id',
            'customer_id'
        );
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(
            Contact::class,
            'contact_id',
            'contact_id'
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

    public function preferredCoffee(): BelongsTo
    {
        return $this->belongsTo(
            CoffeeType::class,
            'preferred_coffee_id',
            'coffee_type_id'
        );
    }
    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class, 'intake_id');
    }

}
