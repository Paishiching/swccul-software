<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number', 20)->nullable()->unique();
            $table->string('txn_id')->unique(); // TXN-2026-00001
            $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
            $table->enum('type', [
                'deposit',
                'withdraw',
                'loan_installment',
                'monthly_savings',
                'loan_disburse',
                'admission_fee',
            ]);
            $table->decimal('amount', 15, 2);
            $table->decimal('balance_after', 15, 2)->default(0);
            $table->enum('status', ['paid', 'pending', 'due', 'overdue'])->default('pending');
            $table->enum('payment_method', ['cash', 'bkash', 'nagad', 'bank'])->default('cash');
            $table->string('reference')->nullable();         // bKash/Nagad TxnID
            $table->string('payment_proof')->nullable();     // bKash/Nagad screenshot বা proof
            $table->string('reject_reason')->nullable();     // reject হলে কারণ
            $table->text('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->unsignedBigInteger('requested_by')->nullable(); // কোন member নিজে request করেছে
            $table->date('transaction_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
