<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profit_distributions', function (Blueprint $table) {
            $table->enum('period_type', ['yearly', 'monthly'])->default('yearly')->after('year');
            $table->unsignedTinyInteger('month')->nullable()->after('period_type');
        });
    }

    public function down(): void
    {
        Schema::table('profit_distributions', function (Blueprint $table) {
            $table->dropColumn(['period_type', 'month']);
        });
    }
};
