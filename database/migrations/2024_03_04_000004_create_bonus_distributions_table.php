<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bonus_distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->decimal('total_system_revenue', 18, 2)->comment('Total system revenue for the month (VNĐ)');
            $table->decimal('bonus_fund', 18, 2)->comment('1% of total system revenue');
            $table->decimal('personal_revenue', 15, 2)->comment('NPP personal revenue for the month');
            $table->unsignedSmallInteger('branch_count')->default(0)->comment('Total branches count');
            $table->unsignedSmallInteger('qualified_branches')->default(0)->comment('Branches meeting >= 250M requirement');
            $table->decimal('bonus_amount', 15, 2)->default(0)->comment('Actual bonus amount received');
            $table->boolean('is_qualified')->default(false)->comment('Whether NPP qualifies for bonus');
            $table->text('qualification_reason')->nullable()->comment('Reason if not qualified');
            $table->timestamps();

            $table->unique(['user_id', 'month', 'year']);
            $table->index('is_qualified');
            $table->index(['month', 'year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bonus_distributions');
    }
};
