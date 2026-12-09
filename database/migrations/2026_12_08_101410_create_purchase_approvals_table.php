<?php

use App\Enums\ApprovalStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_approvals', function (Blueprint $table) {
            $table->increments('approval_id');

            $table->integer('purchase_order_id');
            $table->integer('employee_id');

            $table->timestampTz('approval_date')->nullable();

            $table->enum('status', [
                ApprovalStatus::PENDING->value,
                ApprovalStatus::APPROVED->value,
                ApprovalStatus::REJECTED->value,
            ])->default(ApprovalStatus::PENDING->value);

            $table->text('comments')->nullable();

            $table->foreign('purchase_order_id')
                ->references('purchase_order_id')
                ->on('purchase_orders');

            $table->foreign('employee_id')
                ->references('employee_id')
                ->on('employees');

            $table->unique([
                'purchase_order_id',
                'employee_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_approvals');
    }
};
