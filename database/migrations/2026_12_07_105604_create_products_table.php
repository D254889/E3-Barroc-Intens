<?php

use App\Enums\ProductType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->increments('product_id');

            $table->string('sku', 50)->unique();
            $table->string('name', 200);
            $table->text('description')->nullable();

            $table->enum('product_type', [
                ProductType::MACHINE->value,
                ProductType::COFFEE->value,
                ProductType::SPARE_PART->value,
                ProductType::ACCESSORY->value,
                ProductType::SERVICE->value,
                ProductType::OTHER->value,
            ]);

            $table->decimal('purchase_price', 12, 2)->nullable();
            $table->decimal('sales_price', 12, 2)->nullable();

            $table->boolean('active')->default(true);

            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
