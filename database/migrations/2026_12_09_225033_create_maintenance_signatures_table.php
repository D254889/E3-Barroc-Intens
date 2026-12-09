<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_signatures', function (Blueprint $table) {
            $table->increments('maintenance_signature_id');
            $table->integer('ticket_id')->nullable();
            $table->integer('inspection_id')->nullable();
            $table->string('signer_name', 200);
            $table->text('signature_data');
            $table->timestampTz('signed_at')->useCurrent();

            $table->foreign('ticket_id')
                ->references('ticket_id')
                ->on('service_tickets');

            $table->foreign('inspection_id')
                ->references('inspection_id')
                ->on('inspections');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_signatures');
    }
};