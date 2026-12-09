<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('machine_contracts', function (Blueprint $table) {
            $table->increments('machine_contract_id');
            $table->integer('machine_id');
            $table->integer('contract_id');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestampTz('created_at')->useCurrent();

            $table->foreign('machine_id')
                ->references('machine_id')
                ->on('machines');

            $table->foreign('contract_id')
                ->references('contract_id')
                ->on('contracts');

            $table->unique(['machine_id', 'contract_id']);
            $table->index(['machine_id', 'start_date']);
            $table->index('contract_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('machine_contracts');
    }
};