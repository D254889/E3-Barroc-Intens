<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\ContractStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Contract extends Model
{
    use HasFactory;  
    
    protected $table = 'contracts';

    protected $primaryKey = 'contract_id';

    const UPDATED_AT = null;

    protected $fillable = [
        'customer_id',
        'quote_id',
        'bkr_check_id',
        'previous_contract_id',
        'contract_number',
        'start_date',
        'end_date',
        'contract_duration_months',
        'payment_frequency',
        'notice_period_months',
        'monthly_amount',
        'installation_cost',
        'status',
        'signed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'contract_duration_months' => 'integer',
        'notice_period_months' => 'integer',
        'monthly_amount' => 'decimal:2',
        'installation_cost' => 'decimal:2',
        'status' => ContractStatus::class,
        'signed_at' => 'datetime',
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

    public function quote(): BelongsTo
    {
        return $this->belongsTo(
            Quote::class,
            'quote_id',
            'quote_id'
        );
    }

    public function bkrCheck(): BelongsTo
    {
        return $this->belongsTo(
            BkrCheck::class,
            'bkr_check_id',
            'bkr_check_id'
        );
    }

    public function previousContract(): BelongsTo
    {
        return $this->belongsTo(
            Contract::class,
            'previous_contract_id',
            'contract_id'
        );
    }

    public function renewals(): HasMany
    {
        return $this->hasMany(
            Contract::class,
            'previous_contract_id',
            'contract_id'
        );
    }

    public function calculateEndDate(): void
    {
        if (
            !$this->start_date
            || $this->contract_duration_months === null
            || $this->contract_duration_months <= 0
        ) {
            throw new \InvalidArgumentException(
                'Een startdatum en geldige contractduur zijn verplicht.'
            );
        }

        $this->end_date = $this->start_date
            ->copy()
            ->addMonthsNoOverflow(
                $this->contract_duration_months
            )
            ->subDay();
    }

    public function cancellationDeadline(): ?\Illuminate\Support\Carbon
    {
        if (
            !$this->end_date
            || $this->notice_period_months === null
        ) {
            return null;
        }

        if ($this->notice_period_months < 0) {
            throw new \InvalidArgumentException(
                'De opzegtermijn mag niet negatief zijn.'
            );
        }

        return $this->end_date
            ->copy()
            ->subMonthsNoOverflow(
                $this->notice_period_months
            );
    }


    public function paymentPeriodAmount(): ?string
    {
        if ($this->monthly_amount === null) {
            return null;
        }

        $months = match ($this->payment_frequency) {
            'monthly' => 1,
            'quarterly' => 3,
            'semi_annually' => 6,
            'annually' => 12,
            default => null,
        };

        if ($months === null) {
            return null;
        }

        return bcmul(
            $this->monthly_amount,
            (string) $months,
            2
        );
    }


    public function totalContractValue(): ?string
    {
        if (
            $this->monthly_amount === null
            || $this->contract_duration_months === null
        ) {
            return null;
        }

        $recurringAmount = bcmul(
            $this->monthly_amount,
            (string) $this->contract_duration_months,
            2
        );

        return bcadd(
            $recurringAmount,
            $this->installation_cost ?? '0.00',
            2
        );
    }

    public function createRenewal(
        string $contractNumber,
        int $durationMonths,
        string $monthlyAmount
    ): Contract {
        if (!$this->exists || !$this->end_date) {
            throw new \InvalidArgumentException(
                'Het oorspronkelijke contract moet bestaan en een einddatum hebben.'
            );
        }

        if ($durationMonths <= 0) {
            throw new \InvalidArgumentException(
                'De contractduur moet groter zijn dan nul.'
            );
        }

        if (
            !preg_match('/^\d{1,10}(\.\d{1,2})?$/', $monthlyAmount)
        ) {
            throw new \InvalidArgumentException(
                'Ongeldig maandbedrag.'
            );
        }

        return \Illuminate\Support\Facades\DB::transaction(
            function () use (
                $contractNumber,
                $durationMonths,
                $monthlyAmount
            ) {
                $original = self::query()
                    ->lockForUpdate()
                    ->findOrFail($this->getKey());

                if (!$original->end_date) {
                    throw new \LogicException(
                        'Het contract heeft geen einddatum.'
                    );
                }

                if ($original->renewals()->exists()) {
                    throw new \LogicException(
                        'Dit contract heeft al een verlenging.'
                    );
                }

                $renewal = new Contract([
                    'customer_id' => $original->customer_id,

                    'previous_contract_id' => $original->contract_id,

                    'contract_number' => $contractNumber,

                    'start_date' => $original->end_date
                        ->copy()
                        ->addDay()
                        ->toDateString(),

                    'contract_duration_months' => $durationMonths,

                    'payment_frequency' => $original->payment_frequency,

                    'notice_period_months' => $original->notice_period_months,

                    'monthly_amount' => $monthlyAmount,

                    'installation_cost' => '0.00',

                    'status' => ContractStatus::DRAFT,
                ]);

                $renewal->calculateEndDate();

                $renewal->save();

                return $renewal;
            }
        );
    }

        public function invoices(): HasMany
    {
        return $this->hasMany(
            Invoice::class,
            'contract_id',
            'contract_id'
        );
    }
    public function machineContracts(): HasMany
    {
        return $this->hasMany(
            MachineContract::class,
            'contract_id',
            'contract_id'
        );
    }

    public function machines(): BelongsToMany
    {
        return $this->belongsToMany(
            Machine::class,
            'machine_contracts',
            'contract_id',
            'machine_id'
        )->withPivot([
            'machine_contract_id',
            'start_date',
            'end_date',
            'created_at',
        ]);
    }
        public function coffeeShipments(): HasMany
    {
        return $this->hasMany(
            CoffeeShipment::class,
            'contract_id',
            'contract_id'
        );
    }
}
