<?php

use App\Enums\DeliveryStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->increments('delivery_id');
            $table->integer('customer_id');
            $table->string('delivery_number', 50)->unique();
            $table->timestampTz('delivery_date')->nullable();

            $table->enum('status', array_column(
                DeliveryStatus::cases(), 'value'
            ))->default('planned');

            $table->integer('delivery_address_id')->nullable();
            $table->string('tracking_number', 100)->nullable();
            $table->text('notes')->nullable();

            $table->foreign('customer_id')
                ->references('customer_id')
                ->on('customers');

            $table->foreign('delivery_address_id')
                ->references('address_id')
                ->on('addresses');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};