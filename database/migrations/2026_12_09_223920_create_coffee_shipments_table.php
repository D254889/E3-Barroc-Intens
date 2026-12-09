<?php

use App\Enums\ShipmentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_shipments', function (Blueprint $table) {
            $table->increments('shipment_id');
            $table->integer('contract_id');
            $table->integer('machine_id')->nullable();
            $table->integer('coffee_type_id');
            $table->decimal('quantity_kg', 10, 2);
            $table->timestampTz('shipment_date')->nullable();

            $table->enum('status', array_column(
                ShipmentStatus::cases(), 'value'
            ))->default('planned');

            $table->integer('delivery_id')->nullable();

            $table->foreign('contract_id')
                ->references('contract_id')
                ->on('contracts');

            $table->foreign('machine_id')
                ->references('machine_id')
                ->on('machines');

            $table->foreign('coffee_type_id')
                ->references('coffee_type_id')
                ->on('coffee_types');

            $table->foreign('delivery_id')
                ->references('delivery_id')
                ->on('deliveries');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_shipments');
    }
};