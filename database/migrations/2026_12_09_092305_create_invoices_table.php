<?php

use App\Enums\InvoiceStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->increments('invoice_id');

            $table->integer('contract_id')
                ->nullable();

            $table->string('invoice_number', 50)
                ->unique();

            $table->date('invoice_date');

            $table->date('due_date');

            $table->decimal('subtotal', 12, 2);

            $table->decimal('vat_amount', 12, 2);

            $table->decimal('total_amount', 12, 2);

            $table->enum('status', array_column(
                InvoiceStatus::cases(),
                'value'
            ))->default('draft');

            $table->timestampTz('created_at')
                ->useCurrent();

            $table->foreign('contract_id')
                ->references('contract_id')
                ->on('contracts');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
