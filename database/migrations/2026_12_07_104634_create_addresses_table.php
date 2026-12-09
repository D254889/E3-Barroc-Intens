<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->increments('address_id');

            $table->integer('customer_id');

            $table->string('address_type', 30);
            $table->string('street', 150)->nullable();
            $table->string('house_number', 20)->nullable();
            $table->string('postal_code', 15)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('country', 100);

            $table->boolean('is_default')->default(false);

            $table->timestampTz('created_at')->useCurrent();

            $table->foreign('customer_id')
                ->references('customer_id')
                ->on('customers');

            $table->index('customer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
