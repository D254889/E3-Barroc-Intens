<?php

use App\Enums\MovementType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->increments('movement_id');

            $table->integer('inventory_id');
            $table->integer('employee_id')->nullable();

            $table->enum('movement_type', [
                MovementType::STOCK_IN->value,
                MovementType::STOCK_OUT->value,
                MovementType::ADJUSTMENT->value,
                MovementType::TRANSFER_IN->value,
                MovementType::TRANSFER_OUT->value,
            ]);

            $table->integer('quantity');

            $table->timestampTz('movement_date')->useCurrent();

            $table->string('reference', 100)->nullable();
            $table->text('description')->nullable();

            $table->foreign('inventory_id')
                ->references('inventory_id')
                ->on('inventory');

            $table->foreign('employee_id')
                ->references('employee_id')
                ->on('employees');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
