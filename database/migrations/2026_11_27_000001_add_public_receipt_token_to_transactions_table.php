<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'public_receipt_token')) {
                $table->string('public_receipt_token', 64)->nullable()->unique()->after('receipt_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'public_receipt_token')) {
                $table->dropUnique(['public_receipt_token']);
                $table->dropColumn('public_receipt_token');
            }
        });
    }
};
