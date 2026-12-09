<?php

use App\Enums\PurchaseStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->increments('purchase_order_id');

            $table->integer('supplier_id');
            $table->integer('employee_id');

            $table->string('order_number', 50)->unique();

            $table->date('order_date');
            $table->date('expected_delivery_date')->nullable();

            $table->decimal('total_amount', 12, 2)->nullable();

            $table->enum('status', [
                PurchaseStatus::DRAFT->value,
                PurchaseStatus::PENDING_APPROVAL->value,
                PurchaseStatus::APPROVED->value,
                PurchaseStatus::ORDERED->value,
                PurchaseStatus::PARTIALLY_RECEIVED->value,
                PurchaseStatus::RECEIVED->value,
                PurchaseStatus::CANCELLED->value,
            ])->default(PurchaseStatus::DRAFT->value);

            $table->timestampTz('created_at')->useCurrent();

            $table->foreign('supplier_id')
                ->references('supplier_id')
                ->on('suppliers');

            $table->foreign('employee_id')
                ->references('employee_id')
                ->on('employees');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
