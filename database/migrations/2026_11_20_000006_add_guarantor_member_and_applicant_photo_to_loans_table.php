<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->unsignedBigInteger('guarantor_member_id')->nullable()->after('guarantor_phone')->index();
            $table->string('applicant_photo_path')->nullable()->after('public_application_token');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropIndex(['guarantor_member_id']);
            $table->dropColumn(['guarantor_member_id', 'applicant_photo_path']);
        });
    }
};
