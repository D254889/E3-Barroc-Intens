<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\CustomerStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Customer extends Model
{
    use HasFactory;
    
    protected $table = 'customers';

    protected $primaryKey = 'customer_id';

    protected $fillable = [
        'company_name',
        'kvk_number',
        'vat_number',
        'email',
        'phone',
        'status',
    ];

    protected $attributes = [
        'status' => 'prospect',
    ];

    protected $casts = [
        'status' => CustomerStatus::class,
    ];

    public function addresses(): HasMany
    {
        return $this->hasMany(
            Address::class,
            'customer_id',
            'customer_id'
        );
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(
            Contact::class,
            'customer_id',
            'customer_id'
        );
    }

    public function crmNotes(): HasMany
    {
        return $this->hasMany(
            CrmNote::class,
            'customer_id',
            'customer_id'
        );
    }

    public function intakeForms(): HasMany
    {
        return $this->hasMany(
            IntakeForm::class,
            'customer_id',
            'customer_id'
        );
    }

    public function bkrChecks(): HasMany
    {
        return $this->hasMany(
        BkrCheck::class,
            'customer_id',
            'customer_id'
        );
    }
    public function latestBkrCheck(): HasOne
    {
        return $this->hasOne(
            BkrCheck::class,
            'customer_id',
            'customer_id'
        )->ofMany([
            'check_date' => 'max',
            'bkr_check_id' => 'max',
        ]);
    }
    public function deliveries(): HasMany
    {
        return $this->hasMany(
            Delivery::class,
            'customer_id',
            'customer_id'
        );
    }
    public function machines(): HasMany
    {
        return $this->hasMany(
            Machine::class,
            'customer_id',
            'customer_id'
        );
    }
    public function serviceTickets(): HasMany
    {
        return $this->hasMany(
            ServiceTicket::class,
            'customer_id',
            'customer_id'
        );
    }
    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class, 'customer_id');
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class, 'customer_id');
    }
}