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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('stripe_product_id')->nullable()->unique();
            $table->enum('plan_type', [
                'basic', 'starter', 'professional', 'premium', 'enterprise',
                'small_firm', 'mid_size_firm', 'large_firm',
                'market_dominator', 'revenue_maximizer', 'addon'
            ]);
            $table->enum('billing_cycle', ['free', 'monthly', 'yearly', 'one_time'])->default('monthly');
            $table->decimal('price', 10, 2)->default(0);
            $table->string('currency', 3)->default('USD');
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->integer('max_leads_per_month')->nullable();
            $table->integer('max_cities')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->decimal('discount_percentage', 5, 2)->default(0);
            $table->timestamps();
            
            $table->index(['plan_type', 'billing_cycle']);
            $table->index(['is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
