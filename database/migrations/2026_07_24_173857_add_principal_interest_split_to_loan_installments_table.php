<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loan_installments', function (Blueprint $table) {
            $table->decimal('principal_part', 12, 2)->default(0)->after('amount');
            $table->decimal('interest_part', 12, 2)->default(0)->after('principal_part');
        });
    }

    public function down(): void
    {
        Schema::table('loan_installments', function (Blueprint $table) {
            $table->dropColumn(['principal_part', 'interest_part']);
        });
    }
};
