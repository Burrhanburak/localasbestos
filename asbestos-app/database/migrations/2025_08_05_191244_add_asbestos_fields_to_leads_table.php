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
        Schema::table('leads', function (Blueprint $table) {
            $table->integer('diagnosis_year')->nullable();
            $table->string('work_city')->nullable();
            $table->string('exposure_type')->nullable();
            $table->text('current_condition')->nullable();
            $table->boolean('is_purchased')->default(false);
            $table->integer('purchase_count')->default(0);
            $table->decimal('lead_price', 8, 2)->default(50.00);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn([
                'diagnosis_year',
                'work_city', 
                'exposure_type',
                'current_condition',
                'is_purchased',
                'purchase_count',
                'lead_price'
            ]);
        });
    }
};