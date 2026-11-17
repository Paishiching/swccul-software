<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');              // English title
            $table->string('title_bn')->nullable(); // Bengali title
            $table->text('description')->nullable();
            $table->string('type')->default('other'); // constitution, bylaw, notice, other
            $table->string('file_path');           // storage path
            $table->string('file_name');           // original file name
            $table->unsignedBigInteger('file_size')->default(0); // bytes
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->timestamps();

            $table->foreign('uploaded_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
