<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory', function (Blueprint $table) {
            $table->increments('inventory_id');

            $table->integer('warehouse_id');
            $table->integer('product_id');

            $table->integer('quantity')->default(0);
            $table->integer('minimum_stock')->default(0);

            $table->timestampTz('updated_at')->useCurrent();

            $table->foreign('warehouse_id')
                ->references('warehouse_id')
                ->on('warehouses');

            $table->foreign('product_id')
                ->references('product_id')
                ->on('products');

            $table->unique([
                'warehouse_id',
                'product_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }

    public function isBelowMinimumStock(): bool
    {
        return $this->quantity < $this->minimum_stock;
    }

    public function stockShortage(): int
    {
        return max(
            0,
            $this->minimum_stock - $this->quantity
        );
    }
};