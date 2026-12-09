<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_lines', function (Blueprint $table) {
            $table->increments('invoice_line_id');

            $table->integer('invoice_id');

            $table->integer('product_id')
                ->nullable();

            $table->string('description', 255);

            $table->decimal('quantity', 10, 2);

            $table->decimal('unit_price', 12, 2);

            $table->decimal('vat_percentage', 5, 2)
                ->nullable();

            $table->decimal('line_total', 12, 2);

            $table->foreign('invoice_id')
                ->references('invoice_id')
                ->on('invoices');

            $table->foreign('product_id')
                ->references('product_id')
                ->on('products');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_lines');
    }
};