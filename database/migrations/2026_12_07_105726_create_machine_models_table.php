<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('machine_models', function (Blueprint $table) {
            $table->increments('machine_model_id');

            $table->integer('product_id')->unique();

            $table->string('model_code', 50)->unique();

            $table->boolean('has_grinder')->default(false);

            $table->integer('maintenance_interval_months')->nullable();

            $table->foreign('product_id')
                ->references('product_id')
                ->on('products');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('machine_models');
    }
};
