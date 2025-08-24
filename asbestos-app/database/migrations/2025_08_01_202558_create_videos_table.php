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
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->longText('content')->nullable(); // Page content around video
            $table->string('vimeo_id')->nullable(); // Vimeo video ID
            $table->string('youtube_id')->nullable(); // YouTube video ID
            $table->string('thumbnail_url')->nullable();
            $table->integer('duration')->nullable(); // seconds
            $table->string('category')->nullable(); // lawyer, educational, testimonial
            $table->string('location')->nullable(); // city, state
            $table->json('target_keywords')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
