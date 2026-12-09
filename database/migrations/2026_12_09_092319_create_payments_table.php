<?php

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->increments('payment_id');

            $table->integer('invoice_id');

            $table->timestampTz('payment_date')
                ->nullable();

            $table->decimal('amount', 12, 2);

            $table->enum('payment_method', array_column(
                PaymentMethod::cases(),
                'value'
            ));

            $table->string('reference', 100)
                ->nullable();

            $table->enum('status', array_column(
                PaymentStatus::cases(),
                'value'
            ))->default('pending');

            $table->foreign('invoice_id')
                ->references('invoice_id')
                ->on('invoices');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
