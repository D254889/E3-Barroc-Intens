<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spare_parts', function (Blueprint $table) {
            $table->increments('spare_part_id');

            $table->integer('product_id')->unique();

            $table->text('part_description')->nullable();

            $table->foreign('product_id')
                ->references('product_id')
                ->on('products');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spare_parts');
    }
};
