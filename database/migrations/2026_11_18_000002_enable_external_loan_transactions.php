<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'loan_id')) {
                $table->foreignId('loan_id')->nullable()->after('member_id')->constrained('loans')->nullOnDelete();
            }
        });

        DB::statement("ALTER TABLE transactions MODIFY payment_method ENUM('cash','bkash','nagad','bank','other') NOT NULL DEFAULT 'cash'");
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'loan_id')) {
                $table->dropConstrainedForeignId('loan_id');
            }
        });

        DB::statement("UPDATE transactions SET payment_method = 'cash' WHERE payment_method = 'other'");
        DB::statement("ALTER TABLE transactions MODIFY payment_method ENUM('cash','bkash','nagad','bank') NOT NULL DEFAULT 'cash'");
    }
};
