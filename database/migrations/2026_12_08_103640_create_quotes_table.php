
<?php

use App\Enums\QuoteStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->increments('quote_id');

            $table->integer('customer_id');
            $table->integer('intake_id')->nullable();
            $table->integer('employee_id');

            $table->string('quote_number', 50)->unique();

            $table->date('quote_date');
            $table->date('valid_until')->nullable();

            $table->decimal('subtotal', 12, 2);
            $table->decimal('vat_amount', 12, 2);
            $table->decimal('total_amount', 12, 2);

            $table->enum('status', array_column(
                QuoteStatus::cases(),
                'value'
            ))->default('draft');

            $table->timestampTz('created_at')
                ->useCurrent();

            $table->foreign('customer_id')
                ->references('customer_id')
                ->on('customers');

            $table->foreign('intake_id')
                ->references('intake_id')
                ->on('intake_forms');

            $table->foreign('employee_id')
                ->references('employee_id')
                ->on('employees');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
