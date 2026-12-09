<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quote_lines', function (Blueprint $table) {
            $table->increments('quote_line_id');

            $table->integer('quote_id');
            $table->integer('product_id');

            $table->decimal('quantity', 10, 2);
            $table->decimal('unit_price', 12, 2);

            $table->string('description', 255)
                ->nullable();

            $table->decimal('line_total', 12, 2);

            $table->foreign('quote_id')
                ->references('quote_id')
                ->on('quotes');

            $table->foreign('product_id')
                ->references('product_id')
                ->on('products');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_lines');
    }
};
