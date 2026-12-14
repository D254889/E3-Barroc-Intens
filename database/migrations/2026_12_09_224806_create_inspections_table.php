<?php

use App\Enums\InspectionStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspections', function (Blueprint $table) {
            $table->increments('inspection_id');
            $table->integer('machine_id');
            $table->integer('schedule_id')->nullable();
            $table->integer('employee_id');
            $table->timestampTz('inspection_date')->nullable();

            $table->enum('status', array_column(
                InspectionStatus::cases(), 'value'
            ))->default('planned');

            $table->boolean('checklist_completed')->default(false);
            $table->boolean('approved')->nullable();
            $table->text('remarks')->nullable();
            $table->date('next_inspection_date')->nullable();

            $table->foreign('machine_id')
                ->references('machine_id')
                ->on('machines');

            $table->foreign('schedule_id')
                ->references('schedule_id')
                ->on('maintenance_schedules');

            $table->foreign('employee_id')
                ->references('employee_id')
                ->on('employees');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};