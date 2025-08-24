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
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->decimal('yearly_price', 10, 2)->nullable()->after('monthly_price');
            $table->string('stripe_product_id')->nullable()->after('stripe_customer_id');
            $table->enum('billing_cycle', ['monthly', 'yearly'])->default('monthly')->after('stripe_product_id');
            $table->json('features')->nullable()->after('billing_cycle');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn(['yearly_price', 'stripe_product_id', 'billing_cycle', 'features']);
        });
    }
};
