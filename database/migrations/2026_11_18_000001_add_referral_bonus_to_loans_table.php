<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE transactions MODIFY type ENUM('deposit','withdraw','loan_installment','monthly_savings','loan_disburse','admission_fee','profit','referral_bonus') NOT NULL");
        Schema::table('loans', function (Blueprint $table) {
            $table->foreignId('referrer_member_id')->nullable()->after('member_id')->constrained('members')->nullOnDelete();
            $table->decimal('referral_bonus_rate', 5, 2)->default(0)->after('interest_rate');
            $table->decimal('referral_bonus_amount', 15, 2)->default(0)->after('referral_bonus_rate');
            $table->foreignId('referral_transaction_id')->nullable()->after('approved_by')->constrained('transactions')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('referral_transaction_id');
            $table->dropConstrainedForeignId('referrer_member_id');
            $table->dropColumn(['referral_bonus_rate', 'referral_bonus_amount']);
        });
        DB::statement("UPDATE transactions SET type = 'deposit' WHERE type = 'referral_bonus'");
        DB::statement("ALTER TABLE transactions MODIFY type ENUM('deposit','withdraw','loan_installment','monthly_savings','loan_disburse','admission_fee','profit') NOT NULL");
    }
};
