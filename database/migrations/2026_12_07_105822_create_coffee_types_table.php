<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_types', function (Blueprint $table) {
            $table->increments('coffee_type_id');

            $table->integer('product_id')->unique();

            $table->string('origin', 150)->nullable();

            $table->text('roast_description')->nullable();

            $table->decimal('price_per_kg', 12, 2)->nullable();

            $table->foreign('product_id')
                ->references('product_id')
                ->on('products');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_types');
    }
};
