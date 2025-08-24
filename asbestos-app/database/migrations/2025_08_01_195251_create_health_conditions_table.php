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
        Schema::create('health_conditions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Asbestosis, Mesothelioma, Lung Cancer
            $table->string('slug');
            $table->text('description');
            $table->longText('content');
            $table->string('meta_title');
            $table->text('meta_description');
            $table->json('symptoms')->nullable();
            $table->json('causes')->nullable();
            $table->json('treatment_options')->nullable();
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
        Schema::dropIfExists('health_conditions');
    }
};
