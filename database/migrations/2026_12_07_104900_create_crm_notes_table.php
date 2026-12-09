<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_notes', function (Blueprint $table) {
            $table->increments('note_id');

            $table->integer('customer_id');
            $table->integer('employee_id');

            $table->text('note');
            $table->string('interaction_type', 50)->nullable();

            $table->timestampTz('created_at')->useCurrent();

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
        Schema::dropIfExists('crm_notes');
    }
};
