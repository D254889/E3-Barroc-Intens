<?php

use App\Enums\TicketStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_tickets', function (Blueprint $table) {
            $table->increments('ticket_id');
            $table->integer('customer_id');
            $table->integer('machine_id');
            $table->integer('schedule_id')->nullable();
            $table->integer('reported_by_contact_id')->nullable();
            $table->integer('reported_by_employee_id')->nullable();
            $table->text('initial_report')->nullable();
            $table->timestampTz('reported_at')->useCurrent();
            $table->string('fault_code', 50)->nullable();
            $table->text('problem_description')->nullable();
            $table->boolean('resolved')->default(false);
            $table->text('incident_description')->nullable();
            $table->text('follow_up_agreements')->nullable();
            $table->timestampTz('completed_at')->nullable();

            $table->enum('status', array_column(
                TicketStatus::cases(), 'value'
            ))->default('open');

            $table->foreign('customer_id')
                ->references('customer_id')
                ->on('customers');

            $table->foreign('machine_id')
                ->references('machine_id')
                ->on('machines');

            $table->foreign('schedule_id')
                ->references('schedule_id')
                ->on('maintenance_schedules');

            $table->foreign('reported_by_contact_id')
                ->references('contact_id')
                ->on('contacts');

            $table->foreign('reported_by_employee_id')
                ->references('employee_id')
                ->on('employees');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_tickets');
    }
};