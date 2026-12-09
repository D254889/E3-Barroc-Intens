<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_lines', function (Blueprint $table) {
            $table->increments('delivery_line_id');
            $table->integer('delivery_id');
            $table->integer('product_id');
            $table->integer('quantity');
            $table->integer('delivered_quantity')->default(0);

            $table->foreign('delivery_id')
                ->references('delivery_id')
                ->on('deliveries');

            $table->foreign('product_id')
                ->references('product_id')
                ->on('products');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_lines');
    }
};