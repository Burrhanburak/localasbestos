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
        Schema::dropIfExists('asbestos_product_health_condition');
        Schema::create('asbestos_product_health_condition', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asbestos_product_id')->constrained()->onDelete('cascade');
            $table->foreignId('health_condition_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['asbestos_product_id', 'health_condition_id'], 'ap_hc_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asbestos_product_health_condition');
    }
};
