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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->text('description');
            $table->longText('content');
            $table->json('products_made')->nullable();
            $table->string('status'); // active, bankrupt, settled
            $table->decimal('settlement_amount', 15, 2)->nullable();
            $table->json('lawsuit_history')->nullable();
            $table->string('founded_year')->nullable();
            $table->string('headquarters')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
