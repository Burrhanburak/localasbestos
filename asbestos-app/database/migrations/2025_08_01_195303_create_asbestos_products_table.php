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
        Schema::create('asbestos_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->string('category'); // insulation, tiles, cement, etc.
            $table->text('description');
            $table->longText('content');
            $table->json('industries_used')->nullable(); // Construction, automotive, etc.
            $table->json('health_risks')->nullable();
            $table->string('banned_date')->nullable();
            $table->json('alternatives')->nullable();
            $table->string('featured_image')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asbestos_products');
    }
};
