<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('member_id')->unique(); // TW-0001
            $table->string('name');
            $table->string('name_bn')->nullable();
            $table->string('phone')->unique();
            $table->string('password')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('nid')->unique()->nullable();
            $table->date('date_of_birth')->nullable();
            $table->text('address')->nullable();
            $table->string('photo')->nullable();
            $table->decimal('savings_balance', 15, 2)->default(0);
            $table->enum('status', ['active', 'inactive', 'pending'])->default('pending');
            $table->string('nominee_name')->nullable();
            $table->string('nominee_phone')->nullable();
            $table->string('nominee_relation')->nullable();
            $table->date('joining_date');
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
