<?php

use App\Enums\ScheduleStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_schedules', function (Blueprint $table) {
            $table->increments('schedule_id');
            $table->integer('machine_id');
            $table->integer('employee_id')->nullable();
            $table->integer('planner_id');
            $table->string('schedule_type', 30);
            $table->timestampTz('scheduled_start');
            $table->timestampTz('scheduled_end')->nullable();

            $table->enum('status', array_column(
                ScheduleStatus::cases(), 'value'
            ))->default('planned');

            $table->text('description')->nullable();

            $table->foreign('machine_id')
                ->references('machine_id')
                ->on('machines');

            $table->foreign('employee_id')
                ->references('employee_id')
                ->on('employees');

            $table->foreign('planner_id')
                ->references('employee_id')
                ->on('employees');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_schedules');
    }
};