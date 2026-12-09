<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_order_lines', function (Blueprint $table) {
            $table->increments('purchase_line_id');

            $table->integer('purchase_order_id');
            $table->integer('product_id');

            $table->integer('quantity');

            $table->integer('received_quantity')->default(0);

            $table->decimal('unit_price', 12, 2);

            $table->decimal('line_total', 12, 2)->nullable();

            $table->foreign('purchase_order_id')
                ->references('purchase_order_id')
                ->on('purchase_orders');

            $table->foreign('product_id')
                ->references('product_id')
                ->on('products');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_order_lines');
    }
};
