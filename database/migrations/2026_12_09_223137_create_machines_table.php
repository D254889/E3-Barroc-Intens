<?php

use App\Enums\MachineStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('machines', function (Blueprint $table) {
            $table->increments('machine_id');
            $table->integer('machine_model_id');
            $table->integer('customer_id');
            $table->string('serial_number', 100)->unique();
            $table->integer('delivery_id')->nullable();
            $table->date('installation_date')->nullable();

            $table->enum('status', array_column(
                MachineStatus::cases(), 'value'
            ))->default('active');

            $table->boolean('active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->nullable();

            $table->foreign('machine_model_id')
                ->references('machine_model_id')
                ->on('machine_models');

            $table->foreign('customer_id')
                ->references('customer_id')
                ->on('customers');

            $table->foreign('delivery_id')
                ->references('delivery_id')
                ->on('deliveries');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('machines');
    }
};