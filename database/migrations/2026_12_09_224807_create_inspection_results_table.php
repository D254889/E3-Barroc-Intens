<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspection_results', function (Blueprint $table) {
            $table->increments('inspection_result_id');
            $table->integer('inspection_id');
            $table->integer('checklist_item_id');
            $table->boolean('passed')->nullable();
            $table->text('remarks')->nullable();

            $table->foreign('inspection_id')
                ->references('inspection_id')
                ->on('inspections');

            $table->foreign('checklist_item_id')
                ->references('checklist_item_id')
                ->on('inspection_checklist_items');

            $table->unique([
                'inspection_id',
                'checklist_item_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspection_results');
    }
};