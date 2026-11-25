<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->string('identity_document_type', 30)->nullable()->after('external_nid');
            $table->string('identity_document_path')->nullable()->after('identity_document_type');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['identity_document_type', 'identity_document_path']);
        });
    }
};
