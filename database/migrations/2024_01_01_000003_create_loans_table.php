<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_id')->unique();
            $table->string('receipt_number', 20)->nullable()->unique();
            $table->unsignedBigInteger('member_id')->nullable();
            $table->enum('borrower_type', ['member', 'external'])->default('member');
            $table->string('external_name')->nullable();
            $table->string('external_phone', 15)->nullable();
            $table->string('external_nid')->nullable();
            $table->string('external_address')->nullable();
            $table->decimal('principal_amount', 15, 2)->default(0);
            $table->decimal('interest_rate', 5, 2)->default(0);
            $table->integer('duration_months')->default(0);
            $table->decimal('monthly_installment', 15, 2)->default(0);
            $table->decimal('total_payable', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->decimal('remaining_amount', 15, 2)->default(0);
            $table->enum('status', ['pending', 'active', 'overdue', 'completed'])->default('pending');
            $table->text('purpose')->nullable();
            $table->string('guarantor_name')->nullable();
            $table->string('guarantor_phone', 15)->nullable();
            $table->date('approved_date')->nullable();
            $table->date('disburse_date')->nullable();
            $table->date('due_date')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('member_id')->references('id')->on('members')->onDelete('cascade');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
