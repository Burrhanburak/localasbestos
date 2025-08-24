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
        Schema::create('lead_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lawyer_id')->constrained()->onDelete('cascade');
            $table->foreignId('lead_id')->constrained()->onDelete('cascade');
            $table->decimal('purchase_price', 8, 2);
            $table->string('stripe_payment_intent_id')->nullable();
            $table->string('payment_status')->default('pending'); // pending, completed, failed, refunded
            $table->timestamp('purchased_at');
            $table->timestamps();

            // Prevent duplicate purchases
            $table->unique(['lawyer_id', 'lead_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_purchases');
    }
};