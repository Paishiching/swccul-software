<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('member_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Keep nullable so external loan transactions remain valid after rollback.
    }
};
