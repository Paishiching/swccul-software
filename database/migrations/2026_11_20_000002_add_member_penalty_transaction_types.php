<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE transactions MODIFY type ENUM('deposit','withdraw','loan_installment','monthly_savings','loan_disburse','admission_fee','profit','referral_bonus','loan_penalty','share_penalty') NOT NULL");
    }

    public function down(): void
    {
        DB::statement("UPDATE transactions SET type = 'deposit' WHERE type IN ('loan_penalty','share_penalty')");
        DB::statement("ALTER TABLE transactions MODIFY type ENUM('deposit','withdraw','loan_installment','monthly_savings','loan_disburse','admission_fee','profit','referral_bonus') NOT NULL");
    }
};
