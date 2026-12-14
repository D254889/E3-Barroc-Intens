<?php

use App\Enums\CustomerStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->increments('customer_id');

            $table->string('company_name', 200);
            $table->string('kvk_number', 30)->nullable()->unique();
            $table->string('vat_number', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('phone', 30)->nullable();

            $table->enum('status', [
                CustomerStatus::PROSPECT->value,
                CustomerStatus::ACTIVE->value,
                CustomerStatus::INACTIVE->value,
                CustomerStatus::BLOCKED->value,
            ])->default(CustomerStatus::PROSPECT->value);

            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
