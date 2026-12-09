<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_reminders', function (Blueprint $table) {
            $table->increments('reminder_id');

            $table->integer('invoice_id');

            $table->timestampTz('sent_date')
                ->useCurrent();

            $table->string('reminder_type', 30);

            $table->string('status', 30)
                ->nullable();

            $table->foreign('invoice_id')
                ->references('invoice_id')
                ->on('invoices');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_reminders');
    }
};
