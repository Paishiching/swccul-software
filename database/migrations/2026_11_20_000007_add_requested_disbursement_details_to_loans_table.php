<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->string('requested_disbursement_method', 20)->nullable()->after('applicant_photo_path');
            $table->string('requested_disbursement_account', 80)->nullable()->after('requested_disbursement_method');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['requested_disbursement_method', 'requested_disbursement_account']);
        });
    }
};
