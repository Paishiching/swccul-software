<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('external_loan_accounts')) return;

        DB::table('loans')->where('borrower_type', 'external')->orderBy('id')->get(['id', 'external_name', 'external_phone'])
            ->each(function ($loan) {
                $phone = preg_replace('/\D+/', '', (string) $loan->external_phone);
                if (strlen($phone) < 6) return;

                DB::table('loans')->where('id', $loan->id)->update(['external_phone' => $phone]);
                if (DB::table('external_loan_accounts')->where('phone', $phone)->exists()) return;

                DB::table('external_loan_accounts')->insert([
                    'name' => $loan->external_name ?: 'লোন গ্রাহক',
                    'phone' => $phone,
                    'password' => Hash::make(substr($phone, -6)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
    }

    public function down(): void
    {
        // Accounts may have been updated by customers; preserve them on rollback.
    }
};
