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
            $table->enum('badge_type', ['basic', 'pre_qualified', 'high_intent', 'exclusive'])->default('basic')->after('lead_price');
            $table->boolean('high_intent')->default(false)->after('badge_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['badge_type', 'high_intent']);
        });
    }
};
