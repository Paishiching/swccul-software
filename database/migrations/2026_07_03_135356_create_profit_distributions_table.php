<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profit_distributions', function (Blueprint $table) {
            $table->id();
            $table->year('year');
            $table->decimal('profit_rate', 5, 2);       // যেমন ১০.০০ (%)
            $table->decimal('bonus_rate', 5, 2)->default(0); // যেমন ২.০০ (%)
            $table->unsignedTinyInteger('bonus_min_months')->default(10); // বোনাস পেতে কত মাস নিয়মিত লাগবে
            $table->enum('status', ['draft', 'approved'])->default('draft');
            $table->decimal('total_distributed', 14, 2)->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->unique('year');
        });

        Schema::create('profit_distribution_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profit_distribution_id')->constrained()->cascadeOnDelete();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->decimal('avg_balance', 14, 2);
            $table->unsignedTinyInteger('regular_months');
            $table->decimal('base_profit', 12, 2);
            $table->decimal('bonus_amount', 12, 2)->default(0);
            $table->decimal('total_profit', 12, 2);
            $table->foreignId('transaction_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profit_distribution_items');
        Schema::dropIfExists('profit_distributions');
    }
};
