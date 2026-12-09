<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bkr_checks', function (Blueprint $table) {
            $table->increments('bkr_check_id');

            $table->integer('customer_id');
            $table->integer('employee_id');

            $table->timestampTz('check_date')
                ->useCurrent();

            $table->string('result', 30);

            $table->text('remarks')->nullable();

            $table->string('reference_number', 100)
                ->nullable();

            $table->foreign('customer_id')
                ->references('customer_id')
                ->on('customers');

            $table->foreign('employee_id')
                ->references('employee_id')
                ->on('employees');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bkr_checks');
    }
};
