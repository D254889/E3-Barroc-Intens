<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('machine_notifications', function (Blueprint $table) {
            $table->increments('notification_id');
            $table->integer('machine_id');
            $table->string('notification_type', 50);
            $table->text('message')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('processed_at')->nullable();
            $table->string('status', 30)->default('new');

            $table->foreign('machine_id')
                ->references('machine_id')
                ->on('machines');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('machine_notifications');
    }
};