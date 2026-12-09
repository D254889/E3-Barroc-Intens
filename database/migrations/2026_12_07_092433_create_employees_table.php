<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->increments('employee_id');

            $table->integer('department_id');
            $table->integer('manager_id')->nullable();

            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email', 150)->nullable()->unique();
            $table->string('phone', 30)->nullable();
            $table->string('job_title', 100)->nullable();

            $table->boolean('active')->default(true);

            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->nullable();

            $table->foreign('department_id')
                ->references('department_id')
                ->on('departments');

            $table->foreign('manager_id')
                ->references('employee_id')
                ->on('employees');

            $table->index('department_id');
            $table->index('manager_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
