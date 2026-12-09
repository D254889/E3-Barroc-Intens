<?php

use App\Enums\ContractStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->increments('contract_id');

            $table->integer('customer_id');

            $table->integer('quote_id')
                ->nullable();

            $table->integer('bkr_check_id')
                ->nullable();

            $table->integer('previous_contract_id')
                ->nullable();

            $table->string('contract_number', 50)
                ->unique();

            $table->date('start_date');

            $table->date('end_date')
                ->nullable();

            $table->integer('contract_duration_months')
                ->nullable();

            $table->string('payment_frequency', 30)
                ->nullable();

            $table->integer('notice_period_months')
                ->nullable();

            $table->decimal('monthly_amount', 12, 2)
                ->nullable();

            $table->decimal('installation_cost', 12, 2)
                ->nullable();

            $table->enum('status', array_column(
                ContractStatus::cases(),
                'value'
            ))->default('draft');

            $table->timestampTz('signed_at')
                ->nullable();

            $table->timestampTz('created_at')
                ->useCurrent();

            $table->foreign('customer_id')
                ->references('customer_id')
                ->on('customers');

            $table->foreign('quote_id')
                ->references('quote_id')
                ->on('quotes');

            $table->foreign('bkr_check_id')
                ->references('bkr_check_id')
                ->on('bkr_checks');

            $table->foreign('previous_contract_id')
                ->references('contract_id')
                ->on('contracts');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
