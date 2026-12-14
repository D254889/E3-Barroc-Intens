<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_used_parts', function (Blueprint $table) {
            $table->increments('used_part_id');
            $table->integer('ticket_id')->nullable();
            $table->integer('inspection_id')->nullable();
            $table->integer('spare_part_id');
            $table->integer('quantity');
            $table->text('remarks')->nullable();
            $table->timestampTz('created_at')->useCurrent();

            $table->foreign('ticket_id')
                ->references('ticket_id')
                ->on('service_tickets');

            $table->foreign('inspection_id')
                ->references('inspection_id')
                ->on('inspections');

            $table->foreign('spare_part_id')
                ->references('spare_part_id')
                ->on('spare_parts');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_used_parts');
    }
};