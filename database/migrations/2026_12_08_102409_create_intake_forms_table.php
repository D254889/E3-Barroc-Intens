<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('intake_forms', function (Blueprint $table) {
            $table->increments('intake_id');

            $table->integer('customer_id');
            $table->integer('contact_id')->nullable();
            $table->integer('employee_id');

            $table->text('requirements')->nullable();

            $table->integer('expected_machine_quantity')
                ->nullable();

            $table->integer('preferred_coffee_id')
                ->nullable();

            $table->timestampTz('created_at')
                ->useCurrent();

            $table->string('status', 30)->nullable();

            $table->foreign('customer_id')
                ->references('customer_id')
                ->on('customers');

            $table->foreign('contact_id')
                ->references('contact_id')
                ->on('contacts');

            $table->foreign('employee_id')
                ->references('employee_id')
                ->on('employees');

            $table->foreign('preferred_coffee_id')
                ->references('coffee_type_id')
                ->on('coffee_types');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intake_forms');
    }
};
